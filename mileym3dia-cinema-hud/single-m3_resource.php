<?php
/**
 * Dedicated Single Resource, Tool & Download Item Template (single-m3_resource.php)
 *
 * Opens every resource, tool, or download into its own full single item page
 * with preview frame, detailed contents, sticky download & specs card, and related tools.
 *
 * @package mileym3dia-hud
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$m3_resources_url = m3_hud_page_url( 'resources' );
$m3_hub_url       = m3_hud_page_url( 'creator-hub' );
$m3_contact_url   = m3_hud_page_url( 'contact' );
?>

<main id="primary">
	<?php
	while ( have_posts() ) :
		the_post();
		$m3_rid    = get_the_ID();
		$m3_terms  = get_the_terms( $m3_rid, 'resource_type' );
		$m3_cat    = ( is_array( $m3_terms ) && ! empty( $m3_terms ) ) ? $m3_terms[0]->name : __( 'Creator Resource', 'mileym3dia-hud' );
		$m3_badge  = get_post_meta( $m3_rid, '_m3_resource_badge', true );
		$m3_format = get_post_meta( $m3_rid, '_m3_resource_format', true );
		$m3_compat = get_post_meta( $m3_rid, '_m3_resource_compat', true );
		$m3_price  = get_post_meta( $m3_rid, '_m3_resource_price', true );
		$m3_dl_url = get_post_meta( $m3_rid, '_m3_resource_download_url', true );
		$m3_btn    = get_post_meta( $m3_rid, '_m3_resource_btn_label', true );

		$m3_access = m3_hud_resource_access_info( $m3_rid );

		if ( empty( $m3_badge ) ) {
			$m3_badge = __( 'FREE DOWNLOAD', 'mileym3dia-hud' );
		}
		if ( empty( $m3_format ) ) {
			$m3_format = __( 'Digital Pack · Instant Access', 'mileym3dia-hud' );
		}
		if ( empty( $m3_compat ) ) {
			$m3_compat = __( 'Mac & Windows · Major Creative Apps', 'mileym3dia-hud' );
		}
		if ( empty( $m3_price ) ) {
			$m3_price = __( 'Free · Commercial & Personal Use', 'mileym3dia-hud' );
		}
		$m3_btn         = $m3_access['button_label'];
		$m3_action_href = $m3_access['action_url'];
		?>

		<section class="m3-page-hero">
			<div class="m3-wrap">
				<div style="margin-bottom: 1.15rem;">
					<a class="m3-meta-mono" href="<?php echo esc_url( $m3_resources_url ); ?>" style="color: var(--m3-text-sec);">
						<?php esc_html_e( '← BACK TO ALL RESOURCES & TOOLS', 'mileym3dia-hud' ); ?>
					</a>
				</div>
				<div style="display: flex; flex-wrap: wrap; align-items: center; gap: 0.65rem; margin-bottom: 0.65rem;">
					<span class="m3-eyebrow" style="margin-bottom: 0;"><?php echo esc_html( $m3_cat ); ?></span>
					<span class="m3-badge"><span class="m3-badge-dot"></span> <?php echo esc_html( $m3_badge ); ?></span>
					<span class="m3-access-pill <?php echo esc_attr( $m3_access['status_class'] ); ?>">
						<?php echo esc_html( $m3_access['status_label'] ); ?>
					</span>
				</div>
				<h1 class="m3-h1" style="max-width: 24ch;"><?php the_title(); ?></h1>
				<?php if ( has_excerpt() ) : ?>
					<p style="color: var(--m3-text-sec); font-size: 1.04rem; margin-top: 0.85rem; max-width: 62ch;">
						<?php echo wp_kses_post( m3_hud_brand_text( wp_strip_all_tags( get_the_excerpt() ) ) ); ?>
					</p>
				<?php endif; ?>
			</div>
		</section>

		<section class="m3-section-dark">
			<div class="m3-wrap">
				<div class="m3-resource-single-grid">
					<div>
						<div class="m3-hero-media" style="margin-bottom: 2rem; width: 100%;">
							<img src="<?php echo esc_url( m3_hud_card_image( $m3_rid, 0 ) ); ?>" alt="<?php the_title_attribute(); ?>" />
						</div>

						<div class="m3-prose">
							<?php
							the_content();

							wp_link_pages(
								array(
									'before' => '<div class="m3-meta-mono" style="margin-top: 1.5rem;">' . esc_html__( 'Pages:', 'mileym3dia-hud' ),
									'after'  => '</div>',
								)
							);
							?>
						</div>

						<div style="margin-top: 2.5rem; padding-top: 1.5rem; border-top: 1px solid var(--m3-border); display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 1rem;">
							<a class="m3-btn m3-btn-outline" href="<?php echo esc_url( $m3_resources_url ); ?>">
								<?php esc_html_e( '← BROWSE ALL RESOURCES', 'mileym3dia-hud' ); ?>
							</a>
							<span class="m3-meta-mono">
								<?php echo wp_kses_post( m3_hud_brand_text( 'PUBLISHED BY MILEYM3DIA' ) ); ?>
							</span>
						</div>
					</div>

					<!-- Sticky Right-Hand Download & Specifications Card -->
					<aside class="m3-resource-buy-card" aria-label="<?php esc_attr_e( 'Resource Download and Specifications', 'mileym3dia-hud' ); ?>">
						<div>
							<div style="display:flex; flex-wrap:wrap; gap:0.45rem; margin-bottom:0.7rem;">
								<span class="m3-badge"><span class="m3-badge-dot"></span> <?php echo esc_html( $m3_badge ); ?></span>
								<span class="m3-access-pill <?php echo esc_attr( $m3_access['status_class'] ); ?>">
									<?php echo esc_html( $m3_access['status_label'] ); ?>
								</span>
							</div>
							<h2 class="m3-h3" style="margin-bottom: 0.3rem;"><?php echo esc_html( $m3_price ); ?></h2>
							<p style="font-size: 0.86rem; color: var(--m3-text-sec);">
								<?php
								if ( ! $m3_access['can_download'] ) {
									esc_html_e( 'This pack requires a free MILEYM3DIA member account. Sign in or register below to download immediately.', 'mileym3dia-hud' );
								} else {
									esc_html_e( 'Built and tested inside our studio workflow and ready to use immediately.', 'mileym3dia-hud' );
								}
								?>
							</p>
						</div>

						<a
							class="m3-btn m3-btn-primary"
							style="width: 100%; justify-content: center;"
							href="<?php echo esc_url( $m3_action_href ); ?>"
							<?php echo $m3_access['is_external'] ? 'target="_blank" rel="noopener"' : ''; ?>
						>
							<?php echo esc_html( $m3_btn ); ?>
						</a>

						<div class="m3-spec-list">
							<div class="m3-spec-row">
								<span class="m3-spec-label"><?php esc_html_e( 'Access', 'mileym3dia-hud' ); ?></span>
								<span class="m3-spec-val"><?php echo esc_html( $m3_access['requires_login'] ? __( 'Members (Free Login)', 'mileym3dia-hud' ) : __( 'Public (Open)', 'mileym3dia-hud' ) ); ?></span>
							</div>
							<div class="m3-spec-row">
								<span class="m3-spec-label"><?php esc_html_e( 'Category', 'mileym3dia-hud' ); ?></span>
								<span class="m3-spec-val"><?php echo esc_html( $m3_cat ); ?></span>
							</div>
							<div class="m3-spec-row">
								<span class="m3-spec-label"><?php esc_html_e( 'Format', 'mileym3dia-hud' ); ?></span>
								<span class="m3-spec-val"><?php echo esc_html( $m3_format ); ?></span>
							</div>
							<div class="m3-spec-row">
								<span class="m3-spec-label"><?php esc_html_e( 'Works With', 'mileym3dia-hud' ); ?></span>
								<span class="m3-spec-val"><?php echo esc_html( $m3_compat ); ?></span>
							</div>
							<div class="m3-spec-row">
								<span class="m3-spec-label"><?php esc_html_e( 'Updated', 'mileym3dia-hud' ); ?></span>
								<span class="m3-spec-val"><?php echo esc_html( get_the_modified_date( 'M j, Y' ) ); ?></span>
							</div>
						</div>

						<div style="padding-top: 0.35rem;">
							<p style="font-size: 0.82rem; color: var(--m3-text-sec); margin-bottom: 0.65rem;">
								<?php esc_html_e( 'Need a custom grade, template, mix, or WordPress site tailored to your project?', 'mileym3dia-hud' ); ?>
							</p>
							<a class="m3-btn m3-btn-outline m3-btn-sm" style="width: 100%;" href="<?php echo esc_url( $m3_contact_url ); ?>">
								<?php esc_html_e( 'REQUEST CUSTOM WORK →', 'mileym3dia-hud' ); ?>
							</a>
						</div>
					</aside>
				</div>
			</div>
		</section>

		<?php
		$m3_more = new WP_Query(
			array(
				'post_type'           => 'm3_resource',
				'post_status'         => 'publish',
				'posts_per_page'      => 3,
				'post__not_in'        => array( $m3_rid ),
				'ignore_sticky_posts' => true,
			)
		);
		if ( $m3_more->have_posts() ) :
			?>
			<section class="m3-section-dark" style="background: #07080C;">
				<div class="m3-wrap">
					<div class="m3-sec-header">
						<div>
							<span class="m3-eyebrow"><?php esc_html_e( 'MORE RESOURCES', 'mileym3dia-hud' ); ?></span>
							<h2 class="m3-h2"><?php esc_html_e( 'MORE TOOLS & DOWNLOADS', 'mileym3dia-hud' ); ?></h2>
						</div>
						<a class="m3-btn m3-btn-outline m3-btn-sm" href="<?php echo esc_url( $m3_resources_url ); ?>">
							<?php esc_html_e( 'VIEW ALL RESOURCES →', 'mileym3dia-hud' ); ?>
						</a>
					</div>

					<div class="m3-grid-3">
						<?php
						$m_idx = 1;
						while ( $m3_more->have_posts() ) :
							$m3_more->the_post();
							$mrid     = get_the_ID();
							$mr_badge = get_post_meta( $mrid, '_m3_resource_badge', true );
							$mr_fmt   = get_post_meta( $mrid, '_m3_resource_format', true );
							?>
							<article class="m3-card">
								<a href="<?php the_permalink(); ?>" class="m3-card-media">
									<img src="<?php echo esc_url( m3_hud_card_image( $mrid, $m_idx ) ); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy" />
									<span class="m3-badge"><span class="m3-badge-dot"></span> <?php echo esc_html( $mr_badge ? $mr_badge : 'RESOURCE' ); ?></span>
								</a>
								<div class="m3-card-body">
									<h3 class="m3-card-title">
										<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
									</h3>
									<p class="m3-card-excerpt"><?php echo wp_kses_post( m3_hud_brand_text( wp_strip_all_tags( get_the_excerpt() ) ) ); ?></p>
									<div class="m3-card-foot">
										<span><?php echo esc_html( $mr_fmt ? $mr_fmt : 'FREE TOOL' ); ?></span>
										<a href="<?php the_permalink(); ?>" class="m3-card-link"><?php esc_html_e( 'OPEN ITEM →', 'mileym3dia-hud' ); ?></a>
									</div>
								</div>
							</article>
							<?php
							$m_idx++;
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
