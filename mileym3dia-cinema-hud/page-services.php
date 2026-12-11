<?php
/**
 * Template Name: M3 Services — Studio Capabilities
 *
 * Distinct Architecture: Horizontal Numbered Split Rows with Deliverable Pills
 * + 3-Step Studio Process on Studio Light Contrast Band (switchable in Customizer).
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
		'eyebrow'     => 'SERVICES',
		'headline'    => 'CREATIVE SOLUTIONS THAT',
		'accent_word' => 'ELEVATE.',
		'lead'        => 'Full-service video production, custom WordPress web design, branding, music production, and digital tools tailored to your goals.',
	)
);

$m3_services = array(
	array(
		'id'    => 'video-production',
		'num'   => '01',
		'tag'   => 'FILM & VIDEO',
		'title' => 'Video Production',
		'img'   => 'cinema',
		'desc'  => 'Commercials, music videos, brand films, and social visuals directed, shot, and color graded in-house with clean location sound.',
		'pills' => array( '4K Cinema Capture', 'Directing & Lighting', 'Color Grading', '9:16 Social Cutdowns' ),
	),
	array(
		'id'    => 'web-design',
		'num'   => '02',
		'tag'   => 'WEB & DIGITAL',
		'title' => 'Web Design & WordPress',
		'img'   => 'web',
		'desc'  => 'Fast, responsive custom WordPress websites and creator storefronts engineered with intuitive Customizer controls and zero plugin bloat.',
		'pills' => array( 'Custom WordPress Themes', 'Responsive Mobile UX', 'Digital Downloads', 'Speed Optimization' ),
	),
	array(
		'id'    => 'music-production',
		'num'   => '03',
		'tag'   => 'AUDIO & SCORE',
		'title' => 'Music & Audio Production',
		'img'   => 'music',
		'desc'  => 'Original beat production, commercial scoring, vocal tracking, mixing, mastering, and tactile foley sound design.',
		'pills' => array( 'Original Beats & Score', 'Vocal Mixing', 'Foley & SFX Stems', 'Streaming Masters' ),
	),
	array(
		'id'    => 'branding-design',
		'num'   => '04',
		'tag'   => 'VISUAL IDENTITY',
		'title' => 'Branding & Visual Design',
		'img'   => 'branding',
		'desc'  => 'Complete logo systems, color and typography standards, apparel graphics, cover art, and cohesive campaign direction.',
		'pills' => array( 'Logo & Mark Systems', '60-30-10 Color Systems', 'Cover & Packaging Art', 'Brand Guidelines' ),
	),
	array(
		'id'    => 'social-content',
		'num'   => '05',
		'tag'   => 'CONTENT SYSTEMS',
		'title' => 'Social Content Packages',
		'img'   => 'cinema',
		'desc'  => 'Short-form vertical reels, YouTube production, motion title templates, and ongoing monthly content retainers.',
		'pills' => array( 'Reels & Shorts', 'YouTube Production', 'Motion Graphics', 'Monthly Batches' ),
	),
	array(
		'id'    => 'digital-tools',
		'num'   => '06',
		'tag'   => 'CREATOR TOOLS',
		'title' => 'Custom LUTs, Presets & Templates',
		'img'   => 'web',
		'desc'  => 'Custom-built grading LUTs, vocal chains, social overlay kits, and digital product storefronts built for your workflow.',
		'pills' => array( 'Custom Show LUTs', 'Mix Chains', 'Brand Templates', 'Storefront Setup' ),
	),
);
?>

<main id="primary">
	<section class="m3-section-dark">
		<div class="m3-wrap">
			<?php if ( 'grid-cards' === $m3_card_layout ) : ?>
				<div class="m3-grid-3">
					<?php foreach ( $m3_services as $s ) : ?>
						<article id="<?php echo esc_attr( $s['id'] ); ?>" class="m3-card">
							<div class="m3-card-media">
								<img src="<?php echo esc_url( m3_hud_card_image( $s['img'] ) ); ?>" alt="<?php echo esc_attr( $s['title'] ); ?>" loading="lazy" />
								<span class="m3-badge"><?php echo esc_html( $s['num'] . ' · ' . $s['tag'] ); ?></span>
							</div>
							<div class="m3-card-body">
								<h2 class="m3-card-title"><?php echo esc_html( $s['title'] ); ?></h2>
								<p class="m3-card-excerpt"><?php echo esc_html( $s['desc'] ); ?></p>
								<div class="m3-card-foot">
									<span><?php esc_html_e( 'CUSTOM QUOTE', 'mileym3dia-hud' ); ?></span>
									<a href="<?php echo esc_url( add_query_arg( 'service', rawurlencode( $s['title'] ), $m3_contact_url ) ); ?>" class="m3-card-link">
										<?php esc_html_e( 'INQUIRE →', 'mileym3dia-hud' ); ?>
									</a>
								</div>
							</div>
						</article>
					<?php endforeach; ?>
				</div>
			<?php else : ?>
				<!-- DEFAULT DISTINCT ARCHITECTURE: Horizontal Numbered Split Rows -->
				<div class="m3-service-rows">
					<?php foreach ( $m3_services as $s ) : ?>
						<article id="<?php echo esc_attr( $s['id'] ); ?>" class="m3-service-row">
							<div class="m3-service-row-media">
								<img src="<?php echo esc_url( m3_hud_card_image( $s['img'] ) ); ?>" alt="<?php echo esc_attr( $s['title'] ); ?>" loading="lazy" />
								<span class="m3-service-row-num"><?php echo esc_html( $s['num'] ); ?></span>
							</div>

							<div class="m3-service-row-body">
								<div>
									<span class="m3-eyebrow" style="margin-bottom: 0.4rem;"><?php echo esc_html( $s['tag'] ); ?></span>
									<h2 class="m3-h3" style="font-size: clamp(1.55rem, 2.4vw, 2rem);"><?php echo esc_html( $s['title'] ); ?></h2>
									<p style="color: var(--m3-text-sec); font-size: 0.95rem; margin-top: 0.5rem; max-width: 66ch;">
										<?php echo esc_html( $s['desc'] ); ?>
									</p>

									<div class="m3-deliverable-pills">
										<?php foreach ( $s['pills'] as $pill ) : ?>
											<span class="m3-deliverable-pill"><?php echo esc_html( $pill ); ?></span>
										<?php endforeach; ?>
									</div>
								</div>

								<div class="m3-service-row-foot">
									<span class="m3-meta-mono"><?php esc_html_e( 'FLEXIBLE SCOPE • FLAT-RATE OR PACKAGE', 'mileym3dia-hud' ); ?></span>
									<a href="<?php echo esc_url( add_query_arg( 'service', rawurlencode( $s['title'] ), $m3_contact_url ) ); ?>" class="m3-btn m3-btn-outline m3-btn-sm">
										<?php esc_html_e( 'REQUEST THIS SERVICE ›', 'mileym3dia-hud' ); ?>
									</a>
								</div>
							</div>
						</article>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
	</section>

	<!-- Studio Light Process Section -->
	<section class="m3-section-light">
		<div class="m3-wrap">
			<div class="m3-sec-header">
				<div>
					<span class="m3-eyebrow m3-eyebrow-dark"><?php esc_html_e( 'HOW WE WORK', 'mileym3dia-hud' ); ?></span>
					<h2 class="m3-h2"><?php esc_html_e( 'SIMPLE PROCESS. SOLID DELIVERY.', 'mileym3dia-hud' ); ?></h2>
				</div>
				<a href="<?php echo esc_url( $m3_contact_url ); ?>" class="m3-btn m3-btn-dark-outline m3-btn-sm">
					<?php esc_html_e( 'START A CONVERSATION →', 'mileym3dia-hud' ); ?>
				</a>
			</div>

			<div class="m3-grid-3">
				<div class="m3-feature-box" style="background: #FFFFFF; color: var(--m3-text-dark); border-color: var(--m3-border-light);">
					<div>
						<span class="m3-meta-mono" style="color: var(--m3-red); font-weight: 700;">01 · SCOPE &amp; QUOTE</span>
						<h3 class="m3-h3" style="margin: 0.45rem 0;"><?php esc_html_e( 'CLEAR PLAN & PRICING', 'mileym3dia-hud' ); ?></h3>
						<p style="font-size: 0.92rem; color: var(--m3-text-dark-sec);">
							<?php esc_html_e( 'Tell us your goals, timeline, and budget range. We map out deliverables and lock straightforward pricing upfront.', 'mileym3dia-hud' ); ?>
						</p>
					</div>
				</div>
				<div class="m3-feature-box" style="background: #FFFFFF; color: var(--m3-text-dark); border-color: var(--m3-border-light);">
					<div>
						<span class="m3-meta-mono" style="color: var(--m3-red); font-weight: 700;">02 · PRODUCTION &amp; BUILD</span>
						<h3 class="m3-h3" style="margin: 0.45rem 0;"><?php esc_html_e( 'SHOOT, DESIGN & CRAFT', 'mileym3dia-hud' ); ?></h3>
						<p style="font-size: 0.92rem; color: var(--m3-text-dark-sec);">
							<?php esc_html_e( 'Filming, editing, WordPress development, and audio production move with clear check-ins and clean review cuts.', 'mileym3dia-hud' ); ?>
						</p>
					</div>
				</div>
				<div class="m3-feature-box" style="background: #FFFFFF; color: var(--m3-text-dark); border-color: var(--m3-border-light);">
					<div>
						<span class="m3-meta-mono" style="color: var(--m3-red); font-weight: 700;">03 · LAUNCH &amp; HAND-OFF</span>
						<h3 class="m3-h3" style="margin: 0.45rem 0;"><?php esc_html_e( 'FINAL FILES & LAUNCH', 'mileym3dia-hud' ); ?></h3>
						<p style="font-size: 0.92rem; color: var(--m3-text-dark-sec);">
							<?php esc_html_e( 'Receive master exports, stems, and a ready-to-edit WordPress site tested across desktop, tablet, and phone.', 'mileym3dia-hud' ); ?>
						</p>
					</div>
				</div>
			</div>
		</div>
	</section>

	<section class="m3-cta">
		<div class="m3-wrap m3-cta-inner">
			<div>
				<span class="m3-eyebrow"><?php esc_html_e( 'HAVE A PROJECT IN MIND?', 'mileym3dia-hud' ); ?></span>
				<h2 class="m3-h2"><?php esc_html_e( "LET'S BRING IT TO LIFE.", 'mileym3dia-hud' ); ?></h2>
			</div>
			<a href="<?php echo esc_url( $m3_contact_url ); ?>" class="m3-btn m3-btn-primary"><?php esc_html_e( 'GET A QUOTE ›', 'mileym3dia-hud' ); ?></a>
		</div>
	</section>
</main>

<?php
get_footer();
