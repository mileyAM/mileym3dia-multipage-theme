<?php
/**
 * MILEYM3DIA Royal Studio — 5-Column Studio Footer
 *
 * @package mileym3dia-royal-restrained
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$m3_email        = get_theme_mod( 'm3_royal_email', 'hello@mileym3dia.com' );
$m3_location     = get_theme_mod( 'm3_royal_location', 'Available Locally & Worldwide' );
$m3_hours        = get_theme_mod( 'm3_royal_hours', 'Mon–Fri · Replies within 24 hours' );
$m3_footer_about = get_theme_mod( 'm3_royal_footer_about', 'Video production, web design, branding, music production and digital tools for creators.' );
$m3_footer_tag   = get_theme_mod( 'm3_royal_footer_tag', 'CREATE · CAPTURE · ELEVATE' );

$m3_socials = array_filter(
	array(
		'YouTube'   => get_theme_mod( 'm3_royal_social_youtube', '' ),
		'Instagram' => get_theme_mod( 'm3_royal_social_instagram', '' ),
		'GitHub'    => get_theme_mod( 'm3_royal_social_github', '' ),
	)
);
?>
<footer class="rs-footer" role="contentinfo">
	<div class="rs-container">
		<div class="rs-footer-grid">
			<div>
				<div style="margin-bottom: 0.75rem;">
					<?php m3_royal_render_brand(); ?>
				</div>
				<div class="meta-mono" style="margin-bottom: 0.55rem; color: #FFFFFF;">
					<?php echo esc_html( $m3_footer_tag ); ?>
				</div>
				<p style="font-size: 0.85rem; color: #A6B3CC; max-width: 30ch;">
					<?php echo esc_html( $m3_footer_about ); ?>
				</p>
			</div>

			<div class="rs-footer-col">
				<h4><?php esc_html_e( 'Quick Links', 'mileym3dia-royal-restrained' ); ?></h4>
				<?php if ( has_nav_menu( 'footer_quick' ) ) : ?>
					<?php wp_nav_menu( array( 'theme_location' => 'footer_quick', 'container' => false, 'depth' => 1 ) ); ?>
				<?php else : ?>
					<ul>
						<li><a href="<?php echo esc_url( m3_royal_page_url( 'home' ) ); ?>"><?php esc_html_e( 'Home', 'mileym3dia-royal-restrained' ); ?></a></li>
						<li><a href="<?php echo esc_url( m3_royal_page_url( 'services' ) ); ?>"><?php esc_html_e( 'Services', 'mileym3dia-royal-restrained' ); ?></a></li>
						<li><a href="<?php echo esc_url( m3_royal_page_url( 'portfolio' ) ); ?>"><?php esc_html_e( 'Portfolio', 'mileym3dia-royal-restrained' ); ?></a></li>
						<li><a href="<?php echo esc_url( m3_royal_page_url( 'creator-hub' ) ); ?>"><?php esc_html_e( 'Creator Hub', 'mileym3dia-royal-restrained' ); ?></a></li>
					</ul>
				<?php endif; ?>
			</div>

			<div class="rs-footer-col">
				<h4><?php esc_html_e( 'Services', 'mileym3dia-royal-restrained' ); ?></h4>
				<?php if ( has_nav_menu( 'footer_services' ) ) : ?>
					<?php wp_nav_menu( array( 'theme_location' => 'footer_services', 'container' => false, 'depth' => 1 ) ); ?>
				<?php else : ?>
					<ul>
						<li><a href="<?php echo esc_url( m3_royal_page_url( 'services' ) ); ?>"><?php echo esc_html( get_theme_mod( 'm3_royal_svc_1_title', 'Video Production' ) ); ?></a></li>
						<li><a href="<?php echo esc_url( m3_royal_page_url( 'services' ) ); ?>"><?php echo esc_html( get_theme_mod( 'm3_royal_svc_2_title', 'Web Design' ) ); ?></a></li>
						<li><a href="<?php echo esc_url( m3_royal_page_url( 'services' ) ); ?>"><?php echo esc_html( get_theme_mod( 'm3_royal_svc_3_title', 'Music Production' ) ); ?></a></li>
						<li><a href="<?php echo esc_url( m3_royal_page_url( 'services' ) ); ?>"><?php echo esc_html( get_theme_mod( 'm3_royal_svc_4_title', 'Branding & Content' ) ); ?></a></li>
					</ul>
				<?php endif; ?>
			</div>

			<div class="rs-footer-col">
				<h4><?php esc_html_e( 'Resources', 'mileym3dia-royal-restrained' ); ?></h4>
				<?php if ( has_nav_menu( 'footer_resources' ) ) : ?>
					<?php wp_nav_menu( array( 'theme_location' => 'footer_resources', 'container' => false, 'depth' => 1 ) ); ?>
				<?php else : ?>
					<ul>
						<li><a href="<?php echo esc_url( m3_royal_page_url( 'resources' ) ); ?>"><?php esc_html_e( 'Free Downloads', 'mileym3dia-royal-restrained' ); ?></a></li>
						<li><a href="<?php echo esc_url( m3_royal_page_url( 'resources' ) ); ?>"><?php esc_html_e( 'Templates', 'mileym3dia-royal-restrained' ); ?></a></li>
						<li><a href="<?php echo esc_url( m3_royal_page_url( 'resources' ) ); ?>"><?php esc_html_e( 'LUTs & Presets', 'mileym3dia-royal-restrained' ); ?></a></li>
						<li><a href="<?php echo esc_url( m3_royal_page_url( 'blog' ) ); ?>"><?php esc_html_e( 'Blog & Guides', 'mileym3dia-royal-restrained' ); ?></a></li>
					</ul>
				<?php endif; ?>
			</div>

			<div class="rs-footer-col">
				<h4><?php esc_html_e( 'Contact', 'mileym3dia-royal-restrained' ); ?></h4>
				<ul style="margin-bottom: 0.9rem;">
					<?php if ( ! empty( $m3_email ) ) : ?>
						<li><a href="<?php echo esc_url( 'mailto:' . antispambot( $m3_email ) ); ?>"><?php echo esc_html( antispambot( $m3_email ) ); ?></a></li>
					<?php endif; ?>
					<?php if ( ! empty( $m3_location ) ) : ?>
						<li><?php echo esc_html( $m3_location ); ?></li>
					<?php endif; ?>
					<?php if ( ! empty( $m3_hours ) ) : ?>
						<li style="font-size: 0.78rem; color: #6C7A99;"><?php echo esc_html( $m3_hours ); ?></li>
					<?php endif; ?>
					<?php foreach ( $m3_socials as $net => $surl ) : ?>
						<li><a href="<?php echo esc_url( $surl ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $net ); ?> ↗</a></li>
					<?php endforeach; ?>
				</ul>
				<a href="<?php echo esc_url( m3_royal_page_url( 'contact' ) ); ?>" class="btn btn-secondary btn-sm">
					<?php echo esc_html( get_theme_mod( 'm3_royal_header_cta', 'Get a Quote ›' ) ); ?>
				</a>
			</div>
		</div>

		<div class="rs-footer-bottom meta-mono">
			<span>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. <?php esc_html_e( 'All rights reserved.', 'mileym3dia-royal-restrained' ); ?></span>
			<span><?php echo esc_html( $m3_footer_tag ); ?></span>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
