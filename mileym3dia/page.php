<?php
/**
 * Default Universal Page Template
 * Any new WordPress page automatically renders the M3 Dynamic Banner Engine
 * matched to its chosen --page-accent color!
 *
 * @package mileym3dia
 */

get_header();
get_template_part( 'template-parts/m3-banner' );
get_template_part( 'template-parts/sprocket-divider' );
?>

<main id="primary" class="m3-section" style="border-bottom: none;">
	<div class="m3-container">
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
				<div class="entry-content">
					<?php the_content(); ?>
				</div>
			</article>
		<?php endwhile; ?>
	</div>
</main>

<?php
get_footer();
