<?php
/**
 * Template Name: Creator Hub
 *
 * MILEYM3DIA Pro — Creator Hub & Member Vault (Acid Volt #CCEA08)
 *
 * @package mileym3dia-pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$m3_promo_code = get_theme_mod( 'm3_promo_code', 'M3FIRST10' );
$m3_joined     = isset( $_GET['status'] ) && 'joined' === sanitize_key( wp_unslash( $_GET['status'] ) );
?>

<main id="primary" class="zone-volt">
	<?php
	get_template_part(
		'template-parts/subpage-header',
		null,
		array(
			'eyebrow'   => __( 'MILEYM3DIA Creator Hub', 'mileym3dia-pro' ),
			'title'     => __( 'Assets, Workflows & Studio Perks.', 'mileym3dia-pro' ),
			'lead'      => __( 'Get instant access to our free grading LUTs, sound transition stems, pre-production templates, and member discounts on studio bookings.', 'mileym3dia-pro' ),
			'cta_url'   => m3_pro_page_url( 'resources' ),
			'cta_label' => __( 'Browse Resource Library ›', 'mileym3dia-pro' ),
		)
	);
	?>

	<section class="m3-section">
		<div class="m3-container">
			<div class="m3-grid-2">
				<div>
					<span class="m3-eyebrow"><?php esc_html_e( 'What Members Unlock', 'mileym3dia-pro' ); ?></span>
					<h2 class="m3-h2" style="margin-bottom: 1rem;">
						<?php esc_html_e( 'Everything We Use Behind The Camera & Code.', 'mileym3dia-pro' ); ?>
					</h2>
					<p style="color: var(--text-secondary); margin-bottom: 1.4rem;">
						<?php esc_html_e( 'Instead of gatekeeping our studio setups, we package our favorite grading looks, audio risers, and WordPress launch checklists for independent filmmakers, founders, and creators.', 'mileym3dia-pro' ); ?>
					</p>

					<div style="display: grid; gap: 0.85rem;">
						<div class="m3-panel" style="padding: 1.15rem 1.35rem;">
							<div style="display: flex; justify-content: space-between; align-items: center; gap: 1rem;">
								<strong><?php esc_html_e( 'Monthly Asset Drops', 'mileym3dia-pro' ); ?></strong>
								<span class="m3-pill"><?php esc_html_e( 'LUTs · Mattes · SFX', 'mileym3dia-pro' ); ?></span>
							</div>
						</div>
						<div class="m3-panel" style="padding: 1.15rem 1.35rem;">
							<div style="display: flex; justify-content: space-between; align-items: center; gap: 1rem;">
								<strong><?php esc_html_e( '10% First-Project Studio Credit', 'mileym3dia-pro' ); ?></strong>
								<span class="m3-pill"><?php echo esc_html( $m3_promo_code ); ?></span>
							</div>
						</div>
					</div>
				</div>

				<div class="m3-panel" style="padding: 2rem;">
					<?php if ( $m3_joined ) : ?>
						<div style="padding: 1rem 1.15rem; border-radius: var(--radius-sm); background: var(--zone-soft); border: 1px solid var(--zone-color); margin-bottom: 1rem;">
							<strong style="color: var(--zone-color); display: block; margin-bottom: 0.25rem;">
								<?php esc_html_e( 'Welcome to the Creator Hub!', 'mileym3dia-pro' ); ?>
							</strong>
							<span style="font-size: 0.9rem; color: var(--text-white);">
								<?php esc_html_e( 'Your request has been logged. Explore the Resources library below anytime.', 'mileym3dia-pro' ); ?>
							</span>
						</div>
					<?php endif; ?>

					<div>
						<span class="m3-eyebrow"><?php esc_html_e( 'Free Vault Access', 'mileym3dia-pro' ); ?></span>
						<h3 class="m3-h3" style="margin-bottom: 0.5rem;">
							<?php esc_html_e( 'Get Drop Alerts & Toolkit Updates', 'mileym3dia-pro' ); ?>
						</h3>
						<p style="font-size: 0.88rem; color: var(--text-secondary); margin-bottom: 1.25rem;">
							<?php esc_html_e( 'Zero spam—only new production packs, studio breakdowns, and booking openings.', 'mileym3dia-pro' ); ?>
						</p>
					</div>

					<form method="post" action="<?php echo esc_url( get_permalink() ); ?>">
						<?php wp_nonce_field( 'm3_pro_form_submit', 'm3_pro_nonce' ); ?>
						<input type="hidden" name="m3_form_type" value="creator_vault" />
						<div class="screen-reader-text" aria-hidden="true">
							<label for="m3_vault_fax">Fax</label>
							<input type="text" id="m3_vault_fax" name="m3_company_fax" tabindex="-1" autocomplete="off" />
						</div>

						<div class="m3-field">
							<label for="m3_vault_name"><?php esc_html_e( 'Your Name', 'mileym3dia-pro' ); ?></label>
							<input class="m3-input" type="text" id="m3_vault_name" name="m3_name" placeholder="<?php esc_attr_e( 'Alex Rivera', 'mileym3dia-pro' ); ?>" required />
						</div>

						<div class="m3-field">
							<label for="m3_vault_email"><?php esc_html_e( 'Email Address', 'mileym3dia-pro' ); ?></label>
							<input class="m3-input" type="email" id="m3_vault_email" name="m3_email" placeholder="<?php esc_attr_e( 'you@studio.com', 'mileym3dia-pro' ); ?>" required />
						</div>

						<div class="m3-field">
							<label for="m3_vault_focus"><?php esc_html_e( 'Primary Craft', 'mileym3dia-pro' ); ?></label>
							<select class="m3-input" id="m3_vault_focus" name="m3_service">
								<option value="Filmmaking & Video"><?php esc_html_e( 'Filmmaking & Video Editing', 'mileym3dia-pro' ); ?></option>
								<option value="Web Design & WordPress"><?php esc_html_e( 'Web Design & WordPress', 'mileym3dia-pro' ); ?></option>
								<option value="Music & Sound Design"><?php esc_html_e( 'Music & Sound Design', 'mileym3dia-pro' ); ?></option>
								<option value="Brand & Content"><?php esc_html_e( 'Brand Building & Content', 'mileym3dia-pro' ); ?></option>
							</select>
						</div>

						<button type="submit" class="m3-btn m3-btn-volt" style="width: 100%;">
							<?php esc_html_e( 'Unlock Creator Hub ›', 'mileym3dia-pro' ); ?>
						</button>
					</form>
				</div>
			</div>
		</div>
	</section>

	<div class="m3-banner-stage">
		<img
			src="<?php echo esc_url( m3_pro_banner_url( 3 ) ); ?>"
			alt="<?php esc_attr_e( 'Big Ideas. Bold Content. Real Impact.', 'mileym3dia-pro' ); ?>"
			width="1024"
			height="162"
			loading="lazy"
		/>
	</div>
</main>

<?php
get_footer();
