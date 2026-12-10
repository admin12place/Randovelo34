<?php get_header(); ?>

<main class="site-content">

    <section class="main-slider">
        <?php
            $media_sliders = get_media_by_category('front-slider');
            if (!empty ($media_sliders)) : 
                $media_slider = $media_sliders[array_rand($media_sliders)]; ?>
                <img class="front-page-slider"
                    src="<?php echo esc_url($media_slider['url']); ?>"
                    alt="<?php echo esc_attr($media_slider['alt']); ?>"
                ><?php
            else :?>
                <img  class="front-page-slider"
                    src="<?php echo get_template_directory_uri() . '/images/default-media-slider.jpeg'; ?>"
                    alt="<?php echo esc_attr($media_sliders['alt']); ?>"
                ><?php
            endif;
        ?>
    </section>

    <section class="main-text">
        <?php $main_text = rv34_get_posts_by_cpt('option', 'home-page-texte');
            $titre_h1 = get_field('title_display', $main_text->ID);
            $sous_titre = get_field('subtitle', $main_text->ID);
            $main_text = get_field('main_text', $main_text->ID);
            $lien = get_field('link', $main_text->ID);
            $mail = get_field('mail', $main_text->ID);
            $image_url = get_field('image', $main_text->ID);
        ?>

        <article class="main-text-container">
            <div class="main-text-titles">
                <h1 class="main-text-first-title"><?php echo $titre_h1; ?></h1>
                <h2 class="main-text-subtitle"><?php echo $sous_titre; ?></h2>
            </div>
            <div class="main-text-texte">
                <?php echo wpautop(wp_kses_post($main_text)); ?>
            </div>
        </article>
    </section>

    <?php get_template_part('templates/news-content'); ?>

</main>

<?php get_footer(); ?>