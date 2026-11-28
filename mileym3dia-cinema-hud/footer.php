<?php
/**
 * Clean 5-Column Studio Footer — Actual Official m3-logo-512.png & Zero Jargon
 *
 * @package mileym3dia-hud
 */
?>
<footer class="m3-footer">
	<div class="m3-wrap">
		<div class="m3-footer-grid">
			<div>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="m3-brand" style="margin-bottom: 0.9rem;">
					<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/m3-logo-512.png' ); ?>" alt="MILEYM3DIA" class="m3-logo-img" width="40" height="40" />
					<span class="m3-wordmark">MILEYM<span>3</span>DIA</span>
				</a>
				<div style="font-size: 0.72rem; font-weight: 700; letter-spacing: 0.16em; text-transform: uppercase; color: var(--m3-text-muted); margin-bottom: 0.7rem;">
					CREATE. CAPTURE. ELEVATE.
				</div>
				<p style="font-size: 0.88rem; color: var(--m3-text-sec); max-width: 30ch;">
					Video production, web design, branding, music production, and digital tools for creators, businesses, and independent artists.
				</p>
			</div>

			<div class="m3-footer-col">
				<h4>Quick Links</h4>
				<ul>
					<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li>
					<li><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>">About</a></li>
					<li><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Services</a></li>
					<li><a href="<?php echo esc_url( home_url( '/portfolio/' ) ); ?>">Portfolio</a></li>
					<li><a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>">Blog</a></li>
				</ul>
			</div>

			<div class="m3-footer-col">
				<h4>Services</h4>
				<ul>
					<li><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Video Production</a></li>
					<li><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Web Design</a></li>
					<li><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Music Production</a></li>
					<li><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Branding &amp; Content</a></li>
					<li><a href="<?php echo esc_url( home_url( '/resources/' ) ); ?>">Digital Tools</a></li>
				</ul>
			</div>

			<div class="m3-footer-col">
				<h4>Resources</h4>
				<ul>
					<li><a href="<?php echo esc_url( home_url( '/resources/' ) ); ?>">Free Downloads</a></li>
					<li><a href="<?php echo esc_url( home_url( '/resources/' ) ); ?>">Templates</a></li>
					<li><a href="<?php echo esc_url( home_url( '/resources/' ) ); ?>">LUTs &amp; Presets</a></li>
					<li><a href="<?php echo esc_url( home_url( '/creator-hub/' ) ); ?>">Creator Hub</a></li>
				</ul>
			</div>

			<div class="m3-footer-col">
				<h4>Contact</h4>
				<ul style="margin-bottom: 1.1rem;">
					<li><a href="mailto:hello@mileym3dia.com">hello@mileym3dia.com</a></li>
					<li><span style="font-size: 0.85rem; color: var(--m3-text-muted);">Telford, PA</span></li>
				</ul>
				<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="m3-btn m3-btn-outline m3-btn-sm">GET A QUOTE ›</a>
			</div>
		</div>

		<div class="m3-footer-bottom">
			<span>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> MILEYM3DIA. All rights reserved.</span>
			<span style="letter-spacing: 0.14em; text-transform: uppercase; font-size: 0.72rem;">CREATE. CAPTURE. ELEVATE.</span>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
