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
			'eyebrow'   => __( 'Capabilities & Commission Scope', 'mileym3dia-editorial-noir' ),
			'title'     => __( 'Disciplined craft across film, sound &', 'mileym3dia-editorial-noir' ),
			'serif'     => __( 'web.', 'mileym3dia-editorial-noir' ),
			'lead'      => __( 'Partner with MILEYM3DIA for standalone creative sprints or full-stack flagship launches uniting cinematography, custom WordPress engineering, and original sound.', 'mileym3dia-editorial-noir' ),
			'cta_url'   => $m3_contact_url,
			'cta_label' => __( 'Request Project Scope →', 'mileym3dia-editorial-noir' ),
		)
	);

	$m3_disciplines = array(
		array(
			'badge' => '01 · DESIGN SYSTEMS',
			'style' => 'badge-curated',
			'title' => __( 'Visual Identity & Editorial Direction', 'mileym3dia-editorial-noir' ),
			'img'   => m3_noir_asset_url( 'images/card-branding.jpg' ),
			'meta'  => '2–4 WEEKS · TOKENS & BRAND',
			'desc'  => __( 'Logo marks, multi-mode color architecture, typographic hierarchies, and real-browser HTML/CSS style guides ready for production.', 'mileym3dia-editorial-noir' ),
		),
		array(
			'badge' => '02 · WORDPRESS ENGINEERING',
			'style' => 'badge-verified',
			'title' => __( 'Bespoke WordPress Themes & Directories', 'mileym3dia-editorial-noir' ),
			'img'   => m3_noir_asset_url( 'images/card-web.jpg' ),
			'meta'  => '4–6 WEEKS · 99+ CWV',
			'desc'  => __( 'Clean, zero-hardlink WordPress themes with native Customizer controls, self-hosted WOFF2 typography, and faceted custom post types.', 'mileym3dia-editorial-noir' ),
		),
		array(
			'badge' => '03 · FILM & SOUND',
			'style' => 'badge-editorial',
			'title' => __( 'Commercial Video & Original Score', 'mileym3dia-editorial-noir' ),
			'img'   => m3_noir_asset_url( 'images/hero-cinema.jpg' ),
			'meta'  => '2–5 WEEKS · 4K & STEMS',
			'desc'  => __( 'On-location cinematography, tungsten & negative-fill lighting, warm film grading, custom musical score, and tactile foley mixing.', 'mileym3dia-editorial-noir' ),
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
					<span class="sg-index"><?php esc_html_e( 'Engagement Model', 'mileym3dia-editorial-noir' ); ?></span>
					<h2 class="type-h2"><?php esc_html_e( 'How Studio Sprints Run', 'mileym3dia-editorial-noir' ); ?></h2>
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
