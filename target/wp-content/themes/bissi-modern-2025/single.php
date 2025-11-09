<?php
/**
 * The template for displaying single posts
 *
 * @package BISSI_Modern_2025
 */

get_header();
?>

<div class="container-custom py-12">
	<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
		<!-- Main Content -->
		<div class="lg:col-span-2">
			<?php
			while ( have_posts() ) :
				the_post();
				?>

				<article id="post-<?php the_ID(); ?>" <?php post_class( 'single-post' ); ?>>
					<header class="entry-header mb-8">
						<div class="post-meta text-sm text-bissi-secondary mb-4">
							<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>" class="mr-4">
								<?php echo esc_html( get_the_date() ); ?>
							</time>
							<?php if ( 'post' === get_post_type() ) : ?>
								<span class="categories">
									<?php the_category( ', ' ); ?>
								</span>
							<?php endif; ?>
						</div>

						<h1 class="entry-title text-4xl md:text-5xl font-heading font-bold mb-6">
							<?php the_title(); ?>
						</h1>

						<?php if ( 'bissi' === get_post_type() && function_exists( 'bissi_modern_the_bissi_meta' ) ) : ?>
							<?php bissi_modern_the_bissi_meta(); ?>
						<?php endif; ?>
					</header>

					<?php if ( has_post_thumbnail() ) : ?>
						<div class="post-thumbnail mb-8 rounded-xl overflow-hidden shadow-lg">
							<?php the_post_thumbnail( 'bissi-modern-hero', array( 'class' => 'w-full h-auto' ) ); ?>
						</div>
					<?php endif; ?>

					<div class="entry-content prose prose-lg max-w-none">
						<?php
						the_content();

						wp_link_pages(
							array(
								'before' => '<div class="page-links mt-8 flex gap-2 items-center"><span class="font-semibold">' . esc_html__( 'Páginas:', 'bissi-modern' ) . '</span>',
								'after'  => '</div>',
							)
						);
						?>
					</div>

					<?php if ( 'bissi' === get_post_type() ) : ?>
						<?php
						$bissi_fields = function_exists( 'bissi_modern_get_bissi_fields' ) ? bissi_modern_get_bissi_fields( get_the_ID() ) : array();

						if ( ! empty( $bissi_fields['notas'] ) ) :
							?>
							<div class="bissi-notas mt-8 p-6 bg-blue-50 border-l-4 border-bissi-primary rounded-lg">
								<h3 class="text-xl font-semibold mb-4 text-bissi-primary">
									<?php esc_html_e( 'Notas adicionales', 'bissi-modern' ); ?>
								</h3>
								<div class="prose max-w-none">
									<?php echo wp_kses_post( $bissi_fields['notas'] ); ?>
								</div>
							</div>
						<?php endif; ?>
					<?php endif; ?>

					<footer class="entry-footer mt-8 pt-8 border-t border-gray-200">
						<?php if ( 'post' === get_post_type() ) : ?>
							<div class="post-tags mb-4">
								<?php the_tags( '<div class="flex flex-wrap gap-2"><span class="font-semibold mr-2">' . esc_html__( 'Etiquetas:', 'bissi-modern' ) . '</span>', '', '</div>' ); ?>
							</div>
						<?php endif; ?>

						<div class="post-navigation flex justify-between gap-4 mt-6">
							<?php
							$prev_post = get_previous_post();
							$next_post = get_next_post();
							?>

							<?php if ( $prev_post ) : ?>
								<a href="<?php echo esc_url( get_permalink( $prev_post ) ); ?>" class="btn btn-outline flex-1">
									<span aria-hidden="true">←</span>
									<?php esc_html_e( 'Anterior', 'bissi-modern' ); ?>
								</a>
							<?php endif; ?>

							<?php if ( $next_post ) : ?>
								<a href="<?php echo esc_url( get_permalink( $next_post ) ); ?>" class="btn btn-outline flex-1 text-right">
									<?php esc_html_e( 'Siguiente', 'bissi-modern' ); ?>
									<span aria-hidden="true"> →</span>
								</a>
							<?php endif; ?>
						</div>
					</footer>
				</article>

				<?php
				// Comentarios
				if ( comments_open() || get_comments_number() ) :
					?>
					<div class="comments-area mt-12">
						<?php comments_template(); ?>
					</div>
				<?php endif; ?>

			<?php endwhile; ?>
		</div>

		<!-- Sidebar -->
		<aside class="lg:col-span-1 sidebar">
			<?php get_sidebar(); ?>
		</aside>
	</div>
</div>

<?php
get_footer();
