<?php
/**
 * Template Name: Services
 *
 * MILEYM3DIA Editorial Noir — Services & Studio Scope Page
 *
 * @package mileym3dia-editorial-noir
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$m3_contact_url = m3_noir_page_url( 'contact' );
?>

<main id="primary">
	<?php
	get_template_part(
		'template-parts/subpage-header',
		null,
		array(
			'eyebrow'   => get_theme_mod( 'm3_noir_services_eyebrow', 'What We Do' ),
			'title'     => __( 'Crafted across film, sound &', 'mileym3dia-editorial-noir' ),
			'serif'     => __( 'web.', 'mileym3dia-editorial-noir' ),
			'lead'      => get_theme_mod( 'm3_noir_services_intro', 'We partner with brands, artists, and creators to deliver video production, custom websites, and original sound.' ),
			'cta_url'   => $m3_contact_url,
			'cta_label' => __( 'Request a Quote →', 'mileym3dia-editorial-noir' ),
		)
	);

	$m3_disciplines = array(
		array(
			'badge' => '01 · ' . __( 'Brand Identity', 'mileym3dia-editorial-noir' ),
			'style' => 'badge-curated',
			'title' => get_theme_mod( 'm3_noir_svc_1_title', 'Visual Identity & Design Systems' ),
			'img'   => m3_noir_asset_url( 'images/card-branding.jpg' ),
			'meta'  => get_theme_mod( 'm3_noir_svc_1_cta', 'Get a Quote →' ),
			'desc'  => get_theme_mod( 'm3_noir_svc_1_desc', 'Cohesive brand identities built for clarity across print, social, and web.' ),
		),
		array(
			'badge' => '02 · ' . __( 'WordPress Web', 'mileym3dia-editorial-noir' ),
			'style' => 'badge-verified',
			'title' => get_theme_mod( 'm3_noir_svc_2_title', 'Custom WordPress Web Design' ),
			'img'   => m3_noir_asset_url( 'images/card-web.jpg' ),
			'meta'  => get_theme_mod( 'm3_noir_svc_2_cta', 'Get a Quote →' ),
			'desc'  => get_theme_mod( 'm3_noir_svc_2_desc', 'Clean, easy-to-manage WordPress websites engineered without bloated page builders.' ),
		),
		array(
			'badge' => '03 · ' . __( 'Film & Audio', 'mileym3dia-editorial-noir' ),
			'style' => 'badge-editorial',
			'title' => get_theme_mod( 'm3_noir_svc_3_title', 'Commercial Video & Original Sound' ),
			'img'   => m3_noir_asset_url( 'images/hero-cinema.jpg' ),
			'meta'  => get_theme_mod( 'm3_noir_svc_3_cta', 'Get a Quote →' ),
			'desc'  => get_theme_mod( 'm3_noir_svc_3_desc', 'On-location shooting, editing, custom music scoring, and sound design under one roof.' ),
		),
	);
	?>

	<section class="en-section">
		<div class="en-container">
			<div class="en-grid-3">
				<?php foreach ( $m3_disciplines as $d ) : ?>
					<article class="en-media-card">
						<div class="en-card-thumb">
							<img src="<?php echo esc_url( $d['img'] ); ?>" alt="<?php echo esc_attr( $d['title'] ); ?>" loading="lazy" />
						</div>
						<div class="en-card-body">
							<div class="en-card-top-meta">
								<span class="badge <?php echo esc_attr( $d['style'] ); ?>"><?php echo esc_html( $d['badge'] ); ?></span>
							</div>
							<h2 class="type-h4"><?php echo esc_html( $d['title'] ); ?></h2>
							<p class="en-card-excerpt"><?php echo esc_html( $d['desc'] ); ?></p>
							<div class="en-card-foot">
								<span><?php echo esc_html( $d['meta'] ); ?></span>
								<a class="en-arrow-link" href="<?php echo esc_url( add_query_arg( 'topic', rawurlencode( $d['title'] ), $m3_contact_url ) ); ?>">
									<?php esc_html_e( 'Inquire →', 'mileym3dia-editorial-noir' ); ?>
								</a>
							</div>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section class="en-section">
		<div class="en-container">
			<div class="en-section-head">
				<div>
					<span class="sg-index"><?php esc_html_e( 'Our Process', 'mileym3dia-editorial-noir' ); ?></span>
					<h2 class="type-h2"><?php esc_html_e( 'How Projects Move Forward', 'mileym3dia-editorial-noir' ); ?></h2>
				</div>
			</div>

			<div class="en-grid-3">
				<div class="en-tool-card">
					<div>
						<span class="meta-label meta-accent">PHASE 01</span>
						<h3 class="type-h3" style="margin: 0.55rem 0;"><?php esc_html_e( 'Architecture & Brief', 'mileym3dia-editorial-noir' ); ?></h3>
						<p class="type-body" style="font-size: 0.91rem;">
							<?php esc_html_e( 'We align on visual direction, technical deliverables, schedule, and transparent flat-rate milestones before production begins.', 'mileym3dia-editorial-noir' ); ?>
						</p>
					</div>
					<span class="meta-label"><?php esc_html_e( 'Locked Scope & Blueprint', 'mileym3dia-editorial-noir' ); ?></span>
				</div>

				<div class="en-tool-card">
					<div>
						<span class="meta-label" style="color: var(--color-secondary);">PHASE 02</span>
						<h3 class="type-h3" style="margin: 0.55rem 0;"><?php esc_html_e( 'Production & Engineering', 'mileym3dia-editorial-noir' ); ?></h3>
						<p class="type-body" style="font-size: 0.91rem;">
							<?php esc_html_e( 'Principal photography, custom WordPress template builds, color grading, and sound design progress in focused weekly checkpoints.', 'mileym3dia-editorial-noir' ); ?>
						</p>
					</div>
					<span class="meta-label"><?php esc_html_e( 'Weekly Live Previews', 'mileym3dia-editorial-noir' ); ?></span>
				</div>

				<div class="en-tool-card">
					<div>
						<span class="meta-label" style="color: var(--color-accent);">PHASE 03</span>
						<h3 class="type-h3" style="margin: 0.55rem 0;"><?php esc_html_e( 'QA, Launch & Hand-Off', 'mileym3dia-editorial-noir' ); ?></h3>
						<p class="type-body" style="font-size: 0.91rem;">
							<?php esc_html_e( 'Full cross-viewport verification, master renders, audio stems, and an intuitive WordPress backend your team can update effortlessly.', 'mileym3dia-editorial-noir' ); ?>
						</p>
					</div>
					<span class="meta-label"><?php esc_html_e( 'Zero Vendor Lock-In', 'mileym3dia-editorial-noir' ); ?></span>
				</div>
			</div>
		</div>
	</section>

	<?php get_template_part( 'template-parts/cta-paper' ); ?>
</main>

<?php
get_footer();
