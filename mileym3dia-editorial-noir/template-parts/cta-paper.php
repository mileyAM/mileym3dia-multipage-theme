<?php
/**
 * MILEYM3DIA Editorial Noir — Inverted Newsprint Alabaster Paper CTA Band
 *
 * All headings, descriptions, and newsletter labels are editable in Appearance -> Customize.
 *
 * @package mileym3dia-editorial-noir
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$m3_subscribed = isset( $_GET['dispatch'] ) && 'subscribed' === sanitize_key( wp_unslash( $_GET['dispatch'] ) );
?>
<section class="en-cta-paper" id="editorial-cta" aria-labelledby="en-cta-heading">
	<div class="en-container en-cta-grid">
		<div>
			<span class="meta-label" style="color: var(--color-primary); display: block; margin-bottom: 0.65rem;">
				<?php echo esc_html( get_theme_mod( 'm3_noir_cta_eyebrow', 'Work With Us' ) ); ?>
			</span>
			<h2 id="en-cta-heading" class="type-h2" style="color: var(--text-on-paper); margin-bottom: 0.9rem;">
				<?php echo esc_html( get_theme_mod( 'm3_noir_cta_title_start', 'Build something' ) ); ?>
				<span class="editorial-serif"><?php echo esc_html( get_theme_mod( 'm3_noir_cta_title_serif', 'unmistakable' ) ); ?></span><?php echo esc_html( get_theme_mod( 'm3_noir_cta_title_end', '—or join our creative list.' ) ); ?>
			</h2>
			<p style="color: var(--text-on-paper-muted); max-width: 52ch; margin-bottom: 1.55rem;">
				<?php echo esc_html( get_theme_mod( 'm3_noir_cta_desc', 'Start a conversation about your next film, website, or brand launch—or get new tools and studio updates in your inbox.' ) ); ?>
			</p>
			<div style="display: flex; flex-wrap: wrap; gap: 0.85rem;">
				<a class="btn btn-primary" href="<?php echo esc_url( m3_noir_page_url( 'contact' ) ); ?>">
					<?php esc_html_e( 'Start a Project →', 'mileym3dia-editorial-noir' ); ?>
				</a>
				<a class="btn btn-paper-dark" href="<?php echo esc_url( m3_noir_page_url( 'contact', array( 'topic' => 'Submit a Tool to the Index' ) ) ); ?>">
					<?php esc_html_e( 'Submit a Tool to the Index', 'mileym3dia-editorial-noir' ); ?>
				</a>
			</div>
		</div>

		<div class="en-cta-box">
			<span class="meta-label" style="color: var(--text-on-paper); font-weight: 700;">
				<?php echo esc_html( get_theme_mod( 'm3_noir_newsletter_title', 'Studio Updates & Free Tools' ) ); ?>
			</span>
			<p style="font-size: 0.91rem; color: var(--text-on-paper-muted);">
				<?php echo esc_html( get_theme_mod( 'm3_noir_newsletter_desc', 'New LUT packs, production guides, and studio notes. Zero spam.' ) ); ?>
			</p>

			<?php if ( $m3_subscribed ) : ?>
				<div style="padding: 0.8rem 1rem; border-radius: var(--radius-sm); background: var(--color-accent-subtle); color: var(--text-on-paper); font-size: 0.88rem; font-weight: 600;">
					<?php esc_html_e( 'You are subscribed to studio updates.', 'mileym3dia-editorial-noir' ); ?>
				</div>
			<?php endif; ?>

			<form class="en-paper-input-row" method="post" action="<?php echo esc_url( home_url( '/' ) ); ?>">
				<?php wp_nonce_field( 'm3_noir_form_action', 'm3_noir_nonce' ); ?>
				<input type="hidden" name="m3_noir_form_type" value="editorial_dispatch" />
				<div class="screen-reader-text" aria-hidden="true">
					<label for="m3_dispatch_telex">Telex</label>
					<input type="text" id="m3_dispatch_telex" name="m3_office_telex" tabindex="-1" autocomplete="off" />
				</div>
				<label class="screen-reader-text" for="m3_dispatch_email"><?php esc_html_e( 'Email address', 'mileym3dia-editorial-noir' ); ?></label>
				<input
					type="email"
					id="m3_dispatch_email"
					name="m3_email"
					class="en-paper-input"
					placeholder="<?php esc_attr_e( 'you@studio.com', 'mileym3dia-editorial-noir' ); ?>"
					required
				/>
				<button type="submit" class="btn btn-primary">
					<?php esc_html_e( 'Subscribe', 'mileym3dia-editorial-noir' ); ?>
				</button>
			</form>
			<span class="meta-label" style="color: var(--text-on-paper-muted); font-size: 0.68rem;">
				<?php esc_html_e( 'No Trackers · Unsubscribe Anytime', 'mileym3dia-editorial-noir' ); ?>
			</span>
		</div>
	</div>
</section>
