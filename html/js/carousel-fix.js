// Fix carousel controls to prevent page scrolling
$(document).ready(function() {
    $('.carousel-control-prev, .carousel-control-next').on('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        var target = $(this).attr('href');
        var direction = $(this).hasClass('carousel-control-prev') ? 'prev' : 'next';
        
        $(target).carousel(direction);
        
        return false;
    });
});