// Fix mobile menu close on outside click and scroll
$(document).ready(function() {
    // Close mobile menu when clicking outside
    $(document).on('click', function(e) {
        if (!$(e.target).closest('.slicknav_menu').length) {
            if ($('.slicknav_nav').is(':visible')) {
                $('.slicknav_btn').click();
            }
        }
    });
    
    // Close mobile menu when scrolling
    $(window).on('scroll', function() {
        if ($('.slicknav_nav').is(':visible')) {
            $('.slicknav_btn').click();
        }
    });
    
    // Prevent menu from closing when clicking inside the menu
    $('.slicknav_nav').on('click', function(e) {
        e.stopPropagation();
    });
});