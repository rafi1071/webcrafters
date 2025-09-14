<?php
// Enqueueing global styles and scripts

function webcrafters_scripts() {
    // Remove any cached version by adding a version number
    wp_enqueue_style('webcrafters-style', get_stylesheet_uri(), array(), '1.0.3');
    
    // Enqueue Google Fonts
    wp_enqueue_style('google-fonts', 'https://fonts.googleapis.com/css2?family=Montserrat:wght@700&family=Open+Sans:wght@400;700&family=Playfair+Display:wght@700&family=Raleway:wght@400;700&family=Roboto:wght@400;700&display=swap', array(), null);

    // Add this: Enqueue custom JavaScript
    wp_enqueue_script('jquery');
    wp_enqueue_script('webcrafters-navigation', get_template_directory_uri() . '/js/navigation.js', array('jquery'), '1.0', true);

    // Enqueue Tailwind CSS
    wp_enqueue_style('tailwindcss', 'https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css', array(), null);

    // Add base touch scrolling styles
    wp_add_inline_style('webcrafters-style', '
        html, body {
            -webkit-overflow-scrolling: touch;
            touch-action: pan-y;
            overflow-x: hidden;
        }
    ');
}
add_action('wp_enqueue_scripts', 'webcrafters_scripts');
