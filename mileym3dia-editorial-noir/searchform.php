<?php
/**
 * MILEYM3DIA Editorial Noir — Accessible Search Form
 *
 * @package mileym3dia-editorial-noir
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$m3_sid = wp_unique_id( 'en-search-' );
?>
<form class="en-search-strip" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $m3_sid ); ?>">
		<?php esc_html_e( 'Search for:', 'mileym3dia-editorial-noir' ); ?>
	</label>
	<input
		type="search"
		id="<?php echo esc_attr( $m3_sid ); ?>"
		name="s"
		value="<?php echo esc_attr( get_search_query() ); ?>"
		placeholder="<?php esc_attr_e( 'Search tools, case studies, or essays...', 'mileym3dia-editorial-noir' ); ?>"
	/>
	<button type="submit" class="btn btn-primary btn-sm">
		<?php esc_html_e( 'Search →', 'mileym3dia-editorial-noir' ); ?>
	</button>
</form>
