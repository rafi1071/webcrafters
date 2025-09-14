<?php
// WordPress bootstrap
require_once('wp-load.php');

// Find the page by title
$page = get_page_by_title('Web Design and Development');

if ($page) {
    // Update the page template
    update_post_meta($page->ID, '_wp_page_template', 'web-design-development/index.php');
    echo "Page template updated successfully for 'Web Design and Development'";
} else {
    echo "Page not found";
}
?>
