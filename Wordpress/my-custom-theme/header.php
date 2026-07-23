<?php
/**
 * The header for our theme
 *
 * @package My_Custom_Theme
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header">
    <div class="container d-flex justify-content-between align-items-center">

        <!-- Logo -->
        <div class="site-logo">
            <?php
            if ( has_custom_logo() ) {
                the_custom_logo();
            } else {
                echo '<a href="' . esc_url( home_url( '/' ) ) . '" class="site-title-link">'
                    . esc_html( get_bloginfo( 'name' ) )
                    . '</a>';
            }
            ?>
        </div>

        <!-- Navigation -->
        <nav class="site-navigation">
            <?php
            wp_nav_menu( array(
                'theme_location' => 'primary',
                'menu_class'      => 'nav nav-pills',
                'container'       => false,
                'fallback_cb'     => false,
            ) );
            ?>
        </nav>

    </div>
</header>

<main class="site-main">
