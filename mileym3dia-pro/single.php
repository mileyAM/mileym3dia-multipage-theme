<?php
/**
 * MILEYM3DIA Pro — Single Post, Project & Resource Template
 *
 * @package mileym3dia-pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$m3_zone = m3_pro_active_zone();
?>

<main id="primary" class="<?php echo esc_attr( $m3_zone ); ?>">
	<?php
	while ( have_posts() ) :
		the_post();
		$m3_post_id   = get_the_ID();
		$m3_post_type = get_post_type( $m3_post_id );

		if ( 'm3_portfolio' === $m3_post_type ) {
			$m3_back_url   = m3_pro_page_url( 'portfolio' );
			$m3_back_label = __( '← Back to Portfolio', 'mileym3dia-pro' );
			$m3_terms      = get_the_terms( $m3_post_id, 'project_type' );
			$m3_eyebrow    = ( is_array( $m3_terms ) && ! empty( $m3_terms ) ) ? $m3_terms[0]->name : __( 'Case Study', 'mileym3dia-pro' );
		} elseif ( 'm3_resource' === $m3_post_type ) {
			$m3_back_url   = m3_pro_page_url( 'resources' );
			$m3_back_label = __( '← Back to Resources', 'mileym3dia-pro' );
			$m3_terms      = get_the_terms( $m3_post_id, 'resource_type' );
			$m3_eyebrow    = ( is_array( $m3_terms ) && ! empty( $m3_terms ) ) ? $m3_terms[0]->name : __( 'Creator Resource', 'mileym3dia-pro' );
		} else {
			$m3_back_url   = m3_pro_page_url( 'blog' );
			$m3_back_label = __( '← Back to Journal', 'mileym3dia-pro' );
			$m3_cats       = get_the_category( $m3_post_id );
			$m3_eyebrow    = ! empty( $m3_cats ) ? $m3_cats[0]->name : __( 'Studio Journal', 'mileym3dia-pro' );
		}
		?>
		<section class="m3-subpage-hero">
			<div class="m3-container">
				<div style="margin-bottom: 1.2rem;">
					<a class="m3-meta" href="<?php echo esc_url( $m3_back_url ); ?>" style="color: var(--text-secondary);">
						<?php echo esc_html( $m3_back_label ); ?>
					</a>
				</div>
				<span class="m3-eyebrow"><?php echo esc_html( $m3_eyebrow ); ?></span>
				<h1 class="m3-h1" style="max-width: 24ch;"><?php the_title(); ?></h1>
				<div class="m3-meta" style="margin-top: 0.9rem;">
					<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
						<?php echo esc_html( get_the_date( 'F j, Y' ) ); ?>
					</time>
				</div>
			</div>
		</section>

		<article <?php post_class( 'm3-section' ); ?>>
			<div class="m3-container">
				<div class="m3-media-frame" style="max-width: 900px; margin-bottom: 2.5rem;">
					<img
						src="<?php echo esc_url( m3_pro_card_image_url( $m3_post_id, 0 ) ); ?>"
						alt="<?php the_title_attribute(); ?>"
					/>
				</div>

				<div class="m3-prose">
					<?php
					the_content();

					wp_link_pages(
						array(
							'before' => '<div class="m3-meta" style="margin-top: 1.5rem;">' . esc_html__( 'Pages:', 'mileym3dia-pro' ),
							'after'  => '</div>',
						)
					);
					?>
				</div>

				<div style="margin-top: 3rem; padding-top: 1.75rem; border-top: 1px solid var(--border-dark); display: flex; flex-wrap: wrap; justify-content: space-between; gap: 1rem;">
					<a class="m3-btn m3-btn-ghost" href="<?php echo esc_url( $m3_back_url ); ?>">
						<?php echo esc_html( $m3_back_label ); ?>
					</a>
					<a class="m3-btn m3-btn-zone" href="<?php echo esc_url( m3_pro_page_url( 'contact' ) ); ?>">
						<?php esc_html_e( 'Start a Project With Us ›', 'mileym3dia-pro' ); ?>
					</a>
				</div>
			</div>
		</article>
	<?php endwhile; ?>
</main>

<?php
get_footer();
