<section class="main-slider">

    <?php
        while ( have_posts() ) :
        the_post();

        $image_id = get_post_thumbnail_id(get_the_ID());
    ?>

    <h1 class="page-title"> <?php the_title(); ?></h1>

    <?php if ($image_id) : ?>
        <img class="front-page-slider"
            src="<?php echo esc_url(wp_get_attachment_image_url($image_id, 'full')); ?>"
            alt="<?php echo esc_attr(get_post_meta($image_id, '_wp_attachment_image_alt', true)); ?>"
        >
        
    <?php endif; ?>
    <?php endwhile; ?>

</section>

<section class="content-container">

    <?php the_content(); ?>

</section>

