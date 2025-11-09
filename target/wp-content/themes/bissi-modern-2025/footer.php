	</main><!-- #primary -->

	<footer id="colophon" class="site-footer">
		<?php if ( is_active_sidebar( 'footer-1' ) || is_active_sidebar( 'footer-2' ) || is_active_sidebar( 'footer-3' ) ) : ?>
			<div class="footer-widgets container-custom">
				<div class="grid grid-cols-1 md:grid-cols-3 gap-8">
					<?php if ( is_active_sidebar( 'footer-1' ) ) : ?>
						<div class="footer-widget-area">
							<?php dynamic_sidebar( 'footer-1' ); ?>
						</div>
					<?php endif; ?>

					<?php if ( is_active_sidebar( 'footer-2' ) ) : ?>
						<div class="footer-widget-area">
							<?php dynamic_sidebar( 'footer-2' ); ?>
						</div>
					<?php endif; ?>

					<?php if ( is_active_sidebar( 'footer-3' ) ) : ?>
						<div class="footer-widget-area">
							<?php dynamic_sidebar( 'footer-3' ); ?>
						</div>
					<?php endif; ?>
				</div>
			</div>
		<?php endif; ?>

		<div class="copyright container-custom">
			<p class="m-0">
				<?php
				printf(
					/* translators: 1: Año actual, 2: Nombre del sitio */
					esc_html__( '&copy; %1$s %2$s. Todos los derechos reservados.', 'bissi-modern' ),
					date_i18n( 'Y' ),
					'<strong>' . esc_html( get_bloginfo( 'name' ) ) . '</strong>'
				);
				?>
			</p>
			<p class="text-sm opacity-75 mt-2">
				<?php
				printf(
					/* translators: %s: Nombre del tema */
					esc_html__( 'Tema: %s', 'bissi-modern' ),
					'<a href="https://github.com/snieto/wp-test-validation-flow" class="hover:text-bissi-accent">BISSI Modern 2025</a>'
				);
				?>
			</p>
		</div>
	</footer><!-- #colophon -->

</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
