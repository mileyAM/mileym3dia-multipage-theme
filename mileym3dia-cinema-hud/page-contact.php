<?php
/**
 * Template Name: M3 Contact — Studio Quote
 *
 * Lowered & Editable Job/Project Budget Tiers + Editable Services, Email, Location & Hours
 * via WordPress Customizer (Appearance -> Customize -> MILEYM3DIA Studio Settings).
 *
 * @package mileym3dia-hud
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$m3_email        = get_theme_mod( 'm3_studio_email', 'hello@mileym3dia.com' );
$m3_location     = get_theme_mod( 'm3_studio_location', 'Telford, PA • Available Worldwide' );
$m3_hours        = get_theme_mod( 'm3_studio_hours', 'Mon–Fri • Replies within 24 hours' );
$m3_heading      = get_theme_mod( 'm3_contact_heading', 'START YOUR PROJECT.' );
$m3_lead         = get_theme_mod(
	'm3_contact_lead',
	"From video production and custom websites to music production and branding, tell us what you're building."
);
$m3_show_budget  = (bool) get_theme_mod( 'm3_show_budget_field', true );
$m3_budget_label = get_theme_mod( 'm3_contact_budget_label', 'Estimated Budget Range' );
$m3_submit_label = get_theme_mod( 'm3_contact_submit_label', 'SEND MESSAGE ›' );

$m3_service_opts = m3_hud_parse_lines( get_theme_mod( 'm3_contact_services', m3_hud_default_services_list() ) );
if ( empty( $m3_service_opts ) ) {
	$m3_service_opts = m3_hud_parse_lines( m3_hud_default_services_list() );
}

$m3_budget_opts = m3_hud_parse_lines( get_theme_mod( 'm3_contact_budgets', m3_hud_default_budgets_list() ) );
if ( empty( $m3_budget_opts ) ) {
	$m3_budget_opts = m3_hud_parse_lines( m3_hud_default_budgets_list() );
}

$m3_sent        = isset( $_GET['status'] ) && 'sent' === sanitize_key( wp_unslash( $_GET['status'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$m3_prefill_svc = isset( $_GET['service'] ) ? sanitize_text_field( wp_unslash( $_GET['service'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$m3_prefill_mj  = isset( $_GET['minijob'] ) ? sanitize_text_field( wp_unslash( $_GET['minijob'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
if ( ! empty( $m3_prefill_svc ) && ! in_array( $m3_prefill_svc, $m3_service_opts, true ) ) {
	array_unshift( $m3_service_opts, $m3_prefill_svc );
}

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
			<span class="m3-eyebrow"><?php esc_html_e( 'GET IN TOUCH', 'mileym3dia-hud' ); ?></span>
			<h2 class="m3-h2" style="margin-bottom: 1rem;"><?php echo wp_kses_post( m3_hud_brand_text( $m3_heading ) ); ?></h2>
			<p style="color: var(--m3-text-sec); margin-bottom: 1.75rem; max-width: 44ch;">
				<?php echo wp_kses_post( m3_hud_brand_text( $m3_lead ) ); ?>
			</p>

			<div style="display: flex; flex-direction: column; gap: 1rem;">
				<?php if ( ! empty( $m3_email ) ) : ?>
					<div class="m3-feature-box" style="padding: 1.25rem;">
						<div>
							<div style="font-size: 0.72rem; font-weight: 700; letter-spacing: 0.12em; text-transform: uppercase; color: var(--m3-text-muted);">
								<?php esc_html_e( 'EMAIL', 'mileym3dia-hud' ); ?>
							</div>
							<a href="<?php echo esc_url( 'mailto:' . antispambot( $m3_email ) ); ?>" style="font-weight: 700; font-size: 1.02rem; color: var(--m3-white);">
								<?php echo esc_html( antispambot( $m3_email ) ); ?>
							</a>
						</div>
					</div>
				<?php endif; ?>

				<?php if ( ! empty( $m3_location ) ) : ?>
					<div class="m3-feature-box" style="padding: 1.25rem;">
						<div>
							<div style="font-size: 0.72rem; font-weight: 700; letter-spacing: 0.12em; text-transform: uppercase; color: var(--m3-text-muted);">
								<?php esc_html_e( 'LOCATION', 'mileym3dia-hud' ); ?>
							</div>
							<div style="font-weight: 700; font-size: 1.02rem;"><?php echo esc_html( $m3_location ); ?></div>
						</div>
					</div>
				<?php endif; ?>

				<?php if ( ! empty( $m3_hours ) ) : ?>
					<div class="m3-feature-box" style="padding: 1.25rem;">
						<div>
							<div style="font-size: 0.72rem; font-weight: 700; letter-spacing: 0.12em; text-transform: uppercase; color: var(--m3-text-muted);">
								<?php esc_html_e( 'RESPONSE TIME', 'mileym3dia-hud' ); ?>
							</div>
							<div style="font-weight: 700; font-size: 1.02rem;"><?php echo esc_html( $m3_hours ); ?></div>
						</div>
					</div>
				<?php endif; ?>
			</div>
		</div>

		<div class="m3-feature-box" style="padding: 2rem;">
			<?php if ( $m3_sent ) : ?>
				<div style="padding: 1.15rem 1.25rem; border: 1px solid var(--m3-red); background: var(--m3-red-soft); border-radius: 6px; margin-bottom: 0.5rem;">
					<span class="m3-eyebrow" style="margin-bottom: 0.3rem;"><?php esc_html_e( 'MESSAGE SENT', 'mileym3dia-hud' ); ?></span>
					<h3 class="m3-h3"><?php esc_html_e( 'THANKS FOR REACHING OUT!', 'mileym3dia-hud' ); ?></h3>
					<p style="color: var(--m3-text-sec); margin-top: 0.35rem; font-size: 0.9rem;">
						<?php esc_html_e( 'We received your message and will reply within one business day.', 'mileym3dia-hud' ); ?>
					</p>
				</div>
			<?php endif; ?>

			<form method="post" action="<?php echo esc_url( get_permalink() ); ?>" style="width: 100%;">
				<?php wp_nonce_field( 'm3_hud_form_submit', 'm3_hud_nonce' ); ?>
				<input type="hidden" name="m3_hud_form_type" value="contact_quote" />
				<div class="screen-reader-text" aria-hidden="true">
					<label for="m3_hud_fax">Fax</label>
					<input type="text" id="m3_hud_fax" name="m3_company_fax" tabindex="-1" autocomplete="off" />
				</div>

				<div class="m3-field">
					<label for="m3_name"><?php esc_html_e( 'Name *', 'mileym3dia-hud' ); ?></label>
					<input id="m3_name" name="m3_name" type="text" class="m3-input" required placeholder="<?php esc_attr_e( 'Your name', 'mileym3dia-hud' ); ?>" />
				</div>

				<div class="m3-field">
					<label for="m3_email"><?php esc_html_e( 'Email *', 'mileym3dia-hud' ); ?></label>
					<input id="m3_email" name="m3_email" type="email" class="m3-input" required placeholder="<?php esc_attr_e( 'you@example.com', 'mileym3dia-hud' ); ?>" />
				</div>

				<div class="m3-field">
					<label for="m3_service"><?php esc_html_e( 'Project Type', 'mileym3dia-hud' ); ?></label>
					<select id="m3_service" name="m3_service" class="m3-input">
						<?php foreach ( $m3_service_opts as $svc_opt ) : ?>
							<option value="<?php echo esc_attr( $svc_opt ); ?>" <?php selected( $m3_prefill_svc, $svc_opt ); ?>>
								<?php echo esc_html( $svc_opt ); ?>
							</option>
						<?php endforeach; ?>
					</select>
				</div>

				<?php if ( $m3_show_budget ) : ?>
					<div class="m3-field">
						<label for="m3_budget"><?php echo esc_html( $m3_budget_label ); ?></label>
						<select id="m3_budget" name="m3_budget" class="m3-input">
							<?php foreach ( $m3_budget_opts as $b_opt ) : ?>
								<option value="<?php echo esc_attr( $b_opt ); ?>"><?php echo esc_html( $b_opt ); ?></option>
							<?php endforeach; ?>
						</select>
					</div>
				<?php endif; ?>

				<div class="m3-field">
					<label for="m3_notes"><?php esc_html_e( 'Message *', 'mileym3dia-hud' ); ?></label>
					<textarea id="m3_notes" name="m3_notes" rows="4" class="m3-input" required placeholder="<?php esc_attr_e( 'Tell us about your project, goals, and target dates...', 'mileym3dia-hud' ); ?>"><?php echo ! empty( $m3_prefill_mj ) ? esc_textarea( sprintf( __( "Interested in Mini-Job: %s\n\nProject details & timeline: ", 'mileym3dia-hud' ), $m3_prefill_mj ) ) : ''; ?></textarea>
				</div>

				<button type="submit" class="m3-btn m3-btn-primary" style="width: 100%;">
					<?php echo esc_html( $m3_submit_label ); ?>
				</button>
			</form>
		</div>
	</div>
</main>

<?php
get_footer();
