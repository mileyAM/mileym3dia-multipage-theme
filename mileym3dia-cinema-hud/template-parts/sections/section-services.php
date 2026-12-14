<?php
/**
 * Section Template: Homepage Services Grid (Powered by Editable m3_service CPT)
 *
 * Displays uniform, WebKit-safe locked aspect-ratio Service cards that click straight
 * into each Service Category's Single Service & Mini-Jobs breakdown page (single-m3_service.php),
 * plus an "Explore All Services" link to /services/.
 *
 * @package mileym3dia-hud
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$m3_services_url = m3_hud_page_url( 'services' );
$m3_svc_count    = max( 2, min( 8, absint( get_theme_mod( 'm3_home_services_count', 4 ) ) ) );
$m3_grid_cls     = ( 3 === $m3_svc_count || 6 === $m3_svc_count ) ? 'm3-grid-3' : 'm3-grid-4';

$m3_svc_q = new WP_Query(
	array(
		'post_type'           => 'm3_service',
		'post_status'         => 'publish',
		'posts_per_page'      => $m3_svc_count,
		'orderby'             => array( 'menu_order' => 'ASC', 'ID' => 'ASC' ),
		'ignore_sticky_posts' => true,
	)
);
?>
<section class="m3-section-light" data-m3-section="services">
	<div class="m3-wrap">
		<div class="m3-sec-header">
			<div>
				<span class="m3-eyebrow m3-eyebrow-dark"><?php esc_html_e( 'WHAT WE DO', 'mileym3dia-hud' ); ?></span>
				<h2 class="m3-h2"><?php echo wp_kses_post( m3_hud_motto_text( get_theme_mod( 'm3_services_heading', 'CREATE. CAPTURE. ELEVATE.' ) ) ); ?></h2>
				<p style="color: var(--m3-text-dark-sec); max-width: 54ch; margin-top: 0.5rem;">
					<?php echo wp_kses_post( m3_hud_brand_text( get_theme_mod( 'm3_services_sub', 'A full-service creative studio built to help you bring ideas to life — click any service below to browse packages and mini-jobs.' ) ) ); ?>
				</p>
			</div>
			<a href="<?php echo esc_url( $m3_services_url ); ?>" class="m3-btn m3-btn-dark-outline m3-btn-sm">
				<?php esc_html_e( 'EXPLORE ALL SERVICES →', 'mileym3dia-hud' ); ?>
			</a>
		</div>

		<div class="<?php echo esc_attr( $m3_grid_cls ); ?>">
			<?php
			if ( $m3_svc_q->have_posts() ) :
				$s_idx = 0;
				while ( $m3_svc_q->have_posts() ) :
					$m3_svc_q->the_post();
					$sid        = get_the_ID();
					$home_title = get_post_meta( $sid, '_m3_service_home_title', true );
					$tag        = get_post_meta( $sid, '_m3_service_tag', true );
					$num        = get_post_meta( $sid, '_m3_service_num', true );
					$minijobs   = m3_hud_get_service_minijobs( $sid );
					$mj_count   = count( $minijobs );
					$card_title = ! empty( $home_title ) ? $home_title : get_the_title();
					?>
					<a href="<?php the_permalink(); ?>" class="m3-service-card">
						<img src="<?php echo esc_url( m3_hud_card_image( $sid, $s_idx ) ); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy" />
						<div class="m3-service-card-top">
							<span class="m3-badge"><?php echo esc_html( ( $num ? $num . ' · ' : '' ) . ( $tag ? $tag : 'SERVICE' ) ); ?></span>
							<?php if ( $mj_count > 0 ) : ?>
								<span class="m3-service-mj-count"><?php echo esc_html( sprintf( _n( '%d MINI-JOB', '%d MINI-JOBS', $mj_count, 'mileym3dia-hud' ), $mj_count ) ); ?></span>
							<?php endif; ?>
						</div>
						<div class="m3-service-card-content">
							<h3 class="m3-h3"><?php echo esc_html( $card_title ); ?></h3>
							<span class="m3-arrow-circle" aria-hidden="true">→</span>
						</div>
					</a>
					<?php
					$s_idx++;
				endwhile;
				wp_reset_postdata();
			endif;
			?>
		</div>
	</div>
</section>
