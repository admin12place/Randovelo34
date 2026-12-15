<?php
get_header();
?>

    <main class="site-content">

       

        <?php get_template_part('templates/modale-images'); ?>

        <section class="main-slider">

            <h1 class="page-title"> <?php echo esc_html(get_the_title(get_option('page_for_posts'))); ?></h1>

            <?php
                $page_for_posts = get_option('page_for_posts');
                $image_id = get_post_thumbnail_id($page_for_posts);
            ?>

            <?php if ($image_id) : ?>
                <img class="front-page-slider"
                    src="<?php echo esc_url(wp_get_attachment_image_url($image_id, 'full')); ?>"
                    alt="<?php echo esc_attr(get_post_meta($image_id, '_wp_attachment_image_alt', true)); ?>"
                >
            <?php endif; ?>

        </section>

        <section class="articles-container">

            <?php if (have_posts()) :
                while (have_posts()) :
                    the_post();

                    $post_id = get_the_ID();
                    $date = get_the_date();
                    $excerpt = wp_trim_words( str_replace( ['[...]', '[&hellip;]', '&hellip;', '…'],'',get_the_excerpt()), 25, '');
                    $url = get_permalink();
                    $image_id = get_post_thumbnail_id($post_id);
                    $image_url = $image_id ? wp_get_attachment_image_url($image_id, 'large') : '';
                    $image_alt = $image_id ? get_post_meta($image_id, '_wp_attachment_image_alt', true) : '';?>

                <article class="last-article-content">

                    <div class="wp-article">

                        <div class="wp-article-content">

                            <h2 class="wp-article-title">
                                <?php the_title(); ?>
                            </h2>
                            <h5 class="italic posts-date"><?php echo $date; ?></h5>

                            <p class="wp-article-text">
                                <?php echo esc_html($excerpt); ?>
                                <a class="italic" href="<?php echo esc_url($url); ?>">
                                    [Lire la suite...]
                                </a>
                            </p>

                        </div>

                        <?php if ($image_url) : ?>
                            <div class="wp-article-image">
                                <img
                                    class="thumbnail"
                                    src="<?php echo esc_url($image_url); ?>"
                                    alt="<?php echo esc_attr($image_alt); ?>"
                                >
                            </div>
                        <?php endif; ?>

                    </div>

                </article>

            <?php
                endwhile;
            endif;
            ?>

        </section>

        <?php get_template_part('templates/news-content'); ?>
    </main>

<?php
get_footer();
?>