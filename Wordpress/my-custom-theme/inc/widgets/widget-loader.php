<?php
/**
 * Widget Loader
 * ------------------------------------------------------------------
 * This is the single entry point for registering ALL widgets used by
 * this theme - both normal WordPress widgets and Elementor widgets.
 *
 * TO ADD A NEW ELEMENTOR WIDGET IN THE FUTURE:
 *   1. Create a new file in inc/elementor/widgets/your-widget.php
 *      with a class that extends \Elementor\Widget_Base
 *   2. Require that file below (next to feature-card-widget.php)
 *   3. Register the widget class inside mct_register_elementor_widgets()
 *
 * TO ADD A NEW NORMAL WP WIDGET IN THE FUTURE:
 *   1. Create a new file in inc/widgets/your-widget.php with a class
 *      that extends WP_Widget
 *   2. Require + register it inside mct_register_wp_widgets()
 *
 * @package My_Custom_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * ------------------------------------------------------------------
 * A) NORMAL WORDPRESS WIDGETS (classic widgets, if any are added later)
 * ------------------------------------------------------------------
 */
function mct_register_wp_widgets() {
    // Example (uncomment when a widget file exists):
    // require_once MCT_DIR . '/inc/widgets/example-widget.php';
    // register_widget( 'Mct_Example_Widget' );
}
add_action( 'widgets_init', 'mct_register_wp_widgets' );

/**
 * ------------------------------------------------------------------
 * B) ELEMENTOR WIDGETS
 * ------------------------------------------------------------------
 */
function mct_register_elementor_widgets( $widgets_manager ) {

    // Make sure Elementor's widget base class is available
    require_once MCT_DIR . '/inc/elementor/widgets/feature-card-widget.php';

    // Register the Feature Card widget
    $widgets_manager->register( new \Mct_Feature_Card_Widget() );

    // Future widgets get added here, e.g.:
    // require_once MCT_DIR . '/inc/elementor/widgets/testimonial-widget.php';
    // $widgets_manager->register( new \Mct_Testimonial_Widget() );
}

/**
 * Only hook into Elementor if it's actually active, and only register
 * a custom widget category once.
 */
function mct_init_elementor_integration() {

    if ( ! did_action( 'elementor/loaded' ) ) {
        return; // Elementor not installed/active
    }

    // Elementor 3.5+ hook for registering widgets
    add_action( 'elementor/widgets/register', 'mct_register_elementor_widgets' );

    // Register a custom widget category so our widgets group together nicely
    add_action( 'elementor/elements/categories_registered', function( $elements_manager ) {
        $elements_manager->add_category(
            'my-custom-theme',
            array(
                'title' => __( 'My Custom Theme', 'my-custom-theme' ),
                'icon'  => 'fa fa-plug',
            )
        );
    } );
}
add_action( 'init', 'mct_init_elementor_integration' );

/**
 * Friendly admin notice if Elementor is missing (since it's required
 * for the Feature Card widget to appear).
 */
function mct_elementor_missing_notice() {
    if ( ! did_action( 'elementor/loaded' ) && current_user_can( 'activate_plugins' ) ) {
        echo '<div class="notice notice-warning is-dismissible"><p>';
        echo esc_html__( 'My Custom Theme works best with the Elementor plugin installed and activated (needed for the Feature Card widget).', 'my-custom-theme' );
        echo '</p></div>';
    }
}
add_action( 'admin_notices', 'mct_elementor_missing_notice' );
