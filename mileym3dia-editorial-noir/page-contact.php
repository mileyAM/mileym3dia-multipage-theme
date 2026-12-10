<?php
/**
 * Template Name: Contact
 *
 * MILEYM3DIA Editorial Noir — Studio Inquiry & Resource Submission Page
 * Location, hours, service options, and budget/price tiers are all editable in Appearance -> Customize.
 *
 * @package mileym3dia-editorial-noir
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$m3_email         = get_theme_mod( 'm3_noir_email', 'hello@mileym3dia.com' );
$m3_location      = get_theme_mod( 'm3_noir_location', 'Available Locally & Worldwide' );
$m3_location_desc = get_theme_mod( 'm3_noir_location_desc', 'Available for on-location video shoots and remote web, branding, and audio collaboration.' );
$m3_hours         = get_theme_mod( 'm3_noir_hours', 'Mon–Fri · Replies within 1 business day' );
$m3_booking       = get_theme_mod( 'm3_noir_booking_status', 'Studio Booking Open' );
$m3_show_budget   = (bool) get_theme_mod( 'm3_noir_show_budget_field', true );
$m3_received      = isset( $_GET['inquiry'] ) && 'received' === sanitize_key( wp_unslash( $_GET['inquiry'] ) );
$m3_topic         = isset( $_GET['topic'] ) ? sanitize_text_field( wp_unslash( $_GET['topic'] ) ) : '';

$m3_service_lines = array_filter(
	array_map(
		'trim',
		explode(
			"\n",
			get_theme_mod(
				'm3_noir_service_options',
				"Custom WordPress Web Design\nCommercial Video Production\nOriginal Music & Sound Design\nVisual Identity & Branding\nSubmit a Tool to the Index"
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
				'm3_noir_budget_options',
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
			'eyebrow' => __( 'Get In Touch', 'mileym3dia-editorial-noir' ),
			'title'   => __( "Let's build something", 'mileym3dia-editorial-noir' ),
			'serif'   => __( 'memorable.', 'mileym3dia-editorial-noir' ),
			'lead'    => __( 'Tell us about your project timeline, goals, or tool submission below. We reply within one business day.', 'mileym3dia-editorial-noir' ),
		)
	);
	?>

	<section class="en-section">
		<div class="en-container en-grid-2" style="align-items: start;">
			<div style="display: grid; gap: 1.15rem;">
				<div class="en-tool-card">
					<div>
						<span class="sg-index"><?php esc_html_e( 'Direct Email', 'mileym3dia-editorial-noir' ); ?></span>
						<h2 class="type-h3" style="margin-bottom: 0.35rem;">
							<a href="<?php echo esc_url( 'mailto:' . antispambot( $m3_email ) ); ?>">
								<?php echo esc_html( antispambot( $m3_email ) ); ?>
							</a>
						</h2>
						<p class="type-body" style="font-size: 0.9rem;"><?php echo esc_html( $m3_hours ); ?></p>
					</div>
					<?php if ( ! empty( $m3_booking ) ) : ?>
						<span class="badge badge-verified">&bull; <?php echo esc_html( $m3_booking ); ?></span>
					<?php endif; ?>
				</div>

				<div class="en-tool-card">
					<div>
						<span class="sg-index"><?php esc_html_e( 'Location & Availability', 'mileym3dia-editorial-noir' ); ?></span>
						<h2 class="type-h3" style="margin-bottom: 0.35rem;"><?php echo esc_html( $m3_location ); ?></h2>
						<p class="type-body" style="font-size: 0.9rem;"><?php echo esc_html( $m3_location_desc ); ?></p>
					</div>
				</div>
			</div>

			<div class="en-tool-card" style="padding: 2rem;">
				<?php if ( $m3_received ) : ?>
					<div style="padding: 1rem 1.15rem; border-radius: var(--radius-sm); background: var(--color-accent-subtle); border: 1px solid var(--color-accent); margin-bottom: 1rem;">
						<strong style="color: var(--text-primary); display: block; margin-bottom: 0.2rem;">
							<?php esc_html_e( 'Inquiry Received', 'mileym3dia-editorial-noir' ); ?>
						</strong>
						<span style="font-size: 0.9rem; color: var(--text-secondary);">
							<?php esc_html_e( 'Thank you—we received your message and will respond within one business day.', 'mileym3dia-editorial-noir' ); ?>
						</span>
					</div>
				<?php endif; ?>

				<form method="post" action="<?php echo esc_url( get_permalink() ); ?>">
					<?php wp_nonce_field( 'm3_noir_form_action', 'm3_noir_nonce' ); ?>
					<input type="hidden" name="m3_noir_form_type" value="studio_inquiry" />
					<div class="screen-reader-text" aria-hidden="true">
						<label for="m3_contact_telex">Telex</label>
						<input type="text" id="m3_contact_telex" name="m3_office_telex" tabindex="-1" autocomplete="off" />
					</div>

					<div class="en-field">
						<label for="m3_name">
							<span><?php esc_html_e( 'Your Name', 'mileym3dia-editorial-noir' ); ?></span>
							<span class="meta-label"><?php esc_html_e( 'Required', 'mileym3dia-editorial-noir' ); ?></span>
						</label>
						<input class="en-input" type="text" id="m3_name" name="m3_name" required placeholder="<?php esc_attr_e( 'Your name', 'mileym3dia-editorial-noir' ); ?>" />
					</div>

					<div class="en-field">
						<label for="m3_email">
							<span><?php esc_html_e( 'Email Address', 'mileym3dia-editorial-noir' ); ?></span>
							<span class="meta-label"><?php esc_html_e( 'Required', 'mileym3dia-editorial-noir' ); ?></span>
						</label>
						<input class="en-input" type="email" id="m3_email" name="m3_email" required placeholder="<?php esc_attr_e( 'you@company.com', 'mileym3dia-editorial-noir' ); ?>" />
					</div>

					<div class="en-field">
						<label for="m3_scope">
							<span><?php esc_html_e( 'Project Type', 'mileym3dia-editorial-noir' ); ?></span>
							<span class="meta-label"><?php esc_html_e( 'Service', 'mileym3dia-editorial-noir' ); ?></span>
						</label>
						<select class="en-input" id="m3_scope" name="m3_scope">
							<?php foreach ( $m3_service_lines as $tp ) : ?>
								<option value="<?php echo esc_attr( $tp ); ?>" <?php selected( $m3_topic, $tp ); ?>>
									<?php echo esc_html( $tp ); ?>
								</option>
							<?php endforeach; ?>
						</select>
					</div>

					<?php if ( $m3_show_budget && ! empty( $m3_budget_lines ) ) : ?>
						<div class="en-field">
							<label for="m3_budget">
								<span><?php esc_html_e( 'Estimated Budget', 'mileym3dia-editorial-noir' ); ?></span>
								<span class="meta-label"><?php esc_html_e( 'Optional', 'mileym3dia-editorial-noir' ); ?></span>
							</label>
							<select class="en-input" id="m3_budget" name="m3_budget">
								<?php foreach ( $m3_budget_lines as $b_opt ) : ?>
									<option value="<?php echo esc_attr( $b_opt ); ?>"><?php echo esc_html( $b_opt ); ?></option>
								<?php endforeach; ?>
							</select>
						</div>
					<?php endif; ?>

					<div class="en-field">
						<label for="m3_message">
							<span><?php esc_html_e( 'Project Details & Timeline', 'mileym3dia-editorial-noir' ); ?></span>
							<span class="meta-label"><?php esc_html_e( 'Required', 'mileym3dia-editorial-noir' ); ?></span>
						</label>
						<textarea class="en-input" id="m3_message" name="m3_message" rows="4" required placeholder="<?php esc_attr_e( 'Tell us what you are building, target dates, or reference links...', 'mileym3dia-editorial-noir' ); ?>"></textarea>
					</div>

					<button type="submit" class="btn btn-primary" style="width: 100%;">
						<?php esc_html_e( 'Send Inquiry →', 'mileym3dia-editorial-noir' ); ?>
					</button>
				</form>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
