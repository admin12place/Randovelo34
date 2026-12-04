<footer class="site-footer">

    <section class="footer-content">
    
        <div class="footer-infos footer-column">
            <?php $datas = rv34_get_posts_by_cpt('option', 'coordonnees'); 
                if ($datas) :?>
                    <div class="title-container">
                        <h2> <?php echo esc_html( get_field('title_display', $datas->ID)); ?></h2>
                        <h3> <?php echo esc_html( get_field('subtitle', $datas->ID)); ?></h3>
                    </div>

                    <p> <?php echo esc_html( get_field('main_text', $datas->ID)); ?></p>
                    <p> <a href="<?php echo esc_html( get_field('link', $datas->ID)); ?>"><?php echo parse_url( get_field('link', $datas->ID), PHP_URL_HOST); ?></a></p>
                    <p> <a href=mailto:<?php echo esc_html( get_field('mail', $datas->ID)); ?>><?php echo esc_html( get_field('mail', $datas->ID)); ?></a></p>
                    <p> <?php echo esc_html( get_field('image', $datas->ID)); ?></p>
                <?php
                endif;
            ?>
        </div>

        <div class="footer-socials footer-column">
            <?php $datas = rv34_get_posts_by_cpt('option', 'networks'); 
                if ($datas) :?>
                    <div class="title-container">
                        <h2> <?php echo esc_html( get_field('title_display', $datas->ID)); ?></h2>
                        <h3> <?php echo esc_html( get_field('subtitle', $datas->ID)); ?></h3>
                    </div>
                <?php
                endif;
            ?>
            <p class="socials-container">
                <?php
                    $socials = get_media_ids_by_category_slug('social-network');
                    $socials_data = array();

                    foreach ($socials as $social_id) {
                        $socials_data[] = array(
                            'id'  => $social_id,
                            'url' => wp_get_attachment_url($social_id),
                            'alt' => get_post_meta($social_id, '_wp_attachment_image_alt', true),
                            'link' => get_field('url_link', $social_id),
                        );
                    }

                    foreach ($socials_data as $social) : ?>
                        <a class="social-link" href="<?php echo esc_url($social['link']); ?>" target="_blank" rel="noopener noreferrer">
                            <img class="social-image" src="<?php echo esc_url($social['url']); ?>" alt="<?php echo esc_attr($social['alt']); ?>">
                        </a>
                    <?php endforeach;
                ?>
            </p>
        </div>

        <div class="footer-menu footer-column">
            <nav class="footer-menu-nav">
                <?php
                    wp_nav_menu(
                        array(
                            'theme_location'  => 'footer',
                            'menu_class'      => 'menu-wrapper',
                            'container_class' => 'footer-menu-container',
                            'items_wrap'      => '<ul id="primary-menu-list" class="%2$s">%3$s</ul>',
                            'fallback_cb'     => false,
                        )
                    );
                ?>
            </nav>
        </div>

        <div class="footer-sign-in footer-column">
            <div class="sign-in-container">
                <h2>Newsletter</h2>
                <?php echo do_shortcode('[newsletter_form]'); ?>
            </div>
        </div>

    </section>

    <section class="footer-basis">
        <p>TrenteQuatre theme for WordPress</p>
        <p> Powered by <a class="conceptor" href="https://www.portfolie.fr" target="_blank" >&copy;Portfolie</a><?= date('Y'); ?> for <?= get_bloginfo('name'); ?> </p>
    </section>

</footer>

<?php wp_footer(); ?>

</body>
</html>