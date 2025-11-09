<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @package BISSI_Modern_2025
 */

get_header();
?>

<div class="container-custom py-20">
	<div class="max-w-3xl mx-auto text-center">
		<div class="error-404 not-found">
			<!-- Ilustración de error 404 -->
			<div class="error-illustration mb-8">
				<svg class="w-64 h-64 mx-auto text-bissi-primary opacity-20" fill="currentColor" viewBox="0 0 24 24">
					<path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/>
				</svg>
			</div>

			<header class="page-header mb-8">
				<h1 class="page-title text-6xl md:text-8xl font-heading font-bold text-bissi-primary mb-4">
					404
				</h1>
				<p class="text-2xl md:text-3xl font-semibold text-bissi-dark mb-4">
					<?php esc_html_e( 'Página no encontrada', 'bissi-modern' ); ?>
				</p>
				<p class="text-lg text-bissi-secondary">
					<?php esc_html_e( 'Lo sentimos, la página que buscas no existe o ha sido movida.', 'bissi-modern' ); ?>
				</p>
			</header>

			<div class="page-content">
				<!-- Búsqueda -->
				<div class="search-form-container max-w-xl mx-auto mb-8">
					<?php get_search_form(); ?>
				</div>

				<!-- Enlaces útiles -->
				<div class="helpful-links grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="card p-6 text-center hover:shadow-xl transition-shadow">
						<svg class="w-12 h-12 mx-auto mb-4 text-bissi-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
							<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
						</svg>
						<h3 class="font-semibold mb-2"><?php esc_html_e( 'Inicio', 'bissi-modern' ); ?></h3>
						<p class="text-sm text-bissi-secondary"><?php esc_html_e( 'Volver a la página principal', 'bissi-modern' ); ?></p>
					</a>

					<?php if ( is_post_type_archive( 'bissi' ) || post_type_exists( 'bissi' ) ) : ?>
						<a href="<?php echo esc_url( get_post_type_archive_link( 'bissi' ) ); ?>" class="card p-6 text-center hover:shadow-xl transition-shadow">
							<svg class="w-12 h-12 mx-auto mb-4 text-bissi-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
								<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
							</svg>
							<h3 class="font-semibold mb-2"><?php esc_html_e( 'Archivo BISSI', 'bissi-modern' ); ?></h3>
							<p class="text-sm text-bissi-secondary"><?php esc_html_e( 'Ver todas las publicaciones', 'bissi-modern' ); ?></p>
						</a>
					<?php endif; ?>

					<a href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ); ?>" class="card p-6 text-center hover:shadow-xl transition-shadow">
						<svg class="w-12 h-12 mx-auto mb-4 text-bissi-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
							<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
						</svg>
						<h3 class="font-semibold mb-2"><?php esc_html_e( 'Blog', 'bissi-modern' ); ?></h3>
						<p class="text-sm text-bissi-secondary"><?php esc_html_e( 'Ver artículos del blog', 'bissi-modern' ); ?></p>
					</a>
				</div>

				<!-- Botón CTA -->
				<div class="mt-8">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn-primary btn-lg">
						<span aria-hidden="true">←</span>
						<?php esc_html_e( 'Volver al inicio', 'bissi-modern' ); ?>
					</a>
				</div>
			</div>
		</div>
	</div>
</div>

<?php
get_footer();
