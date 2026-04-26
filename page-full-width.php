<?php
/**
 * Template Name: Full Width
 * Template Post Type: page, post
 *
 * Plantilla sin contenedor para secciones personalizadas - VISIONiQ Theme
 */

get_header();
?>

<div id="content" class="site-content" role="main">
    <div class="w-full">
        <?php while ( have_posts() ) : the_post(); ?>
            <?php the_content(); ?>
        <?php endwhile; ?>
    </div>
</div>

<?php get_footer(); ?>
