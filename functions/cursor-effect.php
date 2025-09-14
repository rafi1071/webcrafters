<?php
// Cursor effect script enqueue

function enqueue_cursor_effect() {
    // Load the cursor effect script directly for desktop devices
    if (!wp_is_mobile()) {  // Better check for desktop devices
        wp_enqueue_script(
            'cursor-effect',
            get_template_directory_uri() . '/js/cursor-effect.js',
            array('jquery'),
            '1.0',
            true
        );
    }
}
add_action('wp_enqueue_scripts', 'enqueue_cursor_effect');

// Remove the previous wp_head action if it exists
remove_action('wp_head', 'enqueue_cursor_effect');
