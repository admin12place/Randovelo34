<?php
get_header();
?>

    <main class="site-content">

        <?php
            if (have_posts()) :
                while (have_posts()) :
                    the_post();
        ?>

        <?php get_template_part('templates/modale-images'); ?>

        <section class="main-slider">

            <h1 class="page-title"><?php the_title(); ?></h1>
            <?php if (has_post_thumbnail()) : ?>
                <img class="front-page-slider"
                    src="<?php echo esc_url(get_the_post_thumbnail_url(get_the_ID(), 'full')); ?>"
                    alt="<?php echo esc_attr(get_post_meta(get_post_thumbnail_id(), '_wp_attachment_image_alt', true)); ?>"
                >
            <?php endif; ?>

        </section>

        <section class="content-container">

            <?php the_content(); ?>

        </section>

                <?php get_template_part('templates/news-content'); ?>
                
        <?php

            endwhile;
        endif;

        ?>

    </main>

<?php
get_footer();
?>