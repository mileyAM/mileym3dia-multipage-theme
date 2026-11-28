<?php
/**
 * Front Page — Direct WordPress Implementation of "Design System" (Sections A–E)
 *
 * @package mileym3dia-hud
 */

get_header();
?>

<main id="primary">
	<!-- A) HERO + 16MM VIEWFINDER + TACTICAL HUD STRIP (ZONE 01: M3 STUDIO RED #FF2825) -->
	<section class="m3-hero" id="z-studio">
		<div class="m3-wrap">
			<div class="m3-hero-grid">
				<div>
					<div class="m3-eyebrow">
						<span class="m3-eyebrow-bar"></span>
						<span>M3 CREATIVE STUDIO</span>
					</div>
					<h1 class="m3-h1" style="margin-bottom: 1.1rem;">
						WE CREATE VISUALS THAT <span class="m3-tilt-accent">HIT DIFFERENT.</span>
					</h1>
					<p style="color: var(--m3-sec); max-width: 48ch; margin-bottom: 1.75rem; font-size: 1rem;">
						Video production, web design, branding, music production and digital tools for creators, businesses and independent artists.
					</p>
					<div style="display: flex; flex-wrap: wrap; gap: 0.75rem;">
						<a href="<?php echo esc_url( home_url( '/services/' ) ); ?>" class="m3-btn m3-btn-red">OUR SERVICES ›</a>
						<a href="<?php echo esc_url( home_url( '/portfolio/' ) ); ?>" class="m3-btn m3-btn-ghost">VIEW SHOWREEL ›</a>
					</div>
				</div>

				<!-- 16MM Viewfinder Reel Frame -->
				<div class="m3-viewfinder">
					<div style="display: flex; justify-content: space-between; align-items: center;" class="m3-mono">
						<span style="color: var(--m3-red);"><span class="m3-rec-dot"></span>REC 00:24:19:02</span>
						<span>[16MM REEL]</span>
					</div>

					<div style="text-align: center; padding: 1.5rem 0;">
						<svg width="60" height="42" viewBox="0 0 84 58" fill="none" aria-hidden="true" style="margin: 0 auto 0.65rem; filter: drop-shadow(0 0 10px rgba(255,40,37,0.45));">
							<path d="M10 46L16 14L32 30L42 8L53 30L68 14L74 46H10Z" stroke="#FF2825" stroke-width="3.4" stroke-linejoin="round"/>
							<path d="M13 53H71" stroke="#FFFFFF" stroke-width="2.6" stroke-linecap="round"/>
						</svg>
						<div class="m3-h3">2026 STUDIO SHOWREEL</div>
						<p class="m3-mono" style="margin-top: 0.3rem;">COMMERCIAL &bull; MUSIC VIDEO &bull; DIGITAL</p>
					</div>

					<div style="display: flex; justify-content: space-between;" class="m3-mono">
						<span>ISO 800</span>
						<span>24.00 FPS &bull; SHUTTER 180&deg;</span>
					</div>
				</div>
			</div>

			<!-- 3-Cell Tactical Cinema HUD Row -->
			<div class="m3-hud-strip">
				<div class="m3-hud-cell">
					<div>
						<div class="m3-mono">STREET CROWN TAG</div>
						<div style="font-family: var(--f-mono); font-size: 0.8rem; font-weight: 700; margin-top: 0.15rem;">ORIGINAL IDENTITY</div>
					</div>
					<span style="font-family: var(--f-mono); font-weight: 800; color: var(--m3-red);">M3</span>
				</div>

				<div class="m3-hud-cell">
					<div>
						<div class="m3-mono">SLATE METADATA</div>
						<div style="font-family: var(--f-mono); font-size: 0.8rem; font-weight: 700; margin-top: 0.15rem;">[ SCENE 03 | TAKE 02 | 16MM ]</div>
					</div>
				</div>

				<div class="m3-hud-cell">
					<div>
						<div class="m3-mono">SPEC BARCODE</div>
						<div style="font-family: var(--f-mono); font-size: 0.8rem; margin-top: 0.15rem;">M3-SPEC-84920</div>
					</div>
					<div class="m3-barcode" aria-hidden="true"></div>
				</div>
			</div>
		</div>
	</section>

	<!-- 35mm Eastman 500T Sprocket Seam -->
	<?php get_template_part( 'template-parts/sprocket-seam' ); ?>

	<!-- B) EDITORIAL WHITE BREAKOUT: SERVICES -->
	<section class="m3-editorial-white" id="z-services">
		<div class="m3-wrap">
			<div class="m3-sec-head">
				<div>
					<div class="m3-eyebrow" style="color: #08080B;">
						<span class="m3-eyebrow-bar" style="background: var(--m3-red);"></span>
						<span>WHAT WE DO</span>
					</div>
					<h2 class="m3-h2">CREATE. CAPTURE. ELEVATE.</h2>
				</div>
				<a href="<?php echo esc_url( home_url( '/services/' ) ); ?>" class="m3-mono" style="color: #08080B; font-weight: 700; border-bottom: 2px solid #08080B; padding-bottom: 2px;">
					EXPLORE SERVICES →
				</a>
			</div>

			<div class="m3-grid-4">
				<a href="<?php echo esc_url( home_url( '/services/' ) ); ?>" class="m3-service-tile">
					<span class="m3-mono">01</span>
					<div style="display: flex; justify-content: space-between; align-items: flex-end;">
						<h3 class="m3-h3">VIDEO<br/>PRODUCTION</h3>
						<span style="color: var(--m3-red); font-weight: 700;">→</span>
					</div>
				</a>

				<a href="<?php echo esc_url( home_url( '/services/' ) ); ?>" class="m3-service-tile">
					<span class="m3-mono">02</span>
					<div style="display: flex; justify-content: space-between; align-items: flex-end;">
						<h3 class="m3-h3">WEB<br/>DESIGN</h3>
						<span style="color: var(--m3-red); font-weight: 700;">→</span>
					</div>
				</a>

				<a href="<?php echo esc_url( home_url( '/services/' ) ); ?>" class="m3-service-tile">
					<span class="m3-mono">03</span>
					<div style="display: flex; justify-content: space-between; align-items: flex-end;">
						<h3 class="m3-h3">MUSIC<br/>SCORE</h3>
						<span style="color: var(--m3-red); font-weight: 700;">→</span>
					</div>
				</a>

				<a href="<?php echo esc_url( home_url( '/services/' ) ); ?>" class="m3-service-tile">
					<span class="m3-mono">04</span>
					<div style="display: flex; justify-content: space-between; align-items: flex-end;">
						<h3 class="m3-h3">BRANDING<br/>&amp; CONTENT</h3>
						<span style="color: var(--m3-red); font-weight: 700;">→</span>
					</div>
				</a>
			</div>
		</div>
	</section>

	<!-- C) CREATOR HUB (ZONE 02: CREATOR HUB BLUE #0088FF ONLY) -->
	<section class="m3-zone-section m3-zone-hub" id="z-hub">
		<div class="m3-wrap">
			<div class="m3-sec-head">
				<div>
					<div class="m3-eyebrow" style="color: var(--m3-blue);">
						<span class="m3-eyebrow-bar" style="background: var(--m3-blue);"></span>
						<span>CREATOR HUB // ZONE 02</span>
					</div>
					<h2 class="m3-h2">TOOLS. PRESETS. COMMUNITY.</h2>
				</div>
				<a href="<?php echo esc_url( home_url( '/creator-hub/' ) ); ?>" class="m3-btn m3-btn-blue m3-btn-sm">ENTER HUB ›</a>
			</div>

			<div class="m3-grid-3">
				<article class="m3-card card-blue">
					<div>
						<span class="m3-tag m3-tag-blue">FREE LUTS</span>
						<h3 class="m3-h4" style="margin-top: 0.75rem;">500T Cinema Color LUTs</h3>
						<p style="font-size: 0.88rem; color: var(--m3-sec); margin-top: 0.35rem;">
							12 film-emulation grading LUTs for Premiere Pro, DaVinci Resolve &amp; Final Cut.
						</p>
					</div>
					<div class="m3-card-foot m3-mono">
						<span>.CUBE</span>
						<a href="<?php echo esc_url( home_url( '/resources/' ) ); ?>" style="color: var(--m3-blue);">↓</a>
					</div>
				</article>

				<article class="m3-card card-blue">
					<div>
						<span class="m3-tag m3-tag-blue">MOTION HUD</span>
						<h3 class="m3-h4" style="margin-top: 0.75rem;">35mm Sprocket &amp; Slate Overlays</h3>
						<p style="font-size: 0.88rem; color: var(--m3-sec); margin-top: 0.35rem;">
							4K grain scans, REC viewfinders, slate burns &amp; tactical barcode mattes.
						</p>
					</div>
					<div class="m3-card-foot m3-mono">
						<span>PRORES</span>
						<a href="<?php echo esc_url( home_url( '/resources/' ) ); ?>" style="color: var(--m3-blue);">↓</a>
					</div>
				</article>

				<article class="m3-card card-blue">
					<div>
						<span class="m3-tag m3-tag-blue">AUDIO KIT</span>
						<h3 class="m3-h4" style="margin-top: 0.75rem;">Vocal Chain &amp; Riser SFX</h3>
						<p style="font-size: 0.88rem; color: var(--m3-sec); margin-top: 0.35rem;">
							Cinema trailer hits, analog vocal chains &amp; transition textures.
						</p>
					</div>
					<div class="m3-card-foot m3-mono">
						<span>24-BIT WAV</span>
						<a href="<?php echo esc_url( home_url( '/resources/' ) ); ?>" style="color: var(--m3-blue);">↓</a>
					</div>
				</article>
			</div>
		</div>
	</section>

	<!-- D) INSIGHTS / BLOG (ZONE 03: NEON GREEN #00DF59 ONLY) -->
	<section class="m3-zone-section m3-zone-insights" id="z-insights">
		<div class="m3-wrap">
			<div class="m3-sec-head">
				<div>
					<div class="m3-eyebrow" style="color: var(--m3-green);">
						<span class="m3-eyebrow-bar" style="background: var(--m3-green);"></span>
						<span>INSIGHTS // ZONE 03</span>
					</div>
					<h2 class="m3-h2">IDEAS. BREAKDOWNS. FIELD NOTES.</h2>
				</div>
				<a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>" class="m3-btn m3-btn-ghost m3-btn-sm">ALL POSTS →</a>
			</div>

			<div class="m3-grid-3">
				<?php
				$insights = new WP_Query(
					array(
						'post_type'      => 'post',
						'posts_per_page' => 3,
					)
				);

				if ( $insights->have_posts() ) :
					while ( $insights->have_posts() ) :
						$insights->the_post();
						$cats = get_the_category();
						?>
						<article class="m3-card card-green">
							<div>
								<span class="m3-tag m3-tag-green"><?php echo esc_html( ! empty( $cats ) ? $cats[0]->name : 'FIELD NOTE' ); ?></span>
								<h3 class="m3-h4" style="margin-top: 0.75rem;">
									<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
								</h3>
							</div>
							<div class="m3-card-foot m3-mono">
								<span><?php echo esc_html( get_the_date( 'M j, Y' ) ); ?></span>
								<a href="<?php the_permalink(); ?>" style="color: var(--m3-green);">→</a>
							</div>
						</article>
						<?php
					endwhile;
					wp_reset_postdata();
				else :
					?>
					<article class="m3-card card-green">
						<div><span class="m3-tag m3-tag-green">PRODUCTION</span><h3 class="m3-h4" style="margin-top:0.75rem;">How to Plan a Video Shoot on a Budget</h3></div>
						<div class="m3-card-foot m3-mono"><span>OCT 24, 2026</span><span style="color:var(--m3-green);">→</span></div>
					</article>
					<article class="m3-card card-green">
						<div><span class="m3-tag m3-tag-green">WEB &amp; TECH</span><h3 class="m3-h4" style="margin-top:0.75rem;">Our Studio AI &amp; WordPress Stack</h3></div>
						<div class="m3-card-foot m3-mono"><span>OCT 21, 2026</span><span style="color:var(--m3-green);">→</span></div>
					</article>
					<article class="m3-card card-green">
						<div><span class="m3-tag m3-tag-green">SOUND</span><h3 class="m3-h4" style="margin-top:0.75rem;">Layering Analog Textures in Music</h3></div>
						<div class="m3-card-foot m3-mono"><span>OCT 18, 2026</span><span style="color:var(--m3-green);">→</span></div>
					</article>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<!-- E) CLOSING STUDIO CTA -->
	<section class="m3-cta-band">
		<div class="m3-wrap" style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 1.5rem;">
			<div>
				<span class="m3-mono" style="color: var(--m3-red);">// LET'S WORK TOGETHER</span>
				<h2 class="m3-h2" style="margin-top: 0.35rem;">BRING YOUR VISION TO LIFE.</h2>
			</div>
			<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="m3-btn m3-btn-red">GET A QUOTE ›</a>
		</div>
	</section>
</main>

<?php
get_footer();
