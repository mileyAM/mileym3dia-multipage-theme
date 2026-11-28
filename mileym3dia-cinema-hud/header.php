<?php
/**
 * Sticky Header — Official Dripping M3 Vector SVG + 3-Pillar Zone Pills
 *
 * @package mileym3dia-hud
 */

$m3_zone = m3_hud_get_zone();
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?> style="--zone-accent: <?php echo esc_attr( $m3_zone['accent'] ); ?>; --zone-ink: <?php echo esc_attr( $m3_zone['ink'] ); ?>;">
<?php wp_body_open(); ?>

<header class="m3-header">
	<div class="m3-wrap m3-header-inner">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="m3-brand" rel="home">
			<!-- Official Dripping M3 Vector SVG from "Design System" -->
			<svg width="38" height="38" viewBox="0 0 100 100" fill="none" aria-hidden="true">
				<rect width="100" height="100" rx="20" fill="#0C0C12" stroke="#22222E" stroke-width="3"/>
				<path d="M18 28H32L46 54L60 28H74V72H61V45L50 64H42L31 45V72H18V28Z" fill="#FFFFFF"/>
				<circle cx="53" cy="67" r="4.2" fill="#FF2825"/>
				<path d="M54 36C54 30.5 59 26 66 26C74 26 80 30 80 37C80 42 76 46 70 48C77 50.5 82 56 82 63C82 72 74 77 64 77C58 77 53 74.5 50 71L57 63C59 65 61 66.5 64 66.5C68 66.5 71 64 71 60C71 55.5 67 53 62 53H58V44H62C66 44 69 41.5 69 38C69 34.5 66 33 63 33C60 33 57.5 34.5 56 36.5L54 36Z" fill="#FF2825" stroke="#0C0C12" stroke-width="2.5"/>
				<path d="M62 76V87C62 88.5 60.5 90 59 90C57.5 90 56 88.5 56 87V75" fill="#FF2825"/>
				<path d="M69 76V93C69 95 67.5 96.5 66 96.5C64.5 96.5 63 95 63 93V76" fill="#FF2825"/>
			</svg>
			<span>
				<span class="m3-brand-title">MILEY<span style="color:#FF2825;">M3</span>DIA</span>
				<span class="m3-brand-sub">OFFICIAL M3 CINEMA GRAPHICS SYSTEM</span>
			</span>
		</a>

		<button type="button" class="m3-mobile-btn" id="m3HudMenuBtn" aria-expanded="false" aria-controls="m3HudNav">
			MENU ☰
		</button>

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

		<div class="m3-pillar-pills">
			<a href="<?php echo esc_url( home_url( '/services/' ) ); ?>" class="pillar-badge pillar-studio">M3 Studio</a>
			<a href="<?php echo esc_url( home_url( '/creator-hub/' ) ); ?>" class="pillar-badge pillar-hub">Creator Hub</a>
			<a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>" class="pillar-badge pillar-insights">Insights</a>
		</div>
	</div>
</header>
