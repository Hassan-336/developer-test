<?php
/**
 * My Custom Theme functions and definitions
 *
 * @package My_Custom_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // No direct access
}

define( 'MCT_VERSION', '1.0.0' );
define( 'MCT_DIR', get_template_directory() );
define( 'MCT_URI', get_template_directory_uri() );

/**
 * ------------------------------------------------------------------
 * 1. THEME SETUP
 * ------------------------------------------------------------------
 */
function mct_theme_setup() {

    // Translation ready
    load_theme_textdomain( 'my-custom-theme', MCT_DIR . '/languages' );

    // Let WordPress manage the document title
    add_theme_support( 'title-tag' );

    // Featured images
    add_theme_support( 'post-thumbnails' );

    // HTML5 markup support
    add_theme_support( 'html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ) );

    // Custom logo support
    add_theme_support( 'custom-logo', array(
        'height'      => 100,
        'width'       => 300,
        'flex-height' => true,
        'flex-width'  => true,
    ) );

    // Register navigation menu
    register_nav_menus( array(
        'primary' => __( 'Primary Menu', 'my-custom-theme' ),
        'footer'  => __( 'Footer Menu', 'my-custom-theme' ),
    ) );

    /**
     * ---------------------------------------------------------------
     * ELEMENTOR SUPPORT (IMPORTANT)
     * ---------------------------------------------------------------
     */
    add_theme_support( 'elementor' );

    // Optional but recommended: full width page templates for Elementor
    add_theme_support( 'align-wide' );

    // Optional: Add support for Elementor's default color/font schemes
    add_theme_support( 'elementor-default-colors' );
    add_theme_support( 'elementor-default-fonts' );
}
add_action( 'after_setup_theme', 'mct_theme_setup' );

/**
 * ------------------------------------------------------------------
 * 2. ENQUEUE STYLES & SCRIPTS (Bootstrap 5 + theme assets)
 * ------------------------------------------------------------------
 */
function mct_enqueue_assets() {

    // Bootstrap 5 (CSS + JS bundle) via CDN
    wp_enqueue_style(
        'bootstrap5',
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css',
        array(),
        '5.3.3'
    );

    wp_enqueue_script(
        'bootstrap5-bundle',
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js',
        array(),
        '5.3.3',
        true
    );

    // Theme's own stylesheet (style.css header block)
    wp_enqueue_style(
        'mct-style',
        get_stylesheet_uri(),
        array( 'bootstrap5' ),
        MCT_VERSION
    );

    // Custom theme CSS (cards, responsive rules, etc.)
    wp_enqueue_style(
        'mct-custom-css',
        MCT_URI . '/assets/css/custom.css',
        array( 'mct-style' ),
        MCT_VERSION
    );

    // Custom theme JS
    wp_enqueue_script(
        'mct-custom-js',
        MCT_URI . '/assets/js/custom.js',
        array( 'bootstrap5-bundle' ),
        MCT_VERSION,
        true
    );
}
add_action( 'wp_enqueue_scripts', 'mct_enqueue_assets' );

/**
 * ------------------------------------------------------------------
 * 3. WIDGETS / SIDEBAR REGISTRATION (normal WP widget areas - optional)
 * ------------------------------------------------------------------
 */
function mct_register_sidebars() {
    register_sidebar( array(
        'name'          => __( 'Footer Widget Area', 'my-custom-theme' ),
        'id'            => 'footer-widget-area',
        'before_widget' => '<div class="col-md-4 footer-widget">',
        'after_widget'  => '</div>',
        'before_title'  => '<h5 class="widget-title">',
        'after_title'   => '</h5>',
    ) );
}
add_action( 'widgets_init', 'mct_register_sidebars' );

/**
 * ------------------------------------------------------------------
 * 4. FUTURE WIDGETS - ENTRY POINT
 * ------------------------------------------------------------------
 * This file is where ALL future widget loading (both normal WP widgets
 * and Elementor widgets) gets bootstrapped. New widgets can simply be
 * added inside inc/widgets/ (or inc/elementor/widgets/) and registered
 * from widget-loader.php without touching functions.php again.
 */
require_once MCT_DIR . '/inc/widgets/widget-loader.php';
