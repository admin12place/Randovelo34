<?php

require_once get_template_directory() . '/inc/setup.php';

/*AJOUTE DES CATÉGORIES AUX MÉDIAS*/
function rv34_media_categories() {

    register_taxonomy(
        'media_category',
        'attachment',
        array(
            'label'             => 'Catégories de médias',
            'hierarchical'      => true,
            'public'            => true,
            'show_ui'           => true,
            'show_admin_column' => true,
            'show_in_rest'      => true,
            'rewrite'           => false,
        )
    );
}
add_action('init', 'rv34_media_categories');

/*RÉCUPERER DES MÉDIAS EN FONCTION DU SLUG DE LEUR CATÉGORIE*/
function get_media_ids_by_category_slug($category_slug) {

    return get_posts(array(
        'post_type'      => 'attachment',
        'post_status'    => 'inherit',
        'posts_per_page' => -1,
        'fields'         => 'ids',
        'tax_query'      => array(
            array(
                'taxonomy' => 'media_category',
                'field'    => 'slug',
                'terms'    => (array) $category_slug,
                'operator' => 'IN',
            )
        )
    ));
}