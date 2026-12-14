<?php
/**
 * Section Template: Multi-Hero Engine (Full-Bleed / Split / Centered)
 * Supports: Single Image, 3-Image Interactive Slider, Background Video (MP4/WebM),
 * Per-Slide X% Left/Right & Y% Up/Down Shift, and Street Brush Script "DIFFERENT."
 *
 * @package mileym3dia-hud
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$m3_hero_variant = get_theme_mod( 'm3_hero_variant', 'fullbleed' );
if ( isset( $_GET['hero'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$m3_req = sanitize_key( wp_unslash( $_GET['hero'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( in_array( $m3_req, array( 'fullbleed', 'split', 'centered' ), true ) ) {
		$m3_hero_variant = $m3_req;
	}
}

$m3_media_mode = get_theme_mod( 'm3_hero_media_mode', 'single' );
if ( isset( $_GET['hero_media'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$m3_mreq = sanitize_key( wp_unslash( $_GET['hero_media'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( in_array( $m3_mreq, array( 'single', 'slider', 'video' ), true ) ) {
		$m3_media_mode = $m3_mreq;
	}
}

$m3_diff_style = get_theme_mod( 'm3_hero_different_style', 'brush' );
$m3_diff_cls   = 'm3-accent-brush';
if ( 'outline' === $m3_diff_style ) {
	$m3_diff_cls = 'm3-accent-outline';
} elseif ( 'condensed' === $m3_diff_style ) {
	$m3_diff_cls = 'm3-accent-red';
}

$m3_is_fullbleed = ( 'fullbleed' === $m3_hero_variant || 'centered' === $m3_hero_variant );
$m3_slides       = m3_hud_get_hero_slides( $m3_is_fullbleed, $m3_media_mode );
$m3_video_url    = ( 'video' === $m3_media_mode ) ? m3_hud_get_hero_video_url() : '';
$m3_autoplay     = (bool) get_theme_mod( 'm3_hero_slider_autoplay', true );
$m3_interval_ms  = max( 3, min( 15, absint( get_theme_mod( 'm3_hero_slider_interval', 6 ) ) ) ) * 1000;

$m3_hero_eyebrow = get_theme_mod( 'm3_hero_eyebrow', 'CREATIVE STUDIO' );
$m3_line_1       = get_theme_mod( 'm3_hero_line_1', 'WE CREATE' );
$m3_line_2       = get_theme_mod( 'm3_hero_line_2', 'VISUALS THAT' );
$m3_line_3_pre   = get_theme_mod( 'm3_hero_line_3_prefix', 'HIT' );
$m3_line_3_acc   = get_theme_mod( 'm3_hero_line_3_accent', 'DIFFERENT.' );
$m3_hero_lead    = get_theme_mod(
	'm3_hero_lead',
	'Video production, web design, branding, music production, and digital tools for creators, businesses, and independent artists.'
);
$m3_hero_btn_1   = get_theme_mod( 'm3_hero_btn_1', 'OUR SERVICES ›' );
$m3_hero_btn_2   = get_theme_mod( 'm3_hero_btn_2', 'VIEW WORK ›' );

$m3_services_url = m3_hud_page_url( 'services' );
$m3_work_url     = m3_hud_page_url( 'portfolio' );

/**
 * Local helper closure to render Hero Media Stage (Video, 3-Slide Slider, or Single Image with X/Y shift).
 */
$m3_render_media_stage = function( $wrapper_class ) use ( $m3_slides, $m3_media_mode, $m3_video_url, $m3_autoplay, $m3_interval_ms ) {
	$is_slider = ( 'slider' === $m3_media_mode && count( $m3_slides ) > 1 );
	$first     = $m3_slides[0];
	?>
	<div
		class="<?php echo esc_attr( $wrapper_class ); ?> m3-hero-stage-engine"
		<?php if ( $is_slider ) : ?>
			data-m3-hero-slider="1"
			data-autoplay="<?php echo $m3_autoplay ? '1' : '0'; ?>"
			data-interval="<?php echo esc_attr( (string) $m3_interval_ms ); ?>"
		<?php endif; ?>
	>
		<?php if ( 'video' === $m3_media_mode && ! empty( $m3_video_url ) ) : ?>
			<video
				class="m3-hero-video-el"
				src="<?php echo esc_url( $m3_video_url ); ?>"
				poster="<?php echo esc_url( $first['url'] ); ?>"
				style="object-position: <?php echo esc_attr( $first['x'] . '% ' . $first['y'] . '%' ); ?>;"
				autoplay
				muted
				loop
				playsinline
			></video>
		<?php else : ?>
			<?php foreach ( $m3_slides as $s_idx => $slide ) : ?>
				<div class="m3-hero-slide<?php echo 0 === $s_idx ? ' is-active' : ''; ?>" data-slide-index="<?php echo esc_attr( (string) $s_idx ); ?>">
					<img
						src="<?php echo esc_url( $slide['url'] ); ?>"
						alt="<?php echo esc_attr( $slide['label'] ); ?>"
						style="object-position: <?php echo esc_attr( $slide['x'] . '% ' . $slide['y'] . '%' ); ?>;"
						<?php echo 0 === $s_idx ? 'fetchpriority="high"' : 'loading="lazy"'; ?>
					/>
				</div>
			<?php endforeach; ?>
		<?php endif; ?>
	</div>
	<?php
};
?>

<?php if ( 'split' === $m3_hero_variant ) : ?>
	<section class="m3-hero" data-hero-variant="split" data-hero-media="<?php echo esc_attr( $m3_media_mode ); ?>">
		<div class="m3-wrap m3-hero-grid">
			<div>
				<span class="m3-eyebrow"><?php echo wp_kses_post( m3_hud_brand_text( $m3_hero_eyebrow ) ); ?></span>
				<h1 class="m3-h1">
					<?php echo esc_html( $m3_line_1 ); ?><br />
					<?php echo esc_html( $m3_line_2 ); ?><br />
					<?php echo esc_html( $m3_line_3_pre ); ?> <span class="<?php echo esc_attr( $m3_diff_cls ); ?>"><?php echo esc_html( $m3_line_3_acc ); ?></span>
				</h1>
				<p class="m3-hero-lead"><?php echo wp_kses_post( m3_hud_brand_text( $m3_hero_lead ) ); ?></p>
				<div style="display: flex; flex-wrap: wrap; gap: 0.85rem;">
					<a href="<?php echo esc_url( $m3_services_url ); ?>" class="m3-btn m3-btn-primary"><?php echo esc_html( $m3_hero_btn_1 ); ?></a>
					<a href="<?php echo esc_url( $m3_work_url ); ?>" class="m3-btn m3-btn-outline"><?php echo esc_html( $m3_hero_btn_2 ); ?></a>
				</div>
			</div>

			<div class="m3-hero-media-outer" style="position:relative;">
				<?php $m3_render_media_stage( 'm3-hero-media' ); ?>
				<div class="m3-hero-caption">
					<span><?php echo wp_kses_post( m3_hud_brand_text( 'MILEYM3DIA STUDIO' ) ); ?></span>
					<span><?php echo wp_kses_post( m3_hud_motto_text( 'CREATE • CAPTURE • ELEVATE' ) ); ?></span>
				</div>
			</div>
		</div>
	</section>

<?php elseif ( 'centered' === $m3_hero_variant ) : ?>
	<section class="m3-hero-centered" data-hero-variant="centered" data-hero-media="<?php echo esc_attr( $m3_media_mode ); ?>">
		<div class="m3-wrap">
			<div class="m3-hero-centered-copy">
				<span class="m3-eyebrow"><?php echo wp_kses_post( m3_hud_brand_text( $m3_hero_eyebrow ) ); ?></span>
				<h1 class="m3-h1">
					<?php echo esc_html( $m3_line_1 . ' ' . $m3_line_2 ); ?><br />
					<?php echo esc_html( $m3_line_3_pre ); ?> <span class="<?php echo esc_attr( $m3_diff_cls ); ?>"><?php echo esc_html( $m3_line_3_acc ); ?></span>
				</h1>
				<p class="m3-hero-lead"><?php echo wp_kses_post( m3_hud_brand_text( $m3_hero_lead ) ); ?></p>
				<div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 0.85rem;">
					<a href="<?php echo esc_url( $m3_services_url ); ?>" class="m3-btn m3-btn-primary"><?php echo esc_html( $m3_hero_btn_1 ); ?></a>
					<a href="<?php echo esc_url( $m3_work_url ); ?>" class="m3-btn m3-btn-outline"><?php echo esc_html( $m3_hero_btn_2 ); ?></a>
				</div>
			</div>

			<div style="position:relative;">
				<?php $m3_render_media_stage( 'm3-hero-stage-wide' ); ?>
				<div class="m3-hero-caption">
					<span><?php echo wp_kses_post( m3_hud_brand_text( 'MILEYM3DIA STUDIO' ) ); ?></span>
					<span><?php echo wp_kses_post( m3_hud_motto_text( 'CREATE • CAPTURE • ELEVATE' ) ); ?></span>
				</div>
			</div>
		</div>
	</section>

<?php else : ?>
	<!-- DEFAULT: FULL-BLEED CINEMA HERO (WITH SINGLE PHOTO / 3-SLIDE SLIDER / VIDEO ENGINE) -->
	<section class="m3-hero-fullbleed" data-hero-variant="fullbleed" data-hero-media="<?php echo esc_attr( $m3_media_mode ); ?>">
		<?php $m3_render_media_stage( 'm3-hero-fullbleed-bg' ); ?>

		<div class="m3-wrap m3-hero-fullbleed-content">
			<div class="m3-hero-fullbleed-copy">
				<span class="m3-eyebrow"><?php echo wp_kses_post( m3_hud_brand_text( $m3_hero_eyebrow ) ); ?></span>
				<h1 class="m3-h1">
					<?php echo esc_html( $m3_line_1 ); ?><br />
					<?php echo esc_html( $m3_line_2 ); ?><br />
					<?php echo esc_html( $m3_line_3_pre ); ?> <span class="<?php echo esc_attr( $m3_diff_cls ); ?>"><?php echo esc_html( $m3_line_3_acc ); ?></span>
				</h1>
				<p class="m3-hero-lead"><?php echo wp_kses_post( m3_hud_brand_text( $m3_hero_lead ) ); ?></p>
				<div style="display: flex; flex-wrap: wrap; gap: 0.85rem;">
					<a href="<?php echo esc_url( $m3_services_url ); ?>" class="m3-btn m3-btn-primary"><?php echo esc_html( $m3_hero_btn_1 ); ?></a>
					<a href="<?php echo esc_url( $m3_work_url ); ?>" class="m3-btn m3-btn-outline"><?php echo esc_html( $m3_hero_btn_2 ); ?></a>
				</div>
			</div>

			<?php if ( 'slider' === $m3_media_mode && count( $m3_slides ) > 1 ) : ?>
				<div class="m3-hero-slider-controls" aria-label="<?php esc_attr_e( 'Hero Slide Controls', 'mileym3dia-hud' ); ?>">
					<button type="button" class="m3-slider-arrow" data-hero-prev aria-label="<?php esc_attr_e( 'Previous Slide', 'mileym3dia-hud' ); ?>">‹</button>
					<div class="m3-slider-dots">
						<?php foreach ( $m3_slides as $d_idx => $d_slide ) : ?>
							<button
								type="button"
								class="m3-slider-dot<?php echo 0 === $d_idx ? ' is-active' : ''; ?>"
								data-hero-dot="<?php echo esc_attr( (string) $d_idx ); ?>"
								aria-label="<?php echo esc_attr( $d_slide['label'] ); ?>"
							>
								<span><?php echo esc_html( sprintf( '%02d', $d_idx + 1 ) ); ?></span>
							</button>
						<?php endforeach; ?>
					</div>
					<button type="button" class="m3-slider-arrow" data-hero-next aria-label="<?php esc_attr_e( 'Next Slide', 'mileym3dia-hud' ); ?>">›</button>
				</div>
			<?php endif; ?>
		</div>

		<div class="m3-hero-bar">
			<div class="m3-wrap m3-hero-bar-grid">
				<div class="m3-hero-bar-item">
					<span class="m3-hero-bar-kicker"><?php echo esc_html( get_theme_mod( 'm3_hero_stat_1_label', '01 · FILM & VIDEO' ) ); ?></span>
					<span class="m3-hero-bar-val"><?php echo esc_html( get_theme_mod( 'm3_hero_stat_1_val', '4K Commercial & Music Visuals' ) ); ?></span>
				</div>
				<div class="m3-hero-bar-item">
					<span class="m3-hero-bar-kicker"><?php echo esc_html( get_theme_mod( 'm3_hero_stat_2_label', '02 · WEB & DIGITAL' ) ); ?></span>
					<span class="m3-hero-bar-val"><?php echo esc_html( get_theme_mod( 'm3_hero_stat_2_val', 'Custom WordPress Platforms' ) ); ?></span>
				</div>
				<div class="m3-hero-bar-item">
					<span class="m3-hero-bar-kicker"><?php echo esc_html( get_theme_mod( 'm3_hero_stat_3_label', '03 · SOUND & BRAND' ) ); ?></span>
					<span class="m3-hero-bar-val"><?php echo esc_html( get_theme_mod( 'm3_hero_stat_3_val', 'Original Audio, Identity & Tools' ) ); ?></span>
				</div>
			</div>
		</div>
	</section>
<?php endif; ?>
