<?php
/**
 * Site Header — Actual Official m3-logo-512.png + Clean Single-Row Navigation
 *
 * @package mileym3dia-hud
 */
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

<header class="m3-header">
	<div class="m3-wrap m3-header-inner">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="m3-brand" rel="home">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/m3-logo-512.png' ); ?>" alt="MILEYM3DIA" class="m3-logo-img" width="42" height="42" />
			<?php endif; ?>
			<span class="m3-wordmark">MILEYM<span>3</span>DIA</span>
		</a>

		<nav class="m3-nav" id="m3HudNav" aria-label="<?php esc_attr_e( 'Primary Navigation', 'mileym3dia-hud' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'fallback_cb'    => 'm3_hud_fallback_menu',
				)
			);
			?>
		</nav>

		<div class="m3-header-actions">
			<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="m3-btn m3-btn-outline m3-btn-sm">
				GET A QUOTE ›
			</a>
			<button type="button" class="m3-menu-toggle" id="m3HudMenuBtn" aria-expanded="false" aria-controls="m3HudNav">
				MENU ☰
			</button>
		</div>
	</div>
</header>
