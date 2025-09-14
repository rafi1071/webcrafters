<?php
// Customizer settings for gallery images

// Add customizer settings to allow image selection
function webrafters_customize_register($wp_customize) {
    // Add section for gallery images
    $wp_customize->add_section('gallery_images_section', array(
        'title' => 'Gallery Images',
        'priority' => 30,
    ));

    // Add settings for each image
    $image_settings = array('firstsec1', 'firstsec2', 'firstsec3');
    
    foreach($image_settings as $image) {
        $wp_customize->add_setting($image . '_image', array(
            'default' => '',
            'transport' => 'refresh',
        ));

        $wp_customize->add_control(new WP_Customize_Media_Control($wp_customize, $image . '_image', array(
            'label' => ucfirst($image) . ' Image',
            'section' => 'gallery_images_section',
            'settings' => $image . '_image',
            'mime_type' => 'image',
        )));
    }
}
add_action('customize_register', 'webrafters_customize_register');
