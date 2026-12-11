<?php
/**
 * Site Header — Standalone Changeable M3 Mark + Dynamic Single-Row Navigation
 *
 * @package mileym3dia-hud
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$m3_cta_label = get_theme_mod( 'm3_header_cta_text', 'GET A QUOTE ›' );
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link screen-reader-text" href="#primary">
	<?php esc_html_e( 'Skip to content', 'mileym3dia-hud' ); ?>
</a>

<header class="m3-header" role="banner">
	<div class="m3-wrap m3-header-inner">
		<?php m3_hud_render_brand(); ?>

		<nav class="m3-nav" id="m3HudNav" aria-label="<?php esc_attr_e( 'Primary Navigation', 'mileym3dia-hud' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'depth'          => 1,
					'fallback_cb'    => 'm3_hud_fallback_menu',
				)
			);
			?>
		</nav>

		<div class="m3-header-actions">
			<a href="<?php echo esc_url( m3_hud_page_url( 'contact' ) ); ?>" class="m3-btn m3-btn-primary m3-btn-sm">
				<?php echo esc_html( $m3_cta_label ); ?>
			</a>
			<button type="button" class="m3-menu-toggle" id="m3HudMenuBtn" aria-expanded="false" aria-controls="m3HudNav">
				<?php esc_html_e( 'MENU ☰', 'mileym3dia-hud' ); ?>
			</button>
		</div>
	</div>
</header>
