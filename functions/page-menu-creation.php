<?php
// Automatic page and menu creation



function create_required_pages_and_menu() {
    // Clean approach: Delete any existing Portal/Portfolio menu items
    $locations = get_nav_menu_locations();
    if (isset($locations['primary'])) {
        $menu = wp_get_nav_menu_object($locations['primary']);
        if ($menu) {
            $menu_items = wp_get_nav_menu_items($menu->term_id);
            if ($menu_items) {
                foreach ($menu_items as $item) {
                    if ($item->title === 'Portal' || $item->title === 'Portfolio') {
                        wp_delete_post($item->ID, true); // Remove existing menu item
                    }
                }
            }
        }
    }
    // First create the pages
    $pages = array(
        'Portfolio',
        'Services',
        'About Us',
        'Contact Us',
        'Terms and Conditions',  // Ensure this matches exactly
        'Web Design and Development',
        'Ads Campaign',
        'Social Media Management'
    );

    $page_ids = array();

    foreach ($pages as $title) {
        $existing_page = get_page_by_title($title);
        if (!$existing_page) {
            $page = array(
                'post_title' => $title,
                'post_type' => 'page',
                'post_status' => 'publish'
            );

            // Special handling for Terms and Conditions page
            if ($title === 'Terms and Conditions') {
                $page['page_template'] = 'page-terms-and-conditions.php';
                $page['post_name'] = 'terms-and-conditions';
            }

            $page_ids[$title] = wp_insert_post($page);
        } else {
            $page_ids[$title] = $existing_page->ID;
        }

        // Set Portfolio page to always use portal template
        if ($title === 'Portfolio') {
            update_post_meta($page_ids[$title], '_wp_page_template', 'portal/index.php');
        }

        // Set page template for Web Design and Development
        if ($title === 'Web Design and Development') {
            $page_path = get_template_directory() . '/web-design-development/index.php';
            if (file_exists($page_path)) {
                update_post_meta($page_ids[$title], '_wp_page_template', 'web-design-development/index.php');
            } else {
                // Fallback to default page template if specific template not found
                update_post_meta($page_ids[$title], '_wp_page_template', 'default');
            }
        }

        // Set page template for Ads Campaign
        if ($title === 'Ads Campaign') {
            $page_path = get_template_directory() . '/ads-campaign/index.php';
            if (file_exists($page_path)) {
                update_post_meta($page_ids[$title], '_wp_page_template', 'ads-campaign/index.php');
            } else {
                // Fallback to default page template if specific template not found
                update_post_meta($page_ids[$title], '_wp_page_template', 'default');
            }
        }

        // Set page template for Social Media Management
        if ($title === 'Social Media Management') {
            $page_path = get_template_directory() . '/social-media-management/index.php';
            if (file_exists($page_path)) {
                update_post_meta($page_ids[$title], '_wp_page_template', 'social-media-management/index.php');
            } else {
                // Fallback to default page template if specific template not found
                update_post_meta($page_ids[$title], '_wp_page_template', 'default');
            }
        }

        // Set page template for About Us
        if ($title === 'About Us') {
            $page_path = get_template_directory() . '/about-us/index.php';
            if (file_exists($page_path)) {
                update_post_meta($page_ids[$title], '_wp_page_template', 'about-us/index.php');
            } else {
                // Fallback to default page template if specific template not found
                update_post_meta($page_ids[$title], '_wp_page_template', 'default');
            }
        }
    }

    // Now create the menu
    $menu_name = 'Primary Menu';
    $menu_exists = wp_get_nav_menu_object($menu_name);
    
    if (!$menu_exists) {
        $menu_id = wp_create_nav_menu($menu_name);
        
        // Add Portfolio to menu
        $portfolio = wp_update_nav_menu_item($menu_id, 0, array(
            'menu-item-title' => 'Portfolio',
            'menu-item-object-id' => $page_ids['Portfolio'],
            'menu-item-object' => 'page',
            'menu-item-status' => 'publish',
            'menu-item-type' => 'post_type',
            'menu-item-position' => 1
        ));

        // Add Services as parent
        $services = wp_update_nav_menu_item($menu_id, 0, array(
            'menu-item-title' => 'Services',
            'menu-item-object-id' => $page_ids['Services'],
            'menu-item-object' => 'page',
            'menu-item-status' => 'publish',
            'menu-item-type' => 'post_type',
            'menu-item-position' => 2
        ));

        // Add Ads Campaign as a child of Services
        $ads_campaign = wp_update_nav_menu_item($menu_id, 0, array(
            'menu-item-title' => 'Ads Campaign',
            'menu-item-object-id' => $page_ids['Ads Campaign'],
            'menu-item-object' => 'page',
            'menu-item-status' => 'publish',
            'menu-item-type' => 'post_type',
            'menu-item-parent-id' => $services // Set as child of Services
        ));

        // Add sub-items under Services
        $web_design_dev = wp_update_nav_menu_item($menu_id, 0, array(
            'menu-item-title' => 'Web Design and Development',
            'menu-item-object-id' => $page_ids['Web Design and Development'],
            'menu-item-object' => 'page',
            'menu-item-status' => 'publish',
            'menu-item-type' => 'post_type',
            'menu-item-parent-id' => $services, // Set as child of Services
            'menu-item-position' => 4
        ));

        // Update Social Media Management to use page linking
        wp_update_nav_menu_item($menu_id, 0, array(
            'menu-item-title'    => 'Social Media Management',
            'menu-item-object-id'=> $page_ids['Social Media Management'],
            'menu-item-object'   => 'page',
            'menu-item-status'   => 'publish',
            'menu-item-type'     => 'post_type',
            'menu-item-parent-id'=> $services,
            'menu-item-position' => 5
        ));

        // Add remaining menu items
        wp_update_nav_menu_item($menu_id, 0, array(
            'menu-item-title' => 'About Us',
            'menu-item-object-id' => $page_ids['About Us'],
            'menu-item-object' => 'page',
            'menu-item-status' => 'publish',
            'menu-item-type' => 'post_type',
            'menu-item-position' => 6
        ));

        wp_update_nav_menu_item($menu_id, 0, array(
            'menu-item-title' => 'Contact Us',
            'menu-item-object-id' => $page_ids['Contact Us'],
            'menu-item-object' => 'page',
            'menu-item-status' => 'publish',
            'menu-item-type' => 'post_type',
            'menu-item-position' => 7
        ));

        wp_update_nav_menu_item($menu_id, 0, array(
            'menu-item-title' => 'Terms and Conditions',
            'menu-item-object-id' => $page_ids['Terms and Conditions'],
            'menu-item-object' => 'page',
            'menu-item-status' => 'publish',
            'menu-item-type' => 'post_type',
            'menu-item-position' => 8
        ));

        // Assign menu to primary location
        $locations = get_theme_mod('nav_menu_locations');
        $locations['primary'] = $menu_id;
        set_theme_mod('nav_menu_locations', $locations);
    }
}

// Run the function when theme is activated
add_action('after_switch_theme', 'create_required_pages_and_menu');
