<?php
/**
 * Template Name: Services
 *
 * MILEYM3DIA Pro — Services & Production Process (Cobalt Blue #027DEE)
 *
 * @package mileym3dia-pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$m3_contact_url = m3_pro_page_url( 'contact' );
?>

<main id="primary" class="zone-blue">
	<div class="m3-banner-stage">
		<img
			src="<?php echo esc_url( m3_pro_banner_url( 4 ) ); ?>"
			alt="<?php esc_attr_e( 'Your Vision. Our Creation. Limitless Possibilities.', 'mileym3dia-pro' ); ?>"
			width="1024"
			height="169"
		/>
	</div>

	<?php
	get_template_part(
		'template-parts/subpage-header',
		null,
		array(
			'eyebrow'   => __( 'Capabilities & Production', 'mileym3dia-pro' ),
			'title'     => __( 'Services Tailored To Launch & Scale.', 'mileym3dia-pro' ),
			'lead'      => __( 'Book an individual discipline or partner with MILEYM3DIA for full-stack creative direction across video, web, branding, and sound.', 'mileym3dia-pro' ),
			'cta_url'   => $m3_contact_url,
			'cta_label' => __( 'Request a Project Quote ›', 'mileym3dia-pro' ),
		)
	);

	$m3_capabilities = array(
		array(
			'id'    => 'video-production',
			'tag'   => '01 · Film & Video',
			'title' => __( 'Commercial Video Production', 'mileym3dia-pro' ),
			'img'   => m3_pro_asset_url( 'images/hero-cinema.jpg' ),
			'spec'  => __( '4K Cinema · Directing · Color', 'mileym3dia-pro' ),
			'desc'  => __( 'Concept development, on-location cinematography, lighting, editorial pacing, and 500T-inspired color grading for brand films and campaigns.', 'mileym3dia-pro' ),
		),
		array(
			'id'    => 'web-design',
			'tag'   => '02 · Web Platforms',
			'title' => __( 'Custom WordPress Web Design', 'mileym3dia-pro' ),
			'img'   => m3_pro_asset_url( 'images/card-web.jpg' ),
			'spec'  => __( 'Bespoke Themes · Responsive UX', 'mileym3dia-pro' ),
			'desc'  => __( 'Fast, responsive multi-page WordPress sites built with clean architecture, intuitive Customizer controls, and zero fragile hardcoding.', 'mileym3dia-pro' ),
		),
		array(
			'id'    => 'music-audio',
			'tag'   => '03 · Sound & Score',
			'title' => __( 'Original Music & Sound Design', 'mileym3dia-pro' ),
			'img'   => m3_pro_asset_url( 'images/card-music.jpg' ),
			'spec'  => __( 'Custom Score · Foley · Mastering', 'mileym3dia-pro' ),
			'desc'  => __( 'Bespoke musical scoring, analog synth textures, foley layering, and broadcast-calibrated mixing for commercials, podcasts, and trailers.', 'mileym3dia-pro' ),
		),
		array(
			'id'    => 'brand-identity',
			'tag'   => '04 · Visual Systems',
			'title' => __( 'Brand Identity & Art Direction', 'mileym3dia-pro' ),
			'img'   => m3_pro_asset_url( 'images/card-branding.jpg' ),
			'spec'  => __( 'Logos · Color Systems · Guidelines', 'mileym3dia-pro' ),
			'desc'  => __( 'Cohesive visual identities, logo systems, color discipline boards, and typography standards built to hold up across every medium.', 'mileym3dia-pro' ),
		),
		array(
			'id'    => 'social-content',
			'tag'   => '05 · Multi-Format Cuts',
			'title' => __( 'Social Cutdowns & Motion Kits', 'mileym3dia-pro' ),
			'img'   => m3_pro_asset_url( 'images/hero-cinema.jpg' ),
			'spec'  => __( '9:16 Reels · Motion Graphics', 'mileym3dia-pro' ),
			'desc'  => __( 'High-retention vertical deliverables, animated title packages, and reusable motion templates formatted for Shorts, Reels, and paid media.', 'mileym3dia-pro' ),
		),
		array(
			'id'    => 'digital-products',
			'tag'   => '06 · Creator Systems',
			'title' => __( 'Digital Storefronts & Launch Strategy', 'mileym3dia-pro' ),
			'img'   => m3_pro_asset_url( 'images/card-web.jpg' ),
			'spec'  => __( 'Digital Delivery · Funnel Design', 'mileym3dia-pro' ),
			'desc'  => __( 'Turn your expertise or creative assets into a polished digital product catalog with automated delivery and conversion-focused landing pages.', 'mileym3dia-pro' ),
		),
	);
	?>

	<section class="m3-section m3-section-blue-bg">
		<div class="m3-container">
			<div class="m3-grid-3">
				<?php foreach ( $m3_capabilities as $cap ) : ?>
					<article id="<?php echo esc_attr( $cap['id'] ); ?>" class="m3-card">
						<div class="m3-card-media">
							<img
								src="<?php echo esc_url( $cap['img'] ); ?>"
								alt="<?php echo esc_attr( $cap['title'] ); ?>"
								loading="lazy"
							/>
							<span class="m3-pill"><?php echo esc_html( $cap['tag'] ); ?></span>
						</div>
						<div class="m3-card-body">
							<h2 class="m3-card-heading"><?php echo esc_html( $cap['title'] ); ?></h2>
							<p class="m3-card-excerpt"><?php echo esc_html( $cap['desc'] ); ?></p>
							<div class="m3-card-foot">
								<span><?php echo esc_html( $cap['spec'] ); ?></span>
								<a class="m3-card-action" href="<?php echo esc_url( add_query_arg( 'service', rawurlencode( $cap['title'] ), $m3_contact_url ) ); ?>">
									<?php esc_html_e( 'Inquire →', 'mileym3dia-pro' ); ?>
								</a>
							</div>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section class="m3-editorial-white">
		<div class="m3-container">
			<div class="m3-sec-head">
				<div>
					<span class="m3-eyebrow"><?php esc_html_e( 'How Projects Run', 'mileym3dia-pro' ); ?></span>
					<h2 class="m3-h2"><?php esc_html_e( 'Clear Milestones. Zero Guesswork.', 'mileym3dia-pro' ); ?></h2>
				</div>
				<a class="m3-btn m3-btn-blue" href="<?php echo esc_url( $m3_contact_url ); ?>">
					<?php esc_html_e( 'Book Discovery Call ›', 'mileym3dia-pro' ); ?>
				</a>
			</div>

			<div class="m3-grid-3">
				<div class="m3-light-panel">
					<div>
						<span class="m3-meta" style="color: var(--m3-blue); font-weight: 700;"><?php esc_html_e( 'Step 01 · Scope & Direction', 'mileym3dia-pro' ); ?></span>
						<h3 class="m3-h3" style="margin: 0.5rem 0;"><?php esc_html_e( 'Creative Brief & Blueprint', 'mileym3dia-pro' ); ?></h3>
						<p style="font-size: 0.92rem; color: var(--text-black-muted);">
							<?php esc_html_e( 'We lock deliverables, visual references, technical architecture, schedule, and transparent flat-rate pricing before production starts.', 'mileym3dia-pro' ); ?>
						</p>
					</div>
				</div>

				<div class="m3-light-panel">
					<div>
						<span class="m3-meta" style="color: var(--m3-blue); font-weight: 700;"><?php esc_html_e( 'Step 02 · Production & Build', 'mileym3dia-pro' ); ?></span>
						<h3 class="m3-h3" style="margin: 0.5rem 0;"><?php esc_html_e( 'Capture, Design & Engineer', 'mileym3dia-pro' ); ?></h3>
						<p style="font-size: 0.92rem; color: var(--text-black-muted);">
							<?php esc_html_e( 'Principal photography, custom WordPress template engineering, color grading, and sound mixing move in tight, structured review rounds.', 'mileym3dia-pro' ); ?>
						</p>
					</div>
				</div>

				<div class="m3-light-panel">
					<div>
						<span class="m3-meta" style="color: var(--m3-blue); font-weight: 700;"><?php esc_html_e( 'Step 03 · Launch & Hand-Off', 'mileym3dia-pro' ); ?></span>
						<h3 class="m3-h3" style="margin: 0.5rem 0;"><?php esc_html_e( 'QA, Master Files & Training', 'mileym3dia-pro' ); ?></h3>
						<p style="font-size: 0.92rem; color: var(--text-black-muted);">
							<?php esc_html_e( 'You receive master renders, organized project stems, and an easy-to-manage WordPress site verified across desktop, tablet, and mobile.', 'mileym3dia-pro' ); ?>
						</p>
					</div>
				</div>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
