<?php
/**
 * Template Name: M3 Contact — Quote Form
 *
 * Studio Inquiry & Project Quote Form
 *
 * @package mileym3dia
 */

$m3_sent = false;
if ( 'POST' === $_SERVER['REQUEST_METHOD'] && isset( $_POST['m3_contact_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['m3_contact_nonce'] ) ), 'm3_send_inquiry' ) ) {
	$name    = isset( $_POST['m3_name'] ) ? sanitize_text_field( wp_unslash( $_POST['m3_name'] ) ) : '';
	$email   = isset( $_POST['m3_email'] ) ? sanitize_email( wp_unslash( $_POST['m3_email'] ) ) : '';
	$project = isset( $_POST['m3_project_type'] ) ? sanitize_text_field( wp_unslash( $_POST['m3_project_type'] ) ) : '';
	$message = isset( $_POST['m3_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['m3_message'] ) ) : '';

	if ( $name && is_email( $email ) && $message ) {
		wp_mail(
			get_option( 'admin_email' ),
			sprintf( '[MILEYM3DIA Inquiry] %s — %s', $project, $name ),
			"Name: {$name}\nEmail: {$email}\nService: {$project}\n\nMessage:\n{$message}",
			array( 'Reply-To: ' . $email )
		);
		$m3_sent = true;
	}
}

get_header();
get_template_part( 'template-parts/m3-banner' );
?>

<main id="primary" class="m3-section" style="border-bottom: none;">
	<div class="m3-container grid-2">
		<div>
			<span class="eyebrow">START A CONVERSATION</span>
			<h2 class="type-h2" style="margin-bottom: 1rem;">GET IN TOUCH.</h2>
			<p style="color: var(--text-secondary); margin-bottom: 1.75rem; max-width: 46ch;">
				Have a project in mind, a collaboration idea, or want a custom quote? Fill out the studio brief and we'll get back to you fast.
			</p>

			<div style="display: flex; flex-direction: column; gap: 1rem;">
				<div class="m3-card" style="padding: 1.15rem;">
					<span class="mono-tag">DIRECT EMAIL</span>
					<a href="mailto:hello@mileym3dia.com" style="font-weight: 700; color: var(--page-accent);">hello@mileym3dia.com</a>
				</div>
				<div class="m3-card" style="padding: 1.15rem;">
					<span class="mono-tag">FIRST PROJECT PROMO</span>
					<div>Mention code <strong style="color: var(--m3-volt);">M3FIRST10</strong> for 10% off your first booking.</div>
				</div>
			</div>
		</div>

		<div class="m3-card" style="padding: 2rem;">
			<?php if ( $m3_sent ) : ?>
				<div style="padding: 1.5rem; border: 1px solid var(--m3-green); border-radius: 6px;">
					<span class="mono-tag" style="color: var(--m3-green);">● MESSAGE RECEIVED</span>
					<h3 class="type-h3" style="margin-top: 0.5rem;">THANKS FOR REACHING OUT!</h3>
					<p style="color: var(--text-secondary); margin-top: 0.4rem;">We've received your project details and will reply shortly.</p>
				</div>
			<?php else : ?>
				<form method="post" action="">
					<?php wp_nonce_field( 'm3_send_inquiry', 'm3_contact_nonce' ); ?>
					<div class="m3-field">
						<label for="m3_name">Name *</label>
						<input id="m3_name" name="m3_name" type="text" class="m3-input" required />
					</div>
					<div class="m3-field">
						<label for="m3_email">Email *</label>
						<input id="m3_email" name="m3_email" type="email" class="m3-input" required />
					</div>
					<div class="m3-field">
						<label for="m3_project_type">Project Type</label>
						<select id="m3_project_type" name="m3_project_type" class="m3-input">
							<option value="Video Production">Video Production</option>
							<option value="Web Design & WordPress">Web Design &amp; WordPress</option>
							<option value="Branding & Content">Branding &amp; Content</option>
							<option value="Music & Audio Production">Music &amp; Audio Production</option>
							<option value="General Collaboration">General Collaboration</option>
						</select>
					</div>
					<div class="m3-field">
						<label for="m3_message">Project Details *</label>
						<textarea id="m3_message" name="m3_message" rows="4" class="m3-input" required placeholder="Tell us about your timeline, goals, and vision..."></textarea>
					</div>
					<button type="submit" class="btn-m3 btn-accent" style="width: 100%;">SEND MESSAGE ›</button>
				</form>
			<?php endif; ?>
		</div>
	</div>
</main>

<?php
get_footer();
