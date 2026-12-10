<?php
/**
 * Template Name: Creator Hub
 *
 * MILEYM3DIA Royal Studio — Creator Hub & Member Access
 *
 * @package mileym3dia-royal-restrained
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$m3_joined = isset( $_GET['status'] ) && 'joined' === sanitize_key( wp_unslash( $_GET['status'] ) );
?>

<main id="primary">
	<?php
	get_template_part(
		'template-parts/subpage-header',
		null,
		array(
			'eyebrow'   => __( 'CREATOR HUB', 'mileym3dia-royal-restrained' ),
			'title'     => __( 'FREE TOOLS & STUDIO DROPS.', 'mileym3dia-royal-restrained' ),
			'lead'      => __( 'Get our latest LUT packs, audio presets, social templates, and behind-the-scenes studio guides.', 'mileym3dia-royal-restrained' ),
			'cta_url'   => m3_royal_page_url( 'resources' ),
			'cta_label' => __( 'Browse All Resources ›', 'mileym3dia-royal-restrained' ),
		)
	);
	?>

	<section class="rs-dark-band">
		<div class="rs-container rs-grid-2" style="align-items: start;">
			<div>
				<span class="eyebrow"><?php esc_html_e( 'WHAT YOU GET', 'mileym3dia-royal-restrained' ); ?></span>
				<h2 class="type-h2" style="margin-bottom: 1rem;"><?php esc_html_e( 'PRACTICAL ASSETS FOR REAL PROJECTS.', 'mileym3dia-royal-restrained' ); ?></h2>
				<p style="color: var(--text-secondary); margin-bottom: 1.4rem;">
					<?php esc_html_e( 'We share the exact LUTs, vocal chains, and pre-production templates we use on commercial shoots and studio builds.', 'mileym3dia-royal-restrained' ); ?>
				</p>
				<div style="display: grid; gap: 0.85rem;">
					<div class="rs-panel" style="padding: 1.15rem 1.35rem;">
						<div style="display: flex; justify-content: space-between; align-items: center; gap: 1rem;">
							<strong><?php esc_html_e( 'LUTs, Overlays & Audio Presets', 'mileym3dia-royal-restrained' ); ?></strong>
							<span class="tag-neutral"><span class="spark-dot"></span> <?php esc_html_e( 'FREE ACCESS', 'mileym3dia-royal-restrained' ); ?></span>
						</div>
					</div>
					<div class="rs-panel" style="padding: 1.15rem 1.35rem;">
						<div style="display: flex; justify-content: space-between; align-items: center; gap: 1rem;">
							<strong><?php esc_html_e( 'New Release Alerts', 'mileym3dia-royal-restrained' ); ?></strong>
							<span class="tag-neutral"><?php esc_html_e( 'ZERO SPAM', 'mileym3dia-royal-restrained' ); ?></span>
						</div>
					</div>
				</div>
			</div>

			<div class="rs-panel" style="padding: 2rem;">
				<?php if ( $m3_joined ) : ?>
					<div style="padding: 0.95rem 1.1rem; border-radius: var(--radius-sm); background: rgba(200,255,0,0.12); border: 1px solid var(--accent-spark); margin-bottom: 1rem;">
						<strong><?php esc_html_e( 'Welcome to the Creator Hub!', 'mileym3dia-royal-restrained' ); ?></strong>
					</div>
				<?php endif; ?>

				<span class="eyebrow"><?php esc_html_e( 'JOIN THE HUB', 'mileym3dia-royal-restrained' ); ?></span>
				<h3 class="type-h3" style="margin-bottom: 0.75rem;"><?php esc_html_e( 'GET INSTANT DROP UPDATES', 'mileym3dia-royal-restrained' ); ?></h3>

				<form method="post" action="<?php echo esc_url( get_permalink() ); ?>">
					<?php wp_nonce_field( 'm3_royal_form_action', 'm3_royal_nonce' ); ?>
					<input type="hidden" name="m3_royal_form_type" value="creator_vault" />
					<div class="screen-reader-text" aria-hidden="true">
						<label for="m3_hub_fax">Fax</label>
						<input type="text" id="m3_hub_fax" name="m3_company_fax" tabindex="-1" autocomplete="off" />
					</div>

					<div class="rs-field">
						<label for="m3_hub_name"><?php esc_html_e( 'Your Name', 'mileym3dia-royal-restrained' ); ?></label>
						<input class="studio-input" type="text" id="m3_hub_name" name="m3_name" required placeholder="<?php esc_attr_e( 'Your name', 'mileym3dia-royal-restrained' ); ?>" />
					</div>

					<div class="rs-field">
						<label for="m3_hub_email"><?php esc_html_e( 'Email Address', 'mileym3dia-royal-restrained' ); ?></label>
						<input class="studio-input" type="email" id="m3_hub_email" name="m3_email" required placeholder="<?php esc_attr_e( 'you@email.com', 'mileym3dia-royal-restrained' ); ?>" />
					</div>

					<button type="submit" class="btn btn-primary" style="width: 100%;">
						<?php esc_html_e( 'Join Creator Hub ›', 'mileym3dia-royal-restrained' ); ?>
					</button>
				</form>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
