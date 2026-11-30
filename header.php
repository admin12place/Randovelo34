<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

<?php
    wp_body_open(); 
    $logo_url = wp_get_attachment_image_url('37', 'full');
    $logo_alt = $image_alt = get_post_meta('37', '_wp_attachment_image_alt', true);
?>

<header class="site-header">

    <div class="logo-container">
        <img class="header-logo" src="<?php echo $logo_url; ?>" alt="<?php echo $logo_alt; ?>">
    </div>

    <section class="menu-container">
        <nav>
            <button class="burger-menu" aria-label="Ouvrir le menu">
                <span></span>
                <span></span>
                <span></span>
            </button>
        <?php
            wp_nav_menu(
                array(
                    'theme_location'  => 'primary',
                    'menu_class'      => 'menu-wrapper',
                    'container_class' => 'primary-menu-container undisplayed',
                    'items_wrap'      => '<ul id="primary-menu-list" class="%2$s">%3$s</ul>',
                    'fallback_cb'     => false,
                )
            );
        ?>
        </nav>
    </section>

    <section class="socials-container">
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
            <?php endforeach; ?>



    </section>

</header>