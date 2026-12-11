<?php
/**
 * MILEYM3DIA Pro — Front Page Template
 *
 * Implements the 3-Zone Banner-Harmonized Scroll Architecture:
 * - Zone 1 (Studio Red #EE242B): Hero Banner 1 + Editorial White Services Band + Banner 2
 * - Zone 2 (Acid Volt #CCEA08): Banner 3 + Creator Hub & Promo Toolkit (Single Resource Links)
 * - Zone 3 (Cobalt Blue #027DEE): Studio Journal Grid + Banner 4 Closing CTA
 *
 * @package mileym3dia-pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$m3_hero_eyebrow     = get_theme_mod( 'm3_hero_eyebrow', 'Full-Service Creative Media Studio' );
$m3_hero_summary     = get_theme_mod(
	'm3_hero_summary',
	'Video production, custom WordPress web design, brand identity, music production & creator tools.'
);
$m3_services_eyebrow = get_theme_mod( 'm3_services_eyebrow', 'What We Do' );
$m3_services_heading = get_theme_mod( 'm3_services_heading', 'Create. Capture. Elevate.' );
$m3_hub_heading      = get_theme_mod( 'm3_hub_heading', 'Tools. LUT Packs. Templates.' );
$m3_journal_heading  = get_theme_mod( 'm3_journal_heading', 'Ideas. Tools. Insights.' );
$m3_closing_cta_text = get_theme_mod( 'm3_closing_cta_text', 'Ready to bring your next film, website, or brand launch to life?' );
$m3_promo_code       = get_theme_mod( 'm3_promo_code', 'M3FIRST10' );
$m3_promo_headline   = get_theme_mod( 'm3_promo_headline', '10% Off Your First Studio Project' );

$m3_services_url = m3_pro_page_url( 'services' );
$m3_work_url     = m3_pro_page_url( 'portfolio' );
$m3_hub_url      = m3_pro_page_url( 'creator-hub' );
$m3_res_url      = m3_pro_page_url( 'resources' );
$m3_blog_url     = m3_pro_page_url( 'blog' );
$m3_contact_url  = m3_pro_page_url( 'contact' );
?>

<main id="primary">
	<!-- =====================================================================
	     ZONE 1: STUDIO RED (#EE242B) — HERO BANNER, SERVICES & BANNER 2
	     ===================================================================== -->
	<div class="zone-red">
		<div class="m3-banner-stage">
			<img
				src="<?php echo esc_url( m3_pro_banner_url( 1 ) ); ?>"
				alt="<?php esc_attr_e( 'MILEYM3DIA — Create. Capture. Elevate.', 'mileym3dia-pro' ); ?>"
				width="1024"
				height="169"
				fetchpriority="high"
			/>
		</div>

		<div class="m3-banner-bar">
			<div class="m3-container m3-banner-bar-inner">
				<div>
					<span class="m3-eyebrow" style="margin-bottom: 0.25rem;">
						<?php echo wp_kses_post( m3_pro_brand_text( $m3_hero_eyebrow ) ); ?>
					</span>
					<p style="font-size: 0.94rem; color: var(--text-secondary);">
						<?php echo wp_kses_post( m3_pro_brand_text( $m3_hero_summary ) ); ?>
					</p>
				</div>
				<div style="display: flex; flex-wrap: wrap; gap: 0.75rem;">
					<a class="m3-btn m3-btn-red" href="<?php echo esc_url( $m3_services_url ); ?>">
						<?php esc_html_e( 'Our Services ›', 'mileym3dia-pro' ); ?>
					</a>
					<a class="m3-btn m3-btn-ghost" href="<?php echo esc_url( $m3_work_url ); ?>">
						<?php esc_html_e( 'View Portfolio ›', 'mileym3dia-pro' ); ?>
					</a>
				</div>
			</div>
		</div>

		<?php
		get_template_part(
			'template-parts/sprocket-seam',
			null,
			array(
				'left'      => 'MILEYM3DIA STUDIO',
				'highlight' => 'CREATE · CAPTURE · ELEVATE',
				'color'     => 'var(--m3-red)',
			)
		);
		?>

		<!-- Editorial White Contrast Band -->
		<section class="m3-editorial-white" aria-labelledby="home-services-heading">
			<div class="m3-container">
				<div class="m3-sec-head">
					<div>
						<span class="m3-eyebrow"><?php echo wp_kses_post( m3_pro_brand_text( $m3_services_eyebrow ) ); ?></span>
						<h1 id="home-services-heading" class="m3-h2"><?php echo wp_kses_post( m3_pro_brand_text( $m3_services_heading ) ); ?></h1>
					</div>
					<a class="m3-btn m3-btn-dark-outline" href="<?php echo esc_url( $m3_services_url ); ?>">
						<?php esc_html_e( 'Explore Services →', 'mileym3dia-pro' ); ?>
					</a>
				</div>

				<?php
				$m3_home_services = array(
					array(
						'num'   => '01',
						'title' => get_theme_mod( 'm3_svc_1_title', 'Video Production' ),
						'sub'   => get_theme_mod( 'm3_svc_1_sub', 'Commercials, Brand Films & Edits' ),
						'img'   => m3_pro_asset_url( 'images/hero-cinema.jpg' ),
						'href'  => $m3_services_url . '#video-production',
					),
					array(
						'num'   => '02',
						'title' => get_theme_mod( 'm3_svc_2_title', 'Web Design' ),
						'sub'   => get_theme_mod( 'm3_svc_2_sub', 'Custom WordPress & Digital Platforms' ),
						'img'   => m3_pro_asset_url( 'images/card-web.jpg' ),
						'href'  => $m3_services_url . '#web-design',
					),
					array(
						'num'   => '03',
						'title' => get_theme_mod( 'm3_svc_3_title', 'Music & Score' ),
						'sub'   => get_theme_mod( 'm3_svc_3_sub', 'Original Composition, Foley & Mix' ),
						'img'   => m3_pro_asset_url( 'images/card-music.jpg' ),
						'href'  => $m3_services_url . '#music-audio',
					),
					array(
						'num'   => '04',
						'title' => get_theme_mod( 'm3_svc_4_title', 'Branding & Content' ),
						'sub'   => get_theme_mod( 'm3_svc_4_sub', 'Visual Identity, Motion & Launch Kits' ),
						'img'   => m3_pro_asset_url( 'images/card-branding.jpg' ),
						'href'  => $m3_services_url . '#brand-identity',
					),
				);
				?>

				<div class="m3-grid-4">
					<?php foreach ( $m3_home_services as $service_tile ) : ?>
						<a class="m3-service-tile" href="<?php echo esc_url( $service_tile['href'] ); ?>">
							<img
								src="<?php echo esc_url( $service_tile['img'] ); ?>"
								alt="<?php echo esc_attr( $service_tile['title'] ); ?>"
								loading="lazy"
							/>
							<div style="position: relative; z-index: 2; margin-bottom: auto;">
								<span class="m3-pill"><?php echo esc_html( $service_tile['num'] ); ?></span>
							</div>
							<div class="m3-service-tile-inner">
								<div>
									<h2 class="m3-h3"><?php echo esc_html( $service_tile['title'] ); ?></h2>
									<p style="font-size: 0.8rem; color: rgba(255,255,255,0.75); margin-top: 0.2rem;">
										<?php echo esc_html( $service_tile['sub'] ); ?>
									</p>
								</div>
								<span class="m3-tile-arrow" aria-hidden="true">→</span>
							</div>
						</a>
					<?php endforeach; ?>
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
	</div>

	<?php
	get_template_part(
		'template-parts/sprocket-seam',
		null,
		array(
			'left'      => 'CREATOR TOOLKIT & MEMBER PERKS',
			'highlight' => 'FIRST PROJECT CODE: ' . $m3_promo_code,
			'color'     => 'var(--m3-volt)',
		)
	);
	?>

	<!-- =====================================================================
	     ZONE 2: ACID VOLT (#CCEA08) — CREATOR HUB & TOOLKIT
	     ===================================================================== -->
	<div class="zone-volt">
		<div class="m3-banner-stage">
			<img
				src="<?php echo esc_url( m3_pro_banner_url( 3 ) ); ?>"
				alt="<?php esc_attr_e( 'Big Ideas. Bold Content. Real Impact.', 'mileym3dia-pro' ); ?>"
				width="1024"
				height="162"
				loading="lazy"
			/>
		</div>

		<section class="m3-section" aria-labelledby="home-hub-heading">
			<div class="m3-container">
				<div class="m3-sec-head">
					<div>
						<span class="m3-eyebrow"><?php esc_html_e( 'Creator Hub & Downloads', 'mileym3dia-pro' ); ?></span>
						<h2 id="home-hub-heading" class="m3-h2"><?php echo wp_kses_post( m3_pro_brand_text( $m3_hub_heading ) ); ?></h2>
					</div>
					<div style="display: flex; flex-wrap: wrap; gap: 0.65rem;">
						<a class="m3-btn m3-btn-ghost" href="<?php echo esc_url( $m3_res_url ); ?>">
							<?php esc_html_e( 'All Resources →', 'mileym3dia-pro' ); ?>
						</a>
						<a class="m3-btn m3-btn-volt" href="<?php echo esc_url( $m3_hub_url ); ?>">
							<?php esc_html_e( 'Creator Hub ›', 'mileym3dia-pro' ); ?>
						</a>
					</div>
				</div>

				<?php
				$m3_hub_query = new WP_Query(
					array(
						'post_type'           => 'm3_resource',
						'post_status'         => 'publish',
						'posts_per_page'      => 2,
						'orderby'             => 'ID',
						'order'               => 'ASC',
						'ignore_sticky_posts' => true,
					)
				);
				?>

				<div class="m3-grid-3">
					<?php
					if ( $m3_hub_query->have_posts() ) :
						$r_idx = 0;
						while ( $m3_hub_query->have_posts() ) :
							$m3_hub_query->the_post();
							$r_id     = get_the_ID();
							$r_badge  = get_post_meta( $r_id, '_m3_resource_badge', true );
							$r_format = get_post_meta( $r_id, '_m3_resource_format', true );
							if ( empty( $r_badge ) ) {
								$r_badge = __( 'Creator Tool', 'mileym3dia-pro' );
							}
							if ( empty( $r_format ) ) {
								$r_format = __( 'Instant Access', 'mileym3dia-pro' );
							}
							?>
							<article class="m3-card">
								<a class="m3-card-media" href="<?php the_permalink(); ?>">
									<img
										src="<?php echo esc_url( m3_pro_card_image_url( $r_id, $r_idx ) ); ?>"
										alt="<?php the_title_attribute(); ?>"
										loading="lazy"
									/>
									<span class="m3-pill"><?php echo esc_html( $r_badge ); ?></span>
								</a>
								<div class="m3-card-body">
									<h3 class="m3-card-heading">
										<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
									</h3>
									<p class="m3-card-excerpt"><?php echo wp_kses_post( m3_pro_brand_text( wp_strip_all_tags( get_the_excerpt() ) ) ); ?></p>
									<div class="m3-card-foot">
										<span><?php echo esc_html( $r_format ); ?></span>
										<a class="m3-card-action" href="<?php the_permalink(); ?>">
											<?php esc_html_e( 'Open Item →', 'mileym3dia-pro' ); ?>
										</a>
									</div>
								</div>
							</article>
							<?php
							$r_idx++;
						endwhile;
						wp_reset_postdata();
					endif;

					$m3_promo_link = m3_pro_page_url( 'contact', array( 'promo' => $m3_promo_code ) );
					?>

					<!-- Harmonized 3rd Card: First-Project Studio Offer -->
					<article class="m3-card">
						<a class="m3-card-media" href="<?php echo esc_url( $m3_promo_link ); ?>">
							<img
								src="<?php echo esc_url( m3_pro_asset_url( 'images/card-web.jpg' ) ); ?>"
								alt="<?php echo esc_attr( $m3_promo_code ); ?>"
								loading="lazy"
							/>
							<span class="m3-pill"><?php echo esc_html( $m3_promo_code ); ?></span>
						</a>
						<div class="m3-card-body">
							<h3 class="m3-card-heading">
								<a href="<?php echo esc_url( $m3_promo_link ); ?>">
									<?php echo esc_html( $m3_promo_headline ); ?>
								</a>
							</h3>
							<p class="m3-card-excerpt">
								<?php esc_html_e( 'Book your first commercial video shoot, custom WordPress build, or brand identity package with your new-client studio credit.', 'mileym3dia-pro' ); ?>
							</p>
							<div class="m3-card-foot">
								<span><?php echo esc_html( 'CODE: ' . $m3_promo_code ); ?></span>
								<a class="m3-card-action" href="<?php echo esc_url( $m3_promo_link ); ?>">
									<?php esc_html_e( 'Claim Offer →', 'mileym3dia-pro' ); ?>
								</a>
							</div>
						</div>
					</article>
				</div>
			</div>
		</section>
	</div>

	<?php
	get_template_part(
		'template-parts/sprocket-seam',
		null,
		array(
			'left'      => 'STUDIO JOURNAL',
			'highlight' => 'IDEAS · TOOLS · INSIGHTS',
			'color'     => 'var(--m3-blue)',
		)
	);
	?>

	<!-- =====================================================================
	     ZONE 3: COBALT BLUE (#027DEE) — STUDIO JOURNAL & CLOSING VISION BANNER
	     ===================================================================== -->
	<div class="zone-blue">
		<section class="m3-section m3-section-blue-bg" aria-labelledby="home-journal-heading">
			<div class="m3-container">
				<div class="m3-sec-head">
					<div>
						<span class="m3-eyebrow"><?php esc_html_e( 'Blog & Guides', 'mileym3dia-pro' ); ?></span>
						<h2 id="home-journal-heading" class="m3-h2"><?php echo wp_kses_post( m3_pro_brand_text( $m3_journal_heading ) ); ?></h2>
					</div>
					<a class="m3-btn m3-btn-ghost" href="<?php echo esc_url( $m3_blog_url ); ?>">
						<?php esc_html_e( 'View All Articles →', 'mileym3dia-pro' ); ?>
					</a>
				</div>

				<?php
				$m3_blog_query = new WP_Query(
					array(
						'post_type'           => 'post',
						'post_status'         => 'publish',
						'posts_per_page'      => 3,
						'ignore_sticky_posts' => true,
					)
				);
				?>

				<div class="m3-grid-3">
					<?php
					if ( $m3_blog_query->have_posts() ) :
						$b_idx = 0;
						while ( $m3_blog_query->have_posts() ) :
							$m3_blog_query->the_post();
							$b_id   = get_the_ID();
							$b_cats = get_the_category( $b_id );
							$b_cat  = ! empty( $b_cats ) ? $b_cats[0]->name : __( 'Article', 'mileym3dia-pro' );
							?>
							<article <?php post_class( 'm3-card' ); ?>>
								<a class="m3-card-media" href="<?php the_permalink(); ?>">
									<img
										src="<?php echo esc_url( m3_pro_card_image_url( $b_id, $b_idx ) ); ?>"
										alt="<?php the_title_attribute(); ?>"
										loading="lazy"
									/>
									<span class="m3-pill"><?php echo esc_html( $b_cat ); ?></span>
								</a>
								<div class="m3-card-body">
									<h3 class="m3-card-heading">
										<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
									</h3>
									<p class="m3-card-excerpt"><?php echo wp_kses_post( m3_pro_brand_text( wp_strip_all_tags( get_the_excerpt() ) ) ); ?></p>
									<div class="m3-card-foot">
										<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
											<?php echo esc_html( get_the_date( 'M j, Y' ) ); ?>
										</time>
										<a class="m3-card-action" href="<?php the_permalink(); ?>">
											<?php esc_html_e( 'Read →', 'mileym3dia-pro' ); ?>
										</a>
									</div>
								</div>
							</article>
							<?php
							$b_idx++;
						endwhile;
						wp_reset_postdata();
					endif;
					?>
				</div>
			</div>
		</section>

		<div class="m3-banner-stage">
			<img
				src="<?php echo esc_url( m3_pro_banner_url( 4 ) ); ?>"
				alt="<?php esc_attr_e( 'Your Vision. Our Creation. Limitless Possibilities.', 'mileym3dia-pro' ); ?>"
				width="1024"
				height="169"
				loading="lazy"
			/>
		</div>

		<div class="m3-banner-bar" style="background: #060912; border-bottom: none;">
			<div class="m3-container m3-banner-bar-inner">
				<div>
					<span class="m3-eyebrow" style="margin-bottom: 0.2rem;">
						<?php esc_html_e( "Let's Work Together", 'mileym3dia-pro' ); ?>
					</span>
					<p style="font-weight: 700; font-size: 1.05rem;">
						<?php echo wp_kses_post( m3_pro_brand_text( $m3_closing_cta_text ) ); ?>
					</p>
				</div>
				<div style="display: flex; flex-wrap: wrap; gap: 0.75rem;">
					<a class="m3-btn m3-btn-blue" href="<?php echo esc_url( $m3_contact_url ); ?>">
						<?php esc_html_e( 'Start Your Project ›', 'mileym3dia-pro' ); ?>
					</a>
					<a class="m3-btn m3-btn-red" href="<?php echo esc_url( m3_pro_page_url( 'contact', array( 'promo' => $m3_promo_code ) ) ); ?>">
						<?php
						/* translators: %s: active promo code */
						printf( esc_html__( 'Use Code %s ›', 'mileym3dia-pro' ), esc_html( $m3_promo_code ) );
						?>
					</a>
				</div>
			</div>
		</div>
	</div>
</main>

<?php
get_footer();
