<?php
/**
 * Accessible Search Form for Blog & Sidebar
 *
 * @package mileym3dia-hud
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$m3_search_id = wp_unique_id( 'm3-hud-search-' );
?>
<form role="search" method="get" class="m3-search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>" style="display: flex; gap: 0.5rem;">
	<label class="screen-reader-text" for="<?php echo esc_attr( $m3_search_id ); ?>">
		<?php esc_html_e( 'Search for:', 'mileym3dia-hud' ); ?>
	</label>
	<input
		type="search"
		id="<?php echo esc_attr( $m3_search_id ); ?>"
		class="m3-input"
		placeholder="<?php esc_attr_e( 'Search articles...', 'mileym3dia-hud' ); ?>"
		value="<?php echo esc_attr( get_search_query() ); ?>"
		name="s"
	/>
	<button type="submit" class="m3-btn m3-btn-primary">
		<?php esc_html_e( 'Search', 'mileym3dia-hud' ); ?>
	</button>
</form>
