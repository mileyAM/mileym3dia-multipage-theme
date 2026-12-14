<?php
/**
 * Dedicated 2-Column Single Service Detail Template (single-m3_service.php)
 *
 * Left Column: Studio photograph, full in-depth service breakdown (editable in WP Editor),
 *              and clean list of popular project options / packages under this service.
 * Right Column: Sticky summary card with included capabilities, scope/pricing, direct quote button,
 *               and quick switcher to other studio services.
 *
 * @package mileym3dia-hud
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$m3_services_url  = m3_hud_page_url( 'services' );
$m3_portfolio_url = m3_hud_page_url( 'portfolio' );
$m3_contact_url   = m3_hud_page_url( 'contact' );
?>

<main id="primary">
	<?php
	while ( have_posts() ) :
		the_post();
		$m3_sid     = get_the_ID();
		$m3_num     = get_post_meta( $m3_sid, '_m3_service_num', true );
		$m3_tag     = get_post_meta( $m3_sid, '_m3_service_tag', true );
		$m3_rate    = get_post_meta( $m3_sid, '_m3_service_rate', true );
		$m3_pills   = m3_hud_get_service_pills( $m3_sid );
		$m3_options = m3_hud_get_service_minijobs( $m3_sid );
		$m3_title   = get_the_title();

		$m3_all_svcs = get_posts(
			array(
				'post_type'      => 'm3_service',
				'post_status'    => 'publish',
				'posts_per_page' => 12,
				'orderby'        => array( 'menu_order' => 'ASC', 'ID' => 'ASC' ),
			)
		);
		?>

		<section class="m3-page-hero">
			<div class="m3-wrap">
				<div style="margin-bottom: 1rem;">
					<a class="m3-meta-mono" href="<?php echo esc_url( $m3_services_url ); ?>" style="color: var(--m3-text-sec);">
						<?php esc_html_e( '← ALL SERVICES', 'mileym3dia-hud' ); ?>
					</a>
				</div>
				<span class="m3-eyebrow">
					<?php echo esc_html( ( $m3_num ? $m3_num . ' · ' : '' ) . ( $m3_tag ? $m3_tag : 'SERVICE' ) ); ?>
				</span>
				<h1 class="m3-h1"><?php echo esc_html( $m3_title ); ?></h1>
				<?php if ( has_excerpt() ) : ?>
					<p style="color: var(--m3-text-sec); font-size: 1.05rem; margin-top: 0.85rem; max-width: 62ch;">
						<?php echo wp_kses_post( m3_hud_brand_text( wp_strip_all_tags( get_the_excerpt() ) ) ); ?>
					</p>
				<?php endif; ?>
			</div>
		</section>

		<section class="m3-section-dark">
			<div class="m3-wrap">
				<div class="m3-service-detail-grid">
					<!-- LEFT COLUMN: Main Visual, Detailed Overview & Service Options -->
					<div class="m3-service-detail-main">
						<div class="m3-hero-media" style="margin-bottom: 2.25rem; width: 100%;">
							<img src="<?php echo esc_url( m3_hud_card_image( $m3_sid, 0 ) ); ?>" alt="<?php the_title_attribute(); ?>" />
						</div>

						<?php if ( '' !== trim( get_the_content() ) ) : ?>
							<div class="m3-prose">
								<?php the_content(); ?>
							</div>
						<?php endif; ?>

						<?php if ( ! empty( $m3_options ) ) : ?>
							<div class="m3-service-options-block">
								<h2 class="m3-h3" style="font-size: 1.55rem; margin-bottom: 1.1rem;">
									<?php esc_html_e( 'COMMON PROJECTS & OPTIONS', 'mileym3dia-hud' ); ?>
								</h2>

								<div class="m3-service-options-list">
									<?php foreach ( $m3_options as $opt ) : ?>
										<?php
										$opt_book = add_query_arg(
											array(
												'service' => $m3_title,
												'minijob' => $opt['title'] . ( ! empty( $opt['price'] ) ? ' (' . $opt['price'] . ')' : '' ),
											),
											$m3_contact_url
										);
										?>
										<div class="m3-service-option-row">
											<div class="m3-service-option-head">
												<h3 class="m3-service-option-title"><?php echo esc_html( $opt['title'] ); ?></h3>
												<?php if ( ! empty( $opt['price'] ) ) : ?>
													<span class="m3-service-option-rate"><?php echo esc_html( $opt['price'] ); ?></span>
												<?php endif; ?>
											</div>

											<?php if ( ! empty( $opt['desc'] ) ) : ?>
												<p class="m3-service-option-desc">
													<?php echo wp_kses_post( m3_hud_brand_text( $opt['desc'] ) ); ?>
												</p>
											<?php endif; ?>

											<div class="m3-service-option-foot">
												<?php if ( ! empty( $opt['spec'] ) ) : ?>
													<span class="m3-meta-mono"><?php echo esc_html( $opt['spec'] ); ?></span>
												<?php else : ?>
													<span></span>
												<?php endif; ?>
												<a href="<?php echo esc_url( $opt_book ); ?>" class="m3-card-link" style="font-size: 0.78rem; text-transform: uppercase; letter-spacing: 0.08em;">
													<?php esc_html_e( 'INQUIRE →', 'mileym3dia-hud' ); ?>
												</a>
											</div>
										</div>
									<?php endforeach; ?>
								</div>
							</div>
						<?php endif; ?>
					</div>

					<!-- RIGHT COLUMN: Sticky Service Summary, Deliverables, Quote CTA & Quick Service Switcher -->
					<aside class="m3-service-detail-aside" aria-label="<?php esc_attr_e( 'Service Summary and Inquiry', 'mileym3dia-hud' ); ?>">
						<div class="m3-service-summary-card">
							<span class="m3-eyebrow" style="margin-bottom: 0.45rem;"><?php esc_html_e( 'AT A GLANCE', 'mileym3dia-hud' ); ?></span>
							<h2 class="m3-h3" style="margin-bottom: 0.35rem;"><?php echo esc_html( $m3_title ); ?></h2>

							<?php if ( ! empty( $m3_rate ) ) : ?>
								<div class="m3-service-rate-line"><?php echo esc_html( $m3_rate ); ?></div>
							<?php endif; ?>

							<?php if ( ! empty( $m3_pills ) ) : ?>
								<ul class="m3-service-check-list">
									<?php foreach ( $m3_pills as $pill ) : ?>
										<li><span class="m3-accent-red">✓</span> <span><?php echo esc_html( $pill ); ?></span></li>
									<?php endforeach; ?>
								</ul>
							<?php endif; ?>

							<div style="display: flex; flex-direction: column; gap: 0.65rem; margin-top: 1.35rem;">
								<a
									href="<?php echo esc_url( add_query_arg( 'service', rawurlencode( $m3_title ), $m3_contact_url ) ); ?>"
									class="m3-btn m3-btn-primary"
									style="width: 100%; justify-content: center;"
								>
									<?php esc_html_e( 'GET A QUOTE ›', 'mileym3dia-hud' ); ?>
								</a>
								<a
									href="<?php echo esc_url( $m3_portfolio_url ); ?>"
									class="m3-btn m3-btn-outline"
									style="width: 100%; justify-content: center;"
								>
									<?php esc_html_e( 'VIEW PORTFOLIO', 'mileym3dia-hud' ); ?>
								</a>
							</div>
						</div>

						<?php if ( count( $m3_all_svcs ) > 1 ) : ?>
							<nav class="m3-service-switcher" aria-label="<?php esc_attr_e( 'All Services', 'mileym3dia-hud' ); ?>">
								<h3 class="m3-widget-title"><?php esc_html_e( 'All Services', 'mileym3dia-hud' ); ?></h3>
								<ul class="m3-cat-list">
									<?php foreach ( $m3_all_svcs as $s_item ) : ?>
										<?php $is_curr = ( (int) $s_item->ID === (int) $m3_sid ); ?>
										<li>
											<a
												href="<?php echo esc_url( get_permalink( $s_item->ID ) ); ?>"
												<?php echo $is_curr ? 'class="is-current-service" aria-current="page"' : ''; ?>
											>
												<span><?php echo esc_html( $s_item->post_title ); ?></span>
												<span><?php echo esc_html( $is_curr ? '●' : '→' ); ?></span>
											</a>
										</li>
									<?php endforeach; ?>
								</ul>
							</nav>
						<?php endif; ?>
					</aside>
				</div>
			</div>
		</section>

		<?php get_template_part( 'template-parts/sections/section-cta' ); ?>
	<?php endwhile; ?>
</main>

<?php
get_footer();
