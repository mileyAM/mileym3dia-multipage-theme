<?php
/**
 * Template Name: M3 Creator Hub
 *
 * @package mileym3dia-hud
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$m3_joined = isset( $_GET['status'] ) && 'joined' === sanitize_key( wp_unslash( $_GET['status'] ) );

get_template_part(
	'template-parts/subpage-hud-header',
	null,
	array(
		'eyebrow'     => 'MILEYM3DIA CREATOR HUB',
		'headline'    => 'CONNECT. LEARN.',
		'accent_word' => 'GROW.',
		'lead'        => 'A dedicated space for creators to access free downloads, production tools, and studio workflow updates.',
	)
);
?>

<main id="primary">
	<section class="m3-section-dark">
		<div class="m3-wrap m3-grid-2">
			<div>
				<span class="m3-eyebrow"><?php esc_html_e( 'MEMBERSHIP', 'mileym3dia-hud' ); ?></span>
				<h2 class="m3-h2" style="margin-bottom: 1rem;"><?php esc_html_e( 'JOIN THE CREATOR HUB.', 'mileym3dia-hud' ); ?></h2>
				<p style="color: var(--m3-text-sec); margin-bottom: 1.4rem;">
					<?php esc_html_e( 'Get instant access to studio LUTs, audio presets, templates, and practical breakdowns.', 'mileym3dia-hud' ); ?>
				</p>
				<ul style="list-style: none; display: flex; flex-direction: column; gap: 0.6rem; margin-bottom: 1.75rem; font-size: 0.94rem;">
					<li><strong class="m3-accent-red">✓</strong> <?php esc_html_e( 'Free downloads, LUTs & audio presets', 'mileym3dia-hud' ); ?></li>
					<li><strong class="m3-accent-red">✓</strong> <?php esc_html_e( 'Early access to new templates & tools', 'mileym3dia-hud' ); ?></li>
					<li><strong class="m3-accent-red">✓</strong> <?php esc_html_e( 'Connect & collaborate with other creators', 'mileym3dia-hud' ); ?></li>
					<li><strong class="m3-accent-red">✓</strong> <?php esc_html_e( 'Straightforward tutorials & studio breakdowns', 'mileym3dia-hud' ); ?></li>
				</ul>
				<a href="<?php echo esc_url( m3_hud_page_url( 'resources' ) ); ?>" class="m3-btn m3-btn-primary">
					<?php esc_html_e( 'BROWSE FREE TOOLS ›', 'mileym3dia-hud' ); ?>
				</a>
			</div>

			<div class="m3-feature-box" style="padding: 2rem;">
				<div>
					<?php if ( $m3_joined ) : ?>
						<div style="padding: 1rem 1.15rem; border: 1px solid var(--m3-red); background: var(--m3-red-soft); border-radius: 6px; margin-bottom: 1.15rem;">
							<strong style="color: var(--m3-white); display: block; margin-bottom: 0.25rem;">
								<?php esc_html_e( 'Welcome to the Creator Hub!', 'mileym3dia-hud' ); ?>
							</strong>
							<span style="font-size: 0.88rem; color: var(--m3-text-sec);">
								<?php esc_html_e( 'You are in. Browse all free downloads in the Resources library anytime.', 'mileym3dia-hud' ); ?>
							</span>
						</div>
					<?php endif; ?>

					<span class="m3-eyebrow"><?php esc_html_e( 'FREE ACCESS', 'mileym3dia-hud' ); ?></span>
					<h3 class="m3-h3" style="margin-bottom: 0.5rem;"><?php esc_html_e( 'JOIN THE COMMUNITY', 'mileym3dia-hud' ); ?></h3>
					<p style="font-size: 0.9rem; color: var(--m3-text-sec); margin-bottom: 1.25rem;">
						<?php esc_html_e( 'Enter your name and email for instant access to member downloads and new drops.', 'mileym3dia-hud' ); ?>
					</p>
					<form method="post" action="<?php echo esc_url( get_permalink() ); ?>">
						<?php wp_nonce_field( 'm3_hud_form_submit', 'm3_hud_nonce' ); ?>
						<input type="hidden" name="m3_hud_form_type" value="creator_hub" />
						<div class="screen-reader-text" aria-hidden="true">
							<label for="m3_hub_fax">Fax</label>
							<input type="text" id="m3_hub_fax" name="m3_company_fax" tabindex="-1" autocomplete="off" />
						</div>
						<div class="m3-field">
							<label for="hub_name"><?php esc_html_e( 'Name', 'mileym3dia-hud' ); ?></label>
							<input id="hub_name" name="m3_name" type="text" class="m3-input" placeholder="<?php esc_attr_e( 'Your name', 'mileym3dia-hud' ); ?>" required />
						</div>
						<div class="m3-field">
							<label for="hub_email"><?php esc_html_e( 'Email', 'mileym3dia-hud' ); ?></label>
							<input id="hub_email" name="m3_email" type="email" class="m3-input" placeholder="<?php esc_attr_e( 'you@example.com', 'mileym3dia-hud' ); ?>" required />
						</div>
						<button type="submit" class="m3-btn m3-btn-primary" style="width: 100%;"><?php esc_html_e( 'JOIN THE HUB ›', 'mileym3dia-hud' ); ?></button>
					</form>
				</div>
			</div>
		</div>
	</section>

	<section class="m3-section-light">
		<div class="m3-wrap m3-grid-3">
			<div class="m3-feature-box" style="background: #FFFFFF; color: var(--m3-text-dark); border-color: var(--m3-border-light);">
				<div>
					<span class="m3-accent-red" style="font-weight:700; font-size:0.8rem;">01</span>
					<h3 class="m3-h3" style="margin-top:0.45rem;"><?php esc_html_e( 'RESOURCES', 'mileym3dia-hud' ); ?></h3>
					<p style="font-size:0.9rem; color:var(--m3-text-dark-sec); margin-top:0.35rem;"><?php esc_html_e( 'Members-only LUTs, presets, and starter kits.', 'mileym3dia-hud' ); ?></p>
				</div>
			</div>
			<div class="m3-feature-box" style="background: #FFFFFF; color: var(--m3-text-dark); border-color: var(--m3-border-light);">
				<div>
					<span class="m3-accent-red" style="font-weight:700; font-size:0.8rem;">02</span>
					<h3 class="m3-h3" style="margin-top:0.45rem;"><?php esc_html_e( 'COMMUNITY', 'mileym3dia-hud' ); ?></h3>
					<p style="font-size:0.9rem; color:var(--m3-text-dark-sec); margin-top:0.35rem;"><?php esc_html_e( 'Share work, get feedback, and find collaborators.', 'mileym3dia-hud' ); ?></p>
				</div>
			</div>
			<div class="m3-feature-box" style="background: #FFFFFF; color: var(--m3-text-dark); border-color: var(--m3-border-light);">
				<div>
					<span class="m3-accent-red" style="font-weight:700; font-size:0.8rem;">03</span>
					<h3 class="m3-h3" style="margin-top:0.45rem;"><?php esc_html_e( 'SUPPORT', 'mileym3dia-hud' ); ?></h3>
					<p style="font-size:0.9rem; color:var(--m3-text-dark-sec); margin-top:0.35rem;"><?php esc_html_e( 'Ask production, web, and audio questions anytime.', 'mileym3dia-hud' ); ?></p>
				</div>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
