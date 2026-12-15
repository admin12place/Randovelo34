<h1>Dernières parutions</h1>

    <section class="news-content">
         
        <article class="last-article-content">
            <?php
                $last_post = get_any_posts('post', 'publish', 1, 'date', 'DESC');

                if (!empty($last_post)) {
                    $last_post_id = $last_post[0]['id'];
                    $excerpt = wp_trim_words($last_post[0]['excerpt'], 25, '');
                    $url = $last_post[0]['url'];

                    $excerpt = str_replace(
                        ['[...]', '[&hellip;]', '&hellip;', '…'],
                        '',
                        $excerpt
                    );
                    ?>
                    <div class="wp-article">
                        <a class="last-article-link" href="<?php echo esc_url($url); ?>">

                            <div class="wp-article-content">
                                <h2 class="wp-article-title">
                                    <?php echo esc_html($last_post[0]['title']); ?>
                                </h2>

                                <p class="wp-article-text">
                                    <?php echo esc_html($excerpt); ?>
                                    <span class="italic">[Lire la suite...]</span>
                                </p>
                            </div>

                            <div class="wp-article-image">
                                <img
                                    class="thumbnail"
                                    src="<?php echo esc_url($last_post[0]['image']); ?>"
                                    alt="<?php echo esc_attr($last_post[0]['title']); ?>"
                                >
                            </div>

                        </a>
                    </div>
                    <?php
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