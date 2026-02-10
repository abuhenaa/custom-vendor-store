<?php
/**
 * CVS Settings Class
 *
 * Handles custom vendor store settings sections and fields.
 *
 * @package CustomVendorStore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * CVS_Settings class
 */
class CVS_Settings {

	/**
	 * Initialize the settings
	 */
	public static function init() {
		add_action( 'dokan_settings_form_bottom', array( __CLASS__, 'add_custom_sections' ), 10, 2 );
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'enqueue_assets' ) );
	}

	/**
	 * Enqueue assets for the settings page
	 */
	public static function enqueue_assets() {
		if ( is_admin() || ( function_exists( 'dokan_is_seller_dashboard' ) && dokan_is_seller_dashboard() ) ) {
			wp_enqueue_media();
			wp_enqueue_script( 'jquery-ui-sortable' );
			wp_enqueue_script(
				'cvs-settings',
				CVS_PLUGIN_URL . 'assets/js/settings.js',
				array( 'jquery', 'jquery-ui-sortable' ),
				CVS_PLUGIN_VERSION,
				true
			);
			wp_enqueue_style(
				'cvs-settings',
				CVS_PLUGIN_URL . 'assets/css/settings.css',
				array(),
				CVS_PLUGIN_VERSION
			);
		}

		wp_enqueue_script(
			'cvs-store-page',
			CVS_PLUGIN_URL . 'assets/js/store-page.js',
			array( 'jquery' ),
			CVS_PLUGIN_VERSION,
			true
		);

		//store page css
		wp_enqueue_style(
			'cvs-store-page',
			CVS_PLUGIN_URL . 'assets/css/store-page.css',
			array(),
			CVS_PLUGIN_VERSION
		);
		wp_localize_script(
			'cvs-settings',
			'CVSMedia',
			array(
				'nonce' => wp_create_nonce( 'media-form' ),
				'ajaxurl' => admin_url( 'admin-ajax.php' ),
			)
		);
	}

	/**
	 * Add custom sections to store settings
	 *
	 * @param WP_User $current_user Current user object.
	 * @param array   $profile_info Profile information.
	 */
	public static function add_custom_sections( $current_user, $profile_info ) {
		?>
		<!-- Gallery Photos Section -->
		<div class="dokan-form-group">
			<label class="dokan-w3 dokan-control-label">
				<?php esc_html_e( 'Gallery Photos', 'custom-vendor-store' ); ?>
				<span class="required">*</span>
			</label>
			<div class="dokan-w6 dokan-text-left">
				<p class="help-block">
					<?php esc_html_e( 'Upload up to 3 gallery photos (max 3 images)', 'custom-vendor-store' ); ?>
				</p>
				<?php self::render_gallery_section( $profile_info ); ?>
			</div>
		</div>

		<!-- Bio Editor Section -->
		<div class="dokan-form-group">
			<label class="dokan-w3 dokan-control-label" for="cvs_bio">
				<?php esc_html_e( 'Bio', 'custom-vendor-store' ); ?>
			</label>
			<div class="dokan-w8 dokan-text-left">
				<p class="help-block">
					<?php esc_html_e( 'Write a brief bio about yourself (max 2000 characters / 300 words)', 'custom-vendor-store' ); ?>
				</p>
				<?php self::render_bio_editor( $profile_info ); ?>
			</div>
		</div>

		<!-- Featured Books Section -->
		<div class="dokan-form-group">
			<label class="dokan-w3 dokan-control-label">
				<?php esc_html_e( 'Featured Books', 'custom-vendor-store' ); ?>
			</label>
			<div class="dokan-w8 dokan-text-left">
				<p class="help-block">
					<?php esc_html_e( 'Select up to 3 books to feature on your store (optional)', 'custom-vendor-store' ); ?>
				</p>
				<?php self::render_featured_books_section( $current_user, $profile_info ); ?>
			</div>
		</div>

		<!-- Library Books Reordering Section -->
		<div class="dokan-form-group">
			<label class="dokan-w3 dokan-control-label">
				<?php esc_html_e( 'Reorder Library Books', 'custom-vendor-store' ); ?>
			</label>
			<div class="dokan-w8 dokan-text-left">
				<p class="help-block">
					<?php esc_html_e( 'Drag and drop to reorder your library books (desktop only)', 'custom-vendor-store' ); ?>
				</p>
				<?php self::render_library_reorder_section( $current_user, $profile_info ); ?>
			</div>
		</div>
		<?php
	}

	/**
	 * Render gallery section
	 *
	 * @param array $profile_info Profile information.
	 */
	private static function render_gallery_section( $profile_info ) {
		$gallery_images = isset( $profile_info['cvs_gallery_images'] ) ? $profile_info['cvs_gallery_images'] : array();

		// Ensure array is properly formatted.
		if ( ! is_array( $gallery_images ) ) {
			$gallery_images = array();
		}

		?>
		<div class="cvs-gallery-wrapper">
			<input type="hidden" id="cvs-gallery-images" name="cvs_gallery_images" value="<?php echo esc_attr( wp_json_encode( $gallery_images ) ); ?>">
			
			<div class="cvs-gallery-upload-area">
				<a href="#" class="cvs-gallery-upload-btn button button-primary">
					<span class="dashicons dashicons-cloud-upload"></span>
					<?php esc_html_e( 'Select Gallery Photos (Max 3)', 'custom-vendor-store' ); ?>
				</a>
				<p class="help-block">
					<?php esc_html_e( 'Click to select up to 3 photos from your media library. Don\'t forget to add some words to discribe your picture in the caption part', 'custom-vendor-store' ); ?>
				</p>
			</div>

			<div class="cvs-gallery-preview">
				<?php foreach ( $gallery_images as $image_id ) : ?>
					<?php
					$image_url = wp_get_attachment_url( $image_id );
					if ( $image_url ) :
						?>
						<div class="cvs-gallery-thumb" data-image-id="<?php echo esc_attr( $image_id ); ?>">
							<img src="<?php echo esc_url( $image_url ); ?>" alt="Gallery">
							<a href="#" class="cvs-gallery-remove-thumb" title="<?php esc_attr_e( 'Remove', 'custom-vendor-store' ); ?>">
								<span class="dashicons dashicons-no-alt"></span>
							</a>
						</div>
					<?php endif; ?>
				<?php endforeach; ?>
			</div>
		</div>
		<?php
	}

	/**
	 * Render bio editor section
	 *
	 * @param array $profile_info Profile information.
	 */
	private static function render_bio_editor( $profile_info ) {
		$bio = isset( $profile_info['cvs_bio'] ) ? $profile_info['cvs_bio'] : '';

		$editor_settings = array(
			'editor_height' => 200,
			'media_buttons' => false,
			'teeny'         => true,
			'quicktags'     => false,
		);

		wp_editor( $bio, 'cvs_bio', $editor_settings );
		?>
		<p class="help-block cvs-char-count">
			<span class="cvs-char-current">0</span> / 2000 <?php esc_html_e( 'characters', 'custom-vendor-store' ); ?>
		</p>
		<?php
	}

	/**
	 * Render featured books section
	 *
	 * @param WP_User|int $current_user Current user object or ID.
	 * @param array       $profile_info Profile information.
	 */
	private static function render_featured_books_section( $current_user, $profile_info ) {
		$featured_books = isset( $profile_info['cvs_featured_books'] ) ? $profile_info['cvs_featured_books'] : array();
		
		if ( ! is_array( $featured_books ) ) {
			$featured_books = array();
		}

		// Get vendor ID from object or int.
		$vendor_id = is_object( $current_user ) ? $current_user->ID : intval( $current_user );

		// Get vendor's products.
		$args = array(
			'post_type'      => 'product',
			'posts_per_page' => -1,
			'post_status'    => 'publish',
			'author'         => $vendor_id,
		);

		$products = get_posts( $args );

		?>
		<div class="cvs-featured-books-wrapper">
			<?php for ( $i = 0; $i < 3; $i++ ) : ?>
				<div class="cvs-featured-book-item">
					<label><?php printf( esc_html__( 'Featured Book #%d', 'custom-vendor-store' ), $i + 1 ); ?></label>

					<select name="cvs_featured_books[<?php echo esc_attr( $i ); ?>][product_id]" class="cvs-featured-book-select dokan-form-control">
						<option value=""><?php esc_html_e( '-- Select a book --', 'custom-vendor-store' ); ?></option>
						<?php
						foreach ( $products as $product ) :
							$selected_id = isset( $featured_books[ $i ]['product_id'] ) ? $featured_books[ $i ]['product_id'] : '';
							?>
							<option value="<?php echo esc_attr( $product->ID ); ?>" <?php selected( $selected_id, $product->ID ); ?>>
								<?php echo esc_html( $product->post_title ); ?>
							</option>
						<?php endforeach; ?>
					</select>

					<div class="cvs-featured-book-note">
						<label><?php esc_html_e( 'Personal Note (optional)', 'custom-vendor-store' ); ?></label>
						<textarea
							name="cvs_featured_books[<?php echo esc_attr( $i ); ?>][note]"
							class="cvs-featured-book-note-input dokan-form-control"
							placeholder="<?php esc_attr_e( 'Add a personal note about this book (max 500 characters)', 'custom-vendor-store' ); ?>"
							maxlength="500"
							rows="3"
						><?php echo isset( $featured_books[ $i ]['note'] ) ? esc_textarea( $featured_books[ $i ]['note'] ) : ''; ?></textarea>
					</div>
				</div>
			<?php endfor; ?>
		</div>
		<?php
	}

	/**
	 * Render library reorder section
	 *
	 * @param WP_User|int $current_user Current user object or ID.
	 */
	private static function render_library_reorder_section( $current_user, $profile_info ) {
		// Get vendor ID from object or int.
		
		$vendor_id = is_object( $current_user ) ? $current_user->ID : intval( $current_user );

		$featured_books = isset( $profile_info['cvs_featured_books'] ) ? $profile_info['cvs_featured_books'] : array();
		$featured_books_ids = array();
		if( ! empty( $featured_books ) && is_array( $featured_books ) ){
			//get the product ids array
			foreach( $featured_books as $id => $book ){
				$featured_books_ids[] = $book['product_id'];
			}
		}

		$products_order = get_user_meta( $vendor_id, 'cvs_product_order', true );
		
		// Get vendor's products with their order.
		$args = array(
			'post_type'      => 'product',
			'posts_per_page' => -1,
			'post_status'    => 'publish',
			'author'         => $vendor_id,
		);
		// remove the featured products
		if( is_array( $products_order ) && ! empty( $products_order ) ){
			$products_order = array_diff( $products_order, $featured_books_ids );
			$args['post__in'] = $products_order;
			$args['orderby'] = 'post__in';
		}

		if( is_array( $featured_books_ids ) && ! empty( $featured_books_ids ) ){
			$args['post__not_in'] = $featured_books_ids;
		}

		$products = get_posts( $args );

		?>
		<div class="cvs-library-reorder-wrapper">
			<ul class="cvs-library-sortable" id="cvs-library-sortable">
				<?php foreach ( $products as $product ) : ?>
					<li class="cvs-library-item" data-product-id="<?php echo esc_attr( $product->ID ); ?>">
						<span class="cvs-library-handle dashicons dashicons-menu"></span>
						<?php
						$thumbnail_id = get_post_thumbnail_id( $product->ID );
						$thumbnail_url = $thumbnail_id ? wp_get_attachment_url( $thumbnail_id ) : wc_placeholder_img_src();
						?>
						<img src="<?php echo esc_url( $thumbnail_url ); ?>" alt="<?php echo esc_attr( $product->post_title ); ?>" class="cvs-library-thumbnail">
						<span class="cvs-library-title"><?php echo esc_html( $product->post_title ); ?></span>
						<input type="hidden" class="cvs-library-order" name="cvs_library_order[]" value="<?php echo esc_attr( $product->ID ); ?>">
					</li>
				<?php endforeach; ?>
			</ul>
			<?php if ( empty( $products ) ) : ?>
				<p class="cvs-no-products">
					<?php esc_html_e( 'No products found. Create some products first.', 'custom-vendor-store' ); ?>
				</p>
			<?php endif; ?>
		</div>
		<?php
	}
}
