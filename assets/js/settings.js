(function($) {
	'use strict';

	/**
	 * Gallery Upload Handler
	 */
/**
 * CVS Gallery Uploader
 * Clean, Dokan safe, frontend safe
 */

    var maxImages = 3;
    var frame = null;

    function getIds() {
        try {
            return JSON.parse($('#cvs-gallery-images').val()) || [];
        } catch (e) {
            return [];
        }
    }

    function setIds(ids) {
        $('#cvs-gallery-images').val(JSON.stringify(ids));
    }

    function renderPreview(ids) {
        var $preview = $('.cvs-gallery-preview');
        $preview.empty();

        ids.forEach(function (id) {
            var attachment = wp.media.attachment(id);
            attachment.fetch().then(function () {
                var url = attachment.get('url');

                var $thumb = $(
                    '<div class="cvs-gallery-thumb" data-image-id="' + id + '">' +
                        '<img src="' + url + '" alt="Gallery">' +
                        '<a href="#" class="cvs-gallery-remove-thumb">' +
                            '<span class="dashicons dashicons-no-alt"></span>' +
                        '</a>' +
                    '</div>'
                );

                $preview.append($thumb);
            });
        });
    }

    $(document).on('click', '.cvs-gallery-upload-btn', function (e) {
        e.preventDefault();

        if (frame) {
            frame.open();
            return;
        }

        frame = wp.media({
            frame: 'post',
            state: 'insert',
            title: 'Select Gallery Photos',
            button: { text: 'Use Photos' },
            multiple: true,
            library: { type: 'image' }
        });

        frame.on('insert', function () {
            var ids = getIds();
            var selection = frame.state().get('selection');

            selection.each(function (attachment) {
                ids.push(attachment.id);
            });

            ids = ids.filter(function (v, i, a) {
                return a.indexOf(v) === i;
            }).slice(0, maxImages);

            setIds(ids);
            renderPreview(ids);
        });

        frame.open();
    });

    $(document).on('click', '.cvs-gallery-remove-thumb', function (e) {
        e.preventDefault();

        var id = $(this).closest('.cvs-gallery-thumb').data('image-id');
        var ids = getIds().filter(function (v) {
            return v !== id;
        });

		$(this).closest('.cvs-gallery-thumb').remove();

        setIds(ids);
    });

    // Initial render if input already has data
    renderPreview(getIds());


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
		CVSBioCounter.init();
		CVSLibraryReorder.init();
	});

})(jQuery);
