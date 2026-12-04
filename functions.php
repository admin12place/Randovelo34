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

 /*SYNCHRONISATION DES TITRES ACF EN TEMPS RÉEL AVEC LE TITRE DU POST*/
function rv34_enqueue_sync_acf_title() {

    // Récupérer l'écran courant
    $screen = get_current_screen();

    // Vérifier que l'on est sur l'édition du post type "option"
    if (!$screen || $screen->base !== 'post') {
        return;
    }

    wp_enqueue_script(
        'rv34-sync-acf-title',
        get_template_directory_uri() . '/assets/scripts/sync-acf-title.js',
        array('wp-data', 'wp-dom-ready'),
        '1.0',
        true
    );

}
add_action('admin_enqueue_scripts', 'rv34_enqueue_sync_acf_title');

/**
 * Ajouter une colonne Slug dans la liste du CPT option
 */
function rv34_option_columns($columns) {

    $columns['post_slug'] = 'Slug';

    return $columns;
}
add_filter('manage_option_posts_columns', 'rv34_option_columns');

/**
 * Afficher le slug dans la colonne
 */
function rv34_option_column_content($column, $post_id) {

    if ($column === 'post_slug') {

        echo esc_html(get_post_field('post_name', $post_id));

    }
}
add_action('manage_option_posts_custom_column', 'rv34_option_column_content', 10, 2);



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

/*RÉCUPERER UN POST DE CPT PAR SON TYPE ET SON SLUG*/
function rv34_get_posts_by_cpt($post_type, $slug = null) {

    // Si un slug est fourni, récupérer un seul post
    if (!empty($slug)) {

        $post = get_page_by_path(
            $slug,
            OBJECT,
            $post_type
        );

        return $post ?: false;
    }

    // Si le slug est vide ou null, récupérer tous les posts du CPT
    $posts = get_posts(array(
        'post_type'      => $post_type,
        'post_status'    => 'publish',
        'posts_per_page' => -1,
        'orderby'        => 'menu_order',
        'order'          => 'ASC',
    ));

    return $posts;
}