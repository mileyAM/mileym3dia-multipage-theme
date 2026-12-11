<?php
/**
 * Template Name: About Studio
 *
 * MILEYM3DIA Pro — About Page (Studio Red #EE242B + Editorial White Story Band)
 *
 * @package mileym3dia-pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="primary" class="zone-red">
	<?php
	get_template_part(
		'template-parts/subpage-header',
		null,
		array(
			'eyebrow'   => __( 'About MILEYM3DIA', 'mileym3dia-pro' ),
			'title'     => __( 'Built For Stories That Move People.', 'mileym3dia-pro' ),
			'lead'      => __( 'We are a multidisciplinary creative studio uniting cinema-grade video, custom WordPress web engineering, original music production, and creator tools under one disciplined roof.', 'mileym3dia-pro' ),
			'cta_url'   => m3_pro_page_url( 'portfolio' ),
			'cta_label' => __( 'See Selected Work ›', 'mileym3dia-pro' ),
		)
	);
	?>

	<section class="m3-editorial-white">
		<div class="m3-container">
			<div class="m3-grid-2">
				<div>
					<span class="m3-eyebrow"><?php esc_html_e( 'Our Approach', 'mileym3dia-pro' ); ?></span>
					<h2 class="m3-h2" style="margin-bottom: 1rem;">
						<?php esc_html_e( 'One Creative Direction Across Film, Web & Sound.', 'mileym3dia-pro' ); ?>
					</h2>
					<p style="color: var(--text-black-muted); margin-bottom: 1rem;">
						<?php esc_html_e( 'Most brands hire one vendor to shoot their campaign, another freelancer to build their WordPress site, and stock libraries for audio. The result usually feels disconnected.', 'mileym3dia-pro' ); ?>
					</p>
					<p style="color: var(--text-black-muted); margin-bottom: 1.5rem;">
						<?php echo wp_kses_post( m3_pro_brand_text( __( 'MILEYM3DIA handles visual production, custom web architecture, and original sound design together—so every frame, page interaction, and audio cue shares the exact same creative standard.', 'mileym3dia-pro' ) ) ); ?>
					</p>
					<div style="display: flex; flex-wrap: wrap; gap: 0.75rem;">
						<a class="m3-btn m3-btn-red" href="<?php echo esc_url( m3_pro_page_url( 'contact' ) ); ?>">
							<?php esc_html_e( 'Work With Us ›', 'mileym3dia-pro' ); ?>
						</a>
						<a class="m3-btn m3-btn-dark-outline" href="<?php echo esc_url( m3_pro_page_url( 'services' ) ); ?>">
							<?php esc_html_e( 'Our Capabilities →', 'mileym3dia-pro' ); ?>
						</a>
					</div>
				</div>

				<div class="m3-media-frame">
					<img
						src="<?php echo esc_url( m3_pro_asset_url( 'images/hero-cinema.jpg' ) ); ?>"
						alt="<?php esc_attr_e( 'MILEYM3DIA Production Set', 'mileym3dia-pro' ); ?>"
						loading="lazy"
					/>
				</div>
			</div>
		</div>
	</section>

	<div class="m3-banner-stage" style="border-top: 1px solid var(--border-dark);">
		<img
			src="<?php echo esc_url( m3_pro_banner_url( 2 ) ); ?>"
			alt="<?php esc_attr_e( 'Visuals That Speak — Sound That Moves.', 'mileym3dia-pro' ); ?>"
			width="1024"
			height="167"
			loading="lazy"
		/>
	</div>

	<section class="m3-section">
		<div class="m3-container">
			<div class="m3-sec-head">
				<div>
					<span class="m3-eyebrow"><?php esc_html_e( 'Studio Standards', 'mileym3dia-pro' ); ?></span>
					<h2 class="m3-h2"><?php esc_html_e( 'How We Operate', 'mileym3dia-pro' ); ?></h2>
				</div>
			</div>

			<?php
			$m3_values = array(
				array(
					'num'   => '01',
					'title' => __( 'Purposeful Craft', 'mileym3dia-pro' ),
					'copy'  => __( 'Every lighting setup, typographic scale, and code decision serves clarity and emotional impact—never filler.', 'mileym3dia-pro' ),
				),
				array(
					'num'   => '02',
					'title' => __( 'Clean Engineering', 'mileym3dia-pro' ),
					'copy'  => __( 'Our WordPress builds ship with self-hosted assets, dynamic permalink resolution, and zero fragile plugin bloat.', 'mileym3dia-pro' ),
				),
				array(
					'num'   => '03',
					'title' => __( 'Original Sound', 'mileym3dia-pro' ),
					'copy'  => __( 'Custom composition, foley, and broadcast-calibrated mixes give our films and brand launches an unmistakable signature.', 'mileym3dia-pro' ),
				),
				array(
					'num'   => '04',
					'title' => __( 'Creator-First Tools', 'mileym3dia-pro' ),
					'copy'  => __( 'Everything we publish in the Creator Hub is battle-tested on real client timelines before we release it.', 'mileym3dia-pro' ),
				),
			);
			?>

			<div class="m3-grid-4">
				<?php foreach ( $m3_values as $val ) : ?>
					<article class="m3-panel">
						<div>
							<span class="m3-pill" style="margin-bottom: 0.9rem;"><?php echo esc_html( $val['num'] ); ?></span>
							<h3 class="m3-h3" style="margin-bottom: 0.55rem;"><?php echo esc_html( $val['title'] ); ?></h3>
							<p style="font-size: 0.9rem; color: var(--text-secondary);"><?php echo esc_html( $val['copy'] ); ?></p>
						</div>
						<span class="m3-meta"><?php echo wp_kses_post( m3_pro_brand_text( __( 'MILEYM3DIA Standard', 'mileym3dia-pro' ) ) ); ?></span>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
