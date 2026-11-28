<?php
/**
 * Template Name: M3 About — Studio Story
 *
 * Uses Dynamic M3 Banner Engine (#00D4FF Anamorphic Cyan) + 4 Pillars +
 * Editorial White Story Breakout + Our Values Grid.
 *
 * @package mileym3dia
 */

get_header();
get_template_part( 'template-parts/m3-banner' );
get_template_part( 'template-parts/sprocket-divider', null, array( 'label' => '[ STUDIO MANIFESTO ] • MORE THAN A STUDIO • IT IS A MINDSET' ) );
?>

<main id="primary">
	<!-- 4 Core Studio Pillars Strip -->
	<section class="m3-section">
		<div class="m3-container">
			<div class="grid-4">
				<div class="m3-card">
					<div>
						<span class="m3-pill">01 // VISUALS</span>
						<h2 class="type-h4" style="margin-top: 0.85rem;">Creative Production</h2>
						<p style="font-size: 0.88rem; color: var(--text-secondary); margin-top: 0.35rem;">Cinema video, photography, commercials &amp; short-form content.</p>
					</div>
				</div>
				<div class="m3-card">
					<div>
						<span class="m3-pill">02 // DIGITAL</span>
						<h2 class="type-h4" style="margin-top: 0.85rem;">Brand Building</h2>
						<p style="font-size: 0.88rem; color: var(--text-secondary); margin-top: 0.35rem;">Custom WordPress websites, visual identity &amp; street-cinema design.</p>
					</div>
				</div>
				<div class="m3-card">
					<div>
						<span class="m3-pill">03 // SOUND</span>
						<h2 class="type-h4" style="margin-top: 0.85rem;">Audio &amp; Music</h2>
						<p style="font-size: 0.88rem; color: var(--text-secondary); margin-top: 0.35rem;">Beat production, vocal chains, mixing, mastering &amp; scoring.</p>
					</div>
				</div>
				<div class="m3-card">
					<div>
						<span class="m3-pill">04 // COMMUNITY</span>
						<h2 class="type-h4" style="margin-top: 0.85rem;">Tools &amp; Education</h2>
						<p style="font-size: 0.88rem; color: var(--text-secondary); margin-top: 0.35rem;">LUT packs, templates, guides &amp; resources built for creators.</p>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- Editorial White Breakout: The Story Behind MILEYM3DIA -->
	<section class="editorial-white-band">
		<div class="m3-container grid-2" style="align-items: center;">
			<div>
				<span class="eyebrow">ABOUT MILEYM3DIA</span>
				<h2 class="type-h2" style="margin-bottom: 1.15rem;">THE STORY BEHIND MILEYM3DIA.</h2>
				<p style="color: #2A2A36; margin-bottom: 1rem; font-size: 1rem;">
					What started as a passion for music and visual storytelling has grown into an independent creative studio built to help others bring their ideas to life.
				</p>
				<p style="color: #484858; margin-bottom: 1.75rem; font-size: 0.96rem;">
					Across video production, custom web design, music production, and digital creator tools, we combine all of that hands-on experience into one roof—creating work that stands out and delivers real impact for creators, businesses, and independent artists.
				</p>
				<div style="display: flex; flex-wrap: wrap; gap: 0.75rem;">
					<a href="<?php echo esc_url( home_url( '/portfolio/' ) ); ?>" class="btn-m3 btn-accent">VIEW OUR WORK ›</a>
					<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn-m3" style="border: 1px solid #08080B; color: #08080B;">WORK WITH US ›</a>
				</div>
			</div>

			<div style="background: #08080C; color: #FFFFFF; border-radius: var(--radius-md); padding: 2.25rem; border: 1px solid var(--border-strong); display: flex; flex-direction: column; justify-content: space-between; min-height: 300px;">
				<div style="display: flex; justify-content: space-between; align-items: center;">
					<span class="mono-tag" style="color: var(--page-accent);">● STUDIO SLATE // SCENE 01</span>
					<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/m3-logo-512.png' ); ?>" alt="M3 Logo" width="40" height="40" style="border-radius: 8px;" />
				</div>

				<div style="text-align: center; padding: 1.75rem 0;">
					<svg width="68" height="46" viewBox="0 0 84 58" fill="none" aria-hidden="true" style="margin: 0 auto 0.75rem;">
						<path d="M10 46L16 14L32 30L42 8L53 30L68 14L74 46H10Z" stroke="var(--page-accent)" stroke-width="3.2" stroke-linejoin="round"/>
						<path d="M13 53H71" stroke="#FFFFFF" stroke-width="2.5" stroke-linecap="round"/>
					</svg>
					<div class="type-h3">INDEPENDENT BY DESIGN.</div>
					<p class="mono-tag" style="margin-top: 0.4rem; color: var(--text-secondary);">CREATE &bull; CAPTURE &bull; ELEVATE</p>
				</div>

				<div style="display: flex; justify-content: space-between; border-top: 1px solid var(--border-dark); padding-top: 0.85rem;" class="mono-tag">
					<span>TELFORD, PA &bull; WORLDWIDE</span>
					<span>EST. M3 STUDIO</span>
				</div>
			</div>
		</div>
	</section>

	<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
		<?php if ( trim( get_the_content() ) !== '' ) : ?>
			<section class="m3-section">
				<div class="m3-container entry-content">
					<?php the_content(); ?>
				</div>
			</section>
		<?php endif; ?>
	<?php endwhile; endif; ?>

	<!-- Our Values 4-Card Section -->
	<section class="m3-section" style="border-bottom: none;">
		<div class="m3-container">
			<div class="section-head">
				<div>
					<span class="eyebrow">OUR VALUES</span>
					<h2 class="type-h2">WHAT DRIVES EVERY PROJECT.</h2>
				</div>
			</div>

			<div class="grid-4">
				<article class="m3-card">
					<div>
						<span class="m3-pill">01</span>
						<h3 class="type-h3" style="margin-top: 0.85rem;">CREATIVITY</h3>
						<p style="font-size: 0.9rem; color: var(--text-secondary); margin-top: 0.4rem;">Ideas without limits—crafted so your brand never blends into the feed.</p>
					</div>
				</article>
				<article class="m3-card">
					<div>
						<span class="m3-pill">02</span>
						<h3 class="type-h3" style="margin-top: 0.85rem;">QUALITY</h3>
						<p style="font-size: 0.9rem; color: var(--text-secondary); margin-top: 0.4rem;">Do it right—clean cinema framing, crisp mixes, and fast code.</p>
					</div>
				</article>
				<article class="m3-card">
					<div>
						<span class="m3-pill">03</span>
						<h3 class="type-h3" style="margin-top: 0.85rem;">COMMUNITY</h3>
						<p style="font-size: 0.9rem; color: var(--text-secondary); margin-top: 0.4rem;">Creators support creators through shared tools, presets, and knowledge.</p>
					</div>
				</article>
				<article class="m3-card">
					<div>
						<span class="m3-pill">04</span>
						<h3 class="type-h3" style="margin-top: 0.85rem;">REAL RESULTS</h3>
						<p style="font-size: 0.9rem; color: var(--text-secondary); margin-top: 0.4rem;">Work built to connect with audiences and move your vision forward.</p>
					</div>
				</article>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
