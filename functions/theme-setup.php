<?php
// Theme setup and menu registration
require get_template_directory() . '/inc/custom-walker.php';

function webcrafters_setup() {
    add_theme_support('title-tag');
    add_theme_support('custom-logo', array(
        'height' => 9999,
        'width' => 9999,
        'flex-height' => true,
        'flex-width' => true,
        'unlink-homepage-logo'=> false,
    ));
    add_theme_support('post-thumbnails');
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'webcrafters'),
        'footer' => __('Footer Menu', 'webcrafters')
    ));
}
add_action('after_setup_theme', 'webcrafters_setup');
