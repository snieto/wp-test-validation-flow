<?php
/**
 * The template for displaying pages
 *
 * @package BISSI_Modern_2025
 */

get_header();
?>

<div class="container-custom py-12">
	<div class="max-w-4xl mx-auto">
		<?php
		while ( have_posts() ) :
			the_post();
			?>

			<article id="post-<?php the_ID(); ?>" <?php post_class( 'page-content' ); ?>>
				<header class="entry-header mb-8">
					<h1 class="entry-title text-4xl md:text-5xl font-heading font-bold">
						<?php the_title(); ?>
					</h1>
				</header>

				<?php if ( has_post_thumbnail() ) : ?>
					<div class="page-thumbnail mb-8 rounded-xl overflow-hidden shadow-lg">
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

				<?php if ( get_edit_post_link() ) : ?>
					<footer class="entry-footer mt-8 pt-8 border-t border-gray-200">
						<?php
						edit_post_link(
							sprintf(
								wp_kses(
									/* translators: %s: Título de la página */
									__( 'Editar <span class="screen-reader-text">%s</span>', 'bissi-modern' ),
									array(
										'span' => array(
											'class' => array(),
										),
									)
								),
								wp_kses_post( get_the_title() )
							),
							'<span class="edit-link btn btn-outline">',
							'</span>'
						);
						?>
					</footer>
				<?php endif; ?>
			</article>

			<?php
			// Comentarios si están habilitados
			if ( comments_open() || get_comments_number() ) :
				?>
				<div class="comments-area mt-12">
					<?php comments_template(); ?>
				</div>
			<?php endif; ?>

		<?php endwhile; ?>
	</div>
</div>

<?php
get_footer();
