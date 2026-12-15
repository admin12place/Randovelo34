<section class="main-slider">

    <h1 class="page-title"> <?php echo esc_html(get_the_title()); ?></h1>

    <?php
        $image_url = get_the_post_thumbnail_url(get_the_ID(), 'full');
    ?>

    <?php if ($image_url) : ?>
        <img class="front-page-slider"
            src="<?php echo $image_url; ?>"
            alt="<?php echo esc_attr(get_post_meta($image_id, '_wp_attachment_image_alt', true)); ?>"
        >
    <?php endif; ?>

</section>

<section class="full-news">
        <?php the_content(); ?>
</section>