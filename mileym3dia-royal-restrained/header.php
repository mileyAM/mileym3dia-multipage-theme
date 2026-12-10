<?php
/**
 * MILEYM3DIA Royal Studio — Site Header
 *
 * Includes standalone Customizer-replaceable M3 mark, native WordPress menu,
 * optional scoped palette switcher (dark Royal, deeper Obsidian, and lighter Ice bases),
 * and dynamic Quote CTA.
 *
 * @package mileym3dia-royal-restrained
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$m3_palette   = m3_royal_active_palette();
$m3_cta_label = get_theme_mod( 'm3_royal_header_cta', 'Get a Quote ›' );
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?> data-palette="<?php echo esc_attr( $m3_palette ); ?>">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link screen-reader-text" href="#primary">
	<?php esc_html_e( 'Skip to content', 'mileym3dia-royal-restrained' ); ?>
</a>

<header class="rs-header" role="banner">
	<div class="rs-container rs-header-inner">
		<?php m3_royal_render_brand(); ?>

		<nav class="rs-nav" id="site-navigation" data-rs-nav aria-label="<?php esc_attr_e( 'Primary Navigation', 'mileym3dia-royal-restrained' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'depth'          => 1,
					'fallback_cb'    => 'm3_royal_fallback_primary_menu',
				)
			);
			?>
		</nav>

		<div class="rs-header-actions">
			<a class="btn btn-secondary btn-sm" href="<?php echo esc_url( m3_royal_page_url( 'contact' ) ); ?>">
				<?php echo esc_html( $m3_cta_label ); ?>
			</a>

			<button
				type="button"
				class="rs-nav-toggle"
				data-rs-nav-toggle
				aria-controls="site-navigation"
				aria-expanded="false"
			>
				<?php esc_html_e( 'Menu', 'mileym3dia-royal-restrained' ); ?>
			</button>
		</div>
	</div>
</header>
