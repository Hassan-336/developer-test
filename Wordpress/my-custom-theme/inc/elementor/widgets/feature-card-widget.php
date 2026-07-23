<?php
/**
 * Elementor "Feature Card" Widget
 *
 * @package My_Custom_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Image_Size;
use Elementor\Utils;

class Mct_Feature_Card_Widget extends Widget_Base {

    public function get_name() {
        return 'mct_feature_card';
    }

    public function get_title() {
        return __( 'Feature Card', 'my-custom-theme' );
    }

    public function get_icon() {
        return 'eicon-post-slider'; // any dashicon/eicon
    }

    public function get_categories() {
        return array( 'my-custom-theme' );
    }

    public function get_keywords() {
        return array( 'card', 'feature', 'box', 'image', 'button' );
    }

    /**
     * ---------------------------------------------------------------
     * CONTROLS
     * ---------------------------------------------------------------
     */
    protected function register_controls() {

        /* =========================================================
         * CONTENT TAB
         * ========================================================= */
        $this->start_controls_section(
            'section_content',
            array(
                'label' => __( 'Content', 'my-custom-theme' ),
                'tab'   => Controls_Manager::TAB_CONTENT,
            )
        );

        // Layout switcher
        $this->add_control(
            'layout',
            array(
                'label'   => __( 'Layout', 'my-custom-theme' ),
                'type'    => Controls_Manager::SELECT,
                'default' => 'layout_1',
                'options' => array(
                    'layout_1' => __( 'Layout 1 - Image Top', 'my-custom-theme' ),
                    'layout_2' => __( 'Layout 2 - Image Left', 'my-custom-theme' ),
                ),
            )
        );

        // Image / Icon (media control)
        $this->add_control(
            'image',
            array(
                'label'   => __( 'Image', 'my-custom-theme' ),
                'type'    => Controls_Manager::MEDIA,
                'default' => array(
                    'url' => Utils::get_placeholder_image_src(),
                ),
            )
        );

        // Title
        $this->add_control(
            'title',
            array(
                'label'       => __( 'Title', 'my-custom-theme' ),
                'type'        => Controls_Manager::TEXT,
                'default'     => __( 'Amazing Product', 'my-custom-theme' ),
                'placeholder' => __( 'Enter title', 'my-custom-theme' ),
            )
        );

        // Description
        $this->add_control(
            'description',
            array(
                'label'       => __( 'Description', 'my-custom-theme' ),
                'type'        => Controls_Manager::TEXTAREA,
                'default'     => __( 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.', 'my-custom-theme' ),
                'placeholder' => __( 'Enter description', 'my-custom-theme' ),
                'rows'        => 4,
            )
        );

        // Button Text
        $this->add_control(
            'button_text',
            array(
                'label'   => __( 'Button Text', 'my-custom-theme' ),
                'type'    => Controls_Manager::TEXT,
                'default' => __( 'Learn More', 'my-custom-theme' ),
            )
        );

        // Button Link (URL control)
        $this->add_control(
            'button_link',
            array(
                'label'       => __( 'Button Link', 'my-custom-theme' ),
                'type'        => Controls_Manager::URL,
                'placeholder' => __( 'https://your-link.com', 'my-custom-theme' ),
                'default'     => array(
                    'url'         => '#',
                    'is_external' => false,
                    'nofollow'    => false,
                ),
            )
        );

        $this->end_controls_section();

        /* =========================================================
         * STYLE TAB
         * ========================================================= */
        $this->start_controls_section(
            'section_style',
            array(
                'label' => __( 'Card Style', 'my-custom-theme' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            )
        );

        // Background Color (color picker)
        $this->add_control(
            'background_color',
            array(
                'label'     => __( 'Background Color', 'my-custom-theme' ),
                'type'      => Controls_Manager::COLOR,
                'default'   => '#ffffff',
                'selectors' => array(
                    '{{WRAPPER}} .mct-feature-card' => 'background-color: {{VALUE}};',
                ),
            )
        );

        // Text Alignment
        $this->add_responsive_control(
            'text_align',
            array(
                'label'   => __( 'Text Alignment', 'my-custom-theme' ),
                'type'    => Controls_Manager::CHOOSE,
                'options' => array(
                    'left'   => array(
                        'title' => __( 'Left', 'my-custom-theme' ),
                        'icon'  => 'eicon-text-align-left',
                    ),
                    'center' => array(
                        'title' => __( 'Center', 'my-custom-theme' ),
                        'icon'  => 'eicon-text-align-center',
                    ),
                    'right'  => array(
                        'title' => __( 'Right', 'my-custom-theme' ),
                        'icon'  => 'eicon-text-align-right',
                    ),
                ),
                'default'   => 'left',
                'selectors' => array(
                    '{{WRAPPER}} .mct-feature-card__body' => 'text-align: {{VALUE}};',
                ),
            )
        );

        // Responsive Padding
        $this->add_responsive_control(
            'card_padding',
            array(
                'label'      => __( 'Padding', 'my-custom-theme' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', 'em', '%' ),
                'default'    => array(
                    'top'    => '20',
                    'right'  => '20',
                    'bottom' => '20',
                    'left'   => '20',
                    'unit'   => 'px',
                ),
                'selectors' => array(
                    '{{WRAPPER}} .mct-feature-card' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ),
            )
        );

        $this->end_controls_section();
    }

    /**
     * ---------------------------------------------------------------
     * RENDER (front-end output)
     * ---------------------------------------------------------------
     */
    protected function render() {
        $settings = $this->get_settings_for_display();

        $layout       = $settings['layout'];
        $image_url    = ! empty( $settings['image']['url'] ) ? $settings['image']['url'] : '';
        $title        = $settings['title'];
        $description  = $settings['description'];
        $button_text  = $settings['button_text'];

        $this->add_render_attribute( 'button_link', 'class', 'mct-feature-card__btn btn btn-primary' );
        if ( ! empty( $settings['button_link']['url'] ) ) {
            $this->add_link_attributes( 'button_link', $settings['button_link'] );
        }

        $layout_class = ( 'layout_2' === $layout ) ? 'mct-feature-card--layout-2' : 'mct-feature-card--layout-1';
        ?>
        <div class="mct-feature-card <?php echo esc_attr( $layout_class ); ?>">

            <?php if ( $image_url ) : ?>
                <div class="mct-feature-card__image">
                    <img src="<?php echo esc_url( $image_url ); ?>" alt="<?php echo esc_attr( $title ); ?>">
                </div>
            <?php endif; ?>

            <div class="mct-feature-card__body">

                <?php if ( $title ) : ?>
                    <h3 class="mct-feature-card__title"><?php echo esc_html( $title ); ?></h3>
                <?php endif; ?>

                <?php if ( $description ) : ?>
                    <p class="mct-feature-card__description"><?php echo esc_html( $description ); ?></p>
                <?php endif; ?>

                <?php if ( $button_text ) : ?>
                    <a <?php echo $this->get_render_attribute_string( 'button_link' ); ?>>
                        <?php echo esc_html( $button_text ); ?>
                    </a>
                <?php endif; ?>

            </div>
        </div>
        <?php
    }
}
