<?php
/**
 * MILEYM3DIA Pro — 5-Column Studio Footer
 *
 * Every navigation link resolves through WordPress menus or dynamic get_permalink()
 * page lookups — zero hardcoded slugs or dead '#' anchors.
 *
 * @package mileym3dia-pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$m3_email    = get_theme_mod( 'm3_studio_email', 'hello@mileym3dia.com' );
$m3_location = get_theme_mod( 'm3_studio_location', 'Los Angeles, CA — Available Worldwide' );
$m3_hours    = get_theme_mod( 'm3_studio_hours', 'Mon–Fri · Replies within 24 hours' );
$m3_promo    = get_theme_mod( 'm3_promo_code', 'M3FIRST10' );

$m3_socials = array_filter(
	array(
		'YouTube'   => get_theme_mod( 'm3_social_youtube', '' ),
		'Instagram' => get_theme_mod( 'm3_social_instagram', '' ),
		'GitHub'    => get_theme_mod( 'm3_social_github', '' ),
	)
);
?>
<footer class="m3-footer" role="contentinfo">
	<div class="m3-container">
		<div class="m3-footer-grid">
			<div class="m3-footer-col">
				<a class="m3-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<img
						src="<?php echo esc_url( m3_pro_logo_url() ); ?>"
						alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>"
						width="38"
						height="38"
					/>
					<span class="m3-wordmark">MILEY<span>M3</span>DIA</span>
				</a>
				<p style="font-size: 0.88rem; color: var(--text-secondary); margin-top: 0.9rem; max-width: 30ch;">
					<?php esc_html_e( 'Creative media production, custom WordPress web design, original sound, and digital tools built for ambitious brands and creators.', 'mileym3dia-pro' ); ?>
				</p>
			</div>

			<div class="m3-footer-col">
				<h4><?php esc_html_e( 'Studio', 'mileym3dia-pro' ); ?></h4>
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
						<li><a href="<?php echo esc_url( m3_pro_page_url( 'home' ) ); ?>"><?php esc_html_e( 'Home', 'mileym3dia-pro' ); ?></a></li>
						<li><a href="<?php echo esc_url( m3_pro_page_url( 'about' ) ); ?>"><?php esc_html_e( 'About Studio', 'mileym3dia-pro' ); ?></a></li>
						<li><a href="<?php echo esc_url( m3_pro_page_url( 'portfolio' ) ); ?>"><?php esc_html_e( 'Portfolio', 'mileym3dia-pro' ); ?></a></li>
						<li><a href="<?php echo esc_url( m3_pro_page_url( 'blog' ) ); ?>"><?php esc_html_e( 'Blog & Insights', 'mileym3dia-pro' ); ?></a></li>
						<li><a href="<?php echo esc_url( m3_pro_page_url( 'contact' ) ); ?>"><?php esc_html_e( 'Contact', 'mileym3dia-pro' ); ?></a></li>
					</ul>
				<?php endif; ?>
			</div>

			<div class="m3-footer-col">
				<h4><?php esc_html_e( 'Capabilities', 'mileym3dia-pro' ); ?></h4>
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
						<li><a href="<?php echo esc_url( m3_pro_page_url( 'services' ) . '#video-production' ); ?>"><?php esc_html_e( 'Video Production', 'mileym3dia-pro' ); ?></a></li>
						<li><a href="<?php echo esc_url( m3_pro_page_url( 'services' ) . '#web-design' ); ?>"><?php esc_html_e( 'WordPress Web Design', 'mileym3dia-pro' ); ?></a></li>
						<li><a href="<?php echo esc_url( m3_pro_page_url( 'services' ) . '#music-audio' ); ?>"><?php esc_html_e( 'Music & Sound Design', 'mileym3dia-pro' ); ?></a></li>
						<li><a href="<?php echo esc_url( m3_pro_page_url( 'services' ) . '#brand-identity' ); ?>"><?php esc_html_e( 'Brand Identity', 'mileym3dia-pro' ); ?></a></li>
					</ul>
				<?php endif; ?>
			</div>

			<div class="m3-footer-col">
				<h4><?php esc_html_e( 'Creator Toolkit', 'mileym3dia-pro' ); ?></h4>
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
						<li><a href="<?php echo esc_url( m3_pro_page_url( 'creator-hub' ) ); ?>"><?php esc_html_e( 'Creator Hub', 'mileym3dia-pro' ); ?></a></li>
						<li><a href="<?php echo esc_url( m3_pro_page_url( 'resources' ) ); ?>"><?php esc_html_e( 'LUTs & Motion Kits', 'mileym3dia-pro' ); ?></a></li>
						<li><a href="<?php echo esc_url( m3_pro_page_url( 'resources' ) ); ?>"><?php esc_html_e( 'Production Checklists', 'mileym3dia-pro' ); ?></a></li>
						<li>
							<a href="<?php echo esc_url( m3_pro_page_url( 'contact', array( 'promo' => $m3_promo ) ) ); ?>">
								<?php
								/* translators: %s: active promo code */
								printf( esc_html__( 'First Project: %s', 'mileym3dia-pro' ), esc_html( $m3_promo ) );
								?>
							</a>
						</li>
					</ul>
				<?php endif; ?>
			</div>

			<div class="m3-footer-col">
				<h4><?php esc_html_e( 'Get In Touch', 'mileym3dia-pro' ); ?></h4>
				<ul>
					<?php if ( ! empty( $m3_email ) ) : ?>
						<li>
							<a href="<?php echo esc_url( 'mailto:' . antispambot( $m3_email ) ); ?>">
								<?php echo esc_html( antispambot( $m3_email ) ); ?>
							</a>
						</li>
					<?php endif; ?>
					<?php if ( ! empty( $m3_location ) ) : ?>
						<li style="font-size: 0.85rem; color: var(--text-secondary);"><?php echo esc_html( $m3_location ); ?></li>
					<?php endif; ?>
					<?php if ( ! empty( $m3_hours ) ) : ?>
						<li style="font-size: 0.8rem; color: var(--text-muted);"><?php echo esc_html( $m3_hours ); ?></li>
					<?php endif; ?>
					<?php foreach ( $m3_socials as $network => $social_url ) : ?>
						<li><a href="<?php echo esc_url( $social_url ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $network ); ?> ↗</a></li>
					<?php endforeach; ?>
				</ul>
			</div>
		</div>

		<div class="m3-footer-bottom">
			<span>
				&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. <?php esc_html_e( 'All rights reserved.', 'mileym3dia-pro' ); ?>
			</span>
			<span class="m3-meta" style="color: var(--text-secondary);">
				<?php esc_html_e( 'Create · Capture · Elevate', 'mileym3dia-pro' ); ?>
			</span>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
