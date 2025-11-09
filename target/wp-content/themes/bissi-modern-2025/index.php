<?php
/**
 * The main template file
 *
 * @package BISSI_Modern_2025
 */

get_header();
?>

<div class="container-custom py-12">
	<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
		<!-- Main Content -->
		<div class="lg:col-span-2">
			<?php if ( have_posts() ) : ?>

				<header class="page-header mb-8">
					<?php if ( is_home() && ! is_front_page() ) : ?>
						<h1 class="section-title"><?php single_post_title(); ?></h1>
					<?php else : ?>
						<h1 class="section-title"><?php esc_html_e( 'Últimas publicaciones', 'bissi-modern' ); ?></h1>
					<?php endif; ?>
				</header>

				<div class="posts-grid space-y-8">
					<?php
					while ( have_posts() ) :
						the_post();
						?>
						<article id="post-<?php the_ID(); ?>" <?php post_class( 'content-card animate-on-scroll' ); ?>>
							<?php if ( has_post_thumbnail() ) : ?>
								<div class="post-thumbnail mb-4 rounded-lg overflow-hidden">
									<a href="<?php the_permalink(); ?>">
										<?php the_post_thumbnail( 'bissi-modern-card', array( 'class' => 'w-full h-auto hover:scale-105 transition-transform duration-300' ) ); ?>
									</a>
								</div>
							<?php endif; ?>

							<div class="post-content">
								<div class="card-meta text-sm text-bissi-secondary mb-2">
									<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
										<?php echo esc_html( get_the_date() ); ?>
									</time>
									<?php if ( 'post' === get_post_type() ) : ?>
										<span class="mx-2">•</span>
										<span><?php the_category( ', ' ); ?></span>
									<?php endif; ?>
								</div>

								<h2 class="card-title text-2xl mb-3">
									<a href="<?php the_permalink(); ?>" class="no-underline hover:text-bissi-accent transition-colors">
										<?php the_title(); ?>
									</a>
								</h2>

								<?php if ( 'bissi' === get_post_type() && function_exists( 'bissi_modern_the_bissi_meta' ) ) : ?>
									<?php bissi_modern_the_bissi_meta(); ?>
								<?php endif; ?>

								<div class="post-excerpt text-bissi-secondary mb-4">
									<?php the_excerpt(); ?>
								</div>

								<a href="<?php the_permalink(); ?>" class="btn btn-primary">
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
						'class'     => 'mt-12 flex justify-center gap-2',
					)
				);
				?>

			<?php else : ?>

				<div class="no-results card p-8 text-center">
					<h1 class="text-2xl mb-4"><?php esc_html_e( 'No se encontraron publicaciones', 'bissi-modern' ); ?></h1>
					<p class="text-bissi-secondary"><?php esc_html_e( 'Lo sentimos, no hay contenido disponible en este momento.', 'bissi-modern' ); ?></p>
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
