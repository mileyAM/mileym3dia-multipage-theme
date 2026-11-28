<?php
/**
 * Front Page Template — Flagship Home (M3 Studio Red #EE242B)
 *
 * @package mileym3dia
 */

get_header();
get_template_part( 'template-parts/m3-banner' );
?>

<main id="primary">
	<!-- Hero Action Bar Below Flagship Red Banner -->
	<section style="background: #08080C; border-bottom: 1px solid var(--border-dark); padding: 1.75rem 0;">
		<div class="m3-container" style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 1.25rem;">
			<div>
				<span class="mono-tag" style="color: var(--page-accent); font-weight: 700;">● REC 00:24:19:02 // FULL-SERVICE CREATIVE STUDIO</span>
				<p style="color: var(--text-secondary); font-size: 0.95rem; margin-top: 0.25rem; max-width: 60ch;">
					Video production, custom WordPress web design, branding, music production, and digital tools for creators, businesses, and independent artists.
				</p>
			</div>
			<div style="display: flex; flex-wrap: wrap; gap: 0.75rem;">
				<a href="<?php echo esc_url( home_url( '/services/' ) ); ?>" class="btn-m3 btn-accent">OUR SERVICES ›</a>
				<a href="<?php echo esc_url( home_url( '/portfolio/' ) ); ?>" class="btn-m3 btn-ghost">VIEW WORK ›</a>
			</div>
		</div>
	</section>

	<!-- Trusted By Creators & Gear Stack Strip -->
	<div class="gear-partner-strip">
		<div class="m3-container gear-partner-inner">
			<span class="mono-tag">TRUSTED BY CREATORS &amp; GEAR STACK</span>
			<div class="gear-list">
				<span>SONY</span>
				<span>Adobe</span>
				<span>DJI</span>
				<span>RØDE</span>
				<span>GoPro</span>
				<span>Splice</span>
				<span>Ableton</span>
				<span>YouTube</span>
			</div>
		</div>
	</div>

	<?php get_template_part( 'template-parts/sprocket-divider' ); ?>

	<!-- Editorial White Breakout: Services Offered -->
	<section class="editorial-white-band" id="services">
		<div class="m3-container">
			<div class="section-head">
				<div>
					<span class="eyebrow">WHAT WE DO</span>
					<h2 class="type-h2">CREATE. CAPTURE. ELEVATE.</h2>
				</div>
				<a href="<?php echo esc_url( home_url( '/services/' ) ); ?>" class="mono-tag" style="color: #08080B; font-weight: 700; border-bottom: 2px solid #08080B; padding-bottom: 2px;">
					EXPLORE ALL SERVICES →
				</a>
			</div>

			<div class="grid-4">
				<a href="<?php echo esc_url( home_url( '/services/' ) ); ?>" class="service-dark-tile">
					<span class="mono-tag">01 // FILM</span>
					<div style="display: flex; justify-content: space-between; align-items: flex-end;">
						<h3 class="type-h3">VIDEO<br/>PRODUCTION</h3>
						<span style="color: var(--page-accent); font-weight: 700;">→</span>
					</div>
				</a>

				<a href="<?php echo esc_url( home_url( '/services/' ) ); ?>" class="service-dark-tile">
					<span class="mono-tag">02 // DIGITAL</span>
					<div style="display: flex; justify-content: space-between; align-items: flex-end;">
						<h3 class="type-h3">WEB<br/>DESIGN</h3>
						<span style="color: var(--page-accent); font-weight: 700;">→</span>
					</div>
				</a>

				<a href="<?php echo esc_url( home_url( '/services/' ) ); ?>" class="service-dark-tile">
					<span class="mono-tag">03 // AUDIO</span>
					<div style="display: flex; justify-content: space-between; align-items: flex-end;">
						<h3 class="type-h3">MUSIC<br/>PRODUCTION</h3>
						<span style="color: var(--page-accent); font-weight: 700;">→</span>
					</div>
				</a>

				<a href="<?php echo esc_url( home_url( '/services/' ) ); ?>" class="service-dark-tile">
					<span class="mono-tag">04 // IDENTITY</span>
					<div style="display: flex; justify-content: space-between; align-items: flex-end;">
						<h3 class="type-h3">BRANDING<br/>&amp; CONTENT</h3>
						<span style="color: var(--page-accent); font-weight: 700;">→</span>
					</div>
				</a>
			</div>
		</div>
	</section>

	<!-- Creator Tools & Resources Preview -->
	<section class="m3-section">
		<div class="m3-container">
			<div class="section-head">
				<div>
					<span class="eyebrow">BUILT FOR CREATORS</span>
					<h2 class="type-h2">TOOLS. RESOURCES. COMMUNITY.</h2>
				</div>
				<div style="display: flex; gap: 0.75rem;">
					<a href="<?php echo esc_url( home_url( '/resources/' ) ); ?>" class="btn-m3 btn-ghost btn-sm">FREE RESOURCES →</a>
					<a href="<?php echo esc_url( home_url( '/creator-hub/' ) ); ?>" class="btn-m3 btn-accent btn-sm">CREATOR HUB ›</a>
				</div>
			</div>

			<div class="grid-3">
				<article class="m3-card">
					<div>
						<span class="m3-pill">FREE DOWNLOAD</span>
						<h3 class="type-h4" style="margin-top: 0.85rem;">500T Cinema Color LUT Pack</h3>
						<p style="font-size: 0.9rem; color: var(--text-secondary); margin-top: 0.4rem;">
							12 film-emulation grading LUTs crafted for Premiere Pro, DaVinci Resolve, and Final Cut.
						</p>
					</div>
					<div class="m3-card-footer mono-tag">
						<span>.CUBE FILES</span>
						<a href="<?php echo esc_url( home_url( '/resources/' ) ); ?>" style="color: var(--page-accent);">DOWNLOAD →</a>
					</div>
				</article>

				<article class="m3-card">
					<div>
						<span class="m3-pill">MOTION OVERLAYS</span>
						<h3 class="type-h4" style="margin-top: 0.85rem;">35mm Sprocket &amp; HUD Matte Kit</h3>
						<p style="font-size: 0.9rem; color: var(--text-secondary); margin-top: 0.4rem;">
							4K film grain scans, viewfinder overlays, slate burns, and tactical spec barcodes.
						</p>
					</div>
					<div class="m3-card-footer mono-tag">
						<span>PRORES 4444</span>
						<a href="<?php echo esc_url( home_url( '/resources/' ) ); ?>" style="color: var(--page-accent);">DOWNLOAD →</a>
					</div>
				</article>

				<article class="m3-card">
					<div>
						<span class="m3-pill">CREATOR HUB</span>
						<h3 class="type-h4" style="margin-top: 0.85rem;">Studio Vocal &amp; Mix Chain Presets</h3>
						<p style="font-size: 0.9rem; color: var(--text-secondary); margin-top: 0.4rem;">
							Analog vocal chains, drum bus punch racks, and transition SFX for Ableton &amp; Logic.
						</p>
					</div>
					<div class="m3-card-footer mono-tag">
						<span>24-BIT WAV + RACKS</span>
						<a href="<?php echo esc_url( home_url( '/creator-hub/' ) ); ?>" style="color: var(--page-accent);">JOIN HUB →</a>
					</div>
				</article>
			</div>
		</div>
	</section>

	<!-- Latest From The Blog (Dynamic WP_Query with Starter Fallback) -->
	<section class="m3-section">
		<div class="m3-container">
			<div class="section-head">
				<div>
					<span class="eyebrow">LATEST FROM THE BLOG</span>
					<h2 class="type-h2">IDEAS. TOOLS. INSIGHTS.</h2>
				</div>
				<a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>" class="btn-m3 btn-ghost btn-sm">VIEW ALL POSTS →</a>
			</div>

			<div class="grid-3">
				<?php
				$recent_posts = new WP_Query(
					array(
						'post_type'      => 'post',
						'posts_per_page' => 3,
					)
				);

				if ( $recent_posts->have_posts() ) :
					while ( $recent_posts->have_posts() ) :
						$recent_posts->the_post();
						$cats = get_the_category();
						?>
						<article class="m3-card">
							<div>
								<?php if ( ! empty( $cats ) ) : ?>
									<span class="m3-pill"><?php echo esc_html( $cats[0]->name ); ?></span>
								<?php endif; ?>
								<h3 class="type-h4" style="margin-top: 0.85rem;">
									<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
								</h3>
								<p style="font-size: 0.88rem; color: var(--text-secondary); margin-top: 0.45rem;">
									<?php echo esc_html( wp_trim_words( get_the_excerpt(), 18 ) ); ?>
								</p>
							</div>
							<div class="m3-card-footer mono-tag">
								<span><?php echo esc_html( get_the_date( 'M j, Y' ) ); ?></span>
								<a href="<?php the_permalink(); ?>" style="color: var(--page-accent);">READ →</a>
							</div>
						</article>
						<?php
					endwhile;
					wp_reset_postdata();
				else :
					?>
					<article class="m3-card">
						<div><span class="m3-pill">CREATIVE BUSINESS</span><h3 class="type-h4" style="margin-top:0.85rem;">How to Plan a Video Shoot on a Budget</h3></div>
						<div class="m3-card-footer mono-tag"><span>STUDIO GUIDE</span><span style="color:var(--page-accent);">→</span></div>
					</article>
					<article class="m3-card">
						<div><span class="m3-pill">WEB &amp; TECH</span><h3 class="type-h4" style="margin-top:0.85rem;">My Favorite AI &amp; Web Tools Right Now</h3></div>
						<div class="m3-card-footer mono-tag"><span>STACK REVIEW</span><span style="color:var(--page-accent);">→</span></div>
					</article>
					<article class="m3-card">
						<div><span class="m3-pill">MUSIC PRODUCTION</span><h3 class="type-h4" style="margin-top:0.85rem;">Layering Analog Textures in Music Production</h3></div>
						<div class="m3-card-footer mono-tag"><span>AUDIO BREAKDOWN</span><span style="color:var(--page-accent);">→</span></div>
					</article>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<!-- Closing Quote CTA -->
	<section style="padding: 4.5rem 0; background: linear-gradient(90deg, #050507 0%, #19080A 55%, #050507 100%);">
		<div class="m3-container" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 2rem;">
			<div>
				<span class="eyebrow">LET'S WORK TOGETHER</span>
				<h2 class="type-h2" style="margin-bottom: 0.5rem;">BRING YOUR VISION TO LIFE.</h2>
				<p style="color: var(--text-secondary); max-width: 52ch;">
					From one-off shoots and custom websites to long-term creative collaborations, let's create something legendary.
				</p>
			</div>
			<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn-m3 btn-accent">GET A QUOTE ›</a>
		</div>
	</section>
</main>

<?php
get_footer();
