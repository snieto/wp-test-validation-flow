<?php
/**
 * Plugin Name: Bissi custom post types
 * Description: Registers additional custom post types mirroring the Bissi configuration.
 * Version: 1.0.0
 */

function bissi_register_custom_post_types() {
    $base_args = [
        'description' => '',
        'public' => true,
        'hierarchical' => false,
        'exclude_from_search' => false,
        'publicly_queryable' => true,
        'show_ui' => true,
        'show_in_menu' => 'bissi-custom-post-types',
        'show_in_admin_bar' => true,
        'show_in_nav_menus' => true,
        'show_in_rest' => true,
        'rest_base' => '',
        'rest_namespace' => 'wp/v2',
        'rest_controller_class' => 'WP_REST_Posts_Controller',
        'menu_position' => 1,
        'menu_icon' => 'dashicons-admin-post',
        'capability_type' => 'post',
        'supports' => ['title', 'editor', 'revisions', 'thumbnail', 'custom-fields'],
        'taxonomies' => [
            'pais',
            'concepto',
            'subconcepto',
        ],
        'has_archive' => false,
        'rewrite' => [
            'slug' => '',
            'with_front' => true,
            'feeds' => false,
            'pages' => true,
        ],
        'query_var' => true,
        'can_export' => true,
        'delete_with_user' => false,
        'register_meta_box_cb' => null,
        'enter_title_here' => '',
    ];

    $post_types = [
        'organizacion' => 'Organización',
        'financiacion' => 'Financiación',
        'asistencia_sanitaria' => 'Asistencia Sanitaria',
        'vejez' => 'Vejez',
        'prest_enfermedad' => 'Prestaciones económicas por enfermedad',
        'prest_desempleo' => 'Prestaciones por desempleo',
        'acc_lab_enf_prof' => 'Accidentes laborales y enfermedades profesionales',
        'prest_familiares' => 'Prestaciones familiares',
        'prest_matern_patern' => 'Prestaciones por maternidad y paternidad',
        'invalidez' => 'Invalidez',
        'muerte_superviv' => 'Muerte y supervivencia',
        'regimen_autonomos' => 'Régimen de Seguridad Social de los trabajadores independientes o por cuenta propia',
        'prest_sociales_nc' => 'Prestaciones sociales o no contributivas',
        'pensiones_compl' => 'Pensiones complementarias',
        'prest_maternidad' => 'Prestaciones por maternidad',
        'prest_soc_no_contri' => 'Prestaciones sociales no contributivas',
    ];

    foreach ($post_types as $slug => $label) {
        $labels = [
            'name' => $label,
            'singular_name' => $label,
            'menu_name' => $label,
            'all_items' => $label,
            'edit_item' => 'Editar ' . $label,
            'view_item' => 'Ver ' . $label,
            'view_items' => 'Ver ' . $label,
            'add_new_item' => 'Añadir nuevo ' . $label,
            'add_new' => 'Añadir nuevo ' . $label,
            'new_item' => 'Nuevo ' . $label,
            'parent_item_colon' => $label . ' superior:',
            'search_items' => 'Buscar ' . $label,
            'not_found' => 'No se han encontrado ' . strtolower($label),
            'not_found_in_trash' => 'No hay ' . strtolower($label) . ' en la papelera',
            'archives' => 'Archivo de ' . $label,
            'attributes' => 'Atributos de ' . $label,
            'featured_image' => '',
            'set_featured_image' => '',
            'remove_featured_image' => '',
            'use_featured_image' => '',
            'insert_into_item' => 'Insertar en ' . $label,
            'uploaded_to_this_item' => 'Subido a ' . $label,
            'filter_items_list' => 'Filtrar lista de ' . $label,
            'filter_by_date' => 'Filtrar ' . strtolower($label) . ' por fecha',
            'items_list_navigation' => 'Navegación por la lista de ' . $label,
            'items_list' => 'Lista de ' . $label,
            'item_published' => $label . ' publicado.',
            'item_published_privately' => $label . ' publicado de forma privada.',
            'item_reverted_to_draft' => $label . ' devuelto a borrador.',
            'item_scheduled' => $label . ' programado.',
            'item_updated' => $label . ' actualizado.',
            'item_link' => 'Enlace a ' . $label,
            'item_link_description' => 'Un enlace a ' . $label . '.',
        ];

        $args = $base_args;
        $args['labels'] = $labels;
        $args['rewrite']['slug'] = $slug;
        $args['query_var'] = $slug;

        register_post_type($slug, $args);
    }
}

add_action('init', 'bissi_register_custom_post_types');




function bissi_custom_post_types_admin_menu() {
    add_menu_page(
        'Bissi Custom Post Types',
        'Bissi Custom Post Types',
        'read',
        'bissi-custom-post-types',
        '', // Callback, leave empty
        'dashicons-admin-post',
        1 // Position
    );
}

add_action( 'admin_menu', 'bissi_custom_post_types_admin_menu' );