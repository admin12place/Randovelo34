<?php get_header(); ?>

<main class="site-content">

    <?php the_content(); ?>

    <?php get_template_part('templates/modale-images'); ?>

    <?php get_template_part('templates/galerie-content'); ?>

    <?php get_template_part('templates/news-content'); ?>
    
</main>



<?php get_footer(); ?>