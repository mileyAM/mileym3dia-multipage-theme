<?php
/**
 * Template Name: M3 Services — Studio Capabilities
 *
 * Dynamically pulls all editable Services from WP Admin -> Services (m3_service CPT).
 * Clicking any Service opens its dedicated Single Service & Mini-Jobs page (single-m3_service.php).
 *
 * @package mileym3dia-hud
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$m3_contact_url = m3_hud_page_url( 'contact' );
$m3_card_layout = get_theme_mod( 'm3_services_card_layout', 'editorial-rows' );

get_template_part(
	'template-parts/subpage-hud-header',
	null,
	array(
		'eyebrow'     => 'SERVICES & MINI-JOBS',
		'headline'    => 'CREATIVE SOLUTIONS THAT',
		'accent_word' => 'ELEVATE.',
		'lead'        => 'Click into any service category below to view focused mini-jobs, starting rates, deliverables, and custom package options.',
	)
);

$m3_services_q = new WP_Query(
	array(
		'post_type'           => 'm3_service',
		'post_status'         => 'publish',
		'posts_per_page'      => 24,
		'orderby'             => array( 'menu_order' => 'ASC', 'ID' => 'ASC' ),
		'ignore_sticky_posts' => true,
	)
);
?>

<main id="primary">
	<section class="m3-section-dark">
		<div class="m3-wrap">
			<?php if ( 'grid-cards' === $m3_card_layout ) : ?>
				<div class="m3-grid-3">
					<?php
					if ( $m3_services_q->have_posts() ) :
						$s_idx = 0;
						while ( $m3_services_q->have_posts() ) :
							$m3_services_q->the_post();
							$sid      = get_the_ID();
							$num      = get_post_meta( $sid, '_m3_service_num', true );
							$tag      = get_post_meta( $sid, '_m3_service_tag', true );
							$rate     = get_post_meta( $sid, '_m3_service_rate', true );
							$mj_count = count( m3_hud_get_service_minijobs( $sid ) );
							?>
							<article id="<?php echo esc_attr( get_post_field( 'post_name', $sid ) ); ?>" class="m3-card">
								<a href="<?php the_permalink(); ?>" class="m3-card-media">
									<img src="<?php echo esc_url( m3_hud_card_image( $sid, $s_idx ) ); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy" />
									<span class="m3-badge"><?php echo esc_html( ( $num ? $num . ' · ' : '' ) . ( $tag ? $tag : 'SERVICE' ) ); ?></span>
								</a>
								<div class="m3-card-body">
									<h2 class="m3-card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
									<p class="m3-card-excerpt"><?php echo wp_kses_post( m3_hud_brand_text( wp_strip_all_tags( get_the_excerpt() ) ) ); ?></p>
									<?php if ( ! empty( $rate ) ) : ?>
										<div class="m3-tool-spec-strip"><?php echo esc_html( $rate ); ?></div>
									<?php endif; ?>
									<div class="m3-card-foot">
										<span><?php echo esc_html( sprintf( _n( '%d MINI-JOB', '%d MINI-JOBS', $mj_count, 'mileym3dia-hud' ), $mj_count ) ); ?></span>
										<a href="<?php the_permalink(); ?>" class="m3-card-link">
											<?php esc_html_e( 'VIEW MINI-JOBS →', 'mileym3dia-hud' ); ?>
										</a>
									</div>
								</div>
							</article>
							<?php
							$s_idx++;
						endwhile;
						wp_reset_postdata();
					endif;
					?>
				</div>
			<?php else : ?>
				<!-- DEFAULT DISTINCT ARCHITECTURE: Horizontal Numbered Split Rows Clicking Into Mini-Jobs -->
				<div class="m3-service-rows">
					<?php
					if ( $m3_services_q->have_posts() ) :
						$s_idx = 0;
						while ( $m3_services_q->have_posts() ) :
							$m3_services_q->the_post();
							$sid      = get_the_ID();
							$num      = get_post_meta( $sid, '_m3_service_num', true );
							$tag      = get_post_meta( $sid, '_m3_service_tag', true );
							$rate     = get_post_meta( $sid, '_m3_service_rate', true );
							$pills    = m3_hud_get_service_pills( $sid );
							$minijobs = m3_hud_get_service_minijobs( $sid );
							$mj_count = count( $minijobs );
							?>
							<article id="<?php echo esc_attr( get_post_field( 'post_name', $sid ) ); ?>" class="m3-service-row">
								<a href="<?php the_permalink(); ?>" class="m3-service-row-media">
									<img src="<?php echo esc_url( m3_hud_card_image( $sid, $s_idx ) ); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy" />
									<span class="m3-service-row-num"><?php echo esc_html( $num ? $num : sprintf( '%02d', $s_idx + 1 ) ); ?></span>
								</a>

								<div class="m3-service-row-body">
									<div>
										<div style="display:flex; flex-wrap:wrap; align-items:center; gap:0.65rem; margin-bottom:0.4rem;">
											<span class="m3-eyebrow" style="margin-bottom: 0;"><?php echo esc_html( $tag ? $tag : 'STUDIO SERVICE' ); ?></span>
											<?php if ( $mj_count > 0 ) : ?>
												<span class="m3-access-pill m3-access-pill--public">
													<?php echo esc_html( sprintf( _n( '%d MINI-JOB AVAILABLE', '%d MINI-JOBS AVAILABLE', $mj_count, 'mileym3dia-hud' ), $mj_count ) ); ?>
												</span>
											<?php endif; ?>
										</div>

										<h2 class="m3-h3" style="font-size: clamp(1.55rem, 2.4vw, 2rem);">
											<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
										</h2>

										<p style="color: var(--m3-text-sec); font-size: 0.95rem; margin-top: 0.5rem; max-width: 66ch;">
											<?php echo wp_kses_post( m3_hud_brand_text( wp_strip_all_tags( get_the_excerpt() ) ) ); ?>
										</p>

										<?php if ( ! empty( $pills ) ) : ?>
											<div class="m3-deliverable-pills">
												<?php foreach ( $pills as $pill ) : ?>
													<span class="m3-deliverable-pill"><?php echo esc_html( $pill ); ?></span>
												<?php endforeach; ?>
											</div>
										<?php endif; ?>
									</div>

									<div class="m3-service-row-foot">
										<span class="m3-meta-mono"><?php echo esc_html( $rate ? $rate : 'FLEXIBLE SCOPE • FLAT-RATE OR PACKAGE' ); ?></span>
										<div style="display:flex; flex-wrap:wrap; gap:0.6rem;">
											<a href="<?php the_permalink(); ?>" class="m3-btn m3-btn-primary m3-btn-sm">
												<?php esc_html_e( 'VIEW MINI-JOBS & PACKAGES ›', 'mileym3dia-hud' ); ?>
											</a>
											<a href="<?php echo esc_url( add_query_arg( 'service', rawurlencode( get_the_title() ), $m3_contact_url ) ); ?>" class="m3-btn m3-btn-outline m3-btn-sm">
												<?php esc_html_e( 'CUSTOM QUOTE', 'mileym3dia-hud' ); ?>
											</a>
										</div>
									</div>
								</div>
							</article>
							<?php
							$s_idx++;
						endwhile;
						wp_reset_postdata();
					endif;
					?>
				</div>
			<?php endif; ?>
		</div>
	</section>

	<?php
	if ( have_posts() ) :
		while ( have_posts() ) :
			the_post();
			if ( '' !== trim( get_the_content() ) ) {
				echo '<div class="m3-builder-canvas">';
				the_content();
				echo '</div>';
			}
		endwhile;
	endif;
	?>

	<?php get_template_part( 'template-parts/sections/section-process' ); ?>
	<?php get_template_part( 'template-parts/sections/section-cta' ); ?>
</main>

<?php
get_footer();
