<?php
/**
 * MILEYM3DIA Pro — Dedicated Single Resource, Tool & Download Template
 *
 * Opens every Creator Resource / Tool / Download into its own full single item
 * page with preview frame, detailed contents, sticky download & specs card,
 * and related tools grid.
 *
 * @package mileym3dia-pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$m3_resources_url = m3_pro_page_url( 'resources' );
$m3_hub_url       = m3_pro_page_url( 'creator-hub' );
$m3_contact_url   = m3_pro_page_url( 'contact' );
?>

<main id="primary" class="zone-volt">
	<?php
	while ( have_posts() ) :
		the_post();
		$m3_rid    = get_the_ID();
		$m3_terms  = get_the_terms( $m3_rid, 'resource_type' );
		$m3_cat    = ( is_array( $m3_terms ) && ! empty( $m3_terms ) ) ? $m3_terms[0]->name : __( 'Creator Tool', 'mileym3dia-pro' );
		$m3_badge  = get_post_meta( $m3_rid, '_m3_resource_badge', true );
		$m3_format = get_post_meta( $m3_rid, '_m3_resource_format', true );
		$m3_compat = get_post_meta( $m3_rid, '_m3_resource_compat', true );
		$m3_price  = get_post_meta( $m3_rid, '_m3_resource_price', true );
		$m3_dl_url = get_post_meta( $m3_rid, '_m3_resource_download_url', true );
		$m3_btn    = get_post_meta( $m3_rid, '_m3_resource_btn_label', true );

		if ( empty( $m3_badge ) ) {
			$m3_badge = __( 'Free Download', 'mileym3dia-pro' );
		}
		if ( empty( $m3_format ) ) {
			$m3_format = __( 'Digital Pack · Instant Access', 'mileym3dia-pro' );
		}
		if ( empty( $m3_compat ) ) {
			$m3_compat = __( 'Mac & Windows · Major Creative Apps', 'mileym3dia-pro' );
		}
		if ( empty( $m3_price ) ) {
			$m3_price = __( 'Free · Commercial & Personal Use', 'mileym3dia-pro' );
		}
		if ( empty( $m3_btn ) ) {
			$m3_btn = ! empty( $m3_dl_url ) ? __( 'Download Resource ↓', 'mileym3dia-pro' ) : __( 'Get Instant Access ›', 'mileym3dia-pro' );
		}
		$m3_action_href = ! empty( $m3_dl_url ) ? $m3_dl_url : add_query_arg( 'resource', get_post_field( 'post_name', $m3_rid ), $m3_hub_url );
		?>

		<section class="m3-subpage-hero">
			<div class="m3-container">
				<div style="margin-bottom: 1.15rem;">
					<a class="m3-meta" href="<?php echo esc_url( $m3_resources_url ); ?>" style="color: var(--text-secondary);">
						<?php esc_html_e( '← Back to All Resources & Tools', 'mileym3dia-pro' ); ?>
					</a>
				</div>
				<div style="display: flex; flex-wrap: wrap; align-items: center; gap: 0.65rem; margin-bottom: 0.65rem;">
					<span class="m3-eyebrow" style="margin-bottom: 0;"><?php echo esc_html( $m3_cat ); ?></span>
					<span class="m3-pill"><?php echo esc_html( $m3_badge ); ?></span>
				</div>
				<h1 class="m3-h1" style="max-width: 24ch;"><?php the_title(); ?></h1>
				<?php if ( has_excerpt() ) : ?>
					<p style="color: var(--text-secondary); font-size: 1.04rem; margin-top: 0.85rem; max-width: 62ch;">
						<?php echo wp_kses_post( m3_pro_brand_text( wp_strip_all_tags( get_the_excerpt() ) ) ); ?>
					</p>
				<?php endif; ?>
			</div>
		</section>

		<section class="m3-section">
			<div class="m3-container">
				<div class="m3-resource-single-grid">
					<div>
						<div class="m3-media-frame" style="margin-bottom: 2rem; position: relative;">
							<img
								src="<?php echo esc_url( m3_pro_card_image_url( $m3_rid, 0 ) ); ?>"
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

						<div style="margin-top: 2.5rem; padding-top: 1.5rem; border-top: 1px solid var(--border-dark); display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 1rem;">
							<a class="m3-btn m3-btn-ghost" href="<?php echo esc_url( $m3_resources_url ); ?>">
								<?php esc_html_e( '← Browse All Resources', 'mileym3dia-pro' ); ?>
							</a>
							<span class="m3-meta">
								<?php echo wp_kses_post( m3_pro_brand_text( 'Published by MILEYM3DIA' ) ); ?>
							</span>
						</div>
					</div>

					<!-- Sticky Right-Hand Download & Specifications Card -->
					<aside class="m3-resource-buy-card" aria-label="<?php esc_attr_e( 'Resource Download and Specifications', 'mileym3dia-pro' ); ?>">
						<div>
							<span class="m3-pill" style="margin-bottom: 0.7rem;"><?php echo esc_html( $m3_badge ); ?></span>
							<h2 class="m3-h3" style="margin-bottom: 0.3rem;"><?php echo esc_html( $m3_price ); ?></h2>
							<p style="font-size: 0.86rem; color: var(--text-secondary);">
								<?php esc_html_e( 'Production-tested by our studio and ready to drop straight into your workflow.', 'mileym3dia-pro' ); ?>
							</p>
						</div>

						<a
							class="m3-btn m3-btn-volt"
							style="width: 100%; justify-content: center;"
							href="<?php echo esc_url( $m3_action_href ); ?>"
							<?php echo ! empty( $m3_dl_url ) ? 'target="_blank" rel="noopener"' : ''; ?>
						>
							<?php echo esc_html( $m3_btn ); ?>
						</a>

						<div class="m3-spec-list">
							<div class="m3-spec-row">
								<span class="m3-spec-label"><?php esc_html_e( 'Category', 'mileym3dia-pro' ); ?></span>
								<span class="m3-spec-val"><?php echo esc_html( $m3_cat ); ?></span>
							</div>
							<div class="m3-spec-row">
								<span class="m3-spec-label"><?php esc_html_e( 'Format', 'mileym3dia-pro' ); ?></span>
								<span class="m3-spec-val"><?php echo esc_html( $m3_format ); ?></span>
							</div>
							<div class="m3-spec-row">
								<span class="m3-spec-label"><?php esc_html_e( 'Works With', 'mileym3dia-pro' ); ?></span>
								<span class="m3-spec-val"><?php echo esc_html( $m3_compat ); ?></span>
							</div>
							<div class="m3-spec-row">
								<span class="m3-spec-label"><?php esc_html_e( 'Updated', 'mileym3dia-pro' ); ?></span>
								<span class="m3-spec-val"><?php echo esc_html( get_the_modified_date( 'M j, Y' ) ); ?></span>
							</div>
						</div>

						<div style="padding-top: 0.35rem;">
							<p style="font-size: 0.82rem; color: var(--text-secondary); margin-bottom: 0.65rem;">
								<?php esc_html_e( 'Need a custom LUT, template, edit, or WordPress build tailored to your brand?', 'mileym3dia-pro' ); ?>
							</p>
							<a class="m3-btn m3-btn-ghost m3-btn-sm" style="width: 100%;" href="<?php echo esc_url( $m3_contact_url ); ?>">
								<?php esc_html_e( 'Request Custom Work →', 'mileym3dia-pro' ); ?>
							</a>
						</div>
					</aside>
				</div>
			</div>
		</section>

		<?php
		$m3_more_res = new WP_Query(
			array(
				'post_type'           => 'm3_resource',
				'post_status'         => 'publish',
				'posts_per_page'      => 3,
				'post__not_in'        => array( $m3_rid ),
				'ignore_sticky_posts' => true,
			)
		);

		if ( $m3_more_res->have_posts() ) :
			?>
			<section class="m3-section" style="background: #08090E;">
				<div class="m3-container">
					<div class="m3-sec-head">
						<div>
							<span class="m3-eyebrow"><?php esc_html_e( 'Keep Exploring', 'mileym3dia-pro' ); ?></span>
							<h2 class="m3-h2"><?php esc_html_e( 'More Tools & Downloads', 'mileym3dia-pro' ); ?></h2>
						</div>
						<a class="m3-btn m3-btn-ghost" href="<?php echo esc_url( $m3_resources_url ); ?>">
							<?php esc_html_e( 'View All Resources →', 'mileym3dia-pro' ); ?>
						</a>
					</div>

					<div class="m3-grid-3">
						<?php
						$mr_idx = 1;
						while ( $m3_more_res->have_posts() ) :
							$m3_more_res->the_post();
							$mr_id     = get_the_ID();
							$mr_badge  = get_post_meta( $mr_id, '_m3_resource_badge', true );
							$mr_format = get_post_meta( $mr_id, '_m3_resource_format', true );
							?>
							<article class="m3-card">
								<a class="m3-card-media" href="<?php the_permalink(); ?>">
									<img
										src="<?php echo esc_url( m3_pro_card_image_url( $mr_id, $mr_idx ) ); ?>"
										alt="<?php the_title_attribute(); ?>"
										loading="lazy"
									/>
									<?php if ( ! empty( $mr_badge ) ) : ?>
										<span class="m3-pill"><?php echo esc_html( $mr_badge ); ?></span>
									<?php endif; ?>
								</a>
								<div class="m3-card-body">
									<h3 class="m3-card-heading">
										<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
									</h3>
									<p class="m3-card-excerpt"><?php echo wp_kses_post( m3_pro_brand_text( wp_strip_all_tags( get_the_excerpt() ) ) ); ?></p>
									<div class="m3-card-foot">
										<span><?php echo esc_html( $mr_format ? $mr_format : __( 'Creator Tool', 'mileym3dia-pro' ) ); ?></span>
										<a class="m3-card-action" href="<?php the_permalink(); ?>">
											<?php esc_html_e( 'Open Item →', 'mileym3dia-pro' ); ?>
										</a>
									</div>
								</div>
							</article>
							<?php
							$mr_idx++;
						endwhile;
						wp_reset_postdata();
						?>
					</div>
				</div>
			</section>
		<?php endif; ?>
	<?php endwhile; ?>
</main>

<?php
get_footer();
