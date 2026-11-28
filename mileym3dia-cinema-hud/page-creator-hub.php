<?php
/**
 * Template Name: M3 Creator Hub
 *
 * @package mileym3dia-hud
 */

get_header();
$img_dir = get_template_directory_uri() . '/assets/images/';
get_template_part(
	'template-parts/subpage-hud-header',
	null,
	array(
		'eyebrow'     => 'CREATOR HUB',
		'headline'    => 'CONNECT. LEARN.',
		'accent_word' => 'GROW.',
		'lead'        => 'A dedicated space for creators to access exclusive resources, share work, and collaborate.',
	)
);
?>

<main id="primary">
	<section class="m3-section-dark">
		<div class="m3-wrap m3-grid-2">
			<div>
				<span class="m3-eyebrow">MEMBERSHIP</span>
				<h2 class="m3-h2" style="margin-bottom: 1rem;">JOIN THE CREATOR HUB.</h2>
				<p style="color: var(--m3-text-sec); margin-bottom: 1.4rem;">
					Get early access to studio LUTs, audio presets, web templates, and behind-the-scenes breakdowns.
				</p>
				<ul style="list-style: none; display: flex; flex-direction: column; gap: 0.6rem; margin-bottom: 1.75rem; font-size: 0.94rem;">
					<li><strong class="m3-accent-red">✓</strong> Exclusive downloads, LUTs &amp; audio presets</li>
					<li><strong class="m3-accent-red">✓</strong> Early access to new templates &amp; tools</li>
					<li><strong class="m3-accent-red">✓</strong> Connect &amp; collaborate with other creators</li>
					<li><strong class="m3-accent-red">✓</strong> Behind-the-scenes tutorials &amp; breakdowns</li>
				</ul>
				<a href="<?php echo esc_url( home_url( '/resources/' ) ); ?>" class="m3-btn m3-btn-primary">BROWSE FREE TOOLS ›</a>
			</div>

			<div class="m3-feature-box" style="padding: 2rem;">
				<div>
					<span class="m3-eyebrow">FREE ACCESS</span>
					<h3 class="m3-h3" style="margin-bottom: 0.5rem;">JOIN THE COMMUNITY</h3>
					<p style="font-size: 0.9rem; color: var(--m3-text-sec); margin-bottom: 1.25rem;">
						Enter your name and email for instant access to member downloads and new drops.
					</p>
					<form method="post" action="">
						<div class="m3-field">
							<label for="hub_name">Name</label>
							<input id="hub_name" name="hub_name" type="text" class="m3-input" placeholder="Your name" required />
						</div>
						<div class="m3-field">
							<label for="hub_email">Email</label>
							<input id="hub_email" name="hub_email" type="email" class="m3-input" placeholder="you@example.com" required />
						</div>
						<button type="submit" class="m3-btn m3-btn-primary" style="width: 100%;">JOIN THE HUB ›</button>
					</form>
				</div>
			</div>
		</div>
	</section>

	<section class="m3-section-light">
		<div class="m3-wrap m3-grid-3">
			<div class="m3-feature-box" style="background: #FFFFFF; color: var(--m3-text-dark); border-color: var(--m3-border-light);">
				<div><span class="m3-accent-red" style="font-weight:700; font-size:0.8rem;">01</span><h3 class="m3-h3" style="margin-top:0.45rem;">RESOURCES</h3><p style="font-size:0.9rem; color:var(--m3-text-dark-sec); margin-top:0.35rem;">Members-only LUTs, presets, and starter kits.</p></div>
			</div>
			<div class="m3-feature-box" style="background: #FFFFFF; color: var(--m3-text-dark); border-color: var(--m3-border-light);">
				<div><span class="m3-accent-red" style="font-weight:700; font-size:0.8rem;">02</span><h3 class="m3-h3" style="margin-top:0.45rem;">COMMUNITY</h3><p style="font-size:0.9rem; color:var(--m3-text-dark-sec); margin-top:0.35rem;">Share work, get feedback, and find collaborators.</p></div>
			</div>
			<div class="m3-feature-box" style="background: #FFFFFF; color: var(--m3-text-dark); border-color: var(--m3-border-light);">
				<div><span class="m3-accent-red" style="font-weight:700; font-size:0.8rem;">03</span><h3 class="m3-h3" style="margin-top:0.45rem;">SUPPORT</h3><p style="font-size:0.9rem; color:var(--m3-text-dark-sec); margin-top:0.35rem;">Ask production, web, and audio questions anytime.</p></div>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
