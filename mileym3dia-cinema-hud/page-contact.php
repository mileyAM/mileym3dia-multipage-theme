<?php
/**
 * Template Name: M3 Contact — Studio Quote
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
			sprintf( '[MILEYM3DIA Inquiry] %s — %s', $service, $name ),
			"Name: {$name}\nEmail: {$email}\nService: {$service}\n\nMessage:\n{$notes}",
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
		'eyebrow'     => 'CONTACT',
		'headline'    => "LET'S WORK",
		'accent_word' => 'TOGETHER.',
		'lead'        => "Have a project in mind, a question, or want a custom quote? Fill out the form below and we'll get back to you soon.",
	)
);
?>

<main id="primary" class="m3-section-dark">
	<div class="m3-wrap m3-grid-2" style="align-items: start;">
		<div>
			<span class="m3-eyebrow">GET IN TOUCH</span>
			<h2 class="m3-h2" style="margin-bottom: 1rem;">START YOUR PROJECT.</h2>
			<p style="color: var(--m3-text-sec); margin-bottom: 1.75rem; max-width: 44ch;">
				From video production and custom websites to music production and branding, tell us what you're building.
			</p>

			<div style="display: flex; flex-direction: column; gap: 1rem;">
				<div class="m3-feature-box" style="padding: 1.25rem;">
					<div>
						<div style="font-size: 0.72rem; font-weight: 700; letter-spacing: 0.12em; text-transform: uppercase; color: var(--m3-text-muted);">EMAIL</div>
						<a href="mailto:hello@mileym3dia.com" style="font-weight: 700; font-size: 1.02rem; color: var(--m3-white);">hello@mileym3dia.com</a>
					</div>
				</div>
				<div class="m3-feature-box" style="padding: 1.25rem;">
					<div>
						<div style="font-size: 0.72rem; font-weight: 700; letter-spacing: 0.12em; text-transform: uppercase; color: var(--m3-text-muted);">LOCATION</div>
						<div style="font-weight: 700; font-size: 1.02rem;">Telford, PA &bull; Available Worldwide</div>
					</div>
				</div>
			</div>
		</div>

		<div class="m3-feature-box" style="padding: 2rem;">
			<?php if ( $m3_sent ) : ?>
				<div style="padding: 1.25rem; border: 1px solid var(--m3-red); border-radius: 6px;">
					<span class="m3-eyebrow">MESSAGE SENT</span>
					<h3 class="m3-h3">THANKS FOR REACHING OUT!</h3>
					<p style="color: var(--m3-text-sec); margin-top: 0.4rem;">We received your message and will reply shortly.</p>
				</div>
			<?php else : ?>
				<form method="post" action="" style="width: 100%;">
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
						<label for="m3_service">Project Type</label>
						<select id="m3_service" name="m3_service" class="m3-input">
							<option value="Video Production">Video Production</option>
							<option value="Web Design">Web Design</option>
							<option value="Music Production">Music Production</option>
							<option value="Branding & Content">Branding &amp; Content</option>
						</select>
					</div>
					<div class="m3-field">
						<label for="m3_notes">Message *</label>
						<textarea id="m3_notes" name="m3_notes" rows="4" class="m3-input" required placeholder="Tell us about your project..."></textarea>
					</div>
					<button type="submit" class="m3-btn m3-btn-primary" style="width: 100%;">SEND MESSAGE ›</button>
				</form>
			<?php endif; ?>
		</div>
	</div>
</main>

<?php
get_footer();
