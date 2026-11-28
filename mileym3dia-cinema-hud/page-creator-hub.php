<?php
/**
 * Template Name: M3 Creator Hub — Zone 02
 *
 * Zone 02: Creator Hub (#0088FF Electric Blue ONLY)
 *
 * @package mileym3dia-hud
 */

get_header();
get_template_part(
	'template-parts/subpage-hud-header',
	null,
	array(
		'headline'    => 'TOOLS. PRESETS.',
		'accent_word' => 'CREATOR HUB.',
		'lead'        => 'Zone 02 is built exclusively for creators—unlocking cinema LUTs, 35mm HUD mattes, vocal chains, and community feedback.',
	)
);
?>

<main id="primary" class="m3-zone-section m3-zone-hub">
	<div class="m3-wrap m3-grid-2" style="align-items: center;">
		<div>
			<div class="m3-eyebrow"><span class="m3-eyebrow-bar"></span><span>CREATOR MEMBERSHIP</span></div>
			<h2 class="m3-h2" style="margin-bottom: 1rem;">CONNECT. SHARE. LEVEL UP.</h2>
			<p style="color: var(--m3-sec); margin-bottom: 1.4rem;">
				Get instant access to our working production vault and connect with filmmakers, producers, and designers.
			</p>
			<ul style="list-style: none; display: flex; flex-direction: column; gap: 0.6rem; margin-bottom: 1.75rem; font-size: 0.92rem;">
				<li><strong style="color: var(--m3-blue);">●</strong> 500T Cinema Color LUTs &amp; 35mm Grain Scans</li>
				<li><strong style="color: var(--m3-blue);">●</strong> REC Viewfinder, Slate &amp; Barcode Overlay Pack</li>
				<li><strong style="color: var(--m3-blue);">●</strong> Studio Vocal Chains &amp; Riser SFX</li>
				<li><strong style="color: var(--m3-blue);">●</strong> Cut &amp; Mix Feedback Channels</li>
			</ul>
			<a href="<?php echo esc_url( home_url( '/resources/' ) ); ?>" class="m3-btn m3-btn-blue">BROWSE ALL RESOURCES ›</a>
		</div>

		<div class="m3-card card-blue" style="padding: 2rem;">
			<div>
				<span class="m3-tag m3-tag-blue">HUB ACCESS</span>
				<h3 class="m3-h3" style="margin-top: 0.85rem; margin-bottom: 0.5rem;">UNLOCK THE M3 VAULT</h3>
				<form method="post" action="">
					<div class="m3-field">
						<label for="hub_alias">Creator Name / Handle</label>
						<input id="hub_alias" name="hub_alias" type="text" class="m3-input" placeholder="@yourhandle" required />
					</div>
					<div class="m3-field">
						<label for="hub_mail">Email Address</label>
						<input id="hub_mail" name="hub_mail" type="email" class="m3-input" placeholder="you@studio.com" required />
					</div>
					<button type="submit" class="m3-btn m3-btn-blue" style="width: 100%;">ENTER CREATOR HUB ›</button>
				</form>
			</div>
		</div>
	</div>
</main>

<?php
get_footer();
