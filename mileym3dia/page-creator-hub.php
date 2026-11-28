<?php
/**
 * Template Name: M3 Creator Hub — Neon Green
 *
 * Uses Recreated Live HTML/CSS M3 Banner Engine (#00FF66 Neon Green)
 *
 * @package mileym3dia
 */

get_header();
get_template_part( 'template-parts/m3-banner' );
get_template_part( 'template-parts/sprocket-divider', null, array( 'label' => '[ CREATOR HUB // VIP COMMUNITY ] • CONNECT • LEARN • SHARE • GROW' ) );
?>

<main id="primary">
	<section class="m3-section">
		<div class="m3-container grid-2" style="align-items: center;">
			<div>
				<span class="eyebrow">MEMBERSHIP &amp; COMMUNITY</span>
				<h2 class="type-h2" style="margin-bottom: 1rem;">JOIN THE CREATOR HUB.</h2>
				<p style="color: var(--text-secondary); margin-bottom: 1.5rem;">
					A dedicated space for filmmakers, producers, designers, and independent artists to download exclusive studio tools, share work-in-progress cuts, and level up together.
				</p>
				<ul style="list-style: none; display: flex; flex-direction: column; gap: 0.65rem; margin-bottom: 1.75rem; font-size: 0.94rem;">
					<li><strong style="color: var(--page-accent);">✓</strong> Exclusive LUT packs, HUD overlays &amp; vocal chains</li>
					<li><strong style="color: var(--page-accent);">✓</strong> Early access to new M3 digital tools &amp; templates</li>
					<li><strong style="color: var(--page-accent);">✓</strong> Direct feedback on cuts, mixes &amp; websites</li>
					<li><strong style="color: var(--page-accent);">✓</strong> Behind-the-scenes lighting &amp; production breakdowns</li>
				</ul>
				<a href="#hub-join" class="btn-m3 btn-accent">JOIN THE HUB FREE ›</a>
			</div>

			<div class="m3-card" id="hub-join" style="padding: 2rem;">
				<div>
					<span class="m3-pill">INSTANT CREATOR ACCESS</span>
					<h3 class="type-h3" style="margin-top: 0.85rem; margin-bottom: 0.5rem;">UNLOCK 50+ STUDIO ASSETS</h3>
					<p style="font-size: 0.9rem; color: var(--text-secondary); margin-bottom: 1.25rem;">
						Enter your creator email to get instant access to the free vault and weekly studio drops.
					</p>
					<form action="<?php echo esc_url( home_url( '/creator-hub/' ) ); ?>" method="post">
						<div class="m3-field">
							<label for="hub_name">Name or Artist Alias</label>
							<input id="hub_name" name="hub_name" type="text" class="m3-input" placeholder="e.g., DJ / Director Name" required />
						</div>
						<div class="m3-field">
							<label for="hub_email">Email Address</label>
							<input id="hub_email" name="hub_email" type="email" class="m3-input" placeholder="you@creator.com" required />
						</div>
						<button type="submit" class="btn-m3 btn-accent" style="width: 100%;">UNLOCK CREATOR VAULT ›</button>
					</form>
				</div>
			</div>
		</div>
	</section>

	<section class="m3-section" style="border-bottom: none;">
		<div class="m3-container">
			<div class="grid-3">
				<article class="m3-card">
					<div>
						<span class="m3-pill">01 // RESOURCES</span>
						<h3 class="type-h4" style="margin-top: 0.85rem;">Members-Only Downloads</h3>
						<p style="font-size: 0.9rem; color: var(--text-secondary); margin-top: 0.4rem;">Cinema LUTs, 35mm sprocket mattes, Ableton racks, and web starter templates.</p>
					</div>
				</article>
				<article class="m3-card">
					<div>
						<span class="m3-pill">02 // COMMUNITY</span>
						<h3 class="type-h4" style="margin-top: 0.85rem;">Collaborate &amp; Network</h3>
						<p style="font-size: 0.9rem; color: var(--text-secondary); margin-top: 0.4rem;">Connect with directors, editors, beatmakers, and developers on real projects.</p>
					</div>
				</article>
				<article class="m3-card">
					<div>
						<span class="m3-pill">03 // SUPPORT</span>
						<h3 class="type-h4" style="margin-top: 0.85rem;">Production Office Hours</h3>
						<p style="font-size: 0.9rem; color: var(--text-secondary); margin-top: 0.4rem;">Ask gear, lighting, mixing, or WordPress build questions and get real answers.</p>
					</div>
				</article>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
