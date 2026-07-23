<?php
/**
 * The main template file (fallback for all other templates)
 *
 * @package My_Custom_Theme
 */

get_header();
?>

<div class="container py-5">

    <?php if ( have_posts() ) : ?>

        <?php while ( have_posts() ) : the_post(); ?>

            <article id="post-<?php the_ID(); ?>" <?php post_class( 'mb-5' ); ?>>

                <?php the_title( sprintf( '<h2><a href="%s">', esc_url( get_permalink() ) ), '</a></h2>' ); ?>

                <?php if ( has_post_thumbnail() ) : ?>
                    <div class="mb-3">
                        <?php the_post_thumbnail( 'medium', array( 'class' => 'img-fluid' ) ); ?>
                    </div>
                <?php endif; ?>

                <div class="entry-summary">
                    <?php the_excerpt(); ?>
                </div>

            </article>

        <?php endwhile; ?>

        <?php the_posts_pagination(); ?>

    <?php else : ?>

        <p><?php esc_html_e( 'Nothing found.', 'my-custom-theme' ); ?></p>

    <?php endif; ?>

</div>

<?php
get_footer();
