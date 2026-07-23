<?php
/**
 * The template for displaying all pages
 *
 * @package My_Custom_Theme
 */

get_header();
?>

<div class="container py-5">
    <?php
    while ( have_posts() ) :
        the_post();
        ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

            <header class="entry-header mb-4">
                <?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
            </header>

            <?php if ( has_post_thumbnail() ) : ?>
                <div class="entry-thumbnail mb-4">
                    <?php the_post_thumbnail( 'large', array( 'class' => 'img-fluid' ) ); ?>
                </div>
            <?php endif; ?>

            <div class="entry-content">
                <?php
                the_content();

                wp_link_pages( array(
                    'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'my-custom-theme' ),
                    'after'  => '</div>',
                ) );
                ?>
            </div>

            <?php if ( comments_open() || get_comments_number() ) : ?>
                <div class="entry-comments mt-5">
                    <?php comments_template(); ?>
                </div>
            <?php endif; ?>

        </article>
        <?php
    endwhile;
    ?>
</div>

<?php
get_footer();
