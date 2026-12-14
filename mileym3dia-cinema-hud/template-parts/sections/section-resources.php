<?php
/**
 * Section Template: Creator Tools & Downloads Grid (With Clear Access Status Badges)
 *
 * @package mileym3dia-hud
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$m3_res_url = m3_hud_page_url( 'resources' );
$m3_res_q   = new WP_Query(
	array(
		'post_type'           => 'm3_resource',
		'post_status'         => 'publish',
		'posts_per_page'      => 3,
		'orderby'             => 'ID',
		'order'               => 'ASC',
		'ignore_sticky_posts' => true,
	)
);
?>
<section class="m3-section-dark" data-m3-section="resources">
	<div class="m3-wrap">
		<div class="m3-sec-header">
			<div>
				<span class="m3-eyebrow"><?php esc_html_e( 'BUILT FOR CREATORS', 'mileym3dia-hud' ); ?></span>
				<h2 class="m3-h2"><?php echo wp_kses_post( m3_hud_motto_text( get_theme_mod( 'm3_tools_heading', 'TOOLS. RESOURCES. COMMUNITY.' ) ) ); ?></h2>
				<p style="color: var(--m3-text-sec); margin-top: 0.45rem;">
					<?php echo wp_kses_post( m3_hud_brand_text( get_theme_mod( 'm3_tools_sub', 'Everything you need to create, learn, download, and grow.' ) ) ); ?>
				</p>
			</div>
			<a href="<?php echo esc_url( $m3_res_url ); ?>" class="m3-btn m3-btn-outline m3-btn-sm">
				<?php esc_html_e( 'EXPLORE RESOURCES →', 'mileym3dia-hud' ); ?>
			</a>
		</div>

		<div class="m3-grid-3">
			<?php
			if ( $m3_res_q->have_posts() ) :
				$r_idx = 0;
				while ( $m3_res_q->have_posts() ) :
					$m3_res_q->the_post();
					$rid      = get_the_ID();
					$r_badge  = get_post_meta( $rid, '_m3_resource_badge', true );
					$r_format = get_post_meta( $rid, '_m3_resource_format', true );
					$r_terms  = get_the_terms( $rid, 'resource_type' );
					$r_cat    = ( is_array( $r_terms ) && ! empty( $r_terms ) ) ? $r_terms[0]->name : __( 'RESOURCE', 'mileym3dia-hud' );
					$r_access = m3_hud_resource_access_info( $rid );
					?>
					<article class="m3-card">
						<a href="<?php the_permalink(); ?>" class="m3-card-media">
							<img src="<?php echo esc_url( m3_hud_card_image( $rid, $r_idx ) ); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy" />
							<span class="m3-badge"><span class="m3-badge-dot"></span> <?php echo esc_html( $r_badge ? $r_badge : $r_cat ); ?></span>
						</a>
						<div class="m3-card-body">
							<div style="margin-bottom: 0.45rem;">
								<span class="m3-access-pill <?php echo esc_attr( $r_access['status_class'] ); ?>">
									<?php echo esc_html( $r_access['status_label'] ); ?>
								</span>
							</div>
							<h3 class="m3-card-title">
								<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
							</h3>
							<p class="m3-card-excerpt"><?php echo wp_kses_post( m3_hud_brand_text( wp_strip_all_tags( get_the_excerpt() ) ) ); ?></p>
							<?php if ( ! empty( $r_format ) ) : ?>
								<div class="m3-tool-spec-strip"><?php echo esc_html( $r_format ); ?></div>
							<?php endif; ?>
							<div class="m3-card-foot">
								<span><?php echo esc_html( $r_cat ); ?></span>
								<a href="<?php the_permalink(); ?>" class="m3-card-link"><?php esc_html_e( 'OPEN ITEM →', 'mileym3dia-hud' ); ?></a>
							</div>
						</div>
					</article>
					<?php
					$r_idx++;
				endwhile;
				wp_reset_postdata();
			endif;
			?>
		</div>
	</div>
</section>
