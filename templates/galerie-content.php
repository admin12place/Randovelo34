<?php
$images_per_page = 8; // Nombre d'images par page

$current_page = max(1, get_query_var('paged'), get_query_var('page') ); // Page courante

$gallery_query = new WP_Query(array(
    'post_type'      => 'attachment',
    'post_status'    => 'inherit',
    'post_mime_type' => 'image',
    'posts_per_page' => $images_per_page,
    'paged'          => $current_page,
    'orderby' => 'date',
    'order'   => 'DESC',
    'tax_query' => array(
        array(
            'taxonomy' => 'media_category',
            'field'    => 'slug',
            'terms'    => 'galerie',
        ),
    ),

));

$images_gallery = [];

if ($gallery_query->have_posts()) {

    foreach ($gallery_query->posts as $image) {

        $images_gallery[] = array(
            'id'          => $image->ID,
            'url'         => wp_get_attachment_image_url($image->ID, 'large'),
            'alt'         => get_post_meta($image->ID, '_wp_attachment_image_alt', true),
            'title'       => get_the_title($image->ID),
            'caption'     => wp_get_attachment_caption($image->ID),
            'description' => $image->post_content,
            'link'        => get_field('url_link', $image->ID)
        );

    }

}

$total_pages = $gallery_query->max_num_pages;// Nombre total de pages
?>

<section class="gallery-container">

    <?php foreach ($images_gallery as $image) : ?>

        <article class="gallery-item">

            <span class="image-container wp-block-image" >

                <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>" loading="lazy" >
                <span class="italic"><?php echo $image['caption']; ?>

            </span>

        </article>

    <?php endforeach; ?>

</section>

<?php if ($total_pages > 1) : ?>

<nav class="gallery-pagination" aria-label="Pagination de la galerie">

    <?php

    echo paginate_links(array(

        'base'      => get_pagenum_link(1) . '%_%',
        'format'    => 'page/%#%/',
        'current'   => $current_page,
        'total'     => $total_pages,

        'prev_text' => '&laquo; Précédent',
        'next_text' => 'Suivant &raquo;',

        'type'      => 'list',

    ));

    ?>

</nav>

<?php endif; ?>

<?php wp_reset_postdata(); ?>