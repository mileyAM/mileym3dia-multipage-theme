<?php
/**
 * Front Page — Cohesive Studio Flagship Layout with 3 Multi-Hero Configurations
 * (Full-Bleed Cinema Hero set as default, switchable in WordPress Customizer)
 *
 * @package mileym3dia-hud
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$m3_hero_variant = get_theme_mod( 'm3_hero_variant', 'fullbleed' );
if ( isset( $_GET['hero'] ) ) {
	$req_hero = sanitize_key( wp_unslash( $_GET['hero'] ) );
	if ( in_array( $req_hero, array( 'fullbleed', 'split', 'centered' ), true ) ) {
		$m3_hero_variant = $req_hero;
	}
}

$m3_hero_eyebrow = get_theme_mod( 'm3_hero_eyebrow', 'CREATIVE STUDIO' );
$m3_line_1       = get_theme_mod( 'm3_hero_line_1', 'WE CREATE' );
$m3_line_2       = get_theme_mod( 'm3_hero_line_2', 'VISUALS THAT' );
$m3_line_3_pre   = get_theme_mod( 'm3_hero_line_3_prefix', 'HIT' );
$m3_line_3_acc   = get_theme_mod( 'm3_hero_line_3_accent', 'DIFFERENT.' );
$m3_hero_lead    = get_theme_mod(
	'm3_hero_lead',
	'Video production, web design, branding, music production, and digital tools for creators, businesses, and independent artists.'
);
$m3_hero_btn_1   = get_theme_mod( 'm3_hero_btn_1', 'OUR SERVICES ›' );
$m3_hero_btn_2   = get_theme_mod( 'm3_hero_btn_2', 'VIEW WORK ›' );

$m3_services_url = m3_hud_page_url( 'services' );
$m3_work_url     = m3_hud_page_url( 'portfolio' );
$m3_res_url      = m3_hud_page_url( 'resources' );
$m3_about_url    = m3_hud_page_url( 'about' );
$m3_blog_url     = m3_hud_page_url( 'blog' );
$m3_contact_url  = m3_hud_page_url( 'contact' );

$m3_partners_lbl = get_theme_mod( 'm3_partners_label', 'TRUSTED BY CREATORS & BRANDS' );
$m3_partners_raw = get_theme_mod( 'm3_partners_list', 'SONY, Adobe, DJI, RØDE, GoPro, Splice, Ableton, YouTube' );
$m3_partners     = array_filter( array_map( 'trim', explode( ',', (string) $m3_partners_raw ) ) );
?>

<main id="primary">
	<!-- =====================================================================
	     1. MULTI-HERO SECTION (DEFAULT: FULL-BLEED CINEMA HERO)
	     ===================================================================== -->
	<?php if ( 'split' === $m3_hero_variant ) : ?>
		<section class="m3-hero" data-hero-variant="split">
			<div class="m3-wrap m3-hero-grid">
				<div>
					<span class="m3-eyebrow"><?php echo wp_kses_post( m3_hud_brand_text( $m3_hero_eyebrow ) ); ?></span>
					<h1 class="m3-h1">
						<?php echo esc_html( $m3_line_1 ); ?><br />
						<?php echo esc_html( $m3_line_2 ); ?><br />
						<?php echo esc_html( $m3_line_3_pre ); ?> <span class="m3-accent-red"><?php echo esc_html( $m3_line_3_acc ); ?></span>
					</h1>
					<p class="m3-hero-lead"><?php echo wp_kses_post( m3_hud_brand_text( $m3_hero_lead ) ); ?></p>
					<div style="display: flex; flex-wrap: wrap; gap: 0.85rem;">
						<a href="<?php echo esc_url( $m3_services_url ); ?>" class="m3-btn m3-btn-primary"><?php echo esc_html( $m3_hero_btn_1 ); ?></a>
						<a href="<?php echo esc_url( $m3_work_url ); ?>" class="m3-btn m3-btn-outline"><?php echo esc_html( $m3_hero_btn_2 ); ?></a>
					</div>
				</div>

				<div class="m3-hero-media">
					<img src="<?php echo esc_url( m3_hud_hero_image_url( false ) ); ?>" alt="<?php esc_attr_e( 'MILEYM3DIA Cinema Production', 'mileym3dia-hud' ); ?>" fetchpriority="high" />
					<div class="m3-hero-caption">
						<span><?php echo wp_kses_post( m3_hud_brand_text( 'MILEYM3DIA PRODUCTION' ) ); ?></span>
						<span>VIDEO &bull; WEB &bull; SOUND &bull; BRANDING</span>
					</div>
				</div>
			</div>
		</section>

	<?php elseif ( 'centered' === $m3_hero_variant ) : ?>
		<section class="m3-hero-centered" data-hero-variant="centered">
			<div class="m3-wrap">
				<div class="m3-hero-centered-copy">
					<span class="m3-eyebrow"><?php echo wp_kses_post( m3_hud_brand_text( $m3_hero_eyebrow ) ); ?></span>
					<h1 class="m3-h1">
						<?php echo esc_html( $m3_line_1 . ' ' . $m3_line_2 ); ?><br />
						<?php echo esc_html( $m3_line_3_pre ); ?> <span class="m3-accent-red"><?php echo esc_html( $m3_line_3_acc ); ?></span>
					</h1>
					<p class="m3-hero-lead"><?php echo wp_kses_post( m3_hud_brand_text( $m3_hero_lead ) ); ?></p>
					<div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 0.85rem;">
						<a href="<?php echo esc_url( $m3_services_url ); ?>" class="m3-btn m3-btn-primary"><?php echo esc_html( $m3_hero_btn_1 ); ?></a>
						<a href="<?php echo esc_url( $m3_work_url ); ?>" class="m3-btn m3-btn-outline"><?php echo esc_html( $m3_hero_btn_2 ); ?></a>
					</div>
				</div>

				<div class="m3-hero-stage-wide">
					<img src="<?php echo esc_url( m3_hud_hero_image_url( true ) ); ?>" alt="<?php esc_attr_e( 'MILEYM3DIA Cinema Stage', 'mileym3dia-hud' ); ?>" fetchpriority="high" />
					<div class="m3-hero-caption">
						<span><?php echo wp_kses_post( m3_hud_brand_text( 'MILEYM3DIA STUDIO' ) ); ?></span>
						<span>CREATE &bull; CAPTURE &bull; ELEVATE</span>
					</div>
				</div>
			</div>
		</section>

	<?php else : ?>
		<!-- DEFAULT: FULL-BLEED CINEMA HERO -->
		<section class="m3-hero-fullbleed" data-hero-variant="fullbleed">
			<div class="m3-hero-fullbleed-bg">
				<img src="<?php echo esc_url( m3_hud_hero_image_url( true ) ); ?>" alt="<?php esc_attr_e( 'MILEYM3DIA Cinema Production', 'mileym3dia-hud' ); ?>" fetchpriority="high" />
			</div>

			<div class="m3-wrap m3-hero-fullbleed-content">
				<div class="m3-hero-fullbleed-copy">
					<span class="m3-eyebrow"><?php echo wp_kses_post( m3_hud_brand_text( $m3_hero_eyebrow ) ); ?></span>
					<h1 class="m3-h1">
						<?php echo esc_html( $m3_line_1 ); ?><br />
						<?php echo esc_html( $m3_line_2 ); ?><br />
						<?php echo esc_html( $m3_line_3_pre ); ?> <span class="m3-accent-red"><?php echo esc_html( $m3_line_3_acc ); ?></span>
					</h1>
					<p class="m3-hero-lead"><?php echo wp_kses_post( m3_hud_brand_text( $m3_hero_lead ) ); ?></p>
					<div style="display: flex; flex-wrap: wrap; gap: 0.85rem;">
						<a href="<?php echo esc_url( $m3_services_url ); ?>" class="m3-btn m3-btn-primary"><?php echo esc_html( $m3_hero_btn_1 ); ?></a>
						<a href="<?php echo esc_url( $m3_work_url ); ?>" class="m3-btn m3-btn-outline"><?php echo esc_html( $m3_hero_btn_2 ); ?></a>
					</div>
				</div>
			</div>

			<div class="m3-hero-bar">
				<div class="m3-wrap m3-hero-bar-grid">
					<div class="m3-hero-bar-item">
						<span class="m3-hero-bar-kicker"><?php echo esc_html( get_theme_mod( 'm3_hero_stat_1_label', '01 · FILM & VIDEO' ) ); ?></span>
						<span class="m3-hero-bar-val"><?php echo esc_html( get_theme_mod( 'm3_hero_stat_1_val', '4K Commercial & Music Visuals' ) ); ?></span>
					</div>
					<div class="m3-hero-bar-item">
						<span class="m3-hero-bar-kicker"><?php echo esc_html( get_theme_mod( 'm3_hero_stat_2_label', '02 · WEB & DIGITAL' ) ); ?></span>
						<span class="m3-hero-bar-val"><?php echo esc_html( get_theme_mod( 'm3_hero_stat_2_val', 'Custom WordPress Platforms' ) ); ?></span>
					</div>
					<div class="m3-hero-bar-item">
						<span class="m3-hero-bar-kicker"><?php echo esc_html( get_theme_mod( 'm3_hero_stat_3_label', '03 · SOUND & BRAND' ) ); ?></span>
						<span class="m3-hero-bar-val"><?php echo esc_html( get_theme_mod( 'm3_hero_stat_3_val', 'Original Audio, Identity & Tools' ) ); ?></span>
					</div>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<!-- PARTNER & WORKFLOW STRIP -->
	<?php if ( ! empty( $m3_partners ) ) : ?>
		<div class="m3-partners">
			<div class="m3-wrap m3-partners-inner">
				<span class="m3-partners-label"><?php echo esc_html( $m3_partners_lbl ); ?></span>
				<div class="m3-partners-logos">
					<?php foreach ( $m3_partners as $p_item ) : ?>
						<span><?php echo esc_html( $p_item ); ?></span>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	<?php endif; ?>

	<!-- 2. WHAT WE DO — CRISP LIGHT CONTRAST SECTION + 4 TALL PORTRAIT SERVICE TILES -->
	<section class="m3-section-light">
		<div class="m3-wrap">
			<div class="m3-sec-header">
				<div>
					<span class="m3-eyebrow m3-eyebrow-dark"><?php esc_html_e( 'WHAT WE DO', 'mileym3dia-hud' ); ?></span>
					<h2 class="m3-h2"><?php echo esc_html( get_theme_mod( 'm3_services_heading', 'CREATE. CAPTURE. ELEVATE.' ) ); ?></h2>
					<p style="color: var(--m3-text-dark-sec); max-width: 54ch; margin-top: 0.5rem;">
						<?php echo wp_kses_post( m3_hud_brand_text( get_theme_mod( 'm3_services_sub', 'A full-service creative studio built to help you bring ideas to life — from visuals and websites to sound, branding, and beyond.' ) ) ); ?>
					</p>
				</div>
				<a href="<?php echo esc_url( $m3_services_url ); ?>" class="m3-btn m3-btn-dark-outline m3-btn-sm">
					<?php esc_html_e( 'EXPLORE ALL SERVICES →', 'mileym3dia-hud' ); ?>
				</a>
			</div>

			<?php
			$m3_tiles = array(
				array( get_theme_mod( 'm3_svc_1_title', 'VIDEO PRODUCTION' ), 'cinema', '#video-production' ),
				array( get_theme_mod( 'm3_svc_2_title', 'WEB DESIGN' ), 'web', '#web-design' ),
				array( get_theme_mod( 'm3_svc_3_title', 'MUSIC PRODUCTION' ), 'music', '#music-production' ),
				array( get_theme_mod( 'm3_svc_4_title', 'BRANDING & CONTENT' ), 'branding', '#branding-design' ),
			);
			?>
			<div class="m3-grid-4">
				<?php foreach ( $m3_tiles as $tile ) : ?>
					<a href="<?php echo esc_url( $m3_services_url . $tile[2] ); ?>" class="m3-service-card">
						<img src="<?php echo esc_url( m3_hud_card_image( $tile[1] ) ); ?>" alt="<?php echo esc_attr( $tile[0] ); ?>" loading="lazy" />
						<div class="m3-service-card-content">
							<h3 class="m3-h3"><?php echo esc_html( $tile[0] ); ?></h3>
							<span class="m3-arrow-circle" aria-hidden="true">→</span>
						</div>
					</a>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<!-- 3. FEATURED WORK — PORTFOLIO SHOWREEL SPLIT -->
	<section class="m3-section-dark">
		<div class="m3-wrap m3-grid-2">
			<div>
				<span class="m3-eyebrow"><?php esc_html_e( 'FEATURED WORK', 'mileym3dia-hud' ); ?></span>
				<h2 class="m3-h2"><?php echo esc_html( get_theme_mod( 'm3_work_heading', 'REAL PROJECTS. REAL RESULTS.' ) ); ?></h2>
				<p style="color: var(--m3-text-sec); margin: 0.9rem 0 1.65rem; max-width: 44ch;">
					<?php echo wp_kses_post( m3_hud_brand_text( get_theme_mod( 'm3_work_sub', 'A look at recent projects across commercial video, custom web design, branding, music production, and creator visuals.' ) ) ); ?>
				</p>
				<a href="<?php echo esc_url( $m3_work_url ); ?>" class="m3-btn m3-btn-outline">
					<?php esc_html_e( 'VIEW FULL PORTFOLIO →', 'mileym3dia-hud' ); ?>
				</a>
			</div>

			<a href="<?php echo esc_url( $m3_work_url ); ?>" class="m3-hero-media" style="display: block;">
				<img src="<?php echo esc_url( m3_hud_card_image( 'cinema' ) ); ?>" alt="<?php esc_attr_e( 'Featured Brand Showreel', 'mileym3dia-hud' ); ?>" loading="lazy" />
				<div style="position: absolute; inset: 0; z-index: 2; display: grid; place-items: center;">
					<span style="width: 62px; height: 62px; border-radius: 50%; background: rgba(238, 36, 43, 0.92); color: #FFF; display: grid; place-items: center; font-size: 1.15rem; box-shadow: 0 12px 30px rgba(0,0,0,0.5);">▶</span>
				</div>
				<div class="m3-hero-caption">
					<span><?php echo wp_kses_post( m3_hud_brand_text( 'MILEYM3DIA SHOWREEL' ) ); ?></span>
					<span>COMMERCIAL &bull; PROMO</span>
				</div>
			</a>
		</div>
	</section>

	<!-- 4. BUILT FOR CREATORS — 3 EQUAL-HEIGHT RESOURCE CARDS (OPEN SINGLE ITEM PAGE) -->
	<section class="m3-section-dark">
		<div class="m3-wrap">
			<div class="m3-sec-header">
				<div>
					<span class="m3-eyebrow"><?php esc_html_e( 'BUILT FOR CREATORS', 'mileym3dia-hud' ); ?></span>
					<h2 class="m3-h2"><?php echo esc_html( get_theme_mod( 'm3_tools_heading', 'TOOLS. RESOURCES. COMMUNITY.' ) ); ?></h2>
					<p style="color: var(--m3-text-sec); margin-top: 0.45rem;">
						<?php echo wp_kses_post( m3_hud_brand_text( get_theme_mod( 'm3_tools_sub', 'Everything you need to create, learn, download, and grow.' ) ) ); ?>
					</p>
				</div>
				<a href="<?php echo esc_url( $m3_res_url ); ?>" class="m3-btn m3-btn-outline m3-btn-sm">
					<?php esc_html_e( 'EXPLORE RESOURCES →', 'mileym3dia-hud' ); ?>
				</a>
			</div>

			<?php
			$m3_res_q = new WP_Query(
				array(
					'post_type'           => 'm3_resource',
					'post_status'         => 'publish',
					'posts_per_page'      => 3,
					'orderby'             => 'ID',
					'order'               => 'ASC',
					'ignore_sticky_posts' => true,
				)
			);
			?>

			<div class="m3-grid-3">
				<?php
				if ( $m3_res_q->have_posts() ) :
					$r_idx = 0;
					while ( $m3_res_q->have_posts() ) :
						$m3_res_q->the_post();
						$rid      = get_the_ID();
						$r_badge  = get_post_meta( $rid, '_m3_resource_badge', true );
						$r_format = get_post_meta( $rid, '_m3_resource_format', true );
						$r_terms  = get_the_terms( $rid, 'resource_type' );
						$r_cat    = ( is_array( $r_terms ) && ! empty( $r_terms ) ) ? $r_terms[0]->name : __( 'RESOURCE', 'mileym3dia-hud' );
						?>
						<article class="m3-card">
							<a href="<?php the_permalink(); ?>" class="m3-card-media">
								<img src="<?php echo esc_url( m3_hud_card_image( $rid, $r_idx ) ); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy" />
								<span class="m3-badge"><span class="m3-badge-dot"></span> <?php echo esc_html( $r_badge ? $r_badge : $r_cat ); ?></span>
							</a>
							<div class="m3-card-body">
								<h3 class="m3-card-title">
									<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
								</h3>
								<p class="m3-card-excerpt"><?php echo wp_kses_post( m3_hud_brand_text( wp_strip_all_tags( get_the_excerpt() ) ) ); ?></p>
								<?php if ( ! empty( $r_format ) ) : ?>
									<div class="m3-tool-spec-strip"><?php echo esc_html( $r_format ); ?></div>
								<?php endif; ?>
								<div class="m3-card-foot">
									<span><?php echo esc_html( $r_cat ); ?></span>
									<a href="<?php the_permalink(); ?>" class="m3-card-link"><?php esc_html_e( 'OPEN ITEM →', 'mileym3dia-hud' ); ?></a>
								</div>
							</div>
						</article>
						<?php
						$r_idx++;
					endwhile;
					wp_reset_postdata();
				endif;
				?>
			</div>
		</div>
	</section>

	<!-- 5. ABOUT SPLIT — CRISP LIGHT CONTRAST SECTION -->
	<section class="m3-section-light">
		<div class="m3-wrap m3-grid-2">
			<div class="m3-hero-media">
				<img src="<?php echo esc_url( m3_hud_card_image( 'branding' ) ); ?>" alt="<?php esc_attr_e( 'About MILEYM3DIA', 'mileym3dia-hud' ); ?>" loading="lazy" />
			</div>

			<div>
				<span class="m3-eyebrow m3-eyebrow-dark"><?php echo wp_kses_post( m3_hud_brand_text( 'ABOUT MILEYM3DIA' ) ); ?></span>
				<h2 class="m3-h2">MORE THAN A STUDIO.<br />IT'S A MINDSET.</h2>
				<p style="color: var(--m3-text-dark-sec); margin: 1rem 0;">
					<?php echo wp_kses_post( m3_hud_brand_text( 'MILEYM3DIA is an independent creative studio focused on helping creators, brands, and businesses bring their ideas to life through high-quality visuals, sound, and digital tools.' ) ); ?>
				</p>
				<p style="color: var(--m3-text-dark-sec); margin-bottom: 1.65rem;">
					<?php esc_html_e( "Whether it's a music project, a brand identity, a custom website, or social content — it's all about creating work that stands out and makes an impact.", 'mileym3dia-hud' ); ?>
				</p>
				<a href="<?php echo esc_url( $m3_about_url ); ?>" class="m3-btn m3-btn-dark-outline"><?php esc_html_e( 'LEARN MORE ›', 'mileym3dia-hud' ); ?></a>
			</div>
		</div>
	</section>

	<!-- 6. LATEST FROM THE BLOG — 3 EQUAL-HEIGHT ARTICLE CARDS -->
	<section class="m3-section-dark">
		<div class="m3-wrap">
			<div class="m3-sec-header">
				<div>
					<span class="m3-eyebrow"><?php esc_html_e( 'LATEST FROM THE BLOG', 'mileym3dia-hud' ); ?></span>
					<h2 class="m3-h2"><?php esc_html_e( 'IDEAS. TOOLS. INSIGHTS.', 'mileym3dia-hud' ); ?></h2>
				</div>
				<a href="<?php echo esc_url( $m3_blog_url ); ?>" class="m3-btn m3-btn-outline m3-btn-sm"><?php esc_html_e( 'VIEW ALL POSTS →', 'mileym3dia-hud' ); ?></a>
			</div>

			<div class="m3-grid-3">
				<?php
				$blog_q = new WP_Query(
					array(
						'post_type'           => 'post',
						'post_status'         => 'publish',
						'posts_per_page'      => 3,
						'ignore_sticky_posts' => true,
					)
				);
				$idx = 0;

				if ( $blog_q->have_posts() ) :
					while ( $blog_q->have_posts() ) :
						$blog_q->the_post();
						$bid  = get_the_ID();
						$cats = get_the_category( $bid );
						?>
						<article class="m3-card">
							<a href="<?php the_permalink(); ?>" class="m3-card-media">
								<img src="<?php echo esc_url( m3_hud_card_image( $bid, $idx ) ); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy" />
								<span class="m3-badge"><?php echo esc_html( ! empty( $cats ) ? $cats[0]->name : 'STUDIO' ); ?></span>
							</a>
							<div class="m3-card-body">
								<h3 class="m3-card-title">
									<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
								</h3>
								<p class="m3-card-excerpt"><?php echo wp_kses_post( m3_hud_brand_text( wp_trim_words( wp_strip_all_tags( get_the_excerpt() ), 22 ) ) ); ?></p>
								<div class="m3-card-foot">
									<span><?php echo esc_html( get_the_date( 'M j, Y' ) ); ?></span>
									<a href="<?php the_permalink(); ?>" class="m3-card-link"><?php esc_html_e( 'READ →', 'mileym3dia-hud' ); ?></a>
								</div>
							</div>
						</article>
						<?php
						$idx++;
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
				<span class="m3-eyebrow"><?php esc_html_e( "LET'S WORK TOGETHER", 'mileym3dia-hud' ); ?></span>
				<h2 class="m3-h2"><?php echo esc_html( get_theme_mod( 'm3_cta_heading', 'BRING YOUR VISION TO LIFE.' ) ); ?></h2>
				<p style="color: var(--m3-text-sec); margin-top: 0.5rem; max-width: 50ch;">
					<?php echo wp_kses_post( m3_hud_brand_text( get_theme_mod( 'm3_cta_sub', "From one-off projects to long-term collaborations, we're here to help you create, capture, and elevate your ideas." ) ) ); ?>
				</p>
			</div>
			<a href="<?php echo esc_url( $m3_contact_url ); ?>" class="m3-btn m3-btn-primary"><?php esc_html_e( 'GET A QUOTE ›', 'mileym3dia-hud' ); ?></a>
		</div>
	</section>
</main>

<?php
get_footer();
