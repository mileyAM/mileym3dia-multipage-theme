<?php
/**
 * MILEYM3DIA Royal Studio — Accessible Search Form
 *
 * @package mileym3dia-royal-restrained
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sid = wp_unique_id( 'rs-search-' );
?>
<form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" style="display: flex; gap: 0.55rem;">
	<label class="screen-reader-text" for="<?php echo esc_attr( $sid ); ?>"><?php esc_html_e( 'Search for:', 'mileym3dia-royal-restrained' ); ?></label>
	<input type="search" id="<?php echo esc_attr( $sid ); ?>" class="studio-input" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search articles, projects, or tools...', 'mileym3dia-royal-restrained' ); ?>" />
	<button type="submit" class="btn btn-primary btn-sm"><?php esc_html_e( 'Search', 'mileym3dia-royal-restrained' ); ?></button>
</form>
