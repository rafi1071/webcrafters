<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet" />
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
    <header>
        <div class="logo">
            <a href="<?php echo home_url(); ?>">
                <img src="<?php echo get_template_directory_uri(); ?>/images/IMG_20250119_205327.jpg" alt="Logo" class="custom-logo">
            </a>
        </div>
        <nav>
            <?php
            // Use default walker, no arrow injection
            wp_nav_menu(array(
                'theme_location' => 'primary',
                'container' => false,
                'menu_class' => 'menu',
                'fallback_cb' => false,
                'depth' => 2
            ));
            ?>
        </nav>
        <div class="menu-icon">☰</div>
        <style>
        /* Smooth submenu transition */
        .sub-menu {
            display: none;
            transition: max-height 0.3s cubic-bezier(.4,0,.2,1);
            overflow: hidden;
        }
        /* Show submenu on hover for desktop */
        @media (min-width: 769px) {
            .menu-item-has-children:hover > .sub-menu {
                display: block;
            }
        }
        /* Show submenu on click for mobile */
        .menu-item-has-children.active > .sub-menu {
            display: block;
        }
        </style>
    </header>
</body>
</html>