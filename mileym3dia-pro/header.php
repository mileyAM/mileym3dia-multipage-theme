<?php
/**
 * MILEYM3DIA Pro — Site Header
 *
 * @package mileym3dia-pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$m3_cta_label = get_theme_mod( 'm3_header_cta_text', 'GET A QUOTE ›' );
$m3_logo_src  = m3_pro_logo_url();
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
	<?php esc_html_e( 'Skip to content', 'mileym3dia-pro' ); ?>
</a>

<header class="m3-header" role="banner">
	<div class="m3-container m3-header-inner">
		<a class="m3-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
			<img
				src="<?php echo esc_url( $m3_logo_src ); ?>"
				alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>"
				width="42"
				height="42"
			/>
			<span class="m3-wordmark">MILEY<span>M3</span>DIA</span>
		</a>

		<nav class="m3-nav" id="site-navigation" data-m3-nav aria-label="<?php esc_attr_e( 'Primary Navigation', 'mileym3dia-pro' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'depth'          => 1,
					'fallback_cb'    => 'm3_pro_fallback_primary_menu',
				)
			);
			?>
		</nav>

		<div class="m3-header-cta">
			<a class="m3-btn m3-btn-red m3-btn-sm" href="<?php echo esc_url( m3_pro_page_url( 'contact' ) ); ?>">
				<?php echo esc_html( $m3_cta_label ); ?>
			</a>
			<button
				type="button"
				class="m3-nav-toggle"
				data-m3-nav-toggle
				aria-controls="site-navigation"
				aria-expanded="false"
			>
				<?php esc_html_e( 'Menu', 'mileym3dia-pro' ); ?>
			</button>
		</div>
	</div>
</header>
