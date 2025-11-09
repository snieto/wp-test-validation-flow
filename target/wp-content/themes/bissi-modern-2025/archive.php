<?php
/**
 * The template for displaying archive pages
 *
 * @package BISSI_Modern_2025
 */

get_header();
?>

<div class="container-custom py-12">
	<!-- Archive Header -->
	<header class="archive-header mb-12 text-center">
		<?php
		the_archive_title( '<h1 class="archive-title text-4xl md:text-5xl font-heading font-bold mb-4">', '</h1>' );
		the_archive_description( '<div class="archive-description text-lg text-bissi-secondary max-w-3xl mx-auto">', '</div>' );
		?>
	</header>

	<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
		<!-- Main Content -->
		<div class="lg:col-span-2">
			<?php if ( have_posts() ) : ?>

				<div class="posts-grid grid grid-cols-1 md:grid-cols-2 gap-6">
					<?php
					while ( have_posts() ) :
						the_post();
						?>
						<article id="post-<?php the_ID(); ?>" <?php post_class( 'card animate-on-scroll' ); ?>>
							<?php if ( has_post_thumbnail() ) : ?>
								<div class="post-thumbnail">
									<a href="<?php the_permalink(); ?>">
										<?php the_post_thumbnail( 'bissi-modern-card', array( 'class' => 'w-full h-48 object-cover hover:scale-105 transition-transform duration-300' ) ); ?>
									</a>
								</div>
							<?php endif; ?>

							<div class="p-6">
								<div class="post-meta text-sm text-bissi-secondary mb-2">
									<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
										<?php echo esc_html( get_the_date() ); ?>
									</time>
								</div>

								<h2 class="text-xl font-bold mb-3">
									<a href="<?php the_permalink(); ?>" class="no-underline hover:text-bissi-accent transition-colors">
										<?php the_title(); ?>
									</a>
								</h2>

								<?php if ( 'bissi' === get_post_type() ) : ?>
									<?php
									$bissi_fields = function_exists( 'bissi_modern_get_bissi_fields' ) ? bissi_modern_get_bissi_fields( get_the_ID() ) : array();
									if ( ! empty( $bissi_fields['pais'] ) ) :
										?>
										<div class="text-sm text-bissi-primary font-semibold mb-2">
											<?php echo esc_html( $bissi_fields['pais'] ); ?>
										</div>
									<?php endif; ?>
								<?php endif; ?>

								<div class="post-excerpt text-sm text-bissi-secondary mb-4">
									<?php echo wp_trim_words( get_the_excerpt(), 15 ); ?>
								</div>

								<a href="<?php the_permalink(); ?>" class="inline-block text-bissi-primary font-semibold hover:text-bissi-accent transition-colors">
									<?php esc_html_e( 'Leer más', 'bissi-modern' ); ?>
									<span aria-hidden="true"> →</span>
								</a>
							</div>
						</article>
					<?php endwhile; ?>
				</div>

				<?php
				// Paginación
				the_posts_pagination(
					array(
						'mid_size'  => 2,
						'prev_text' => '<span aria-label="' . esc_attr__( 'Anterior', 'bissi-modern' ) . '">←</span>',
						'next_text' => '<span aria-label="' . esc_attr__( 'Siguiente', 'bissi-modern' ) . '">→</span>',
						'class'     => 'mt-12',
					)
				);
				?>

			<?php else : ?>

				<div class="no-results card p-8 text-center">
					<h2 class="text-2xl mb-4"><?php esc_html_e( 'No se encontraron publicaciones', 'bissi-modern' ); ?></h2>
					<p class="text-bissi-secondary"><?php esc_html_e( 'No hay contenido disponible en esta categoría.', 'bissi-modern' ); ?></p>
				</div>

			<?php endif; ?>
		</div>

		<!-- Sidebar -->
		<aside class="lg:col-span-1 sidebar">
			<?php get_sidebar(); ?>
		</aside>
	</div>
</div>

<?php
get_footer();
