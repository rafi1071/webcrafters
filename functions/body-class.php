<?php
// Body class filter for portal/portfolio page

// Add portal-page class to body when on Portfolio page
function add_portal_page_body_class($classes) {
    if (is_page('Portfolio') || 
        strpos(get_page_template(), 'portal/index.php') !== false ||
        (isset($_SERVER['REQUEST_URI']) && strpos($_SERVER['REQUEST_URI'], 'portfolio') !== false)) {
        $classes[] = 'portal-page';
    }
    return $classes;
}
add_filter('body_class', 'add_portal_page_body_class');
