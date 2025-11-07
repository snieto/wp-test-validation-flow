<?php
/**
 * Plugin Name: Bissi taxonomy manager
 * Description: Registers Países and Categorías taxonomies for the Bissi post type.
 * Version: 1.0.0
 */

function register_bissi_taxonomies() {
    // Country tags (paises)
    register_taxonomy('pais', 'bissi', [
        'hierarchical' => false,
        'label' => 'Países',
        'labels' => [
            'name' => 'Países',
            'singular_name' => 'País',
            'search_items' => 'Buscar países',
            'all_items' => 'Todos los países',
            'edit_item' => 'Editar país',
            'update_item' => 'Actualizar país',
            'add_new_item' => 'Añadir nuevo país',
        ],
        'public' => true,
        'show_ui' => true,
        'show_admin_column' => true,
        'show_in_rest' => true,
        'rewrite' => ['slug' => 'pais'],
    ]);

    // Hierarchical categories (concepto)
    register_taxonomy('concepto', 'bissi', [
        'hierarchical' => false,
        'label' => 'Conceptos',
        'labels' => [
            'name' => 'Conceptos',
            'singular_name' => 'Concepto',
            'search_items' => 'Buscar conceptos',
            'all_items' => 'Todos los conceptos',
            'edit_item' => 'Editar concepto',
            'update_item' => 'Actualizar concepto',
            'add_new_item' => 'Añadir nuevo concepto',
        ],
        'public' => true,
        'show_ui' => true,
        'show_admin_column' => true,
        'show_in_rest' => true,
        'rewrite' => ['slug' => 'concepto', 'hierarchical' => true],
    ]);
    // Hierarchical categories (subconcepto)
    register_taxonomy('subconcepto', 'bissi', [
        'hierarchical' => false,
        'label' => 'Subconceptos',
        'labels' => [
            'name' => 'Subconceptos',
            'singular_name' => 'Categoría',
            'search_items' => 'Buscar subconceptos',
            'all_items' => 'Todos los subconceptos',
            'edit_item' => 'Editar subconcepto',
            'update_item' => 'Actualizar subconcepto',
            'add_new_item' => 'Añadir nuevo subconcepto',
        ],
        'public' => true,
        'show_ui' => true,
        'show_admin_column' => true,
        'show_in_rest' => true,
        'rewrite' => ['slug' => 'subconcepto', 'hierarchical' => true],
    ]);
}

add_action('init', 'register_bissi_taxonomies');
