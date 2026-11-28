<?php
/**
 * Template Name: M3 Contact — Studio Quote
 *
 * Zone 01: M3 Studio (#FF2825) + Nonce-Protected Quote Form
 *
 * @package mileym3dia-hud
 */

$m3_sent = false;
if ( 'POST' === $_SERVER['REQUEST_METHOD'] && isset( $_POST['m3_hud_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['m3_hud_nonce'] ) ), 'm3_hud_inquiry' ) ) {
	$name    = isset( $_POST['m3_name'] ) ? sanitize_text_field( wp_unslash( $_POST['m3_name'] ) ) : '';
	$email   = isset( $_POST['m3_email'] ) ? sanitize_email( wp_unslash( $_POST['m3_email'] ) ) : '';
	$service = isset( $_POST['m3_service'] ) ? sanitize_text_field( wp_unslash( $_POST['m3_service'] ) ) : '';
	$notes   = isset( $_POST['m3_notes'] ) ? sanitize_textarea_field( wp_unslash( $_POST['m3_notes'] ) ) : '';

	if ( $name && is_email( $email ) && $notes ) {
		wp_mail(
			get_option( 'admin_email' ),
			sprintf( '[MILEYM3DIA Quote] %s — %s', $service, $name ),
			"Name: {$name}\nEmail: {$email}\nService: {$service}\n\nBrief:\n{$notes}",
			array( 'Reply-To: ' . $email )
		);
		$m3_sent = true;
	}
}

get_header();
get_template_part(
	'template-parts/subpage-hud-header',
	null,
	array(
		'headline'    => 'BRING YOUR VISION',
		'accent_word' => 'TO LIFE.',
		'lead'        => 'Ready to book a shoot, launch a custom WordPress build, or collaborate? Send your project brief below.',
	)
);
?>

<main id="primary" class="m3-zone-section">
	<div class="m3-wrap m3-grid-2">
		<div>
			<div class="m3-eyebrow"><span class="m3-eyebrow-bar"></span><span>DIRECT STUDIO LINE</span></div>
			<h2 class="m3-h2" style="margin-bottom: 1rem;">GET IN TOUCH.</h2>
			<p style="color: var(--m3-sec); margin-bottom: 1.5rem; max-width: 46ch;">
				Whether it's a one-off production or an ongoing creative partnership, we respond fast with clear scope and timelines.
			</p>
			<div class="m3-card" style="gap: 0.5rem;">
				<span class="m3-mono">STUDIO DISPATCH</span>
				<a href="mailto:hello@mileym3dia.com" style="font-weight: 700; color: var(--m3-red);">hello@mileym3dia.com</a>
				<span class="m3-mono">TELFORD, PA &bull; AVAILABLE WORLDWIDE</span>
			</div>
		</div>

		<div class="m3-card" style="padding: 2rem;">
			<?php if ( $m3_sent ) : ?>
				<div style="padding: 1.25rem; border: 1px solid var(--m3-green); border-radius: 6px;">
					<span class="m3-mono" style="color: var(--m3-green);">● TRANSMISSION RECEIVED</span>
					<h3 class="m3-h3" style="margin-top: 0.45rem;">THANKS FOR REACHING OUT!</h3>
					<p style="color: var(--m3-sec); margin-top: 0.35rem;">Your project brief is in our queue—we'll reply shortly.</p>
				</div>
			<?php else : ?>
				<form method="post" action="">
					<?php wp_nonce_field( 'm3_hud_inquiry', 'm3_hud_nonce' ); ?>
					<div class="m3-field">
						<label for="m3_name">Name *</label>
						<input id="m3_name" name="m3_name" type="text" class="m3-input" required />
					</div>
					<div class="m3-field">
						<label for="m3_email">Email *</label>
						<input id="m3_email" name="m3_email" type="email" class="m3-input" required />
					</div>
					<div class="m3-field">
						<label for="m3_service">Service Pillar</label>
						<select id="m3_service" name="m3_service" class="m3-input">
							<option value="Video Production">Video Production</option>
							<option value="Web Design & WordPress">Web Design &amp; WordPress</option>
							<option value="Music Score & Audio">Music Score &amp; Audio</option>
							<option value="Branding & Identity">Branding &amp; Identity</option>
						</select>
					</div>
					<div class="m3-field">
						<label for="m3_notes">Project Brief *</label>
						<textarea id="m3_notes" name="m3_notes" rows="4" class="m3-input" required placeholder="Timeline, goals, and deliverables..."></textarea>
					</div>
					<button type="submit" class="m3-btn m3-btn-red" style="width: 100%;">SEND PROJECT BRIEF ›</button>
				</form>
			<?php endif; ?>
		</div>
	</div>
</main>

<?php
get_footer();
