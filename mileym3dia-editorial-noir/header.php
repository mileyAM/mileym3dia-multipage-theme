<?php
/**
 * MILEYM3DIA Editorial Noir — Site Header
 *
 * Features standalone Customizer-replaceable M3 logo mark, native WordPress
 * Primary Menu, optional Noir/Paper contrast toggle, and dynamic Inquiry CTA.
 *
 * @package mileym3dia-editorial-noir
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$m3_default_mode = get_theme_mod( 'm3_noir_default_mode', 'noir' );
if ( ! in_array( $m3_default_mode, array( 'noir', 'paper' ), true ) ) {
	$m3_default_mode = 'noir';
}
$m3_show_toggle = (bool) get_theme_mod( 'm3_noir_show_mode_toggle', true );
$m3_cta_label   = get_theme_mod( 'm3_noir_header_cta', 'Start Inquiry →' );
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?> data-theme="<?php echo esc_attr( $m3_default_mode ); ?>">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link screen-reader-text" href="#primary">
	<?php esc_html_e( 'Skip to content', 'mileym3dia-editorial-noir' ); ?>
</a>

<header class="en-header" role="banner">
	<div class="en-container en-header-inner">
		<?php m3_noir_render_brand(); ?>

		<nav class="en-nav" id="site-navigation" data-en-nav aria-label="<?php esc_attr_e( 'Primary Navigation', 'mileym3dia-editorial-noir' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'depth'          => 1,
					'fallback_cb'    => 'm3_noir_fallback_primary_menu',
				)
			);
			?>
		</nav>

		<div class="en-header-actions">
			<?php if ( $m3_show_toggle ) : ?>
				<button
					type="button"
					class="en-mode-btn"
					data-en-mode-toggle
					aria-label="<?php esc_attr_e( 'Switch between Editorial Noir dark and Paper light contrast', 'mileym3dia-editorial-noir' ); ?>"
				>
					<span class="en-mode-dot"></span>
					<span data-en-mode-label><?php echo 'paper' === $m3_default_mode ? esc_html__( 'Paper', 'mileym3dia-editorial-noir' ) : esc_html__( 'Noir', 'mileym3dia-editorial-noir' ); ?></span>
				</button>
			<?php endif; ?>

			<a class="btn btn-primary btn-sm" href="<?php echo esc_url( m3_noir_page_url( 'contact' ) ); ?>">
				<?php echo esc_html( $m3_cta_label ); ?>
			</a>

			<button
				type="button"
				class="en-nav-toggle"
				data-en-nav-toggle
				aria-controls="site-navigation"
				aria-expanded="false"
			>
				<?php esc_html_e( 'Menu', 'mileym3dia-editorial-noir' ); ?>
			</button>
		</div>
	</div>
</header>
