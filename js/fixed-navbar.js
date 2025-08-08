// Fixed navbar implementation
$(document).ready(function() {
    // Force navbar to be fixed at top
    $('.header-area').css({
        'position': 'fixed',
        'top': '0',
        'left': '0',
        'right': '0',
        'width': '100%',
        'z-index': '9999',
        'padding': '0'
    });
    
    // Style the main header area
    $('.main-header-area').css({
        'position': 'relative',
        'background-color': '#DE7725',
        'border-radius': '0',
        'margin': '0',
        'transform': 'none',
        'transition': 'none'
    }).addClass('sticky');
    
    // Calculate and set body padding
    var headerHeight = $('.header-area').outerHeight();
    $('body').css('padding-top', (headerHeight + 20) + 'px');
    
    // Disable scroll-based changes
    $(window).off('scroll');
    
    // Ensure navbar stays fixed on scroll
    $(window).on('scroll', function() {
        $('.main-header-area').addClass('sticky');
    });
});