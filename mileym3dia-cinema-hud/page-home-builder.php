<?php
/**
 * Template Name: M3 Canvas — Gutenberg Section Builder
 *
 * Full-bleed section builder page template. Insert, reorder, or remove any of the
 * "MILEYM3DIA Section Templates" or "MILEYM3DIA Full Page Templates" inside the
 * WordPress Block Editor (Gutenberg) and they render full-width with zero bloat.
 *
 * @package mileym3dia-hud
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="primary" class="m3-builder-canvas">
	<?php
	while ( have_posts() ) :
		the_post();
		the_content();
	endwhile;
	?>
</main>

<?php
get_footer();
