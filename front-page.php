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
    <h1>Dernières parutions</h1>
    <section class="news-content">
        
        <article class="last-article-content">
            <?php
                $last_post = get_any_posts('post', 'publish', 1, 'date', 'DESC');
                if (!empty($last_post)) { 
                    $last_post_id = $last_post[0] -> ID; ?>

                    <div class="wp-article">
                        <div class="wp-article-content">
                            <h2 class="wp-article-title"><?php echo $last_post[0]['title']; ?></h1>
                            <p class="wp-article-text">
                                <?php echo $last_post[0]['excerpt']; ?>
                                <a href="<?php echo esc_url(get_permalink($post_id)); ?>">[Lire la suite...]</a>
                            </p>
                        </div>

                        <div class="wp-article-image">
                            <img class="thumbnail" src="<?php echo $last_post[0]['image']; ?>">
                        </div>
                        
                    </div><?php
                }
            ?>
        </article>

        <article class="last-network-content">
            <div class="network-title">
                <h2 class="wp-article-title">Randovelo34 sur instagram</h2>
                <img class="social-image" src="https://randovelo34.local/wp-content/uploads/2026/11/instagram.ico.web_.png" alt="Logo de la marque Instagram">
            </div>
            
            <?php echo do_shortcode('[instagram-feed feed=1]'); ?>

        </article>
    </section>

</main>

<?php get_footer(); ?>