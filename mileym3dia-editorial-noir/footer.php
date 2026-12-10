<?php
/**
 * MILEYM3DIA Editorial Noir — Architectural Multi-Column Footer
 *
 * Zero hardcoded URLs: every link resolves dynamically via WordPress menus or get_permalink().
 *
 * @package mileym3dia-editorial-noir
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$m3_email        = get_theme_mod( 'm3_noir_email', 'hello@mileym3dia.com' );
$m3_location     = get_theme_mod( 'm3_noir_location', 'Available Locally & Worldwide' );
$m3_booking      = get_theme_mod( 'm3_noir_booking_status', 'Studio Booking Open' );
$m3_footer_about = get_theme_mod( 'm3_noir_footer_about', 'Creative media studio, custom WordPress engineering, and practical tools for creators and brands.' );
$m3_footer_tag   = get_theme_mod( 'm3_noir_footer_tagline', 'VIDEO · WEB DESIGN · MUSIC · BRANDING' );

$m3_socials = array_filter(
	array(
		'YouTube'   => get_theme_mod( 'm3_noir_social_youtube', '' ),
		'Instagram' => get_theme_mod( 'm3_noir_social_instagram', '' ),
		'GitHub'    => get_theme_mod( 'm3_noir_social_github', '' ),
	)
);
?>
<footer class="en-footer" role="contentinfo">
	<div class="en-container">
		<div class="en-footer-grid">
			<div>
				<div style="margin-bottom: 0.9rem;">
					<?php m3_noir_render_brand(); ?>
				</div>
				<p class="type-body" style="font-size: 0.88rem; max-width: 34ch; margin-bottom: 1.05rem;">
					<?php echo esc_html( $m3_footer_about ); ?>
				</p>
				<?php if ( ! empty( $m3_booking ) ) : ?>
					<span class="badge badge-verified">&bull; <?php echo esc_html( $m3_booking ); ?></span>
				<?php endif; ?>
			</div>

			<div class="en-footer-col">
				<h4><?php esc_html_e( 'Directory', 'mileym3dia-editorial-noir' ); ?></h4>
				<?php if ( has_nav_menu( 'footer_directory' ) ) : ?>
					<?php
					wp_nav_menu(
						array(
							'theme_location' => 'footer_directory',
							'container'      => false,
							'depth'          => 1,
						)
					);
					?>
				<?php else : ?>
					<ul>
						<li><a href="<?php echo esc_url( m3_noir_page_url( 'directory' ) ); ?>"><?php esc_html_e( 'Tool Index', 'mileym3dia-editorial-noir' ); ?></a></li>
						<li><a href="<?php echo esc_url( m3_noir_page_url( 'directory' ) ); ?>"><?php esc_html_e( 'Design Systems & Kits', 'mileym3dia-editorial-noir' ); ?></a></li>
						<li><a href="<?php echo esc_url( m3_noir_page_url( 'directory' ) ); ?>"><?php esc_html_e( 'LUTs & Media Utilities', 'mileym3dia-editorial-noir' ); ?></a></li>
						<li><a href="<?php echo esc_url( m3_noir_page_url( 'contact', array( 'topic' => 'Submit a Tool to the Index' ) ) ); ?>"><?php esc_html_e( 'Submit a Resource', 'mileym3dia-editorial-noir' ); ?></a></li>
					</ul>
				<?php endif; ?>
			</div>

			<div class="en-footer-col">
				<h4><?php esc_html_e( 'Studio', 'mileym3dia-editorial-noir' ); ?></h4>
				<?php if ( has_nav_menu( 'footer_studio' ) ) : ?>
					<?php
					wp_nav_menu(
						array(
							'theme_location' => 'footer_studio',
							'container'      => false,
							'depth'          => 1,
						)
					);
					?>
				<?php else : ?>
					<ul>
						<li><a href="<?php echo esc_url( m3_noir_page_url( 'services' ) ); ?>"><?php esc_html_e( 'Services', 'mileym3dia-editorial-noir' ); ?></a></li>
						<li><a href="<?php echo esc_url( m3_noir_page_url( 'portfolio' ) ); ?>"><?php esc_html_e( 'Portfolio', 'mileym3dia-editorial-noir' ); ?></a></li>
						<li><a href="<?php echo esc_url( m3_noir_page_url( 'about' ) ); ?>"><?php esc_html_e( 'About Studio', 'mileym3dia-editorial-noir' ); ?></a></li>
						<li><a href="<?php echo esc_url( m3_noir_page_url( 'contact' ) ); ?>"><?php esc_html_e( 'Contact', 'mileym3dia-editorial-noir' ); ?></a></li>
					</ul>
				<?php endif; ?>
			</div>

			<div class="en-footer-col">
				<h4><?php esc_html_e( 'Articles & Contact', 'mileym3dia-editorial-noir' ); ?></h4>
				<?php if ( has_nav_menu( 'footer_editorial' ) ) : ?>
					<?php
					wp_nav_menu(
						array(
							'theme_location' => 'footer_editorial',
							'container'      => false,
							'depth'          => 1,
						)
					);
					?>
				<?php else : ?>
					<ul>
						<li><a href="<?php echo esc_url( m3_noir_page_url( 'blog' ) ); ?>"><?php esc_html_e( 'Journal & Articles', 'mileym3dia-editorial-noir' ); ?></a></li>
						<?php if ( ! empty( $m3_email ) ) : ?>
							<li><a href="<?php echo esc_url( 'mailto:' . antispambot( $m3_email ) ); ?>"><?php echo esc_html( antispambot( $m3_email ) ); ?></a></li>
						<?php endif; ?>
						<?php if ( ! empty( $m3_location ) ) : ?>
							<li style="font-size: 0.84rem; color: var(--text-muted);"><?php echo esc_html( $m3_location ); ?></li>
						<?php endif; ?>
						<?php foreach ( $m3_socials as $net => $surl ) : ?>
							<li><a href="<?php echo esc_url( $surl ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $net ); ?> ↗</a></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>
		</div>

		<div class="en-footer-bottom">
			<span>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. <?php esc_html_e( 'All rights reserved.', 'mileym3dia-editorial-noir' ); ?></span>
			<span><?php echo esc_html( $m3_footer_tag ); ?></span>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
