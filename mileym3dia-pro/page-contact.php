<?php
/**
 * Template Name: Contact
 *
 * MILEYM3DIA Pro — Contact & Project Inquiry (Cobalt Blue #027DEE)
 * Every price tier, service option, email, location, and promo label is editable in WP Customizer.
 *
 * @package mileym3dia-pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$m3_email         = get_theme_mod( 'm3_studio_email', 'hello@mileym3dia.com' );
$m3_location      = get_theme_mod( 'm3_studio_location', 'Available Locally & Remote' );
$m3_location_desc = get_theme_mod(
	'm3_studio_location_desc',
	'On-location video production and remote web design, branding, and audio collaboration.'
);
$m3_hours         = get_theme_mod( 'm3_studio_hours', 'Mon–Fri · Replies within 24 hours' );
$m3_promo_code    = get_theme_mod( 'm3_promo_code', 'M3FIRST10' );
$m3_promo_head    = get_theme_mod( 'm3_promo_headline', '10% Off Your First Studio Project' );
$m3_heading       = get_theme_mod( 'm3_contact_heading', "Let's Build Something Memorable." );
$m3_lead          = get_theme_mod(
	'm3_contact_lead',
	'Share your project details, timeline, and goals below. Every inquiry goes straight to our studio.'
);
$m3_show_budget   = (bool) get_theme_mod( 'm3_show_budget_field', true );
$m3_budget_label  = get_theme_mod( 'm3_contact_budget_label', 'Estimated Budget Range' );
$m3_submit_label  = get_theme_mod( 'm3_contact_submit_label', 'Send Project Inquiry ›' );

$m3_service_opts = m3_pro_parse_lines( get_theme_mod( 'm3_contact_services', m3_pro_default_contact_services() ) );
if ( empty( $m3_service_opts ) ) {
	$m3_service_opts = m3_pro_parse_lines( m3_pro_default_contact_services() );
}

$m3_budget_opts = m3_pro_parse_lines( get_theme_mod( 'm3_contact_budgets', m3_pro_default_contact_budgets() ) );
if ( empty( $m3_budget_opts ) ) {
	$m3_budget_opts = m3_pro_parse_lines( m3_pro_default_contact_budgets() );
}

$m3_sent        = isset( $_GET['status'] ) && 'sent' === sanitize_key( wp_unslash( $_GET['status'] ) );
$m3_prefill_svc = isset( $_GET['service'] ) ? sanitize_text_field( wp_unslash( $_GET['service'] ) ) : '';
$m3_prefill_prm = isset( $_GET['promo'] ) ? sanitize_text_field( wp_unslash( $_GET['promo'] ) ) : '';
?>

<main id="primary" class="zone-blue">
	<div class="m3-banner-stage">
		<img
			src="<?php echo esc_url( m3_pro_banner_url( 4 ) ); ?>"
			alt="<?php esc_attr_e( 'Your Vision. Our Creation. Limitless Possibilities.', 'mileym3dia-pro' ); ?>"
			width="1024"
			height="169"
		/>
	</div>

	<?php
	get_template_part(
		'template-parts/subpage-header',
		null,
		array(
			'eyebrow' => __( 'Start a Conversation', 'mileym3dia-pro' ),
			'title'   => $m3_heading,
			'lead'    => $m3_lead,
		)
	);
	?>

	<section class="m3-section m3-section-blue-bg">
		<div class="m3-container">
			<div class="m3-grid-2" style="align-items: start;">
				<div style="display: grid; gap: 1.15rem;">
					<div class="m3-panel">
						<div>
							<span class="m3-eyebrow"><?php esc_html_e( 'Direct Studio Email', 'mileym3dia-pro' ); ?></span>
							<h2 class="m3-h3" style="margin-bottom: 0.35rem;">
								<a href="<?php echo esc_url( 'mailto:' . antispambot( $m3_email ) ); ?>">
									<?php echo esc_html( antispambot( $m3_email ) ); ?>
								</a>
							</h2>
							<p style="font-size: 0.9rem; color: var(--text-secondary);">
								<?php echo esc_html( $m3_hours ); ?>
							</p>
						</div>
					</div>

					<div class="m3-panel">
						<div>
							<span class="m3-eyebrow"><?php esc_html_e( 'Availability & Location', 'mileym3dia-pro' ); ?></span>
							<h2 class="m3-h3" style="margin-bottom: 0.35rem;"><?php echo esc_html( $m3_location ); ?></h2>
							<?php if ( ! empty( $m3_location_desc ) ) : ?>
								<p style="font-size: 0.9rem; color: var(--text-secondary);">
									<?php echo wp_kses_post( m3_pro_brand_text( $m3_location_desc ) ); ?>
								</p>
							<?php endif; ?>
						</div>
					</div>

					<?php if ( ! empty( $m3_promo_code ) ) : ?>
						<div class="m3-panel">
							<div>
								<span class="m3-eyebrow" style="color: var(--m3-volt);"><?php esc_html_e( 'New Client Credit', 'mileym3dia-pro' ); ?></span>
								<h2 class="m3-h3" style="margin-bottom: 0.35rem;">
									<?php echo esc_html( $m3_promo_head . ' (' . $m3_promo_code . ')' ); ?>
								</h2>
								<p style="font-size: 0.9rem; color: var(--text-secondary);">
									<?php esc_html_e( 'Mention the code in your inquiry notes to apply it to your first studio booking.', 'mileym3dia-pro' ); ?>
								</p>
							</div>
						</div>
					<?php endif; ?>
				</div>

				<div class="m3-panel" style="padding: 2rem;">
					<?php if ( $m3_sent ) : ?>
						<div style="padding: 1rem 1.2rem; border-radius: var(--radius-sm); background: var(--zone-soft); border: 1px solid var(--zone-color); margin-bottom: 1.25rem;">
							<strong style="color: var(--text-white); display: block; margin-bottom: 0.2rem;">
								<?php esc_html_e( 'Inquiry Received', 'mileym3dia-pro' ); ?>
							</strong>
							<span style="font-size: 0.9rem; color: var(--text-secondary);">
								<?php esc_html_e( 'Thank you for reaching out. We will review your project notes and respond within one business day.', 'mileym3dia-pro' ); ?>
							</span>
						</div>
					<?php endif; ?>

					<form method="post" action="<?php echo esc_url( get_permalink() ); ?>">
						<?php wp_nonce_field( 'm3_pro_form_submit', 'm3_pro_nonce' ); ?>
						<input type="hidden" name="m3_form_type" value="contact_quote" />
						<div class="screen-reader-text" aria-hidden="true">
							<label for="m3_contact_fax">Fax</label>
							<input type="text" id="m3_contact_fax" name="m3_company_fax" tabindex="-1" autocomplete="off" />
						</div>

						<div class="m3-field">
							<label for="m3_name"><?php esc_html_e( 'Your Name *', 'mileym3dia-pro' ); ?></label>
							<input class="m3-input" type="text" id="m3_name" name="m3_name" required placeholder="<?php esc_attr_e( 'Jordan Miles', 'mileym3dia-pro' ); ?>" />
						</div>

						<div class="m3-field">
							<label for="m3_email"><?php esc_html_e( 'Email Address *', 'mileym3dia-pro' ); ?></label>
							<input class="m3-input" type="email" id="m3_email" name="m3_email" required placeholder="<?php esc_attr_e( 'jordan@company.com', 'mileym3dia-pro' ); ?>" />
						</div>

						<div class="m3-field">
							<label for="m3_service"><?php esc_html_e( 'Service / Project Type', 'mileym3dia-pro' ); ?></label>
							<select class="m3-input" id="m3_service" name="m3_service">
								<?php foreach ( $m3_service_opts as $opt ) : ?>
									<option value="<?php echo esc_attr( $opt ); ?>" <?php selected( $m3_prefill_svc, $opt ); ?>>
										<?php echo esc_html( $opt ); ?>
									</option>
								<?php endforeach; ?>
							</select>
						</div>

						<?php if ( $m3_show_budget ) : ?>
							<div class="m3-field">
								<label for="m3_budget"><?php echo esc_html( $m3_budget_label ); ?></label>
								<select class="m3-input" id="m3_budget" name="m3_budget">
									<?php foreach ( $m3_budget_opts as $budget_opt ) : ?>
										<option value="<?php echo esc_attr( $budget_opt ); ?>">
											<?php echo esc_html( $budget_opt ); ?>
										</option>
									<?php endforeach; ?>
								</select>
							</div>
						<?php endif; ?>

						<div class="m3-field">
							<label for="m3_message"><?php esc_html_e( 'Project Details & Timeline *', 'mileym3dia-pro' ); ?></label>
							<textarea class="m3-input" id="m3_message" name="m3_message" rows="4" required placeholder="<?php esc_attr_e( 'Tell us what you need built, target dates, and any reference links...', 'mileym3dia-pro' ); ?>"><?php echo $m3_prefill_prm ? esc_textarea( 'Promo Code: ' . $m3_prefill_prm . "\n" ) : ''; ?></textarea>
						</div>

						<button type="submit" class="m3-btn m3-btn-blue" style="width: 100%;">
							<?php echo esc_html( $m3_submit_label ); ?>
						</button>
					</form>
				</div>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
