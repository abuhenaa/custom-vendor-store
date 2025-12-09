(function($) {
	'use strict';

	/**
	 * Gallery Upload Handler
	 */
	var CVSGallery = {
		maxImages: 3,

		init: function() {
			this.bindEvents();
		},

		bindEvents: function() {
			var self = this;

			// Upload button click.
			$(document).on('click', '.cvs-gallery-upload-btn', function(e) {
				e.preventDefault();
				self.openMediaUploader();
			});

			// Remove thumbnail click.
			$(document).on('click', '.cvs-gallery-remove-thumb', function(e) {
				e.preventDefault();
				var $thumb = $(this).closest('.cvs-gallery-thumb');
				var imageId = $thumb.data('image-id');
				self.removeImage(imageId);
			});
		},

		openMediaUploader: function() {
			var self = this;
			var currentImages = self.getSelectedImages();
			
			var frame = wp.media({
				title: 'Select Gallery Photos',
				button: {
					text: 'Use Photos'
				},
				multiple: true,
				library: {
					type: 'image'
				}
			});

			frame.on('select', function() {
				var selection = frame.state().get('selection');
				var newImages = [];

				selection.each(function(attachment) {
					newImages.push(attachment.id);
				});

				// Combine with existing images and limit to max.
				var allImages = currentImages.concat(newImages);
				allImages = allImages.slice(0, self.maxImages);

				// Remove duplicates.
				allImages = allImages.filter(function(value, index, self) {
					return self.indexOf(value) === index;
				});

				self.updateGallery(allImages);
			});

			frame.open();
		},

		getSelectedImages: function() {
			var $input = $('#cvs-gallery-images');
			var json = $input.val();
			
			if ( ! json ) {
				return [];
			}

			try {
				return JSON.parse(json);
			} catch(e) {
				return [];
			}
		},

		updateGallery: function(imageIds) {
			var self = this;
			var $preview = $('.cvs-gallery-preview');
			var $input = $('#cvs-gallery-images');

			// Update hidden input.
			$input.val(JSON.stringify(imageIds));

			// Rebuild preview.
			$preview.empty();

			imageIds.forEach(function(imageId) {
				self.addThumbnail(imageId);
			});
		},

		addThumbnail: function(imageId) {
			var $preview = $('.cvs-gallery-preview');
			
			// Get image URL via AJAX.
			$.ajax({
				url: ajaxurl,
				type: 'POST',
				data: {
					action: 'cvs_get_image_url',
					image_id: imageId
				},
				success: function(response) {
					if ( response.success ) {
						var imageUrl = response.data.url;
						var $thumb = $(
							'<div class="cvs-gallery-thumb" data-image-id="' + imageId + '">' +
							'<img src="' + imageUrl + '" alt="Gallery">' +
							'<a href="#" class="cvs-gallery-remove-thumb" title="Remove">' +
							'<span class="dashicons dashicons-no-alt"></span>' +
							'</a>' +
							'</div>'
						);
						$preview.append($thumb);
					}
				}
			});
		},

		removeImage: function(imageId) {
			var currentImages = this.getSelectedImages();
			var newImages = currentImages.filter(function(id) {
				return id != imageId;
			});
			this.updateGallery(newImages);
		}
	};

	/**
	 * Bio Character Counter
	 */
	var CVSBioCounter = {
		init: function() {
			this.bindEvents();
		},

		bindEvents: function() {
			var self = this;

			// Monitor editor changes.
			$(document).on('keyup', '#cvs_bio_ifr', function() {
				self.updateCount();
			});

			// Also monitor the textarea directly (fallback).
			$(document).on('keyup', '#cvs_bio', function() {
				self.updateCount();
			});

			// Initial count.
			setTimeout(function() {
				self.updateCount();
			}, 500);
		},

		updateCount: function() {
			var content = '';

			// Try to get content from TinyMCE editor.
			if (typeof tinymce !== 'undefined' && tinymce.get('cvs_bio')) {
				content = tinymce.get('cvs_bio').getContent({ format: 'text' });
			} else {
				// Fallback to textarea.
				content = $('#cvs_bio').val() || '';
			}

			var charCount = content.length;
			$('.cvs-char-current').text(charCount);

			// Warn if over limit.
			if (charCount > 2000) {
				$('.cvs-char-count').addClass('cvs-char-warning');
			} else {
				$('.cvs-char-count').removeClass('cvs-char-warning');
			}
		}
	};

	/**
	 * Library Reorder Handler
	 */
	var CVSLibraryReorder = {
		init: function() {
			this.bindSortable();
		},

		bindSortable: function() {
			var self = this;

			$('#cvs-library-sortable').sortable({
				handle: '.cvs-library-handle',
				placeholder: 'cvs-library-placeholder',
				update: function() {
					self.saveOrder();
				}
			});
		},

		saveOrder: function() {
			var productOrder = [];
			$('#cvs-library-sortable .cvs-library-item').each(function(index) {
				var productId = $(this).data('product-id');
				productOrder.push(productId);
			});

			// Save via AJAX.
			$.ajax({
				url: ajaxurl,
				type: 'POST',
				data: {
					action: 'cvs_save_library_order',
					_wpnonce: $('input[name="_wpnonce"]').val(),
					product_order: productOrder
				},
				success: function(response) {
					if (response.success) {
						console.log('Library order saved successfully');
					}
				},
				error: function() {
					console.error('Failed to save library order');
				}
			});
		}
	};

	/**
	 * Initialize on document ready
	 */
	$(function() {
		CVSGallery.init();
		CVSBioCounter.init();
		CVSLibraryReorder.init();
	});

})(jQuery);
