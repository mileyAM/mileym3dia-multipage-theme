<?php
/**
 * Template Name: Contact
 *
 * MILEYM3DIA Royal Studio — Contact & Project Quote Page
 * Location, hours, services, and budget/price options are all editable in Appearance -> Customize.
 *
 * @package mileym3dia-royal-restrained
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$m3_email         = get_theme_mod( 'm3_royal_email', 'hello@mileym3dia.com' );
$m3_location      = get_theme_mod( 'm3_royal_location', 'Available Locally & Worldwide' );
$m3_location_desc = get_theme_mod( 'm3_royal_location_desc', 'On-location video shoots and remote web, branding, and audio collaboration.' );
$m3_hours         = get_theme_mod( 'm3_royal_hours', 'Mon–Fri · Replies within 24 hours' );
$m3_show_budget   = (bool) get_theme_mod( 'm3_royal_show_budget', true );
$m3_sent          = isset( $_GET['status'] ) && 'sent' === sanitize_key( wp_unslash( $_GET['status'] ) );
$m3_prefill_svc   = isset( $_GET['service'] ) ? sanitize_text_field( wp_unslash( $_GET['service'] ) ) : '';

$m3_service_lines = array_filter(
	array_map(
		'trim',
		explode(
			"\n",
			get_theme_mod(
				'm3_royal_service_options',
				"Video Production\nWeb Design\nMusic Production\nBranding & Content\nFull Project Package"
			)
		)
	)
);

$m3_budget_lines = array_filter(
	array_map(
		'trim',
		explode(
			"\n",
			get_theme_mod(
				'm3_royal_budget_options',
				"Request Custom Quote\nUnder $1,500\n$1,500 – $3,500\n$3,500 – $7,500\n$7,500+"
			)
		)
	)
);
?>

<main id="primary">
	<?php
	get_template_part(
		'template-parts/subpage-header',
		null,
		array(
			'eyebrow' => __( 'CONTACT', 'mileym3dia-royal-restrained' ),
			'title'   => __( 'GET A QUOTE.', 'mileym3dia-royal-restrained' ),
			'lead'    => __( 'Tell us about your project, timeline, and goals below. We reply within one business day.', 'mileym3dia-royal-restrained' ),
		)
	);
	?>

	<section class="rs-dark-band">
		<div class="rs-container rs-grid-2" style="align-items: start;">
			<div style="display: grid; gap: 1.15rem;">
				<div class="rs-panel">
					<div>
						<span class="eyebrow"><?php esc_html_e( 'Direct Email', 'mileym3dia-royal-restrained' ); ?></span>
						<h2 class="type-h3" style="margin-bottom: 0.35rem;">
							<a href="<?php echo esc_url( 'mailto:' . antispambot( $m3_email ) ); ?>">
								<?php echo esc_html( antispambot( $m3_email ) ); ?>
							</a>
						</h2>
						<p style="font-size: 0.9rem; color: var(--text-secondary);"><?php echo esc_html( $m3_hours ); ?></p>
					</div>
				</div>

				<div class="rs-panel">
					<div>
						<span class="eyebrow"><?php esc_html_e( 'Location', 'mileym3dia-royal-restrained' ); ?></span>
						<h2 class="type-h3" style="margin-bottom: 0.35rem;"><?php echo esc_html( $m3_location ); ?></h2>
						<p style="font-size: 0.9rem; color: var(--text-secondary);"><?php echo esc_html( $m3_location_desc ); ?></p>
					</div>
				</div>
			</div>

			<div class="rs-panel" style="padding: 2rem;">
				<?php if ( $m3_sent ) : ?>
					<div style="padding: 0.95rem 1.1rem; border-radius: var(--radius-sm); background: rgba(200,255,0,0.12); border: 1px solid var(--accent-spark); margin-bottom: 1rem;">
						<strong><?php esc_html_e( 'Message Sent — Thank You!', 'mileym3dia-royal-restrained' ); ?></strong>
					</div>
				<?php endif; ?>

				<form method="post" action="<?php echo esc_url( get_permalink() ); ?>">
					<?php wp_nonce_field( 'm3_royal_form_action', 'm3_royal_nonce' ); ?>
					<input type="hidden" name="m3_royal_form_type" value="studio_quote" />
					<div class="screen-reader-text" aria-hidden="true">
						<label for="m3_contact_fax">Fax</label>
						<input type="text" id="m3_contact_fax" name="m3_company_fax" tabindex="-1" autocomplete="off" />
					</div>

					<div class="rs-field">
						<label for="m3_name"><?php esc_html_e( 'Your Name *', 'mileym3dia-royal-restrained' ); ?></label>
						<input class="studio-input" type="text" id="m3_name" name="m3_name" required placeholder="<?php esc_attr_e( 'Your name', 'mileym3dia-royal-restrained' ); ?>" />
					</div>

					<div class="rs-field">
						<label for="m3_email"><?php esc_html_e( 'Email Address *', 'mileym3dia-royal-restrained' ); ?></label>
						<input class="studio-input" type="email" id="m3_email" name="m3_email" required placeholder="<?php esc_attr_e( 'you@company.com', 'mileym3dia-royal-restrained' ); ?>" />
					</div>

					<div class="rs-field">
						<label for="m3_service"><?php esc_html_e( 'Service Needed', 'mileym3dia-royal-restrained' ); ?></label>
						<select class="studio-input" id="m3_service" name="m3_service">
							<?php foreach ( $m3_service_lines as $opt ) : ?>
								<option value="<?php echo esc_attr( $opt ); ?>" <?php selected( $m3_prefill_svc, $opt ); ?>><?php echo esc_html( $opt ); ?></option>
							<?php endforeach; ?>
						</select>
					</div>

					<?php if ( $m3_show_budget && ! empty( $m3_budget_lines ) ) : ?>
						<div class="rs-field">
							<label for="m3_budget"><?php esc_html_e( 'Estimated Budget', 'mileym3dia-royal-restrained' ); ?></label>
							<select class="studio-input" id="m3_budget" name="m3_budget">
								<?php foreach ( $m3_budget_lines as $bopt ) : ?>
									<option value="<?php echo esc_attr( $bopt ); ?>"><?php echo esc_html( $bopt ); ?></option>
								<?php endforeach; ?>
							</select>
						</div>
					<?php endif; ?>

					<div class="rs-field">
						<label for="m3_message"><?php esc_html_e( 'Project Details *', 'mileym3dia-royal-restrained' ); ?></label>
						<textarea class="studio-input" id="m3_message" name="m3_message" rows="4" required placeholder="<?php esc_attr_e( 'Tell us about your project, goals, and timeline...', 'mileym3dia-royal-restrained' ); ?>"></textarea>
					</div>

					<button type="submit" class="btn btn-primary" style="width: 100%;">
						<?php esc_html_e( 'Send Inquiry ›', 'mileym3dia-royal-restrained' ); ?>
					</button>
				</form>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
