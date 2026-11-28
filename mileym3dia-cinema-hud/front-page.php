<?php
/**
 * Front Page — Cohesive Studio Flagship Layout
 *
 * @package mileym3dia-hud
 */

get_header();
$img_dir = get_template_directory_uri() . '/assets/images/';
?>

<main id="primary">
	<!-- 1. HERO SECTION -->
	<section class="m3-hero">
		<div class="m3-wrap m3-hero-grid">
			<div>
				<span class="m3-eyebrow">CREATIVE STUDIO</span>
				<h1 class="m3-h1">
					WE CREATE<br/>
					VISUALS THAT<br/>
					HIT <span class="m3-accent-red">DIFFERENT.</span>
				</h1>
				<p class="m3-hero-lead">
					Video production, web design, branding, music production, and digital tools for creators, businesses, and independent artists.
				</p>
				<div style="display: flex; flex-wrap: wrap; gap: 0.85rem;">
					<a href="<?php echo esc_url( home_url( '/services/' ) ); ?>" class="m3-btn m3-btn-primary">OUR SERVICES ›</a>
					<a href="<?php echo esc_url( home_url( '/portfolio/' ) ); ?>" class="m3-btn m3-btn-outline">VIEW WORK ›</a>
				</div>
			</div>

			<div class="m3-hero-media">
				<img src="<?php echo esc_url( $img_dir . 'hero-cinema.jpg' ); ?>" alt="MILEYM3DIA Cinema Production" />
				<div class="m3-hero-caption">
					<span>MILEYM3DIA PRODUCTION</span>
					<span>VIDEO &bull; WEB &bull; SOUND &bull; BRANDING</span>
				</div>
			</div>
		</div>
	</section>

	<!-- PARTNER & WORKFLOW STRIP -->
	<div class="m3-partners">
		<div class="m3-wrap m3-partners-inner">
			<span class="m3-partners-label">TRUSTED BY CREATORS &amp; BRANDS</span>
			<div class="m3-partners-logos">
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

	<!-- 2. WHAT WE DO — CRISP LIGHT CONTRAST SECTION + 4 EQUAL PHOTO CARDS -->
	<section class="m3-section-light">
		<div class="m3-wrap">
			<div class="m3-sec-header">
				<div>
					<span class="m3-eyebrow m3-eyebrow-dark">WHAT WE DO</span>
					<h2 class="m3-h2">CREATE. CAPTURE. ELEVATE.</h2>
					<p style="color: var(--m3-text-dark-sec); max-width: 54ch; margin-top: 0.5rem;">
						A full-service creative studio built to help you bring ideas to life — from visuals and websites to sound, branding, and beyond.
					</p>
				</div>
				<a href="<?php echo esc_url( home_url( '/services/' ) ); ?>" class="m3-btn m3-btn-dark-outline m3-btn-sm">
					EXPLORE ALL SERVICES →
				</a>
			</div>

			<div class="m3-grid-4">
				<a href="<?php echo esc_url( home_url( '/services/' ) ); ?>" class="m3-service-card">
					<img src="<?php echo esc_url( $img_dir . 'hero-cinema.jpg' ); ?>" alt="Video Production" />
					<div class="m3-service-card-content">
						<h3 class="m3-h3">VIDEO<br/>PRODUCTION</h3>
						<span class="m3-arrow-circle">→</span>
					</div>
				</a>

				<a href="<?php echo esc_url( home_url( '/services/' ) ); ?>" class="m3-service-card">
					<img src="<?php echo esc_url( $img_dir . 'card-web.jpg' ); ?>" alt="Web Design" />
					<div class="m3-service-card-content">
						<h3 class="m3-h3">WEB<br/>DESIGN</h3>
						<span class="m3-arrow-circle">→</span>
					</div>
				</a>

				<a href="<?php echo esc_url( home_url( '/services/' ) ); ?>" class="m3-service-card">
					<img src="<?php echo esc_url( $img_dir . 'card-music.jpg' ); ?>" alt="Music Production" />
					<div class="m3-service-card-content">
						<h3 class="m3-h3">MUSIC<br/>PRODUCTION</h3>
						<span class="m3-arrow-circle">→</span>
					</div>
				</a>

				<a href="<?php echo esc_url( home_url( '/services/' ) ); ?>" class="m3-service-card">
					<img src="<?php echo esc_url( $img_dir . 'card-branding.jpg' ); ?>" alt="Branding & Content" />
					<div class="m3-service-card-content">
						<h3 class="m3-h3">BRANDING<br/>&amp; CONTENT</h3>
						<span class="m3-arrow-circle">→</span>
					</div>
				</a>
			</div>
		</div>
	</section>

	<!-- 3. FEATURED WORK — PORTFOLIO SHOWREEL SPLIT -->
	<section class="m3-section-dark">
		<div class="m3-wrap m3-grid-2">
			<div>
				<span class="m3-eyebrow">FEATURED WORK</span>
				<h2 class="m3-h2">REAL PROJECTS.<br/>REAL RESULTS.</h2>
				<p style="color: var(--m3-text-sec); margin: 0.9rem 0 1.65rem; max-width: 44ch;">
					A look at recent projects across commercial video, custom web design, branding, music production, and creator visuals.
				</p>
				<a href="<?php echo esc_url( home_url( '/portfolio/' ) ); ?>" class="m3-btn m3-btn-outline">VIEW FULL PORTFOLIO →</a>
			</div>

			<a href="<?php echo esc_url( home_url( '/portfolio/' ) ); ?>" class="m3-hero-media" style="display: block;">
				<img src="<?php echo esc_url( $img_dir . 'hero-cinema.jpg' ); ?>" alt="Featured Brand Showreel" />
				<div style="position: absolute; inset: 0; z-index: 2; display: grid; place-items: center;">
					<span style="width: 62px; height: 62px; border-radius: 50%; background: rgba(238, 36, 43, 0.92); color: #FFF; display: grid; place-items: center; font-size: 1.15rem; box-shadow: 0 12px 30px rgba(0,0,0,0.5);">▶</span>
				</div>
				<div class="m3-hero-caption">
					<span>BRAND SHOWREEL</span>
					<span>COMMERCIAL &bull; PROMO</span>
				</div>
			</a>
		</div>
	</section>

	<!-- 4. BUILT FOR CREATORS — 3 EQUAL-HEIGHT RESOURCE CARDS -->
	<section class="m3-section-dark">
		<div class="m3-wrap">
			<div class="m3-sec-header">
				<div>
					<span class="m3-eyebrow">BUILT FOR CREATORS</span>
					<h2 class="m3-h2">TOOLS. RESOURCES. COMMUNITY.</h2>
					<p style="color: var(--m3-text-sec); margin-top: 0.45rem;">
						Everything you need to create, learn, download, and grow.
					</p>
				</div>
				<a href="<?php echo esc_url( home_url( '/resources/' ) ); ?>" class="m3-btn m3-btn-outline m3-btn-sm">EXPLORE RESOURCES →</a>
			</div>

			<div class="m3-grid-3">
				<article class="m3-card">
					<div class="m3-card-media">
						<img src="<?php echo esc_url( $img_dir . 'hero-cinema.jpg' ); ?>" alt="Video LUT Pack" />
						<span class="m3-badge"><span class="m3-badge-dot"></span> FREE DOWNLOAD</span>
					</div>
					<div class="m3-card-body">
						<h3 class="m3-card-title">Cinema Color LUT Pack</h3>
						<p class="m3-card-excerpt">12 signature color grading LUTs built for Premiere Pro, DaVinci Resolve, and Final Cut.</p>
						<div class="m3-card-foot">
							<span>PRESETS &amp; LUTS</span>
							<a href="<?php echo esc_url( home_url( '/resources/' ) ); ?>" class="m3-card-link">DOWNLOAD →</a>
						</div>
					</div>
				</article>

				<article class="m3-card">
					<div class="m3-card-media">
						<img src="<?php echo esc_url( $img_dir . 'card-branding.jpg' ); ?>" alt="Creator Templates" />
						<span class="m3-badge"><span class="m3-badge-dot"></span> TEMPLATES</span>
					</div>
					<div class="m3-card-body">
						<h3 class="m3-card-title">Social Reel &amp; Cover Art Kit</h3>
						<p class="m3-card-excerpt">Modular vertical motion frames, YouTube thumbnails, and release cover layouts.</p>
						<div class="m3-card-foot">
							<span>DESIGN KIT</span>
							<a href="<?php echo esc_url( home_url( '/resources/' ) ); ?>" class="m3-card-link">DOWNLOAD →</a>
						</div>
					</div>
				</article>

				<article class="m3-card">
					<div class="m3-card-media">
						<img src="<?php echo esc_url( $img_dir . 'card-music.jpg' ); ?>" alt="Studio Audio Presets" />
						<span class="m3-badge"><span class="m3-badge-dot"></span> CREATOR HUB</span>
					</div>
					<div class="m3-card-body">
						<h3 class="m3-card-title">Vocal Chain &amp; Mix Presets</h3>
						<p class="m3-card-excerpt">Punchy studio vocal chains, drum bus racks, and transition SFX for producers.</p>
						<div class="m3-card-foot">
							<span>AUDIO TOOLS</span>
							<a href="<?php echo esc_url( home_url( '/creator-hub/' ) ); ?>" class="m3-card-link">JOIN HUB →</a>
						</div>
					</div>
				</article>
			</div>
		</div>
	</section>

	<!-- 5. ABOUT SPLIT — CRISP LIGHT CONTRAST SECTION -->
	<section class="m3-section-light">
		<div class="m3-wrap m3-grid-2">
			<div class="m3-hero-media">
				<img src="<?php echo esc_url( $img_dir . 'card-branding.jpg' ); ?>" alt="About MILEYM3DIA" />
			</div>

			<div>
				<span class="m3-eyebrow m3-eyebrow-dark">ABOUT MILEYM3DIA</span>
				<h2 class="m3-h2">MORE THAN A STUDIO.<br/>IT'S A MINDSET.</h2>
				<p style="color: var(--m3-text-dark-sec); margin: 1rem 0;">
					MILEYM3DIA is an independent creative studio focused on helping creators, brands, and businesses bring their ideas to life through high-quality visuals, sound, and digital tools.
				</p>
				<p style="color: var(--m3-text-dark-sec); margin-bottom: 1.65rem;">
					Whether it's a music project, a brand identity, a custom website, or social content — it's all about creating work that stands out and makes an impact.
				</p>
				<a href="<?php echo esc_url( home_url( '/about/' ) ); ?>" class="m3-btn m3-btn-dark-outline">LEARN MORE ›</a>
			</div>
		</div>
	</section>

	<!-- 6. LATEST FROM THE BLOG — 3 EQUAL-HEIGHT ARTICLE CARDS -->
	<section class="m3-section-dark">
		<div class="m3-wrap">
			<div class="m3-sec-header">
				<div>
					<span class="m3-eyebrow">LATEST FROM THE BLOG</span>
					<h2 class="m3-h2">IDEAS. TOOLS. INSIGHTS.</h2>
				</div>
				<a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>" class="m3-btn m3-btn-outline m3-btn-sm">VIEW ALL POSTS →</a>
			</div>

			<div class="m3-grid-3">
				<?php
				$blog_q    = new WP_Query(
					array(
						'post_type'      => 'post',
						'posts_per_page' => 3,
					)
				);
				$fallbacks = array( 'cinema', 'web', 'music' );
				$idx       = 0;

				if ( $blog_q->have_posts() ) :
					while ( $blog_q->have_posts() ) :
						$blog_q->the_post();
						$cats    = get_the_category();
						$img_key = get_post_meta( get_the_ID(), '_m3_card_img_key', true );
						if ( ! $img_key ) {
							$img_key = $fallbacks[ $idx % 3 ];
						}
						$idx++;
						?>
						<article class="m3-card">
							<a href="<?php the_permalink(); ?>" class="m3-card-media">
								<?php if ( has_post_thumbnail() ) : ?>
									<?php the_post_thumbnail( 'medium_large' ); ?>
								<?php else : ?>
									<img src="<?php echo esc_url( m3_hud_card_image( $img_key ) ); ?>" alt="<?php the_title_attribute(); ?>" />
								<?php endif; ?>
								<span class="m3-badge"><?php echo esc_html( ! empty( $cats ) ? $cats[0]->name : 'STUDIO' ); ?></span>
							</a>
							<div class="m3-card-body">
								<h3 class="m3-card-title">
									<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
								</h3>
								<p class="m3-card-excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 22 ) ); ?></p>
								<div class="m3-card-foot">
									<span><?php echo esc_html( get_the_date( 'M j, Y' ) ); ?></span>
									<a href="<?php the_permalink(); ?>" class="m3-card-link">READ →</a>
								</div>
							</div>
						</article>
						<?php
					endwhile;
					wp_reset_postdata();
				endif;
				?>
			</div>
		</div>
	</section>

	<!-- 7. CLOSING CALL TO ACTION -->
	<section class="m3-cta">
		<div class="m3-wrap m3-cta-inner">
			<div>
				<span class="m3-eyebrow">LET'S WORK TOGETHER</span>
				<h2 class="m3-h2">BRING YOUR VISION TO LIFE.</h2>
				<p style="color: var(--m3-text-sec); margin-top: 0.5rem; max-width: 50ch;">
					From one-off projects to long-term collaborations, we're here to help you create, capture, and elevate your ideas.
				</p>
			</div>
			<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="m3-btn m3-btn-primary">GET A QUOTE ›</a>
		</div>
	</section>
</main>

<?php
get_footer();
