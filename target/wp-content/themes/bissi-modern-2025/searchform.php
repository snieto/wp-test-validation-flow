<?php
/**
 * Template for displaying search forms
 *
 * @package BISSI_Modern_2025
 */
?>

<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label for="search-field" class="sr-only">
		<?php esc_html_e( 'Buscar', 'bissi-modern' ); ?>
	</label>
	<div class="flex gap-2">
		<input
			type="search"
			id="search-field"
			class="search-field flex-1 px-4 py-3 border-2 border-bissi-secondary/30 rounded-lg focus:border-bissi-primary focus:outline-none focus:ring-2 focus:ring-bissi-primary/20 transition"
			placeholder="<?php echo esc_attr_x( 'Buscar...', 'placeholder', 'bissi-modern' ); ?>"
			value="<?php echo get_search_query(); ?>"
			name="s"
		/>
		<button type="submit" class="search-submit btn btn-primary">
			<span class="sr-only"><?php esc_html_e( 'Buscar', 'bissi-modern' ); ?></span>
			<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
				<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
			</svg>
		</button>
	</div>
</form>
