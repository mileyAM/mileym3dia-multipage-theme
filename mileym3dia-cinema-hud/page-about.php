<?php
/**
 * Template Name: M3 About — Studio Story
 *
 * Zone 01: M3 Studio (#FF2825) + Editorial White Story Breakout
 *
 * @package mileym3dia-hud
 */

get_header();
get_template_part(
	'template-parts/subpage-hud-header',
	null,
	array(
		'headline'    => 'MORE THAN A STUDIO.',
		'accent_word' => "IT'S A MINDSET.",
		'lead'        => 'MILEYM3DIA is an independent creative studio helping creators, brands, and independent artists bring ideas to life across film, web, sound, and digital tools.',
	)
);
?>

<main id="primary">
	<!-- Editorial White Story Breakout -->
	<section class="m3-editorial-white">
		<div class="m3-wrap m3-grid-2" style="align-items: center;">
			<div>
				<div class="m3-eyebrow" style="color: #08080B;">
					<span class="m3-eyebrow-bar" style="background: var(--m3-red);"></span>
					<span>OUR ORIGIN</span>
				</div>
				<h2 class="m3-h2" style="margin-bottom: 1rem;">THE STORY BEHIND MILEYM3DIA.</h2>
				<p style="color: #2B2B38; margin-bottom: 1rem;">
					What started as a relentless passion for music and visual storytelling evolved into a multidisciplinary studio engineered to help creators and businesses stand out.
				</p>
				<p style="color: #4A4A5A; margin-bottom: 1.5rem;">
					Every frame we shoot, every mix we print, and every WordPress flagship we ship is built with street-cinema grit and technical precision.
				</p>
				<a href="<?php echo esc_url( home_url( '/portfolio/' ) ); ?>" class="m3-btn m3-btn-red">EXPLORE PORTFOLIO ›</a>
			</div>

			<div class="m3-viewfinder" style="color: #FFFFFF;">
				<div style="display: flex; justify-content: space-between;" class="m3-mono">
					<span style="color: var(--m3-red);">● STUDIO MANIFESTO</span>
					<span>TELFORD, PA</span>
				</div>
				<div style="text-align: center; padding: 1.5rem 0;">
					<svg width="58" height="40" viewBox="0 0 84 58" fill="none" aria-hidden="true" style="margin: 0 auto 0.6rem;">
						<path d="M10 46L16 14L32 30L42 8L53 30L68 14L74 46H10Z" stroke="#FF2825" stroke-width="3.4" stroke-linejoin="round"/>
						<path d="M13 53H71" stroke="#FFFFFF" stroke-width="2.6" stroke-linecap="round"/>
					</svg>
					<div class="m3-h3">CREATE. CAPTURE. ELEVATE.</div>
				</div>
				<div style="display: flex; justify-content: space-between;" class="m3-mono">
					<span>INDEPENDENT STUDIO</span>
					<span>EST. M3</span>
				</div>
			</div>
		</div>
	</section>

	<!-- 4 Studio Values -->
	<section class="m3-zone-section">
		<div class="m3-wrap">
			<div class="m3-sec-head">
				<div>
					<div class="m3-eyebrow"><span class="m3-eyebrow-bar"></span><span>CORE PRINCIPLES</span></div>
					<h2 class="m3-h2">OUR VALUES.</h2>
				</div>
			</div>

			<div class="m3-grid-4">
				<article class="m3-card"><div><span class="m3-tag">01</span><h3 class="m3-h3" style="margin-top:0.75rem;">CREATIVITY</h3><p style="font-size:0.88rem; color:var(--m3-sec); margin-top:0.35rem;">Ideas without limits—built to cut through noise.</p></div></article>
				<article class="m3-card"><div><span class="m3-tag">02</span><h3 class="m3-h3" style="margin-top:0.75rem;">QUALITY</h3><p style="font-size:0.88rem; color:var(--m3-sec); margin-top:0.35rem;">Cinema-grade execution across visuals, code, and sound.</p></div></article>
				<article class="m3-card"><div><span class="m3-tag">03</span><h3 class="m3-h3" style="margin-top:0.75rem;">COMMUNITY</h3><p style="font-size:0.88rem; color:var(--m3-sec); margin-top:0.35rem;">Creators backing creators with open tools and resources.</p></div></article>
				<article class="m3-card"><div><span class="m3-tag">04</span><h3 class="m3-h3" style="margin-top:0.75rem;">REAL RESULTS</h3><p style="font-size:0.88rem; color:var(--m3-sec); margin-top:0.35rem;">Strategic work that elevates your brand and audience.</p></div></article>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
