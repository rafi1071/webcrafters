<?php
// Shortcodes for custom pages

// Shortcode for Web Design and Development page
function web_design_development_shortcode($atts) {
    // Enqueue assets
    wp_enqueue_style('web-design-development-css', 
        get_template_directory_uri() . '/web-design-development/web-design-development.css', 
        [], 
        filemtime(get_template_directory() . '/web-design-development/web-design-development.css')
    );
    wp_enqueue_script('web-design-development-js', 
        get_template_directory_uri() . '/web-design-development/web-design-development.js', 
        ['jquery'], 
        filemtime(get_template_directory() . '/web-design-development/web-design-development.js'), 
        true
    );

    // Start output buffering
    ob_start();
    
    // Include the template
    include(get_template_directory() . '/web-design-development/index.php');
    
    // Return the buffered content
    return ob_get_clean();
}
add_shortcode('web_design_development', 'web_design_development_shortcode');

// Shortcode for Ads Campaign page
function ads_campaign_shortcode($atts) {
    ob_start();
    include(get_template_directory() . '/ads-campaign/index.php');
    return ob_get_clean();
}
add_shortcode('ads_campaign', 'ads_campaign_shortcode');

// Shortcode for Social Media Management page
function social_media_management_shortcode($atts) {
    ob_start();
    include(get_template_directory() . '/social-media-management/index.php');
    return ob_get_clean();
}
add_shortcode('social_media_management', 'social_media_management_shortcode');
