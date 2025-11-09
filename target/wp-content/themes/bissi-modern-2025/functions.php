<?php
/**
 * BISSI Modern 2025 Theme Functions
 *
 * @package BISSI_Modern_2025
 * @since 1.0.0
 */

// Evitar acceso directo
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Define constantes del tema
 */
define( 'BISSI_MODERN_VERSION', '1.0.0' );
define( 'BISSI_MODERN_DIR', get_template_directory() );
define( 'BISSI_MODERN_URI', get_template_directory_uri() );

/**
 * Configuración del tema
 */
function bissi_modern_setup() {
	// Soporte para traducción
	load_theme_textdomain( 'bissi-modern', BISSI_MODERN_DIR . '/languages' );

	// Soporte para título automático
	add_theme_support( 'title-tag' );

	// Soporte para imágenes destacadas
	add_theme_support( 'post-thumbnails' );
	set_post_thumbnail_size( 1200, 630, true );

	// Tamaños de imagen adicionales
	add_image_size( 'bissi-modern-hero', 1920, 800, true );
	add_image_size( 'bissi-modern-card', 600, 400, true );
	add_image_size( 'bissi-modern-thumb', 300, 300, true );

	// Soporte para menús de navegación
	register_nav_menus(
		array(
			'primary' => __( 'Menú Principal', 'bissi-modern' ),
			'footer'  => __( 'Menú Footer', 'bissi-modern' ),
		)
	);

	// Soporte para HTML5
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	// Soporte para logo personalizado
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 80,
			'width'       => 240,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	// Soporte para refresh selectivo en Customizer
	add_theme_support( 'customize-selective-refresh-widgets' );

	// Soporte para estilos de bloques
	add_theme_support( 'wp-block-styles' );

	// Soporte para ancho completo de bloques
	add_theme_support( 'align-wide' );

	// Soporte para colores del editor
	add_theme_support(
		'editor-color-palette',
		array(
			array(
				'name'  => __( 'Primario', 'bissi-modern' ),
				'slug'  => 'primary',
				'color' => '#2563eb',
			),
			array(
				'name'  => __( 'Secundario', 'bissi-modern' ),
				'slug'  => 'secondary',
				'color' => '#64748b',
			),
			array(
				'name'  => __( 'Acento', 'bissi-modern' ),
				'slug'  => 'accent',
				'color' => '#0891b2',
			),
			array(
				'name'  => __( 'Oscuro', 'bissi-modern' ),
				'slug'  => 'dark',
				'color' => '#1e293b',
			),
			array(
				'name'  => __( 'Claro', 'bissi-modern' ),
				'slug'  => 'light',
				'color' => '#f8fafc',
			),
		)
	);
}
add_action( 'after_setup_theme', 'bissi_modern_setup' );

/**
 * Enqueue scripts y styles
 */
function bissi_modern_enqueue_assets() {
	$theme_version = BISSI_MODERN_VERSION;

	// Verificar si estamos en modo desarrollo (Vite)
	$is_dev = defined( 'WP_DEBUG' ) && WP_DEBUG && file_exists( BISSI_MODERN_DIR . '/vite.config.js' );

	if ( $is_dev ) {
		// Modo desarrollo: cargar desde Vite dev server
		wp_enqueue_script(
			'vite-client',
			'http://localhost:3000/@vite/client',
			array(),
			null,
			false
		);

		wp_enqueue_script(
			'bissi-modern-main',
			'http://localhost:3000/src/js/main.js',
			array(),
			null,
			true
		);
	} else {
		// Modo producción: cargar archivos compilados
		if ( file_exists( BISSI_MODERN_DIR . '/dist/css/main.css' ) ) {
			wp_enqueue_style(
				'bissi-modern-style',
				BISSI_MODERN_URI . '/dist/css/main.css',
				array(),
				$theme_version
			);
		}

		if ( file_exists( BISSI_MODERN_DIR . '/dist/js/main.js' ) ) {
			wp_enqueue_script(
				'bissi-modern-scripts',
				BISSI_MODERN_URI . '/dist/js/main.js',
				array(),
				$theme_version,
				true
			);
		}
	}

	// Añadir datos de localización para JavaScript
	wp_localize_script(
		'bissi-modern-scripts',
		'bissiModernData',
		array(
			'ajaxUrl' => admin_url( 'admin-ajax.php' ),
			'nonce'   => wp_create_nonce( 'bissi_modern_nonce' ),
			'isDev'   => $is_dev,
		)
	);

	// Cargar script de comentarios si es necesario
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'bissi_modern_enqueue_assets' );

/**
 * Añadir atributo type="module" a scripts de Vite
 */
function bissi_modern_add_module_type( $tag, $handle ) {
	if ( 'bissi-modern-main' === $handle || 'vite-client' === $handle ) {
		$tag = str_replace( ' src', ' type="module" src', $tag );
	}
	return $tag;
}
add_filter( 'script_loader_tag', 'bissi_modern_add_module_type', 10, 2 );

/**
 * Registrar áreas de widgets
 */
function bissi_modern_widgets_init() {
	register_sidebar(
		array(
			'name'          => __( 'Barra lateral', 'bissi-modern' ),
			'id'            => 'sidebar-1',
			'description'   => __( 'Widgets de la barra lateral principal', 'bissi-modern' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h3 class="widget-title">',
			'after_title'   => '</h3>',
		)
	);

	register_sidebar(
		array(
			'name'          => __( 'Footer 1', 'bissi-modern' ),
			'id'            => 'footer-1',
			'description'   => __( 'Widgets del footer - Columna 1', 'bissi-modern' ),
			'before_widget' => '<div id="%1$s" class="widget %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<h3 class="widget-title">',
			'after_title'   => '</h3>',
		)
	);

	register_sidebar(
		array(
			'name'          => __( 'Footer 2', 'bissi-modern' ),
			'id'            => 'footer-2',
			'description'   => __( 'Widgets del footer - Columna 2', 'bissi-modern' ),
			'before_widget' => '<div id="%1$s" class="widget %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<h3 class="widget-title">',
			'after_title'   => '</h3>',
		)
	);

	register_sidebar(
		array(
			'name'          => __( 'Footer 3', 'bissi-modern' ),
			'id'            => 'footer-3',
			'description'   => __( 'Widgets del footer - Columna 3', 'bissi-modern' ),
			'before_widget' => '<div id="%1$s" class="widget %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<h3 class="widget-title">',
			'after_title'   => '</h3>',
		)
	);
}
add_action( 'widgets_init', 'bissi_modern_widgets_init' );

/**
 * Añadir clase al body para posts de tipo BISSI
 */
function bissi_modern_body_classes( $classes ) {
	if ( is_singular( 'bissi' ) ) {
		$classes[] = 'single-bissi';
	}

	if ( is_post_type_archive( 'bissi' ) ) {
		$classes[] = 'archive-bissi';
	}

	return $classes;
}
add_filter( 'body_class', 'bissi_modern_body_classes' );

/**
 * Limitar longitud del excerpt
 */
function bissi_modern_excerpt_length( $length ) {
	return 30;
}
add_filter( 'excerpt_length', 'bissi_modern_excerpt_length' );

/**
 * Cambiar "Leer más" del excerpt
 */
function bissi_modern_excerpt_more( $more ) {
	return '... <a class="read-more" href="' . get_permalink() . '">' . __( 'Leer más', 'bissi-modern' ) . '</a>';
}
add_filter( 'excerpt_more', 'bissi_modern_excerpt_more' );

/**
 * Personalización para posts de tipo BISSI
 */
function bissi_modern_get_bissi_fields( $post_id ) {
	if ( ! function_exists( 'get_field' ) ) {
		return array();
	}

	return array(
		'pais'        => get_field( 'pais', $post_id ),
		'categoria'   => get_field( 'categoria', $post_id ),
		'concepto'    => get_field( 'concepto', $post_id ),
		'subconcepto' => get_field( 'subconcepto', $post_id ),
		'contenido'   => get_field( 'contenido', $post_id ),
		'notas'       => get_field( 'notas', $post_id ),
	);
}

/**
 * Template tag para mostrar metadata de BISSI
 */
function bissi_modern_the_bissi_meta( $post_id = null ) {
	if ( ! $post_id ) {
		$post_id = get_the_ID();
	}

	$fields = bissi_modern_get_bissi_fields( $post_id );

	if ( empty( $fields ) ) {
		return;
	}

	echo '<div class="bissi-meta grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">';

	if ( ! empty( $fields['pais'] ) ) {
		echo '<div class="meta-item">';
		echo '<span class="meta-label font-semibold text-bissi-secondary">' . esc_html__( 'País:', 'bissi-modern' ) . '</span> ';
		echo '<span class="meta-value text-bissi-primary">' . esc_html( $fields['pais'] ) . '</span>';
		echo '</div>';
	}

	if ( ! empty( $fields['categoria'] ) ) {
		echo '<div class="meta-item">';
		echo '<span class="meta-label font-semibold text-bissi-secondary">' . esc_html__( 'Categoría:', 'bissi-modern' ) . '</span> ';
		echo '<span class="meta-value text-bissi-primary">' . esc_html( $fields['categoria'] ) . '</span>';
		echo '</div>';
	}

	if ( ! empty( $fields['concepto'] ) ) {
		echo '<div class="meta-item">';
		echo '<span class="meta-label font-semibold text-bissi-secondary">' . esc_html__( 'Concepto:', 'bissi-modern' ) . '</span> ';
		echo '<span class="meta-value text-bissi-primary">' . esc_html( $fields['concepto'] ) . '</span>';
		echo '</div>';
	}

	if ( ! empty( $fields['subconcepto'] ) ) {
		echo '<div class="meta-item">';
		echo '<span class="meta-label font-semibold text-bissi-secondary">' . esc_html__( 'Subconcepto:', 'bissi-modern' ) . '</span> ';
		echo '<span class="meta-value text-bissi-primary">' . esc_html( $fields['subconcepto'] ) . '</span>';
		echo '</div>';
	}

	echo '</div>';
}
