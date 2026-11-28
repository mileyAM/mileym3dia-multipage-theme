<?php
/**
 * Default Universal Page Template (Clean Cinema HUD Subpage Header)
 *
 * @package mileym3dia-hud
 */

get_header();
get_template_part( 'template-parts/subpage-hud-header' );
?>

<main id="primary" class="m3-zone-section">
	<div class="m3-wrap">
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'm3-prose' ); ?>>
				<?php the_content(); ?>
			</article>
		<?php endwhile; ?>
	</div>
</main>

<?php
get_footer();
