<?php
/**
 * MILEYM3DIA Editorial Noir — Single Post, Tool Resource & Case Study Template
 *
 * @package mileym3dia-editorial-noir
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="primary">
	<?php
	while ( have_posts() ) :
		the_post();
		$m3_pid   = get_the_ID();
		$m3_ptype = get_post_type( $m3_pid );

		if ( 'm3_tool' === $m3_ptype ) {
			$m3_back_url = m3_noir_page_url( 'directory' );
			$m3_back_lbl = __( '← Back to Tool Index', 'mileym3dia-editorial-noir' );
			$m3_terms    = get_the_terms( $m3_pid, 'tool_category' );
			$m3_eyebrow  = ( is_array( $m3_terms ) && ! empty( $m3_terms ) ) ? $m3_terms[0]->name : __( 'Curated Utility', 'mileym3dia-editorial-noir' );
		} elseif ( 'm3_work' === $m3_ptype ) {
			$m3_back_url = m3_noir_page_url( 'portfolio' );
			$m3_back_lbl = __( '← Back to Portfolio', 'mileym3dia-editorial-noir' );
			$m3_terms    = get_the_terms( $m3_pid, 'work_discipline' );
			$m3_eyebrow  = ( is_array( $m3_terms ) && ! empty( $m3_terms ) ) ? $m3_terms[0]->name : __( 'Case Study', 'mileym3dia-editorial-noir' );
		} else {
			$m3_back_url = m3_noir_page_url( 'blog' );
			$m3_back_lbl = __( '← Back to Journal', 'mileym3dia-editorial-noir' );
			$m3_cats     = get_the_category( $m3_pid );
			$m3_eyebrow  = ! empty( $m3_cats ) ? $m3_cats[0]->name : __( 'Editorial Dispatch', 'mileym3dia-editorial-noir' );
		}
		?>
		<section class="en-subpage-hero">
			<div class="en-container">
				<div style="margin-bottom: 1.15rem;">
					<a class="meta-label" href="<?php echo esc_url( $m3_back_url ); ?>">
						<?php echo esc_html( $m3_back_lbl ); ?>
					</a>
				</div>
				<span class="sg-index"><?php echo esc_html( $m3_eyebrow ); ?></span>
				<h1 class="type-h1" style="max-width: 24ch;"><?php the_title(); ?></h1>
				<div class="meta-label" style="margin-top: 0.9rem;">
					<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
						<?php echo esc_html( get_the_date( 'F j, Y' ) ); ?>
					</time>
				</div>
			</div>
		</section>

		<article <?php post_class( 'en-section' ); ?>>
			<div class="en-container">
				<?php if ( 'm3_tool' !== $m3_ptype || has_post_thumbnail( $m3_pid ) ) : ?>
					<div class="en-spotlight-frame" style="max-width: 880px; aspect-ratio: 16 / 10; margin-bottom: 2.5rem;">
						<img
							src="<?php echo esc_url( m3_noir_card_image_url( $m3_pid, 0 ) ); ?>"
							alt="<?php the_title_attribute(); ?>"
						/>
					</div>
				<?php endif; ?>

				<div class="en-prose">
					<?php
					the_content();

					wp_link_pages(
						array(
							'before' => '<div class="meta-label" style="margin-top: 1.5rem;">' . esc_html__( 'Pages:', 'mileym3dia-editorial-noir' ),
							'after'  => '</div>',
						)
					);
					?>
				</div>

				<div style="margin-top: 3rem; padding-top: 1.75rem; border-top: 1px solid var(--border-subtle); display: flex; flex-wrap: wrap; justify-content: space-between; gap: 1rem;">
					<a class="btn btn-secondary" href="<?php echo esc_url( $m3_back_url ); ?>">
						<?php echo esc_html( $m3_back_lbl ); ?>
					</a>
					<a class="btn btn-primary" href="<?php echo esc_url( m3_noir_page_url( 'contact' ) ); ?>">
						<?php esc_html_e( 'Commission the Studio →', 'mileym3dia-editorial-noir' ); ?>
					</a>
				</div>
			</div>
		</article>
	<?php endwhile; ?>
</main>

<?php
get_footer();
