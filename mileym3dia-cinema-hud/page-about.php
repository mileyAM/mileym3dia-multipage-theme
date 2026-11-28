<?php
/**
 * Template Name: M3 About — Studio Story
 *
 * @package mileym3dia-hud
 */

get_header();
$img_dir = get_template_directory_uri() . '/assets/images/';
get_template_part(
	'template-parts/subpage-hud-header',
	null,
	array(
		'eyebrow'     => 'ABOUT',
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
					<div><strong>Creative Production</strong><div style="font-size:0.84rem; color:var(--m3-text-sec);">Video, photo &amp; content</div></div>
				</div>
				<div class="m3-pillar-mini">
					<span class="m3-pillar-num">02</span>
					<div><strong>Brand Building</strong><div style="font-size:0.84rem; color:var(--m3-text-sec);">Websites, identity &amp; design</div></div>
				</div>
				<div class="m3-pillar-mini">
					<span class="m3-pillar-num">03</span>
					<div><strong>Audio &amp; Music</strong><div style="font-size:0.84rem; color:var(--m3-text-sec);">Production, mixing &amp; sound</div></div>
				</div>
				<div class="m3-pillar-mini">
					<span class="m3-pillar-num">04</span>
					<div><strong>Tools &amp; Education</strong><div style="font-size:0.84rem; color:var(--m3-text-sec);">Resources for creators</div></div>
				</div>
			</div>
		</div>
	</section>

	<section class="m3-section-light">
		<div class="m3-wrap m3-grid-2">
			<div>
				<span class="m3-eyebrow m3-eyebrow-dark">OUR STORY</span>
				<h2 class="m3-h2" style="margin-bottom: 1rem;">THE STORY BEHIND MILEYM3DIA.</h2>
				<p style="color: var(--m3-text-dark-sec); margin-bottom: 1rem;">
					What started as a passion for music and visual storytelling has grown into a creative studio built to help others bring their ideas to life.
				</p>
				<p style="color: var(--m3-text-dark-sec); margin-bottom: 1.65rem;">
					Across video production, web design, music production, and digital tools — we combine hands-on craft into one roof to create real value for creators, businesses, and independent artists.
				</p>
				<a href="<?php echo esc_url( home_url( '/portfolio/' ) ); ?>" class="m3-btn m3-btn-primary">VIEW OUR WORK ›</a>
			</div>

			<div class="m3-hero-media">
				<img src="<?php echo esc_url( $img_dir . 'hero-cinema.jpg' ); ?>" alt="Inside MILEYM3DIA Studio" />
			</div>
		</div>
	</section>

	<section class="m3-section-dark">
		<div class="m3-wrap">
			<div class="m3-sec-header">
				<div>
					<span class="m3-eyebrow">OUR VALUES</span>
					<h2 class="m3-h2">WHAT DRIVES THE WORK.</h2>
				</div>
			</div>

			<div class="m3-grid-4">
				<div class="m3-feature-box"><div><span class="m3-accent-red" style="font-weight:700; font-size:0.8rem;">01</span><h3 class="m3-h3" style="margin-top:0.5rem;">CREATIVITY</h3><p style="font-size:0.9rem; color:var(--m3-text-sec); margin-top:0.4rem;">Ideas without limits — crafted to stand out.</p></div></div>
				<div class="m3-feature-box"><div><span class="m3-accent-red" style="font-weight:700; font-size:0.8rem;">02</span><h3 class="m3-h3" style="margin-top:0.5rem;">QUALITY</h3><p style="font-size:0.9rem; color:var(--m3-text-sec); margin-top:0.4rem;">Do it right across every frame, mix, and line of code.</p></div></div>
				<div class="m3-feature-box"><div><span class="m3-accent-red" style="font-weight:700; font-size:0.8rem;">03</span><h3 class="m3-h3" style="margin-top:0.5rem;">COMMUNITY</h3><p style="font-size:0.9rem; color:var(--m3-text-sec); margin-top:0.4rem;">Creators supporting creators with shared tools.</p></div></div>
				<div class="m3-feature-box"><div><span class="m3-accent-red" style="font-weight:700; font-size:0.8rem;">04</span><h3 class="m3-h3" style="margin-top:0.5rem;">REAL RESULTS</h3><p style="font-size:0.9rem; color:var(--m3-text-sec); margin-top:0.4rem;">Work built to make a lasting impact.</p></div></div>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
