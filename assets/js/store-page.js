(function ($) {
    // Open lightbox on book click
    $('.book-card, .library-book').on('click', function() {
        const book = $(this);

        $('#lightboxTitle').text( book.data('title') );
        $('#lightboxAuthor').text( book.data('author') );
        $('#lightboxDescription').text( book.data('description') );
        $('#lightboxPrice').html( book.data('price') );
        $('#lightboxCover').attr('src', book.data('cover') );
        $('#lightboxButton').attr('href', book.data('permalink') );

        $('#bookLightbox').addClass('active');
        $('body').css('overflow', 'hidden');
    });

    // Close lightbox
    $('.lightbox-close, .lightbox').on('click', function (e) {
        if ($(e.target).hasClass('lightbox') || $(e.target).hasClass('lightbox-close')) {
            $('#bookLightbox').removeClass('active');
            $('body').css('overflow', 'auto');
        }
    });

    // Close on ESC key
    $(document).on('keydown', function (e) {
        if (e.key === 'Escape') {
            $('#bookLightbox').removeClass('active');
            $('body').css('overflow', 'auto');
        }
    });

    // Prevent lightbox content click from closing
    $('.lightbox-content').on('click', function (e) {
        e.stopPropagation();
    });	

}) (jQuery);