<?php
/**
 * MILEYM3DIA Pro — WordPress Customizer Settings
 *
 * Exposes studio contact details, header CTA text, promo code, social links,
 * and all 4 harmonized banners in Appearance -> Customize so nothing requires
 * editing theme files.
 *
 * @package mileym3dia-pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register Customizer panels, sections, settings, and controls.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager instance.
 */
function m3_pro_customize_register( $wp_customize ) {
	$wp_customize->add_panel(
		'm3_pro_panel',
		array(
			'title'       => __( 'MILEYM3DIA Studio Settings', 'mileym3dia-pro' ),
			'description' => __( 'Manage studio contact info, promo codes, CTA labels, and harmonized banner artwork.', 'mileym3dia-pro' ),
			'priority'    => 30,
		)
	);

	// Section 1: Studio Identity, Promo & Contact.
	$wp_customize->add_section(
		'm3_pro_identity_section',
		array(
			'title'    => __( 'Studio Contact & Copy', 'mileym3dia-pro' ),
			'panel'    => 'm3_pro_panel',
			'priority' => 10,
		)
	);

	$text_settings = array(
		'm3_header_cta_text' => array(
			'label'   => __( 'Header CTA Button Label', 'mileym3dia-pro' ),
			'default' => 'GET A QUOTE ›',
		),
		'm3_hero_summary'    => array(
			'label'   => __( 'Front-Page Studio Summary', 'mileym3dia-pro' ),
			'default' => 'Video production, custom WordPress web design, brand identity, music production & creator tools.',
		),
		'm3_promo_code'      => array(
			'label'   => __( 'Active Studio Promo Code', 'mileym3dia-pro' ),
			'default' => 'M3FIRST10',
		),
		'm3_studio_email'    => array(
			'label'    => __( 'Studio Contact Email', 'mileym3dia-pro' ),
			'default'  => 'hello@mileym3dia.com',
			'sanitize' => 'sanitize_email',
		),
		'm3_studio_location' => array(
			'label'   => __( 'Studio Location Line', 'mileym3dia-pro' ),
			'default' => 'Los Angeles, CA — Available Worldwide',
		),
		'm3_studio_hours'    => array(
			'label'   => __( 'Response Window / Studio Hours', 'mileym3dia-pro' ),
			'default' => 'Mon–Fri · Replies within 24 hours',
		),
	);

	foreach ( $text_settings as $setting_id => $config ) {
		$wp_customize->add_setting(
			$setting_id,
			array(
				'default'           => $config['default'],
				'sanitize_callback' => isset( $config['sanitize'] ) ? $config['sanitize'] : 'sanitize_text_field',
			)
		);

		$wp_customize->add_control(
			$setting_id,
			array(
				'label'   => $config['label'],
				'section' => 'm3_pro_identity_section',
				'type'    => 'text',
			)
		);
	}

	// Optional Social URLs (only rendered when populated — zero dead '#' links).
	$social_settings = array(
		'm3_social_youtube'   => __( 'YouTube Channel URL (optional)', 'mileym3dia-pro' ),
		'm3_social_instagram' => __( 'Instagram Profile URL (optional)', 'mileym3dia-pro' ),
		'm3_social_github'    => __( 'GitHub Profile URL (optional)', 'mileym3dia-pro' ),
	);

	foreach ( $social_settings as $setting_id => $label ) {
		$wp_customize->add_setting(
			$setting_id,
			array(
				'default'           => '',
				'sanitize_callback' => 'esc_url_raw',
			)
		);

		$wp_customize->add_control(
			$setting_id,
			array(
				'label'   => $label,
				'section' => 'm3_pro_identity_section',
				'type'    => 'url',
			)
		);
	}

	// Section 2: Harmonized Banner Artwork Overrides.
	$wp_customize->add_section(
		'm3_pro_banners_section',
		array(
			'title'       => __( 'Harmonized Studio Banners', 'mileym3dia-pro' ),
			'description' => __( 'Upload replacement banners anytime, or leave blank to use the built-in Banner-Harmonized artwork.', 'mileym3dia-pro' ),
			'panel'       => 'm3_pro_panel',
			'priority'    => 20,
		)
	);

	$banner_labels = array(
		1 => __( 'Banner 1 — Studio Hero (M3 Red #EE242B)', 'mileym3dia-pro' ),
		2 => __( 'Banner 2 — Visuals That Speak (M3 Red #EE242B)', 'mileym3dia-pro' ),
		3 => __( 'Banner 3 — Creator Hub & Promo (Acid Volt #CCEA08)', 'mileym3dia-pro' ),
		4 => __( 'Banner 4 — Vision & Closing CTA (Cobalt Blue #027DEE)', 'mileym3dia-pro' ),
	);

	foreach ( $banner_labels as $slot => $label ) {
		$setting_id = 'm3_banner_' . $slot . '_image';

		$wp_customize->add_setting(
			$setting_id,
			array(
				'default'           => '',
				'sanitize_callback' => 'esc_url_raw',
			)
		);

		$wp_customize->add_control(
			new WP_Customize_Image_Control(
				$wp_customize,
				$setting_id,
				array(
					'label'   => $label,
					'section' => 'm3_pro_banners_section',
				)
			)
		);
	}
}
add_action( 'customize_register', 'm3_pro_customize_register' );
