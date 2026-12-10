<?php
/**
 * MILEYM3DIA Royal Studio — Single Post, Project & Resource Template
 *
 * @package mileym3dia-royal-restrained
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
		$pid   = get_the_ID();
		$ptype = get_post_type( $pid );

		if ( 'm3_portfolio' === $ptype ) {
			$back_url = m3_royal_page_url( 'portfolio' );
			$back_lbl = __( '← Back to Portfolio', 'mileym3dia-royal-restrained' );
			$terms    = get_the_terms( $pid, 'project_category' );
			$eyebrow  = ( is_array( $terms ) && ! empty( $terms ) ) ? $terms[0]->name : __( 'Project', 'mileym3dia-royal-restrained' );
		} elseif ( 'm3_resource' === $ptype ) {
			$back_url = m3_royal_page_url( 'resources' );
			$back_lbl = __( '← Back to Resources', 'mileym3dia-royal-restrained' );
			$terms    = get_the_terms( $pid, 'resource_category' );
			$eyebrow  = ( is_array( $terms ) && ! empty( $terms ) ) ? $terms[0]->name : __( 'Resource', 'mileym3dia-royal-restrained' );
		} else {
			$back_url = m3_royal_page_url( 'blog' );
			$back_lbl = __( '← Back to Blog', 'mileym3dia-royal-restrained' );
			$cats     = get_the_category( $pid );
			$eyebrow  = ! empty( $cats ) ? $cats[0]->name : __( 'Blog', 'mileym3dia-royal-restrained' );
		}
		?>
		<section class="rs-subpage-hero">
			<div class="rs-container">
				<div style="margin-bottom: 1rem;">
					<a class="meta-mono" href="<?php echo esc_url( $back_url ); ?>"><?php echo esc_html( $back_lbl ); ?></a>
				</div>
				<span class="eyebrow"><?php echo esc_html( $eyebrow ); ?></span>
				<h1 class="type-h1" style="max-width: 24ch;"><?php the_title(); ?></h1>
				<div class="meta-mono" style="margin-top: 0.9rem;">
					<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'F j, Y' ) ); ?></time>
				</div>
			</div>
		</section>

		<article <?php post_class( 'rs-dark-band' ); ?>>
			<div class="rs-container">
				<div class="rs-media-frame" style="max-width: 880px; margin-bottom: 2.25rem;">
					<img src="<?php echo esc_url( m3_royal_card_image_url( $pid, 0 ) ); ?>" alt="<?php the_title_attribute(); ?>" />
				</div>

				<div class="rs-prose">
					<?php the_content(); ?>
					<?php wp_link_pages(); ?>
				</div>

				<div style="margin-top: 2.75rem; padding-top: 1.5rem; border-top: 1px solid var(--border-subtle); display: flex; flex-wrap: wrap; justify-content: space-between; gap: 1rem;">
					<a class="btn btn-secondary" href="<?php echo esc_url( $back_url ); ?>"><?php echo esc_html( $back_lbl ); ?></a>
					<a class="btn btn-primary" href="<?php echo esc_url( m3_royal_page_url( 'contact' ) ); ?>"><?php echo esc_html( get_theme_mod( 'm3_royal_header_cta', 'Get a Quote ›' ) ); ?></a>
				</div>
			</div>
		</article>
	<?php endwhile; ?>
</main>

<?php
get_footer();
