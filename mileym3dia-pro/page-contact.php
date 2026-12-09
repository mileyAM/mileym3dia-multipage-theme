<?php
/**
 * Template Name: Contact
 *
 * MILEYM3DIA Pro — Contact & Project Inquiry (Cobalt Blue #027DEE)
 *
 * @package mileym3dia-pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$m3_email       = get_theme_mod( 'm3_studio_email', 'hello@mileym3dia.com' );
$m3_location    = get_theme_mod( 'm3_studio_location', 'Los Angeles, CA — Available Worldwide' );
$m3_hours       = get_theme_mod( 'm3_studio_hours', 'Mon–Fri · Replies within 24 hours' );
$m3_promo_code  = get_theme_mod( 'm3_promo_code', 'M3FIRST10' );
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
			'title'   => __( "Let's Build Something Memorable.", 'mileym3dia-pro' ),
			'lead'    => __( 'Share your project scope, target launch window, and goals below. Every inquiry goes directly to our producers—no sales scripts.', 'mileym3dia-pro' ),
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
							<span class="m3-eyebrow"><?php esc_html_e( 'Production Base', 'mileym3dia-pro' ); ?></span>
							<h2 class="m3-h3" style="margin-bottom: 0.35rem;"><?php echo esc_html( $m3_location ); ?></h2>
							<p style="font-size: 0.9rem; color: var(--text-secondary);">
								<?php esc_html_e( 'On-location video crews in Southern California and remote web, audio, and post-production collaboration worldwide.', 'mileym3dia-pro' ); ?>
							</p>
						</div>
					</div>

					<div class="m3-panel">
						<div>
							<span class="m3-eyebrow" style="color: var(--m3-volt);"><?php esc_html_e( 'New Client Credit', 'mileym3dia-pro' ); ?></span>
							<h2 class="m3-h3" style="margin-bottom: 0.35rem;">
								<?php
								/* translators: %s: promo code */
								printf( esc_html__( '10%% Off With Code %s', 'mileym3dia-pro' ), esc_html( $m3_promo_code ) );
								?>
							</h2>
							<p style="font-size: 0.9rem; color: var(--text-secondary);">
								<?php esc_html_e( 'Mention the code in your inquiry notes to apply it automatically to your first studio booking.', 'mileym3dia-pro' ); ?>
							</p>
						</div>
					</div>
				</div>

				<div class="m3-panel" style="padding: 2rem;">
					<?php if ( $m3_sent ) : ?>
						<div style="padding: 1rem 1.2rem; border-radius: var(--radius-sm); background: var(--zone-soft); border: 1px solid var(--zone-color); margin-bottom: 1.25rem;">
							<strong style="color: var(--text-white); display: block; margin-bottom: 0.2rem;">
								<?php esc_html_e( 'Inquiry Received', 'mileym3dia-pro' ); ?>
							</strong>
							<span style="font-size: 0.9rem; color: var(--text-secondary);">
								<?php esc_html_e( 'Thank you for reaching out. Our team will review your project notes and respond within one business day.', 'mileym3dia-pro' ); ?>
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
							<label for="m3_service"><?php esc_html_e( 'Project Discipline', 'mileym3dia-pro' ); ?></label>
							<select class="m3-input" id="m3_service" name="m3_service">
								<?php
								$m3_service_opts = array(
									'Commercial Video Production',
									'Custom WordPress Web Design',
									'Original Music & Sound Design',
									'Brand Identity & Art Direction',
									'Full-Stack Launch Package',
								);
								foreach ( $m3_service_opts as $opt ) :
									?>
									<option value="<?php echo esc_attr( $opt ); ?>" <?php selected( $m3_prefill_svc, $opt ); ?>>
										<?php echo esc_html( $opt ); ?>
									</option>
								<?php endforeach; ?>
							</select>
						</div>

						<div class="m3-field">
							<label for="m3_budget"><?php esc_html_e( 'Estimated Budget Range', 'mileym3dia-pro' ); ?></label>
							<select class="m3-input" id="m3_budget" name="m3_budget">
								<option value="$1,500 – $3,500"><?php esc_html_e( '$1,500 – $3,500', 'mileym3dia-pro' ); ?></option>
								<option value="$3,500 – $7,500"><?php esc_html_e( '$3,500 – $7,500', 'mileym3dia-pro' ); ?></option>
								<option value="$7,500 – $15,000"><?php esc_html_e( '$7,500 – $15,000', 'mileym3dia-pro' ); ?></option>
								<option value="$15,000+"><?php esc_html_e( '$15,000+', 'mileym3dia-pro' ); ?></option>
							</select>
						</div>

						<div class="m3-field">
							<label for="m3_message"><?php esc_html_e( 'Project Goals & Timeline *', 'mileym3dia-pro' ); ?></label>
							<textarea class="m3-input" id="m3_message" name="m3_message" rows="4" required placeholder="<?php esc_attr_e( 'Tell us what you are building, target dates, and any reference links...', 'mileym3dia-pro' ); ?>"><?php echo $m3_prefill_prm ? esc_textarea( 'Promo Code: ' . $m3_prefill_prm . "\n" ) : ''; ?></textarea>
						</div>

						<button type="submit" class="m3-btn m3-btn-blue" style="width: 100%;">
							<?php esc_html_e( 'Send Project Inquiry ›', 'mileym3dia-pro' ); ?>
						</button>
					</form>
				</div>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
