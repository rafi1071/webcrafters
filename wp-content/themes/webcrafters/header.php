<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
    <?php wp_head(); ?>
    <style>
        body {
            width: 100%;
            max-width: 100vw;
            overflow-x: hidden;
            margin: 0;
            padding: 0;
            position: relative;
        }

        .site-wrapper {
            width: 100%;
            max-width: 100%;
            overflow-x: hidden;
            position: relative;
        }

        .container {
            width: min(100% - 30px, 1200px);
            margin-inline: auto;
            padding: 0;
        }

        img, 
        video, 
        iframe, 
        embed, 
        object {
            max-width: 100%;
            height: auto;
        }

        /* Navigation Styles */
        .main-navigation {
            width: 100%;
            background-color: #f8fafc;
            padding: 1rem;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .main-navigation ul {
            display: flex;
            list-style: none;
            justify-content: center;
            gap: 2rem;
            padding: 0;
            margin: 0;
            flex-wrap: wrap;
            width: min(100% - 30px, 1200px);
            margin-inline: auto;
        }

        .main-navigation ul li a {
            text-decoration: none;
            color: #1e293b;
            font-weight: 500;
            transition: color 0.3s ease;
            white-space: nowrap;
        }

        .main-navigation ul li a:hover {
            color: #6366f1;
        }

        @media (max-width: 768px) {
            .main-navigation ul {
                flex-direction: column;
                align-items: center;
            }
        }
    </style>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div class="site-wrapper">
    <header class="site-header">
        <nav class="main-navigation">
            <?php 
            wp_nav_menu(array(
                'theme_location' => 'primary',
                'menu_class'     => 'nav-menu',
                'container'      => false,
                'fallback_cb'    => 'webcrafters_fallback_menu'
            )); 
            ?>
        </nav>
    </header>
    <main class="site-content">
<?php 
// Fallback menu function if no menu is set
function webcrafters_fallback_menu() {
    $pages = get_pages(array(
        'sort_column' => 'menu_order, post_title',
        'hierarchical' => 0
    ));
    
    if ($pages) {
        echo '<ul class="nav-menu">';
        foreach ($pages as $page) {
            $link = get_page_link($page->ID);
            echo '<li><a href="' . esc_url($link) . '">' . esc_html($page->post_title) . '</a></li>';
        }
        echo '</ul>';
    }
}
