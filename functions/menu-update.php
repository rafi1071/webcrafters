<?php
// Menu item update logic

// Force menu update on every page load
function update_portfolio_menu_link() {
    $portfolio_page = get_page_by_title('Portfolio');
    if (!$portfolio_page) return;

    $locations = get_nav_menu_locations();
    if (!isset($locations['primary'])) return;

    $menu = wp_get_nav_menu_object($locations['primary']);
    if (!$menu) return;

    $menu_items = wp_get_nav_menu_items($menu->term_id);
    $portfolio_count = 0;

    if ($menu_items) {
        foreach ($menu_items as $item) {
            if ($item->title === 'Portfolio' || $item->title === 'Portal') {
                $portfolio_count++;
                // Update existing menu item to ensure correct link
                wp_update_nav_menu_item($menu->term_id, $item->ID, array(
                    'menu-item-title' => 'Portfolio',
                    'menu-item-object-id' => $portfolio_page->ID,
                    'menu-item-object' => 'page',
                    'menu-item-type' => 'post_type',
                    'menu-item-status' => 'publish'
                ));
            }
        }
    }

    // If no Portfolio item exists, add it
    if ($portfolio_count === 0) {
        wp_update_nav_menu_item($menu->term_id, 0, array(
            'menu-item-title' => 'Portfolio',
            'menu-item-object-id' => $portfolio_page->ID,
            'menu-item-object' => 'page',
            'menu-item-type' => 'post_type',
            'menu-item-status' => 'publish',
            'menu-item-position' => 1
        ));
    }

    // If more than one Portfolio item exists, remove extras
    if ($portfolio_count > 1) {
        $removed = 0;
        foreach ($menu_items as $item) {
            if (($item->title === 'Portfolio' || $item->title === 'Portal') && $removed < ($portfolio_count - 1)) {
                wp_delete_post($item->ID, true);
                $removed++;
            }
        }
    }
}
add_action('init', 'update_portfolio_menu_link');
