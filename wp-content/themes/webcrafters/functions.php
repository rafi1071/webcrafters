<?php
// Register Navigation Menus
function webcrafters_register_menus() {
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'webcrafters')
    ));
}
add_action('init', 'webcrafters_register_menus');

// If no menu is set, create a default menu with key pages
function webcrafters_create_default_menu() {
    // Check if menu exists
    $menu_exists = wp_get_nav_menu_object('Primary Menu');
    
    if (!$menu_exists) {
        $menu_id = wp_create_nav_menu('Primary Menu');
        
        // Get key pages
        $pages = get_pages(array(
            'sort_column' => 'menu_order, post_title',
            'hierarchical' => 0
        ));
        
        // Add pages to menu
        foreach ($pages as $page) {
            wp_update_nav_menu_item($menu_id, 0, array(
                'menu-item-title' => $page->post_title,
                'menu-item-object' => 'page',
                'menu-item-object-id' => $page->ID,
                'menu-item-type' => 'post_type',
                'menu-item-status' => 'publish'
            ));
        }
        
        // Set this menu as the primary menu
        $locations = get_theme_mod('nav_menu_locations', array());
        $locations['primary'] = $menu_id;
        set_theme_mod('nav_menu_locations', $locations);
    }
}
add_action('after_setup_theme', 'webcrafters_create_default_menu');

// Programmatically Create Ads Campaign Page with Template
function webcrafters_create_ads_campaign_page() {
    // Check if page already exists
    $existing_page = get_page_by_path('ads-campaign');
    
    if (!$existing_page) {
        // Page data
        $page_data = array(
            'post_title'    => 'Ads Campaign',
            'post_content'  => '<!-- WebCrafters Ads Campaign Page Content -->',
            'post_status'   => 'publish',
            'post_type'     => 'page',
            'post_name'     => 'ads-campaign'
        );
        
        // Insert the page
        $page_id = wp_insert_post($page_data);
        
        // Set page template
        update_post_meta($page_id, '_wp_page_template', 'ads-campaign.php');
    }
}
add_action('init', 'webcrafters_create_ads_campaign_page', 999);

// Add Ads Campaign page to page templates
function webcrafters_page_templates($page_templates) {
    $page_templates['ads-campaign.php'] = __('Ads Campaign Page', 'webcrafters');
    return $page_templates;
}
add_filter('theme_page_templates', 'webcrafters_page_templates');

// Ensure custom page templates can be used
function webcrafters_template_include($template) {
    if (is_page_template('ads-campaign.php')) {
        $custom_template = locate_template('ads-campaign.php');
        if ($custom_template) {
            return $custom_template;
        }
    }
    return $template;
}
add_filter('template_include', 'webcrafters_template_include');

// Function to add page to primary menu
function webcrafters_add_page_to_primary_menu($page_id) {
    // Get the primary menu
    $menu_name = 'Primary Menu';
    $menu_exists = wp_get_nav_menu_object($menu_name);
    
    if (!$menu_exists) {
        // Create menu if it doesn't exist
        $menu_id = wp_create_nav_menu($menu_name);
    } else {
        $menu_id = $menu_exists->term_id;
    }
    
    // Check if page is already in menu
    $menu_items = wp_get_nav_menu_items($menu_id);
    $page_in_menu = false;
    
    foreach ($menu_items as $menu_item) {
        if ($menu_item->object_id == $page_id) {
            $page_in_menu = true;
            break;
        }
    }
    
    // Add page to menu if not already present
    if (!$page_in_menu) {
        wp_update_nav_menu_item($menu_id, 0, array(
            'menu-item-title'   => get_the_title($page_id),
            'menu-item-object'  => 'page',
            'menu-item-object-id' => $page_id,
            'menu-item-type'    => 'post_type',
            'menu-item-status'  => 'publish'
        ));
        
        // Set as primary menu location
        $locations = get_theme_mod('nav_menu_locations', array());
        $locations['primary'] = $menu_id;
        set_theme_mod('nav_menu_locations', $locations);
    }
}

// Ensure Ads Campaign page is always linked to primary menu
function webcrafters_ensure_ads_campaign_in_menu() {
    $ads_campaign_page = get_page_by_path('ads-campaign');
    
    if ($ads_campaign_page) {
        // Get the primary menu
        $menu_name = 'Primary Menu';
        $menu_exists = wp_get_nav_menu_object($menu_name);
        
        if ($menu_exists) {
            $menu_id = $menu_exists->term_id;
            
            // Check if page is in menu
            $menu_items = wp_get_nav_menu_items($menu_id);
            $page_in_menu = false;
            
            foreach ($menu_items as $menu_item) {
                if ($menu_item->object_id == $ads_campaign_page->ID) {
                    $page_in_menu = true;
                    break;
                }
            }
            
            // Add to menu if not present
            if (!$page_in_menu) {
                webcrafters_add_page_to_primary_menu($ads_campaign_page->ID);
            }
        }
    }
}
add_action('init', 'webcrafters_ensure_ads_campaign_in_menu');

// Enqueue styles and scripts
function webcrafters_enqueue_scripts() {
    // Main stylesheet
    wp_enqueue_style('webcrafters-style', get_stylesheet_uri());
    
    // Font Awesome
    wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css');
    
    // Google Fonts
    wp_enqueue_style('google-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&family=Poppins:wght@600;700&display=swap');
}
add_action('wp_enqueue_scripts', 'webcrafters_enqueue_scripts');

// Enqueue global styles
function webcrafters_enqueue_global_styles() {
    wp_enqueue_style('webcrafters-global-style', get_template_directory_uri() . '/style.css', array(), '1.0', 'all');
}
add_action('wp_enqueue_scripts', 'webcrafters_enqueue_global_styles');

// Enqueue Homepage Styles
function webcrafters_enqueue_homepage_styles() {
    if (is_front_page()) {
        wp_enqueue_style('webcrafters-homepage-style', get_template_directory_uri() . '/homepage.css', array(), '1.0', 'all');
    }
}
add_action('wp_enqueue_scripts', 'webcrafters_enqueue_homepage_styles');

// Enqueue Ads Campaign Page Assets
function webcrafters_enqueue_ads_campaign_assets() {
    // Check if we're on the Ads Campaign page template
    if (is_page_template('ads-campaign.php')) {
        // Enqueue Font Awesome (if not already loaded globally)
        wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css', array(), '5.15.3');

        // Enqueue Google Fonts
        wp_enqueue_style('google-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap', array(), null);

        // Enqueue Ads Campaign Specific Styles
        wp_enqueue_style(
            'ads-campaign-style', 
            get_template_directory_uri() . '/ads-campaign/ads-campaign.css', 
            array(), 
            '1.0', 
            'all'
        );

        // Enqueue Ads Campaign Specific Scripts
        wp_enqueue_script(
            'ads-campaign-script', 
            get_template_directory_uri() . '/ads-campaign/ads-campaign.js', 
            array('jquery'), 
            '1.0', 
            true // Load in footer
        );
    }
}
add_action('wp_enqueue_scripts', 'webcrafters_enqueue_ads_campaign_assets');

// Comprehensive Ads Campaign Page and Menu Integration
function webcrafters_comprehensive_ads_campaign_setup() {
    // Detailed logging
    error_log('Starting Ads Campaign Page Setup');

    // Page configuration
    $page_title = 'Ads Campaign';
    $page_slug = 'ads-campaign';
    $page_content = '<!-- WebCrafters Ads Campaign Page -->';

    // Check if page exists
    $existing_page = get_page_by_path($page_slug);
    
    if (!$existing_page) {
        error_log('Creating new Ads Campaign page');
        
        // Create the page
        $page_id = wp_insert_post(array(
            'post_title'    => $page_title,
            'post_content'  => $page_content,
            'post_status'   => 'publish',
            'post_type'     => 'page',
            'post_name'     => $page_slug
        ));

        if (is_wp_error($page_id)) {
            error_log('Error creating page: ' . $page_id->get_error_message());
            return;
        }

        error_log('Page created with ID: ' . $page_id);
    } else {
        $page_id = $existing_page->ID;
        error_log('Existing page found with ID: ' . $page_id);
    }

    // Always set the template
    $template_set = update_post_meta($page_id, '_wp_page_template', 'ads-campaign.php');
    error_log('Template set result: ' . ($template_set ? 'Success' : 'Failed'));

    // Menu creation and linking
    $menu_name = 'Primary Menu';
    $menu_location = 'primary';

    // Find or create menu
    $menu = wp_get_nav_menu_object($menu_name);
    
    if (!$menu) {
        error_log('Creating new menu: ' . $menu_name);
        $menu_id = wp_create_nav_menu($menu_name);
    } else {
        $menu_id = $menu->term_id;
        error_log('Existing menu found with ID: ' . $menu_id);
    }

    // Check if page is already in menu
    $menu_items = wp_get_nav_menu_items($menu_id);
    $page_in_menu = false;

    if ($menu_items) {
        foreach ($menu_items as $menu_item) {
            if ($menu_item->object_id == $page_id) {
                $page_in_menu = true;
                error_log('Page already in menu');
                break;
            }
        }
    }

    // Add to menu if not already present
    if (!$page_in_menu) {
        error_log('Adding page to menu');
        $menu_item_id = wp_update_nav_menu_item($menu_id, 0, array(
            'menu-item-title'   => $page_title,
            'menu-item-object'  => 'page',
            'menu-item-object-id' => $page_id,
            'menu-item-type'    => 'post_type',
            'menu-item-status'  => 'publish'
        ));

        error_log('Menu item created with ID: ' . $menu_item_id);
    }

    // Set menu location
    $locations = get_theme_mod('nav_menu_locations', array());
    $locations[$menu_location] = $menu_id;
    set_theme_mod('nav_menu_locations', $locations);
    error_log('Menu location set for: ' . $menu_location);

    error_log('Ads Campaign Page Setup Completed');
}

// Multiple hooks to ensure execution
add_action('init', 'webcrafters_comprehensive_ads_campaign_setup', 999);
add_action('after_setup_theme', 'webcrafters_comprehensive_ads_campaign_setup', 999);
add_action('wp_loaded', 'webcrafters_comprehensive_ads_campaign_setup', 999);

// Emergency reset function
function webcrafters_emergency_menu_reset() {
    error_log('Emergency Menu Reset Initiated');
    
    // Delete existing menus
    $menus = wp_get_nav_menus();
    foreach ($menus as $menu) {
        wp_delete_nav_menu($menu->term_id);
        error_log('Deleted menu: ' . $menu->name);
    }

    // Reset menu locations
    set_theme_mod('nav_menu_locations', array());
    error_log('Menu locations reset');

    // Force recreation
    webcrafters_comprehensive_ads_campaign_setup();
}
add_action('admin_init', 'webcrafters_emergency_menu_reset');

// Debugging function to verify page creation
function webcrafters_debug_ads_campaign_page() {
    $page = get_page_by_path('ads-campaign');
    
    if ($page) {
        error_log('Ads Campaign Page Created:');
        error_log('ID: ' . $page->ID);
        error_log('Title: ' . $page->post_title);
        error_log('Slug: ' . $page->post_name);
        error_log('Template: ' . get_post_meta($page->ID, '_wp_page_template', true));
    } else {
        error_log('Ads Campaign Page NOT Created');
    }
}
add_action('init', 'webcrafters_debug_ads_campaign_page', 1000);

// Link ads-campaign folder to menu
function webcrafters_link_ads_campaign_folder() {
    // Get the menu
    $menu = wp_get_nav_menu_object('Primary Menu');
    if (!$menu) return;

    // Create a new menu item directly pointing to the ads-campaign folder
    wp_update_nav_menu_item($menu->term_id, 0, array(
        'menu-item-title' => 'Ads Campaign',
        'menu-item-url'   => home_url('/ads-campaign/'),
        'menu-item-status' => 'publish',
        'menu-item-type'  => 'custom'
    ));
}
add_action('init', 'webcrafters_link_ads_campaign_folder', 20);
