<?php
// Enqueueing page-specific assets

// Enqueue styles and scripts for Web Design and Development page
function enqueue_web_design_development_assets() {
    // Debugging: Check current page template
    $current_template = get_page_template();
    error_log('Current Page Template: ' . $current_template);

    // Check if we're on the Web Design and Development page
    if (is_page('Web Design and Development') || 
        has_shortcode(get_post()->post_content, 'web_design_development') || 
        strpos($current_template, 'web-design-development/index.php') !== false) {
        
        $css_path = get_template_directory_uri() . '/web-design-development/web-design-development.css';
        $js_path = get_template_directory_uri() . '/web-design-development/web-design-development.js';

        error_log('Attempting to enqueue CSS: ' . $css_path);
        error_log('Attempting to enqueue JS: ' . $js_path);

        // Enqueue CSS
        wp_enqueue_style(
            'web-design-development-css', 
            $css_path, 
            [], 
            filemtime(get_template_directory() . '/web-design-development/web-design-development.css'), 
            'all'
        );

        // Enqueue JavaScript
        wp_enqueue_script(
            'web-design-development-js', 
            $js_path, 
            ['jquery'], 
            filemtime(get_template_directory() . '/web-design-development/web-design-development.js'), 
            true
        );
    } else {
        error_log('Not enqueuing Web Design and Development assets');
    }
}
add_action('wp_enqueue_scripts', 'enqueue_web_design_development_assets', 20);

// Enqueue styles and scripts for Ads Campaign page
function enqueue_ads_campaign_assets() {
    // Check if current page is Ads Campaign
    if (is_page('Ads Campaign') || 
        (is_single() && get_post_type() === 'ads_campaign') || 
        strpos(get_page_template(), 'ads-campaign/index.php') !== false) {
        
        // Enqueue CSS
        wp_enqueue_style('ads-campaign-css', 
            get_template_directory_uri() . '/ads-campaign/ads-campaign.css', 
            [], 
            filemtime(get_template_directory() . '/ads-campaign/ads-campaign.css')
        );
        
        // Enqueue JS
        wp_enqueue_script('ads-campaign-js', 
            get_template_directory_uri() . '/ads-campaign/ads-campaign.js', 
            ['jquery'], 
            filemtime(get_template_directory() . '/ads-campaign/ads-campaign.js'), 
            true
        );
    }
}
add_action('wp_enqueue_scripts', 'enqueue_ads_campaign_assets', 20);

// Enqueue styles and scripts for Social Media Management page
function enqueue_social_media_management_assets() {
    // Check if current page is Social Media Management
    if (is_page('Social Media Management') || 
        (is_single() && get_post_type() === 'social_media_management') || 
        strpos(get_page_template(), 'social-media-management/index.php') !== false) {
        
        // Enqueue CSS
        wp_enqueue_style('social-media-management-css', 
            get_template_directory_uri() . '/social-media-management/social-media-management.css', 
            [], 
            filemtime(get_template_directory() . '/social-media-management/social-media-management.css')
        );
        
        // Enqueue JS
        wp_enqueue_script('social-media-management-js', 
            get_template_directory_uri() . '/social-media-management/social-media-management.js', 
            ['jquery'], 
            filemtime(get_template_directory() . '/social-media-management/social-media-management.js'), 
            true
        );
    }
}
add_action('wp_enqueue_scripts', 'enqueue_social_media_management_assets', 20);

// Enqueue styles and scripts for About Us page
function enqueue_about_us_assets() {
    // Check if current page is About Us
    if (is_page('About Us') || 
        strpos(get_page_template(), 'about-us/index.php') !== false) {
        
        // Enqueue CSS
        wp_enqueue_style('about-us-css', 
            get_template_directory_uri() . '/about-us/style.css', 
            [], 
            filemtime(get_template_directory() . '/about-us/style.css')
        );
        
        // Enqueue JS
        wp_enqueue_script('about-us-js', 
            get_template_directory_uri() . '/about-us/script.js', 
            ['jquery'], 
            filemtime(get_template_directory() . '/about-us/script.js'), 
            true
        );
    }
}
add_action('wp_enqueue_scripts', 'enqueue_about_us_assets', 20);

// Enqueue styles and scripts for Portal/Portfolio page
function enqueue_portfolio_assets() {
    // Check if current page is Portfolio or using portal template
    if (is_page('Portfolio') || 
        strpos(get_page_template(), 'portal/index.php') !== false ||
        (isset($_SERVER['REQUEST_URI']) && strpos($_SERVER['REQUEST_URI'], 'portfolio') !== false)) {
        
        // Enqueue CSS
        wp_enqueue_style('portal-style-css', 
            get_template_directory_uri() . '/portal/portal-style.css', 
            [], 
            filemtime(get_template_directory() . '/portal/portal-style.css')
        );
        
        // Enqueue JS
        wp_enqueue_script('portal-script-js', 
            get_template_directory_uri() . '/portal/portal-script.js', 
            ['jquery'], 
            filemtime(get_template_directory() . '/portal/portal-script.js'), 
            true
        );
        
        // Ensure navigation JS is loaded for mobile menu functionality
        wp_enqueue_script('webcrafters-navigation', 
            get_template_directory_uri() . '/js/navigation.js', 
            ['jquery'], 
            '1.0', 
            true
        );
    }
}
add_action('wp_enqueue_scripts', 'enqueue_portfolio_assets', 20);

// Enqueue styles and scripts for Contact page
function enqueue_contact_assets() {
    // Check if we're on the Contact page
    if (is_page('Contact Us') || 
        strpos(get_page_template(), 'contact/page-contact-us.php') !== false ||
        strpos(get_page_template(), 'page-contact-us.php') !== false) {
        
        // Enqueue contact JavaScript
        wp_enqueue_script(
            'contact-js', 
            get_template_directory_uri() . '/contact/contact.js', 
            ['jquery'], 
            filemtime(get_template_directory() . '/contact/contact.js'), 
            true
        );
        
        // Localize script for AJAX
        wp_localize_script('contact-js', 'ajax_object', array(
            'ajax_url' => admin_url('admin-ajax.php')
        ));
    }
}
add_action('wp_enqueue_scripts', 'enqueue_contact_assets', 20);
