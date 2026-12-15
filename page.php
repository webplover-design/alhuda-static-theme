<?php
/**
 * Fallback page template for pages without a dedicated static design.
 */
get_header();
?>
<main class="container section">
    <?php
    while ( have_posts() ) :
        the_post();
        ?>
        <article <?php post_class(); ?>>
            <h1><?php the_title(); ?></h1>
            <?php the_content(); ?>
        </article>
        <?php
    endwhile;
    ?>
</main>
<?php get_footer(); ?>
