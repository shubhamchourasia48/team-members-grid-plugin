//Function to handle the "Read More" button click and modal display
jQuery(document).ready(function($) {
    $('.tmp-read-more').click(function() {
        var id = $(this).data('id');
        $('#tmp-modal-' + id).fadeIn();
        $('body').addClass('modal-open');
    });
    $('.tmp-close').click(function() {
        $(this).closest('.tmp-modal').fadeOut();
        $('body').removeClass('modal-open');
    });
    $(window).click(function(e) {
        if ($(e.target).hasClass('tmp-modal')) {
            $('.tmp-modal').fadeOut();
            $('body').removeClass('modal-open');
        }
    });
});

//Function to add animation delay to team members
jQuery(document).ready(function($) {
    $('.tmp-team-member').each(function(index) {
        $(this).css('animation-delay', (index * 0.1) + 's');
    });
});

