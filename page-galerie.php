<?php get_header(); ?>

<main class="site-content">
    <?php the_content(); ?>
    <?php get_template_part('templates/modale-images'); ?>
    <?php get_template_part('templates/galerie-content'); ?>
</main>

<?php get_footer(); ?>