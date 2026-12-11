<?php
/**
 * Template Name: M3 About — Studio Story
 *
 * @package mileym3dia-hud
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

get_template_part(
	'template-parts/subpage-hud-header',
	null,
	array(
		'eyebrow'     => 'ABOUT MILEYM3DIA',
		'headline'    => 'MORE THAN A STUDIO.',
		'accent_word' => "IT'S A MINDSET.",
		'lead'        => 'MILEYM3DIA is an independent creative studio focused on helping creators, brands, and businesses bring their ideas to life through high-quality visuals, sound, and digital tools.',
	)
);
?>

<main id="primary">
	<section class="m3-section-dark">
		<div class="m3-wrap">
			<div class="m3-pillar-row" style="margin-bottom: 0;">
				<div class="m3-pillar-mini">
					<span class="m3-pillar-num">01</span>
					<div><strong><?php esc_html_e( 'Creative Production', 'mileym3dia-hud' ); ?></strong><div style="font-size:0.84rem; color:var(--m3-text-sec);"><?php esc_html_e( 'Video, photo & content', 'mileym3dia-hud' ); ?></div></div>
				</div>
				<div class="m3-pillar-mini">
					<span class="m3-pillar-num">02</span>
					<div><strong><?php esc_html_e( 'Brand Building', 'mileym3dia-hud' ); ?></strong><div style="font-size:0.84rem; color:var(--m3-text-sec);"><?php esc_html_e( 'Websites, identity & design', 'mileym3dia-hud' ); ?></div></div>
				</div>
				<div class="m3-pillar-mini">
					<span class="m3-pillar-num">03</span>
					<div><strong><?php esc_html_e( 'Audio & Music', 'mileym3dia-hud' ); ?></strong><div style="font-size:0.84rem; color:var(--m3-text-sec);"><?php esc_html_e( 'Production, mixing & sound', 'mileym3dia-hud' ); ?></div></div>
				</div>
				<div class="m3-pillar-mini">
					<span class="m3-pillar-num">04</span>
					<div><strong><?php esc_html_e( 'Tools & Resources', 'mileym3dia-hud' ); ?></strong><div style="font-size:0.84rem; color:var(--m3-text-sec);"><?php esc_html_e( 'Downloads for creators', 'mileym3dia-hud' ); ?></div></div>
				</div>
			</div>
		</div>
	</section>

	<section class="m3-section-light">
		<div class="m3-wrap m3-grid-2">
			<div>
				<span class="m3-eyebrow m3-eyebrow-dark"><?php esc_html_e( 'OUR STORY', 'mileym3dia-hud' ); ?></span>
				<h2 class="m3-h2" style="margin-bottom: 1rem;">
					<?php echo wp_kses_post( m3_hud_brand_text( 'THE STORY BEHIND MILEYM3DIA.' ) ); ?>
				</h2>
				<p style="color: var(--m3-text-dark-sec); margin-bottom: 1rem;">
					<?php esc_html_e( 'What started as a passion for music and visual storytelling has grown into a creative studio built to help others bring their ideas to life.', 'mileym3dia-hud' ); ?>
				</p>
				<p style="color: var(--m3-text-dark-sec); margin-bottom: 1.65rem;">
					<?php echo wp_kses_post( m3_hud_brand_text( 'Across video production, custom WordPress web design, music production, and digital tools — MILEYM3DIA brings hands-on craft under one roof for creators, businesses, and independent artists.' ) ); ?>
				</p>
				<a href="<?php echo esc_url( m3_hud_page_url( 'portfolio' ) ); ?>" class="m3-btn m3-btn-primary">
					<?php esc_html_e( 'VIEW OUR WORK ›', 'mileym3dia-hud' ); ?>
				</a>
			</div>

			<div class="m3-hero-media">
				<img src="<?php echo esc_url( m3_hud_card_image( 'cinema' ) ); ?>" alt="<?php esc_attr_e( 'Inside MILEYM3DIA Studio', 'mileym3dia-hud' ); ?>" loading="lazy" />
			</div>
		</div>
	</section>

	<section class="m3-section-dark">
		<div class="m3-wrap">
			<div class="m3-sec-header">
				<div>
					<span class="m3-eyebrow"><?php esc_html_e( 'OUR VALUES', 'mileym3dia-hud' ); ?></span>
					<h2 class="m3-h2"><?php esc_html_e( 'WHAT DRIVES THE WORK.', 'mileym3dia-hud' ); ?></h2>
				</div>
			</div>

			<div class="m3-grid-4">
				<div class="m3-feature-box">
					<div>
						<span class="m3-accent-red" style="font-weight:700; font-size:0.8rem;">01</span>
						<h3 class="m3-h3" style="margin-top:0.5rem;"><?php esc_html_e( 'CREATIVITY', 'mileym3dia-hud' ); ?></h3>
						<p style="font-size:0.9rem; color:var(--m3-text-sec); margin-top:0.4rem;"><?php esc_html_e( 'Ideas without limits — crafted to stand out.', 'mileym3dia-hud' ); ?></p>
					</div>
					<span class="m3-meta-mono"><?php echo wp_kses_post( m3_hud_brand_text( 'MILEYM3DIA' ) ); ?></span>
				</div>
				<div class="m3-feature-box">
					<div>
						<span class="m3-accent-red" style="font-weight:700; font-size:0.8rem;">02</span>
						<h3 class="m3-h3" style="margin-top:0.5rem;"><?php esc_html_e( 'QUALITY', 'mileym3dia-hud' ); ?></h3>
						<p style="font-size:0.9rem; color:var(--m3-text-sec); margin-top:0.4rem;"><?php esc_html_e( 'Do it right across every frame, mix, and line of code.', 'mileym3dia-hud' ); ?></p>
					</div>
					<span class="m3-meta-mono"><?php echo wp_kses_post( m3_hud_brand_text( 'MILEYM3DIA' ) ); ?></span>
				</div>
				<div class="m3-feature-box">
					<div>
						<span class="m3-accent-red" style="font-weight:700; font-size:0.8rem;">03</span>
						<h3 class="m3-h3" style="margin-top:0.5rem;"><?php esc_html_e( 'COMMUNITY', 'mileym3dia-hud' ); ?></h3>
						<p style="font-size:0.9rem; color:var(--m3-text-sec); margin-top:0.4rem;"><?php esc_html_e( 'Creators supporting creators with shared tools.', 'mileym3dia-hud' ); ?></p>
					</div>
					<span class="m3-meta-mono"><?php echo wp_kses_post( m3_hud_brand_text( 'MILEYM3DIA' ) ); ?></span>
				</div>
				<div class="m3-feature-box">
					<div>
						<span class="m3-accent-red" style="font-weight:700; font-size:0.8rem;">04</span>
						<h3 class="m3-h3" style="margin-top:0.5rem;"><?php esc_html_e( 'REAL RESULTS', 'mileym3dia-hud' ); ?></h3>
						<p style="font-size:0.9rem; color:var(--m3-text-sec); margin-top:0.4rem;"><?php esc_html_e( 'Work built to make a lasting impact.', 'mileym3dia-hud' ); ?></p>
					</div>
					<span class="m3-meta-mono"><?php echo wp_kses_post( m3_hud_brand_text( 'MILEYM3DIA' ) ); ?></span>
				</div>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
