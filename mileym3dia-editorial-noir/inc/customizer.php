<?php
/**
 * MILEYM3DIA Editorial Noir — WordPress Customizer Configuration
 *
 * Exposes Multi-Hero Layout switching (Full-Bleed Cinema, Split Editorial,
 * Centered Widescreen Stage), Logo sizing & light-mode variant, Default Noir/Paper
 * theme mode, and Studio Contact details in Appearance -> Customize.
 *
 * @package mileym3dia-editorial-noir
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Sanitize select choices against declared control options.
 *
 * @param string               $input   Selected value.
 * @param WP_Customize_Setting $setting Setting object.
 * @return string
 */
function m3_noir_sanitize_select( $input, $setting ) {
	$input   = sanitize_key( $input );
	$control = $setting->manager->get_control( $setting->id );
	$choices = $control ? $control->choices : array();
	return array_key_exists( $input, $choices ) ? $input : $setting->default;
}

/**
 * Sanitize boolean checkbox values.
 *
 * @param mixed $checked Checkbox input.
 * @return bool
 */
function m3_noir_sanitize_checkbox( $checked ) {
	return ( isset( $checked ) && true === (bool) $checked );
}

/**
 * Register Customizer panels, sections, settings, and controls.
 *
 * @param WP_Customize_Manager $wp_customize Customizer instance.
 */
function m3_noir_customize_register( $wp_customize ) {
	$wp_customize->add_panel(
		'm3_noir_panel',
		array(
			'title'       => __( 'MILEYM3DIA Editorial Noir', 'mileym3dia-editorial-noir' ),
			'description' => __( 'Configure hero layout variants, logo display, Noir/Paper contrast mode, and studio contact details.', 'mileym3dia-editorial-noir' ),
			'priority'    => 28,
		)
	);

	// 1. Logo & Brand Display Controls (augments native Site Identity -> Logo).
	$wp_customize->add_section(
		'm3_noir_brand_section',
		array(
			'title'       => __( 'Logo & Header Controls', 'mileym3dia-editorial-noir' ),
			'description' => __( 'Replace the M3 logo anytime under Site Identity -> Logo, and adjust its sizing or optional light-mode mark here.', 'mileym3dia-editorial-noir' ),
			'panel'       => 'm3_noir_panel',
			'priority'    => 10,
		)
	);

	$wp_customize->add_setting(
		'm3_noir_logo_height',
		array(
			'default'           => 38,
			'sanitize_callback' => 'absint',
		)
	);

	$wp_customize->add_control(
		'm3_noir_logo_height',
		array(
			'label'       => __( 'Logo Height (px)', 'mileym3dia-editorial-noir' ),
			'section'     => 'm3_noir_brand_section',
			'type'        => 'number',
			'input_attrs' => array(
				'min'  => 24,
				'max'  => 68,
				'step' => 1,
			),
		)
	);

	$wp_customize->add_setting(
		'm3_noir_show_wordmark',
		array(
			'default'           => false,
			'sanitize_callback' => 'm3_noir_sanitize_checkbox',
		)
	);

	$wp_customize->add_control(
		'm3_noir_show_wordmark',
		array(
			'label'   => __( 'Display Site Title Text Next to M3 Logo', 'mileym3dia-editorial-noir' ),
			'section' => 'm3_noir_brand_section',
			'type'    => 'checkbox',
		)
	);

	$wp_customize->add_setting(
		'm3_noir_light_logo',
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		)
	);

	$wp_customize->add_control(
		new WP_Customize_Image_Control(
			$wp_customize,
			'm3_noir_light_logo',
			array(
				'label'       => __( 'Optional Paper-Light Mode Logo', 'mileym3dia-editorial-noir' ),
				'description' => __( 'Optional dark-ink logo for Paper Light mode. When empty, the M3 mark automatically renders on a Smoked Obsidian badge plate in Paper mode.', 'mileym3dia-editorial-noir' ),
				'section'     => 'm3_noir_brand_section',
			)
		)
	);

	$wp_customize->add_setting(
		'm3_noir_default_mode',
		array(
			'default'           => 'noir',
			'sanitize_callback' => 'm3_noir_sanitize_select',
		)
	);

	$wp_customize->add_control(
		'm3_noir_default_mode',
		array(
			'label'   => __( 'Default Color Contrast Mode', 'mileym3dia-editorial-noir' ),
			'section' => 'm3_noir_brand_section',
			'type'    => 'select',
			'choices' => array(
				'noir'  => __( 'Editorial Noir (Warm Smoked Obsidian Dark)', 'mileym3dia-editorial-noir' ),
				'paper' => __( 'Editorial Paper (Newsprint Alabaster Light)', 'mileym3dia-editorial-noir' ),
			),
		)
	);

	$wp_customize->add_setting(
		'm3_noir_show_mode_toggle',
		array(
			'default'           => true,
			'sanitize_callback' => 'm3_noir_sanitize_checkbox',
		)
	);

	$wp_customize->add_control(
		'm3_noir_show_mode_toggle',
		array(
			'label'   => __( 'Show Noir / Paper Contrast Switcher in Header', 'mileym3dia-editorial-noir' ),
			'section' => 'm3_noir_brand_section',
			'type'    => 'checkbox',
		)
	);

	$wp_customize->add_setting(
		'm3_noir_header_cta',
		array(
			'default'           => 'Start Inquiry →',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);

	$wp_customize->add_control(
		'm3_noir_header_cta',
		array(
			'label'   => __( 'Header CTA Button Label', 'mileym3dia-editorial-noir' ),
			'section' => 'm3_noir_brand_section',
			'type'    => 'text',
		)
	);

	// 2. Multi-Hero Configuration Section.
	$wp_customize->add_section(
		'm3_noir_hero_section',
		array(
			'title'       => __( 'Multi-Hero Configuration', 'mileym3dia-editorial-noir' ),
			'description' => __( 'Switch your homepage hero layout anytime between Full-Bleed Cinema, Split Editorial + Search, or Centered Widescreen Stage.', 'mileym3dia-editorial-noir' ),
			'panel'       => 'm3_noir_panel',
			'priority'    => 20,
		)
	);

	$wp_customize->add_setting(
		'm3_noir_hero_variant',
		array(
			'default'           => 'full-bleed',
			'sanitize_callback' => 'm3_noir_sanitize_select',
		)
	);

	$wp_customize->add_control(
		'm3_noir_hero_variant',
		array(
			'label'   => __( 'Front-Page Hero Layout', 'mileym3dia-editorial-noir' ),
			'section' => 'm3_noir_hero_section',
			'type'    => 'select',
			'choices' => array(
				'full-bleed'      => __( '1. Full-Bleed Cinema Hero (100vw Edge-to-Edge)', 'mileym3dia-editorial-noir' ),
				'split-editorial' => __( '2. Split Editorial + Directory Search Hero', 'mileym3dia-editorial-noir' ),
				'editorial-stage' => __( '3. Centered Editorial Masthead + 21:9 Stage', 'mileym3dia-editorial-noir' ),
			),
		)
	);

	$wp_customize->add_setting(
		'm3_noir_hero_image',
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		)
	);

	$wp_customize->add_control(
		new WP_Customize_Image_Control(
			$wp_customize,
			'm3_noir_hero_image',
			array(
				'label'       => __( 'Hero Visual / Full-Bleed Backdrop', 'mileym3dia-editorial-noir' ),
				'description' => __( 'Leave blank to use the built-in Editorial Noir studio photography.', 'mileym3dia-editorial-noir' ),
				'section'     => 'm3_noir_hero_section',
			)
		)
	);

	$hero_copy_fields = array(
		'm3_noir_hero_eyebrow'     => array(
			'label'   => __( 'Hero Eyebrow Label', 'mileym3dia-editorial-noir' ),
			'default' => 'CREATIVE MEDIA STUDIO & CURATED INDEX',
		),
		'm3_noir_hero_title_start' => array(
			'label'   => __( 'Hero Headline (Opening)', 'mileym3dia-editorial-noir' ),
			'default' => 'Where creative',
		),
		'm3_noir_hero_title_serif' => array(
			'label'   => __( 'Hero Headline (Italic Serif Word)', 'mileym3dia-editorial-noir' ),
			'default' => 'studios',
		),
		'm3_noir_hero_title_end'   => array(
			'label'   => __( 'Hero Headline (Closing)', 'mileym3dia-editorial-noir' ),
			'default' => '& essential tools converge.',
		),
		'm3_noir_hero_summary'     => array(
			'label'   => __( 'Hero Lead Paragraph', 'mileym3dia-editorial-noir' ),
			'default' => 'MILEYM3DIA crafts cinema-grade video productions, custom WordPress platforms, original sound design, and field-tested digital utilities for independent builders.',
		),
		'm3_noir_booking_status'   => array(
			'label'   => __( 'Live Studio Availability Badge', 'mileym3dia-editorial-noir' ),
			'default' => 'Studio Booking Open',
		),
	);

	foreach ( $hero_copy_fields as $field_id => $cfg ) {
		$wp_customize->add_setting(
			$field_id,
			array(
				'default'           => $cfg['default'],
				'sanitize_callback' => 'sanitize_text_field',
			)
		);

		$wp_customize->add_control(
			$field_id,
			array(
				'label'   => $cfg['label'],
				'section' => 'm3_noir_hero_section',
				'type'    => 'text',
			)
		);
	}

	// 3. Studio Contact & Socials Section.
	$wp_customize->add_section(
		'm3_noir_contact_section',
		array(
			'title'    => __( 'Studio Contact & Dispatch', 'mileym3dia-editorial-noir' ),
			'panel'    => 'm3_noir_panel',
			'priority' => 30,
		)
	);

	$contact_fields = array(
		'm3_noir_email'    => array(
			'label'    => __( 'Studio Inquiry Email', 'mileym3dia-editorial-noir' ),
			'default'  => 'hello@mileym3dia.com',
			'sanitize' => 'sanitize_email',
		),
		'm3_noir_location' => array(
			'label'   => __( 'Studio Location Line', 'mileym3dia-editorial-noir' ),
			'default' => 'Los Angeles, CA · Remote Worldwide',
		),
		'm3_noir_hours'    => array(
			'label'   => __( 'Response Window', 'mileym3dia-editorial-noir' ),
			'default' => 'Mon–Fri · Replies within 1 business day',
		),
	);

	foreach ( $contact_fields as $cid => $ccfg ) {
		$wp_customize->add_setting(
			$cid,
			array(
				'default'           => $ccfg['default'],
				'sanitize_callback' => isset( $ccfg['sanitize'] ) ? $ccfg['sanitize'] : 'sanitize_text_field',
			)
		);

		$wp_customize->add_control(
			$cid,
			array(
				'label'   => $ccfg['label'],
				'section' => 'm3_noir_contact_section',
				'type'    => 'text',
			)
		);
	}

	foreach ( array(
		'm3_noir_social_youtube'   => __( 'YouTube URL (optional)', 'mileym3dia-editorial-noir' ),
		'm3_noir_social_instagram' => __( 'Instagram URL (optional)', 'mileym3dia-editorial-noir' ),
		'm3_noir_social_github'    => __( 'GitHub URL (optional)', 'mileym3dia-editorial-noir' ),
	) as $sid => $slabel ) {
		$wp_customize->add_setting(
			$sid,
			array(
				'default'           => '',
				'sanitize_callback' => 'esc_url_raw',
			)
		);

		$wp_customize->add_control(
			$sid,
			array(
				'label'   => $slabel,
				'section' => 'm3_noir_contact_section',
				'type'    => 'url',
			)
		);
	}
}
add_action( 'customize_register', 'm3_noir_customize_register' );
