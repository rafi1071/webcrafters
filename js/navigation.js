jQuery(document).ready(function($) {
    // Mobile menu state
    var isMobileMenuOpen = false;

    // Toggle mobile menu
    $('.menu-icon').on('click', function(e) {
        e.preventDefault();
        e.stopPropagation();

        // Toggle menu state
        isMobileMenuOpen = !isMobileMenuOpen;

        if (isMobileMenuOpen) {
            $('nav').addClass('active');
            $('nav ul.menu').stop(true, true).slideDown(300);
        } else {
            $('nav').removeClass('active');
            $('nav ul.menu').stop(true, true).slideUp(300);
        }
    });

    // Handle dropdown menus for mobile only
    $('.menu-item-has-children > a').on('click', function(e) {
        var $parent = $(this).closest('.menu-item-has-children');
        var $submenu = $parent.children('.sub-menu');
        var isMobile = window.innerWidth <= 768;

        if (isMobile) {
            e.preventDefault();
            e.stopPropagation();

            // Close other open submenus
            $('.menu-item-has-children').not($parent).removeClass('active');
            $('.sub-menu').not($submenu).stop(true, true).slideUp(300);

            // Toggle current submenu
            $parent.toggleClass('active');
            if ($parent.hasClass('active')) {
                $submenu.stop(true, true).slideDown(300);
            } else {
                $submenu.stop(true, true).slideUp(300);
            }
        }
        // else: do nothing, let CSS handle desktop hover
    });

    // Prevent propagation within nav - MODIFIED to remove touchstart
    $('nav, .menu-icon, nav *').on('click', function(e) {
        e.stopPropagation();
    });

    // Close menu when clicking outside - MODIFIED to remove touchstart
    $(document).on('click', function(e) {
        if (window.innerWidth <= 768 && isMobileMenuOpen) {
            var $target = $(e.target);

            // Check if click is outside nav and menu icon
            if (!$target.closest('nav').length && 
                !$target.closest('.menu-icon').length) {

                isMobileMenuOpen = false;
                $('nav').removeClass('active');
                $('nav ul.menu').stop(true, true).slideUp(300);
                $('.menu-item-has-children').removeClass('active');
                $('.sub-menu').stop(true, true).slideUp(300);
            }
        }
    });

    // Reset on resize
    $(window).on('resize', function() {
        if (window.innerWidth > 768) {
            isMobileMenuOpen = false;
            $('nav').removeClass('active');
            $('nav ul.menu, .sub-menu').removeAttr('style');
            $('.menu-item-has-children').removeClass('active');
        }
    });
});