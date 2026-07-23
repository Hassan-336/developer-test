</main><!-- .site-main -->

<footer class="site-footer">
    <div class="container">

        <?php
        wp_nav_menu( array(
            'theme_location' => 'footer',
            'menu_class'      => 'nav justify-content-center mb-3',
            'container'       => false,
            'fallback_cb'     => false,
        ) );
        ?>

        <div class="row">
            <?php if ( is_active_sidebar( 'footer-widget-area' ) ) : ?>
                <?php dynamic_sidebar( 'footer-widget-area' ); ?>
            <?php endif; ?>
        </div>

        <p class="copyright mb-0">
            &copy; <?php echo esc_html( date_i18n( 'Y' ) ); ?>
            <?php bloginfo( 'name' ); ?>. <?php esc_html_e( 'All rights reserved.', 'my-custom-theme' ); ?>
        </p>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
