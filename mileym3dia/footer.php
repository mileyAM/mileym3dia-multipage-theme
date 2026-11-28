<?php
/**
 * 5-Column Dark Cinema Studio Footer
 *
 * @package mileym3dia
 */
?>
<footer class="site-footer">
	<div class="m3-container">
		<div class="footer-grid">
			<div>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="brand-lockup" style="margin-bottom: 0.85rem;">
					<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/m3-logo-512.png' ); ?>" alt="<?php bloginfo( 'name' ); ?>" class="brand-logo-img" width="40" height="40" />
					<span class="brand-wordmark">MILEY<span class="accent-m3">M3</span>DIA</span>
				</a>
				<div class="mono-tag" style="color: var(--page-accent); margin-bottom: 0.6rem;">CREATE. CAPTURE. ELEVATE.</div>
				<p style="font-size: 0.85rem; color: var(--text-secondary); max-width: 30ch;">
					Video production, custom web design, branding, music production, and digital tools for creators and independent artists.
				</p>
			</div>

			<div class="footer-col">
				<h4><?php esc_html_e( 'Quick Links', 'mileym3dia' ); ?></h4>
				<ul>
					<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li>
					<li><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>">About</a></li>
					<li><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Services</a></li>
					<li><a href="<?php echo esc_url( home_url( '/portfolio/' ) ); ?>">Portfolio</a></li>
					<li><a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>">Blog &amp; Insights</a></li>
				</ul>
			</div>

			<div class="footer-col">
				<h4><?php esc_html_e( 'Services', 'mileym3dia' ); ?></h4>
				<ul>
					<li><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Video Production</a></li>
					<li><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Web Design &amp; WordPress</a></li>
					<li><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Music Production</a></li>
					<li><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Branding &amp; Content</a></li>
				</ul>
			</div>

			<div class="footer-col">
				<h4><?php esc_html_e( 'Creator Hub', 'mileym3dia' ); ?></h4>
				<ul>
					<li><a href="<?php echo esc_url( home_url( '/resources/' ) ); ?>">Free LUTs &amp; Presets</a></li>
					<li><a href="<?php echo esc_url( home_url( '/resources/' ) ); ?>">Templates &amp; Kits</a></li>
					<li><a href="<?php echo esc_url( home_url( '/creator-hub/' ) ); ?>">Join the Hub</a></li>
					<li><a href="<?php echo esc_url( home_url( '/resources/' ) ); ?>">Promo: M3FIRST10</a></li>
				</ul>
			</div>

			<div class="footer-col">
				<h4><?php esc_html_e( 'Contact', 'mileym3dia' ); ?></h4>
				<ul style="margin-bottom: 1rem;">
					<li><a href="mailto:hello@mileym3dia.com">hello@mileym3dia.com</a></li>
					<li><span style="font-size: 0.82rem; color: var(--text-muted);">Let's create something legendary.</span></li>
				</ul>
				<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn-m3 btn-ghost btn-sm">GET A QUOTE ›</a>
			</div>
		</div>

		<div class="footer-bottom mono-tag">
			<span>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. ALL RIGHTS RESERVED.</span>
			<span style="color: var(--page-accent);">● OFFICIAL M3 CINEMA &amp; MULTI-PAGE SYSTEM</span>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
