<?php
// WordPress bootstrap
require_once('wp-load.php');

// Find the page by title
$page = get_page_by_title('Ads Campaign');

if ($page) {
    // Update the page template
    update_post_meta($page->ID, '_wp_page_template', 'ads-campaign/index.php');
    echo "Page template updated successfully for 'Ads Campaign'";
} else {
    echo "Page not found";
}
?>
