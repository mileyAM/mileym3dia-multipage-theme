<?php
/**
 * Clean 5-Column Studio Footer — Standalone M3 Mark, Dynamic Permalinks & Red-3 Wordmark Rule
 *
 * @package mileym3dia-hud
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$m3_email    = get_theme_mod( 'm3_studio_email', 'hello@mileym3dia.com' );
$m3_location = get_theme_mod( 'm3_studio_location', 'Telford, PA • Available Worldwide' );
$m3_hours    = get_theme_mod( 'm3_studio_hours', 'Mon–Fri • Replies within 24 hours' );
$m3_blurb    = get_theme_mod(
	'm3_footer_blurb',
	'Video production, web design, branding, music production, and digital tools for creators, businesses, and independent artists.'
);

$m3_socials = array_filter(
	array(
		'YouTube'   => get_theme_mod( 'm3_social_youtube', '' ),
		'Instagram' => get_theme_mod( 'm3_social_instagram', '' ),
		'TikTok'    => get_theme_mod( 'm3_social_tiktok', '' ),
		'GitHub'    => get_theme_mod( 'm3_social_github', '' ),
	)
);
?>
<footer class="m3-footer" role="contentinfo">
	<div class="m3-wrap">
		<div class="m3-footer-grid">
			<div>
				<div style="margin-bottom: 0.9rem;">
					<?php m3_hud_render_brand(); ?>
				</div>
				<div style="font-size: 0.72rem; font-weight: 700; letter-spacing: 0.16em; text-transform: uppercase; color: var(--m3-text-muted); margin-bottom: 0.7rem;">
					<?php esc_html_e( 'CREATE. CAPTURE. ELEVATE.', 'mileym3dia-hud' ); ?>
				</div>
				<p style="font-size: 0.88rem; color: var(--m3-text-sec); max-width: 30ch;">
					<?php echo wp_kses_post( m3_hud_brand_text( $m3_blurb ) ); ?>
				</p>
			</div>

			<div class="m3-footer-col">
				<h4><?php esc_html_e( 'Quick Links', 'mileym3dia-hud' ); ?></h4>
				<?php if ( has_nav_menu( 'footer_quick' ) ) : ?>
					<?php
					wp_nav_menu(
						array(
							'theme_location' => 'footer_quick',
							'container'      => false,
							'depth'          => 1,
						)
					);
					?>
				<?php else : ?>
					<ul>
						<li><a href="<?php echo esc_url( m3_hud_page_url( 'home' ) ); ?>"><?php esc_html_e( 'Home', 'mileym3dia-hud' ); ?></a></li>
						<li><a href="<?php echo esc_url( m3_hud_page_url( 'about' ) ); ?>"><?php esc_html_e( 'About', 'mileym3dia-hud' ); ?></a></li>
						<li><a href="<?php echo esc_url( m3_hud_page_url( 'services' ) ); ?>"><?php esc_html_e( 'Services', 'mileym3dia-hud' ); ?></a></li>
						<li><a href="<?php echo esc_url( m3_hud_page_url( 'portfolio' ) ); ?>"><?php esc_html_e( 'Portfolio', 'mileym3dia-hud' ); ?></a></li>
						<li><a href="<?php echo esc_url( m3_hud_page_url( 'blog' ) ); ?>"><?php esc_html_e( 'Blog', 'mileym3dia-hud' ); ?></a></li>
					</ul>
				<?php endif; ?>
			</div>

			<div class="m3-footer-col">
				<h4><?php esc_html_e( 'Services', 'mileym3dia-hud' ); ?></h4>
				<?php if ( has_nav_menu( 'footer_services' ) ) : ?>
					<?php
					wp_nav_menu(
						array(
							'theme_location' => 'footer_services',
							'container'      => false,
							'depth'          => 1,
						)
					);
					?>
				<?php else : ?>
					<ul>
						<li><a href="<?php echo esc_url( m3_hud_page_url( 'services' ) . '#video-production' ); ?>"><?php esc_html_e( 'Video Production', 'mileym3dia-hud' ); ?></a></li>
						<li><a href="<?php echo esc_url( m3_hud_page_url( 'services' ) . '#web-design' ); ?>"><?php esc_html_e( 'Web Design & WordPress', 'mileym3dia-hud' ); ?></a></li>
						<li><a href="<?php echo esc_url( m3_hud_page_url( 'services' ) . '#music-production' ); ?>"><?php esc_html_e( 'Music Production', 'mileym3dia-hud' ); ?></a></li>
						<li><a href="<?php echo esc_url( m3_hud_page_url( 'services' ) . '#branding-design' ); ?>"><?php esc_html_e( 'Branding & Content', 'mileym3dia-hud' ); ?></a></li>
						<li><a href="<?php echo esc_url( m3_hud_page_url( 'resources' ) ); ?>"><?php esc_html_e( 'Digital Tools', 'mileym3dia-hud' ); ?></a></li>
					</ul>
				<?php endif; ?>
			</div>

			<div class="m3-footer-col">
				<h4><?php esc_html_e( 'Resources', 'mileym3dia-hud' ); ?></h4>
				<?php if ( has_nav_menu( 'footer_resources' ) ) : ?>
					<?php
					wp_nav_menu(
						array(
							'theme_location' => 'footer_resources',
							'container'      => false,
							'depth'          => 1,
						)
					);
					?>
				<?php else : ?>
					<ul>
						<li><a href="<?php echo esc_url( m3_hud_page_url( 'resources' ) ); ?>"><?php esc_html_e( 'Free Downloads', 'mileym3dia-hud' ); ?></a></li>
						<li><a href="<?php echo esc_url( m3_hud_page_url( 'resources' ) ); ?>"><?php esc_html_e( 'Templates & Kits', 'mileym3dia-hud' ); ?></a></li>
						<li><a href="<?php echo esc_url( m3_hud_page_url( 'resources' ) ); ?>"><?php esc_html_e( 'LUTs & Audio Presets', 'mileym3dia-hud' ); ?></a></li>
						<li><a href="<?php echo esc_url( m3_hud_page_url( 'creator-hub' ) ); ?>"><?php esc_html_e( 'Creator Hub', 'mileym3dia-hud' ); ?></a></li>
					</ul>
				<?php endif; ?>
			</div>

			<div class="m3-footer-col">
				<h4><?php esc_html_e( 'Contact', 'mileym3dia-hud' ); ?></h4>
				<ul style="margin-bottom: 1.1rem;">
					<?php if ( ! empty( $m3_email ) ) : ?>
						<li>
							<a href="<?php echo esc_url( 'mailto:' . antispambot( $m3_email ) ); ?>">
								<?php echo esc_html( antispambot( $m3_email ) ); ?>
							</a>
						</li>
					<?php endif; ?>
					<?php if ( ! empty( $m3_location ) ) : ?>
						<li><span style="font-size: 0.85rem; color: var(--m3-text-sec);"><?php echo esc_html( $m3_location ); ?></span></li>
					<?php endif; ?>
					<?php if ( ! empty( $m3_hours ) ) : ?>
						<li><span style="font-size: 0.8rem; color: var(--m3-text-muted);"><?php echo esc_html( $m3_hours ); ?></span></li>
					<?php endif; ?>
					<?php foreach ( $m3_socials as $net => $surl ) : ?>
						<li><a href="<?php echo esc_url( $surl ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $net ); ?> ↗</a></li>
					<?php endforeach; ?>
				</ul>
				<a href="<?php echo esc_url( m3_hud_page_url( 'contact' ) ); ?>" class="m3-btn m3-btn-outline m3-btn-sm">
					<?php esc_html_e( 'GET A QUOTE ›', 'mileym3dia-hud' ); ?>
				</a>
			</div>
		</div>

		<div class="m3-footer-bottom">
			<span>
				&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo wp_kses_post( m3_hud_brand_text( get_bloginfo( 'name' ) ? get_bloginfo( 'name' ) : 'MILEYM3DIA' ) ); ?>. <?php esc_html_e( 'All rights reserved.', 'mileym3dia-hud' ); ?>
			</span>
			<span style="letter-spacing: 0.14em; text-transform: uppercase; font-size: 0.72rem;">
				<?php esc_html_e( 'CREATE. CAPTURE. ELEVATE.', 'mileym3dia-hud' ); ?>
			</span>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
