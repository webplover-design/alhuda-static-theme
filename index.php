<?php
/**
 * Main fallback template.
 */
get_header();
?>
<main class="container section">
    <?php if ( have_posts() ) : ?>
        <?php while ( have_posts() ) : the_post(); ?>
            <article <?php post_class(); ?>>
                <h1><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h1>
                <?php the_excerpt(); ?>
            </article>
        <?php endwhile; ?>
    <?php else : ?>
        <h1><?php esc_html_e( 'Nothing found', 'alhuda-static' ); ?></h1>
    <?php endif; ?>
</main>
<?php get_footer(); ?>
