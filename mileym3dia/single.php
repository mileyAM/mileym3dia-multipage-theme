<?php
/**
 * Single Post / Project / Resource Template
 *
 * @package mileym3dia
 */

get_header();
?>

<main id="primary" class="m3-section" style="border-bottom: none;">
	<div class="m3-container">
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
				<header style="margin-bottom: 2.5rem; padding-bottom: 1.5rem; border-bottom: 1px solid var(--border-dark);">
					<span class="eyebrow"><?php echo esc_html( get_the_date( 'M j, Y' ) ); ?></span>
					<h1 class="type-h1" style="max-width: 22ch;"><?php the_title(); ?></h1>
				</header>

				<?php if ( has_post_thumbnail() ) : ?>
					<div style="margin-bottom: 2.5rem; border-radius: var(--radius-md); overflow: hidden; border: 1px solid var(--border-dark);">
						<?php the_post_thumbnail( 'large' ); ?>
					</div>
				<?php endif; ?>

				<div class="entry-content">
					<?php the_content(); ?>
				</div>
			</article>
		<?php endwhile; ?>
	</div>
</main>

<?php
get_footer();
