<?php
/**
 * Template Name: M3 Home — Studio Front Page
 *
 * Modular Front-Page Architecture:
 *   - Hero Banner (Full-Bleed / Split / Centered + Video / 3-Slide Slider / X-Y Shift + Brush "DIFFERENT.")
 *   - Add, Remove & Reorder any homepage section in Appearance -> Customize -> 4. Homepage Sections
 *   - Page editor blocks render only if explicitly enabled in Customizer (prevents leftover legacy page text)
 *
 * @package mileym3dia-hud
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$m3_section_map = array(
	'partners'  => array( 'mod' => 'm3_show_sec_partners', 'default' => true, 'part' => 'template-parts/sections/section-partners' ),
	'services'  => array( 'mod' => 'm3_show_sec_services', 'default' => true, 'part' => 'template-parts/sections/section-services' ),
	'pillars'   => array( 'mod' => 'm3_show_sec_pillars', 'default' => false, 'part' => 'template-parts/sections/section-pillars' ),
	'work'      => array( 'mod' => 'm3_show_sec_work', 'default' => true, 'part' => 'template-parts/sections/section-featured-work' ),
	'resources' => array( 'mod' => 'm3_show_sec_resources', 'default' => true, 'part' => 'template-parts/sections/section-resources' ),
	'about'     => array( 'mod' => 'm3_show_sec_about', 'default' => true, 'part' => 'template-parts/sections/section-about-split' ),
	'process'   => array( 'mod' => 'm3_show_sec_process', 'default' => false, 'part' => 'template-parts/sections/section-process' ),
	'blog'      => array( 'mod' => 'm3_show_sec_blog', 'default' => true, 'part' => 'template-parts/sections/section-blog' ),
	'cta'       => array( 'mod' => 'm3_show_sec_cta', 'default' => true, 'part' => 'template-parts/sections/section-cta' ),
);

$m3_raw_order = (string) get_theme_mod( 'm3_home_section_order', 'partners, services, pillars, work, resources, about, process, content, blog, cta' );
$m3_order     = array_values( array_filter( array_map( 'sanitize_key', array_map( 'trim', explode( ',', $m3_raw_order ) ) ) ) );

if ( ! in_array( 'content', $m3_order, true ) ) {
	$m3_order[] = 'content';
}
?>

<main id="primary">
	<?php if ( (bool) get_theme_mod( 'm3_show_sec_hero', true ) ) : ?>
		<?php get_template_part( 'template-parts/sections/section-hero' ); ?>
	<?php endif; ?>

	<?php
	$m3_rendered = array();
	foreach ( $m3_order as $sec_key ) :
		if ( isset( $m3_rendered[ $sec_key ] ) ) {
			continue;
		}
		$m3_rendered[ $sec_key ] = true;

		if ( 'content' === $sec_key ) {
			if ( (bool) get_theme_mod( 'm3_show_sec_content', false ) && have_posts() ) {
				while ( have_posts() ) {
					the_post();
					$m3_raw_home = trim( get_the_content() );
					if (
						'' !== $m3_raw_home
						&& false === stripos( $m3_raw_home, 'Click any text here to rewrite it' )
						&& false === stripos( $m3_raw_home, 'CLICK THIS HERO BACKGROUND' )
					) {
						echo '<div class="m3-builder-canvas">';
						the_content();
						echo '</div>';
					}
				}
			}
			continue;
		}

		if ( isset( $m3_section_map[ $sec_key ] ) ) {
			$cfg = $m3_section_map[ $sec_key ];
			if ( (bool) get_theme_mod( $cfg['mod'], $cfg['default'] ) ) {
				get_template_part( $cfg['part'] );
			}
		}
	endforeach;
	?>
</main>

<?php
get_footer();
