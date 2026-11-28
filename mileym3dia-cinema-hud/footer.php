<?php
/**
 * Cinema HUD Footer & Status Bar
 *
 * @package mileym3dia-hud
 */
?>
<footer class="m3-footer">
	<div class="m3-wrap">
		<div class="m3-footer-grid">
			<div>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="m3-brand" style="margin-bottom: 0.85rem;">
					<svg width="34" height="34" viewBox="0 0 100 100" fill="none" aria-hidden="true">
						<rect width="100" height="100" rx="20" fill="#0C0C12" stroke="#22222E" stroke-width="3"/>
						<path d="M18 28H32L46 54L60 28H74V72H61V45L50 64H42L31 45V72H18V28Z" fill="#FFFFFF"/>
						<circle cx="53" cy="67" r="4.2" fill="#FF2825"/>
						<path d="M54 36C54 30.5 59 26 66 26C74 26 80 30 80 37C80 42 76 46 70 48C77 50.5 82 56 82 63C82 72 74 77 64 77C58 77 53 74.5 50 71L57 63C59 65 61 66.5 64 66.5C68 66.5 71 64 71 60C71 55.5 67 53 62 53H58V44H62C66 44 69 41.5 69 38C69 34.5 66 33 63 33C60 33 57.5 34.5 56 36.5L54 36Z" fill="#FF2825" stroke="#0C0C12" stroke-width="2.5"/>
						<path d="M62 76V87C62 88.5 60.5 90 59 90C57.5 90 56 88.5 56 87V75" fill="#FF2825"/>
						<path d="M69 76V93C69 95 67.5 96.5 66 96.5C64.5 96.5 63 95 63 93V76" fill="#FF2825"/>
					</svg>
					<span class="m3-brand-title">MILEY<span style="color:#FF2825;">M3</span>DIA</span>
				</a>
				<p style="font-size: 0.86rem; color: var(--m3-sec); max-width: 32ch;">
					Independent creative studio &amp; creator hub. Video production, custom WordPress web design, music score, branding, and tactical digital tools.
				</p>
			</div>

			<div class="m3-footer-col">
				<h4 style="color: var(--m3-red);">01 // M3 STUDIO</h4>
				<ul>
					<li><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>">About &amp; Story</a></li>
					<li><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Services</a></li>
					<li><a href="<?php echo esc_url( home_url( '/portfolio/' ) ); ?>">Portfolio Showreel</a></li>
					<li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Get a Quote</a></li>
				</ul>
			</div>

			<div class="m3-footer-col">
				<h4 style="color: var(--m3-blue);">02 // CREATOR HUB</h4>
				<ul>
					<li><a href="<?php echo esc_url( home_url( '/creator-hub/' ) ); ?>">Enter Creator Hub</a></li>
					<li><a href="<?php echo esc_url( home_url( '/resources/' ) ); ?>">500T Cinema LUTs</a></li>
					<li><a href="<?php echo esc_url( home_url( '/resources/' ) ); ?>">35mm HUD Overlays</a></li>
					<li><a href="<?php echo esc_url( home_url( '/resources/' ) ); ?>">Audio Racks &amp; Kits</a></li>
				</ul>
			</div>

			<div class="m3-footer-col">
				<h4 style="color: var(--m3-green);">03 // INSIGHTS</h4>
				<ul>
					<li><a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>">Production Field Notes</a></li>
					<li><a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>">Web &amp; AI Workflows</a></li>
					<li><a href="mailto:hello@mileym3dia.com">hello@mileym3dia.com</a></li>
				</ul>
			</div>
		</div>

		<div class="m3-status-bar m3-mono">
			<span>STATUS: OFFICIAL M3 LOGO &amp; CINEMA GRAPHICS DEPLOYED</span>
			<span style="color: var(--m3-green);">● 3-PILLAR SYSTEM &amp; WORDPRESS READY</span>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
