<?php
/**
 * CVS Handler Class
 *
 * Handles saving and processing custom vendor store data.
 *
 * @package CustomVendorStore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * CVS_Handler class
 */
class CVS_Handler {

	/**
	 * Initialize the handler
	 */
	public static function init() {
		add_action( 'dokan_store_profile_saved', array( __CLASS__, 'save_custom_settings' ) );
		add_action( 'wp_ajax_cvs_save_library_order', array( __CLASS__, 'save_library_order' ) );
		add_action( 'wp_ajax_cvs_get_image_url', array( __CLASS__, 'get_image_url' ) );
	}

	/**
	 * Save custom settings to user meta
	 *
	 * @param array   $args User data.
	 * @param WP_User $user User object.
	 * @return array Modified user data.
	 */
	public static function save_custom_settings( $store_id ) {
		// Get current profile settings.
		$profile_info = dokan_get_store_info( $store_id );

		// Process gallery images.
		if ( isset( $_POST['cvs_gallery_images'] ) ) {
			$gallery_images_json = sanitize_text_field( $_POST['cvs_gallery_images'] );
			$gallery_images = json_decode( $gallery_images_json, true );
			
			if ( is_array( $gallery_images ) ) {
				$gallery_images = array_map( 'intval', $gallery_images );
				$profile_info['cvs_gallery_images'] = $gallery_images;
			}
		}

		// Process bio.
		if ( isset( $_POST['cvs_bio'] ) ) {
			$profile_info['cvs_bio'] = wp_kses_post( $_POST['cvs_bio'] );
		}

		// Process featured books.
		if ( isset( $_POST['cvs_featured_books'] ) ) {
			$featured_books = array();
			foreach ( $_POST['cvs_featured_books'] as $index => $book_data ) {
				if ( ! empty( $book_data['product_id'] ) ) {
					$featured_books[ $index ] = array(
						'product_id' => intval( $book_data['product_id'] ),
						'note'       => isset( $book_data['note'] ) ? sanitize_text_field( $book_data['note'] ) : '',
					);

					// Update product meta for featured status.
					update_post_meta( $book_data['product_id'], 'cvs_is_featured', 'yes' );
					update_post_meta( $book_data['product_id'], 'cvs_featured_order', $index + 1 );
					update_post_meta( $book_data['product_id'], 'cvs_featured_personal_note', $featured_books[ $index ]['note'] );
				}
			}
			$profile_info['cvs_featured_books'] = $featured_books;
		}
		//get product order and remove featured books from it
		$product_order = get_user_meta( $store_id, 'cvs_product_order', true );
		if ( isset( $profile_info['cvs_featured_books'] ) && is_array( $profile_info['cvs_featured_books'] ) ) {
			$featured_books_ids = array_map( function( $book ) {
				return $book['product_id'];
			}, $profile_info['cvs_featured_books'] );

			//get all product id array and remove featured books
			$all_products = get_posts( array(
				'post_type'      => 'product',
				'posts_per_page' => -1,
				'author'         => $store_id,
				'fields'         => 'ids',
				'post__not_in'    => $featured_books_ids,
			) );
			
			//merge products
			if ( is_array( $product_order ) ) {
				$product_order = array_merge( $product_order, array_diff( $all_products, $product_order ) );
			}

			if ( is_array( $product_order ) ) {
				$product_order = array_diff( $product_order, $featured_books_ids );
				// Update the product order without featured books.
				update_user_meta( $store_id, 'cvs_product_order', $product_order );
			}
		}
		// Update user meta with profile info.
		update_user_meta( $store_id, 'dokan_profile_settings', $profile_info );
	}

	/**
	 * Save library book order via AJAX
	 */
	public static function save_library_order() {
		check_ajax_referer( 'dokan_store_settings_nonce' );

		if ( ! is_user_logged_in() ) {
			wp_send_json_error( array( 'message' => __( 'Not authenticated', 'custom-vendor-store' ) ) );
		}

		$user_id = get_current_user_id();
		$product_order = isset( $_POST['product_order'] ) ? array_map( 'intval', $_POST['product_order'] ) : array();

		if ( empty( $product_order ) ) {
			wp_send_json_error( array( 'message' => __( 'No products to order', 'custom-vendor-store' ) ) );
		}

		// Save order for each product.
		update_user_meta( $user_id, 'cvs_product_order', $product_order );

		wp_send_json_success( array( 'message' => __( 'Library order saved successfully', 'custom-vendor-store' ) ) );
	}

	/**
	 * Get image URL via AJAX
	 */
	public static function get_image_url() {
		if ( ! isset( $_POST['image_id'] ) ) {
			wp_send_json_error( array( 'message' => __( 'Image ID not provided', 'custom-vendor-store' ) ) );
		}

		$image_id = intval( $_POST['image_id'] );
		$image_url = wp_get_attachment_url( $image_id );

		if ( ! $image_url ) {
			wp_send_json_error( array( 'message' => __( 'Image not found', 'custom-vendor-store' ) ) );
		}

		wp_send_json_success( array( 'url' => $image_url ) );
	}
}
