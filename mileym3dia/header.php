<?php
/**
 * Site Header — Injects dynamic --page-accent CSS variables per page
 *
 * @package mileym3dia
 */

$m3_cfg = mileym3dia_get_page_config();
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?> style="--page-accent: <?php echo esc_attr( $m3_cfg['accent'] ); ?>; --page-accent-ink: <?php echo esc_attr( $m3_cfg['ink'] ); ?>;">
<?php wp_body_open(); ?>

<header class="site-header">
	<div class="m3-container site-header-inner">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="brand-lockup" rel="home">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/m3-logo-512.png' ); ?>" alt="<?php bloginfo( 'name' ); ?>" class="brand-logo-img" width="42" height="42" />
			<?php endif; ?>
			<span class="brand-wordmark">MILEY<span class="accent-m3">M3</span>DIA</span>
		</a>

		<button type="button" class="mobile-menu-toggle" id="m3MobileToggle" aria-expanded="false" aria-controls="m3PrimaryNav">
			MENU ☰
		</button>

		<nav class="primary-nav" id="m3PrimaryNav" aria-label="<?php esc_attr_e( 'Primary Navigation', 'mileym3dia' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'fallback_cb'    => 'mileym3dia_fallback_menu',
				)
			);
			?>
		</nav>

		<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn-m3 btn-accent btn-sm">
			<?php esc_html_e( 'GET A QUOTE ›', 'mileym3dia' ); ?>
		</a>
	</div>
</header>
