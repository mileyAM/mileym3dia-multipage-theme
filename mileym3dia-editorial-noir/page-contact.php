<?php
/**
 * Template Name: Contact
 *
 * MILEYM3DIA Editorial Noir — Studio Inquiry & Resource Submission Page
 *
 * @package mileym3dia-editorial-noir
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$m3_email    = get_theme_mod( 'm3_noir_email', 'hello@mileym3dia.com' );
$m3_location = get_theme_mod( 'm3_noir_location', 'Los Angeles, CA · Remote Worldwide' );
$m3_hours    = get_theme_mod( 'm3_noir_hours', 'Mon–Fri · Replies within 1 business day' );
$m3_booking  = get_theme_mod( 'm3_noir_booking_status', 'Studio Booking Open' );
$m3_received = isset( $_GET['inquiry'] ) && 'received' === sanitize_key( wp_unslash( $_GET['inquiry'] ) );
$m3_topic    = isset( $_GET['topic'] ) ? sanitize_text_field( wp_unslash( $_GET['topic'] ) ) : '';
?>

<main id="primary">
	<?php
	get_template_part(
		'template-parts/subpage-header',
		null,
		array(
			'eyebrow' => __( 'Commission Or Submit', 'mileym3dia-editorial-noir' ),
			'title'   => __( "Let's shape your next", 'mileym3dia-editorial-noir' ),
			'serif'   => __( 'flagship.', 'mileym3dia-editorial-noir' ),
			'lead'    => __( 'Tell us about your project timeline, deliverables, or tool submission. Every note goes directly to our producers and engineering lead.', 'mileym3dia-editorial-noir' ),
		)
	);
	?>

	<section class="en-section">
		<div class="en-container en-grid-2" style="align-items: start;">
			<div style="display: grid; gap: 1.15rem;">
				<div class="en-tool-card">
					<div>
						<span class="sg-index"><?php esc_html_e( 'Direct Studio Desk', 'mileym3dia-editorial-noir' ); ?></span>
						<h2 class="type-h3" style="margin-bottom: 0.35rem;">
							<a href="<?php echo esc_url( 'mailto:' . antispambot( $m3_email ) ); ?>">
								<?php echo esc_html( antispambot( $m3_email ) ); ?>
							</a>
						</h2>
						<p class="type-body" style="font-size: 0.9rem;"><?php echo esc_html( $m3_hours ); ?></p>
					</div>
					<span class="badge badge-verified">&bull; <?php echo esc_html( $m3_booking ); ?></span>
				</div>

				<div class="en-tool-card">
					<div>
						<span class="sg-index"><?php esc_html_e( 'Location & Collaboration', 'mileym3dia-editorial-noir' ); ?></span>
						<h2 class="type-h3" style="margin-bottom: 0.35rem;"><?php echo esc_html( $m3_location ); ?></h2>
						<p class="type-body" style="font-size: 0.9rem;">
							<?php esc_html_e( 'On-location cinema production in Southern California paired with remote WordPress engineering, design systems, and audio post worldwide.', 'mileym3dia-editorial-noir' ); ?>
						</p>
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
							<?php esc_html_e( 'Thank you—our studio desk has your notes and will respond within one business day.', 'mileym3dia-editorial-noir' ); ?>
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
						<input class="en-input" type="text" id="m3_name" name="m3_name" required placeholder="<?php esc_attr_e( 'Mara Vance', 'mileym3dia-editorial-noir' ); ?>" />
					</div>

					<div class="en-field">
						<label for="m3_email">
							<span><?php esc_html_e( 'Email Address', 'mileym3dia-editorial-noir' ); ?></span>
							<span class="meta-label"><?php esc_html_e( 'Required', 'mileym3dia-editorial-noir' ); ?></span>
						</label>
						<input class="en-input" type="email" id="m3_email" name="m3_email" required placeholder="<?php esc_attr_e( 'mara@studio.com', 'mileym3dia-editorial-noir' ); ?>" />
					</div>

					<div class="en-field">
						<label for="m3_scope">
							<span><?php esc_html_e( 'Engagement Focus', 'mileym3dia-editorial-noir' ); ?></span>
							<span class="meta-label"><?php esc_html_e( 'Discipline', 'mileym3dia-editorial-noir' ); ?></span>
						</label>
						<select class="en-input" id="m3_scope" name="m3_scope">
							<?php
							$m3_topics = array(
								'Custom WordPress & Block Engineering',
								'Visual Identity & Design Systems',
								'Commercial Video & Original Sound',
								'Curated Directories & Resource Hubs',
								'Submit a Tool to the Index',
							);
							foreach ( $m3_topics as $tp ) :
								?>
								<option value="<?php echo esc_attr( $tp ); ?>" <?php selected( $m3_topic, $tp ); ?>>
									<?php echo esc_html( $tp ); ?>
								</option>
							<?php endforeach; ?>
						</select>
					</div>

					<div class="en-field">
						<label for="m3_budget">
							<span><?php esc_html_e( 'Estimated Scope', 'mileym3dia-editorial-noir' ); ?></span>
							<span class="meta-label"><?php esc_html_e( 'Optional', 'mileym3dia-editorial-noir' ); ?></span>
						</label>
						<select class="en-input" id="m3_budget" name="m3_budget">
							<option value="$2,500 – $5,000"><?php esc_html_e( '$2,500 – $5,000', 'mileym3dia-editorial-noir' ); ?></option>
							<option value="$5,000 – $10,000"><?php esc_html_e( '$5,000 – $10,000', 'mileym3dia-editorial-noir' ); ?></option>
							<option value="$10,000 – $20,000"><?php esc_html_e( '$10,000 – $20,000', 'mileym3dia-editorial-noir' ); ?></option>
							<option value="Directory Submission (Free)"><?php esc_html_e( 'Directory Submission (Free)', 'mileym3dia-editorial-noir' ); ?></option>
						</select>
					</div>

					<div class="en-field">
						<label for="m3_message">
							<span><?php esc_html_e( 'Project Summary & Timeline', 'mileym3dia-editorial-noir' ); ?></span>
							<span class="meta-label"><?php esc_html_e( 'Required', 'mileym3dia-editorial-noir' ); ?></span>
						</label>
						<textarea class="en-input" id="m3_message" name="m3_message" rows="4" required placeholder="<?php esc_attr_e( 'Share goals, target launch dates, or canonical URL...', 'mileym3dia-editorial-noir' ); ?>"></textarea>
					</div>

					<button type="submit" class="btn btn-primary" style="width: 100%;">
						<?php esc_html_e( 'Send Studio Dispatch →', 'mileym3dia-editorial-noir' ); ?>
					</button>
				</form>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
