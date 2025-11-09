<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div id="page" class="site min-h-screen flex flex-col">
	<a class="skip-link screen-reader-text sr-only" href="#primary">
		<?php esc_html_e( 'Saltar al contenido', 'bissi-modern' ); ?>
	</a>

	<header id="masthead" class="site-header sticky top-0 z-50 transition-all duration-300">
		<div class="container-custom">
			<div class="flex items-center justify-between py-4">
				<!-- Logo -->
				<div class="site-branding">
					<?php if ( has_custom_logo() ) : ?>
						<div class="site-logo">
							<?php the_custom_logo(); ?>
						</div>
					<?php else : ?>
						<h1 class="site-title text-2xl font-heading font-bold text-white m-0">
							<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="no-underline text-white hover:text-white">
								<?php bloginfo( 'name' ); ?>
							</a>
						</h1>
						<?php
						$description = get_bloginfo( 'description', 'display' );
						if ( $description || is_customize_preview() ) :
							?>
							<p class="site-description text-sm text-white/80 m-0"><?php echo $description; ?></p>
						<?php endif; ?>
					<?php endif; ?>
				</div>

				<!-- Navigation Desktop -->
				<nav id="site-navigation" class="main-navigation hidden lg:block" aria-label="<?php esc_attr_e( 'Menú principal', 'bissi-modern' ); ?>">
					<?php
					wp_nav_menu(
						array(
							'theme_location' => 'primary',
							'menu_id'        => 'primary-menu',
							'container'      => false,
							'menu_class'     => 'flex space-x-6 list-none m-0 p-0',
							'fallback_cb'    => false,
						)
					);
					?>
				</nav>

				<!-- Mobile Menu Button -->
				<button class="mobile-menu-toggle lg:hidden text-white p-2" aria-controls="mobile-menu" aria-expanded="false">
					<span class="sr-only"><?php esc_html_e( 'Menú', 'bissi-modern' ); ?></span>
					<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
						<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
					</svg>
				</button>
			</div>

			<!-- Mobile Menu -->
			<nav id="mobile-menu" class="mobile-menu hidden lg:hidden pb-4">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'menu_id'        => 'mobile-menu',
						'container'      => false,
						'menu_class'     => 'flex flex-col space-y-2 list-none m-0 p-0',
						'fallback_cb'    => false,
					)
				);
				?>
			</nav>
		</div>
	</header>

	<main id="primary" class="site-main flex-grow">
