<?php
/**
 * MILEYM3DIA Royal Studio — WordPress Customizer Settings
 *
 * Scoped Color Palettes (Dark Royal, Deeper Obsidian, and Lighter Studio Ice bases) +
 * Custom Color Pickers, Changeable M3 Logo, Multi-Hero Configurations, Services,
 * Location, Contact Form Budgets/Prices, and Studio Copy.
 *
 * @package mileym3dia-royal-restrained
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
function m3_royal_sanitize_select( $input, $setting ) {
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
function m3_royal_sanitize_checkbox( $checked ) {
	return ( isset( $checked ) && true === (bool) $checked );
}

/**
 * Register Customizer panels, sections, settings, and controls.
 *
 * @param WP_Customize_Manager $wp_customize Customizer instance.
 */
function m3_royal_customize_register( $wp_customize ) {
	$wp_customize->add_panel(
		'm3_royal_panel',
		array(
			'title'       => __( 'MILEYM3DIA Royal Studio', 'mileym3dia-royal-restrained' ),
			'description' => __( 'Switch color palettes (dark & light bases), customize accents, switch hero layouts, and edit studio copy.', 'mileym3dia-royal-restrained' ),
			'priority'    => 28,
		)
	);

	// =========================================================================
	// 1. Scoped Color Palettes & Custom Overrides
	// =========================================================================
	$wp_customize->add_section(
		'm3_royal_palette_section',
		array(
			'title'       => __( 'Color Palettes & Base Surfaces', 'mileym3dia-royal-restrained' ),
			'description' => __( 'Choose a restrained 60-30-10 preset (Royal dark, deeper Obsidian dark, or Studio Ice light base), or override individual colors below.', 'mileym3dia-royal-restrained' ),
			'panel'       => 'm3_royal_panel',
			'priority'    => 5,
		)
	);

	$wp_customize->add_setting( 'm3_royal_palette', array( 'default' => 'royal-red-volt', 'sanitize_callback' => 'm3_royal_sanitize_select' ) );
	$wp_customize->add_control(
		'm3_royal_palette',
		array(
			'label'   => __( 'Active Color Palette Preset', 'mileym3dia-royal-restrained' ),
			'section' => 'm3_royal_palette_section',
			'type'    => 'select',
			'choices' => array(
				'royal-red-volt'  => __( '1. Royal Midnight + Studio Red + 3% Volt (Recommended)', 'mileym3dia-royal-restrained' ),
				'royal-volt-only' => __( '2. Royal Midnight + Electric Volt Only (2-Color)', 'mileym3dia-royal-restrained' ),
				'royal-red-only'  => __( '3. Royal Midnight + Studio Red Only (Zero Neon)', 'mileym3dia-royal-restrained' ),
				'obsidian-dark'   => __( '4. Deeper Pitch Obsidian + Red & Volt (Darker Base)', 'mileym3dia-royal-restrained' ),
				'light-ice-red'   => __( '5. Crisp Studio Ice + Studio Red (Lighter Base)', 'mileym3dia-royal-restrained' ),
				'light-ice-royal' => __( '6. Crisp Studio Ice + Royal Blue (Lighter Base)', 'mileym3dia-royal-restrained' ),
			),
		)
	);

	$wp_customize->add_setting( 'm3_royal_show_palette_bar', array( 'default' => true, 'sanitize_callback' => 'm3_royal_sanitize_checkbox' ) );
	$wp_customize->add_control(
		'm3_royal_show_palette_bar',
		array(
			'label'   => __( 'Show Palette Switcher in Header', 'mileym3dia-royal-restrained' ),
			'section' => 'm3_royal_palette_section',
			'type'    => 'checkbox',
		)
	);

	$wp_customize->add_setting( 'm3_royal_custom_primary', array( 'default' => '', 'sanitize_callback' => 'sanitize_hex_color' ) );
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'm3_royal_custom_primary',
			array(
				'label'       => __( 'Optional Primary Accent Override', 'mileym3dia-royal-restrained' ),
				'description' => __( 'Leave blank to use the active preset color.', 'mileym3dia-royal-restrained' ),
				'section'     => 'm3_royal_palette_section',
			)
		)
	);

	$wp_customize->add_setting( 'm3_royal_custom_spark', array( 'default' => '', 'sanitize_callback' => 'sanitize_hex_color' ) );
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'm3_royal_custom_spark',
			array(
				'label'   => __( 'Optional Micro-Spark Accent Override', 'mileym3dia-royal-restrained' ),
				'section' => 'm3_royal_palette_section',
			)
		)
	);

	$wp_customize->add_setting( 'm3_royal_custom_canvas', array( 'default' => '', 'sanitize_callback' => 'sanitize_hex_color' ) );
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'm3_royal_custom_canvas',
			array(
				'label'   => __( 'Optional Canvas Background Override', 'mileym3dia-royal-restrained' ),
				'section' => 'm3_royal_palette_section',
			)
		)
	);

	// =========================================================================
	// 2. Logo & Header Controls
	// =========================================================================
	$wp_customize->add_section(
		'm3_royal_brand_section',
		array(
			'title'       => __( 'Logo & Header Controls', 'mileym3dia-royal-restrained' ),
			'description' => __( 'Replace the M3 logo anytime under Site Identity -> Logo, and adjust height or optional text here.', 'mileym3dia-royal-restrained' ),
			'panel'       => 'm3_royal_panel',
			'priority'    => 10,
		)
	);

	$wp_customize->add_setting( 'm3_royal_logo_height', array( 'default' => 38, 'sanitize_callback' => 'absint' ) );
	$wp_customize->add_control(
		'm3_royal_logo_height',
		array(
			'label'       => __( 'Logo Height (px)', 'mileym3dia-royal-restrained' ),
			'section'     => 'm3_royal_brand_section',
			'type'        => 'number',
			'input_attrs' => array( 'min' => 24, 'max' => 68, 'step' => 1 ),
		)
	);

	$wp_customize->add_setting( 'm3_royal_show_wordmark', array( 'default' => false, 'sanitize_callback' => 'm3_royal_sanitize_checkbox' ) );
	$wp_customize->add_control(
		'm3_royal_show_wordmark',
		array(
			'label'   => __( 'Display Site Title Text Next to M3 Logo', 'mileym3dia-royal-restrained' ),
			'section' => 'm3_royal_brand_section',
			'type'    => 'checkbox',
		)
	);

	$wp_customize->add_setting( 'm3_royal_light_logo', array( 'default' => '', 'sanitize_callback' => 'esc_url_raw' ) );
	$wp_customize->add_control(
		new WP_Customize_Image_Control(
			$wp_customize,
			'm3_royal_light_logo',
			array(
				'label'       => __( 'Optional Light-Background Logo', 'mileym3dia-royal-restrained' ),
				'description' => __( 'Optional dark-ink logo for Light Ice palettes. When empty, the M3 mark automatically sits on a Royal Obsidian badge.', 'mileym3dia-royal-restrained' ),
				'section'     => 'm3_royal_brand_section',
			)
		)
	);

	$wp_customize->add_setting( 'm3_royal_header_cta', array( 'default' => 'Get a Quote ›', 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control(
		'm3_royal_header_cta',
		array(
			'label'   => __( 'Header CTA Button Label', 'mileym3dia-royal-restrained' ),
			'section' => 'm3_royal_brand_section',
			'type'    => 'text',
		)
	);

	// =========================================================================
	// 3. Multi-Hero Configuration & Copy
	// =========================================================================
	$wp_customize->add_section(
		'm3_royal_hero_section',
		array(
			'title'       => __( 'Multi-Hero Layout & Copy', 'mileym3dia-royal-restrained' ),
			'description' => __( 'Switch between Full-Bleed Cinema, Split Royal Studio, or Centered Stage.', 'mileym3dia-royal-restrained' ),
			'panel'       => 'm3_royal_panel',
			'priority'    => 15,
		)
	);

	$wp_customize->add_setting( 'm3_royal_hero_variant', array( 'default' => 'full-bleed', 'sanitize_callback' => 'm3_royal_sanitize_select' ) );
	$wp_customize->add_control(
		'm3_royal_hero_variant',
		array(
			'label'   => __( 'Front-Page Hero Layout', 'mileym3dia-royal-restrained' ),
			'section' => 'm3_royal_hero_section',
			'type'    => 'select',
			'choices' => array(
				'full-bleed'     => __( '1. Full-Bleed Cinema Hero (100vw Edge-to-Edge)', 'mileym3dia-royal-restrained' ),
				'split-royal'    => __( '2. Split Royal Studio Hero (Text + Visual Frame)', 'mileym3dia-royal-restrained' ),
				'centered-stage' => __( '3. Centered Masthead + 21:9 Widescreen Stage', 'mileym3dia-royal-restrained' ),
			),
		)
	);

	$wp_customize->add_setting( 'm3_royal_hero_image', array( 'default' => '', 'sanitize_callback' => 'esc_url_raw' ) );
	$wp_customize->add_control(
		new WP_Customize_Image_Control(
			$wp_customize,
			'm3_royal_hero_image',
			array(
				'label'   => __( 'Hero Visual / Full-Bleed Backdrop', 'mileym3dia-royal-restrained' ),
				'section' => 'm3_royal_hero_section',
			)
		)
	);

	$hero_fields = array(
		'm3_royal_hero_eyebrow'         => array( 'Hero Eyebrow', 'CREATIVE STUDIO' ),
		'm3_royal_hero_title_line1'     => array( 'Hero Headline (Line 1)', 'WE CREATE VISUALS THAT HIT' ),
		'm3_royal_hero_title_accent'    => array( 'Hero Headline (Accent Word)', 'DIFFERENT.' ),
		'm3_royal_hero_summary'         => array( 'Hero Summary', 'Video production, web design, branding, music production and digital tools for creators, businesses and independent artists.' ),
		'm3_royal_hero_bar1_val'        => array( 'Hero Highlight 1 (Value)', 'Video & Film' ),
		'm3_royal_hero_bar1_lbl'        => array( 'Hero Highlight 1 (Label)', 'Commercials, Reels & Brand Stories' ),
		'm3_royal_hero_bar2_val'        => array( 'Hero Highlight 2 (Value)', 'Web & Brand' ),
		'm3_royal_hero_bar2_lbl'        => array( 'Hero Highlight 2 (Label)', 'Custom WordPress & Visual Systems' ),
		'm3_royal_hero_bar3_val'        => array( 'Hero Highlight 3 (Value)', 'Creator Hub' ),
		'm3_royal_hero_bar3_lbl'        => array( 'Hero Highlight 3 (Label)', 'LUTs, Templates & Audio Tools' ),
		'm3_royal_hero_caption_title'   => array( 'Stage / Split Caption Title', 'Full-Service Creative Studio & Creator Hub' ),
	);

	foreach ( $hero_fields as $hfid => $hfinfo ) {
		$wp_customize->add_setting( $hfid, array( 'default' => $hfinfo[1], 'sanitize_callback' => 'sanitize_text_field' ) );
		$wp_customize->add_control( $hfid, array( 'label' => $hfinfo[0], 'section' => 'm3_royal_hero_section', 'type' => 'text' ) );
	}

	// =========================================================================
	// 4. Services & Pricing / Copy
	// =========================================================================
	$wp_customize->add_section(
		'm3_royal_services_section',
		array(
			'title'    => __( 'Services & Section Copy', 'mileym3dia-royal-restrained' ),
			'panel'    => 'm3_royal_panel',
			'priority' => 20,
		)
	);

	$svc_intro_fields = array(
		'm3_royal_svc_eyebrow' => array( 'Services Eyebrow', 'WHAT WE DO' ),
		'm3_royal_svc_title'   => array( 'Services Heading', 'CREATE. CAPTURE. ELEVATE.' ),
		'm3_royal_svc_desc'    => array( 'Services Description', 'A full-service creative studio built to help you bring ideas to life — from visuals and websites to sound, branding and beyond.' ),
	);

	foreach ( $svc_intro_fields as $sfid => $sinfo ) {
		$wp_customize->add_setting( $sfid, array( 'default' => $sinfo[1], 'sanitize_callback' => 'sanitize_text_field' ) );
		$wp_customize->add_control( $sfid, array( 'label' => $sinfo[0], 'section' => 'm3_royal_services_section', 'type' => 'text' ) );
	}

	$svc_defaults = array(
		1 => array( 'VIDEO PRODUCTION', 'Commercials, brand films, and social reels.', 'Get a Quote' ),
		2 => array( 'WEB DESIGN', 'Custom WordPress builds and digital storefronts.', 'Get a Quote' ),
		3 => array( 'MUSIC PRODUCTION', 'Original scoring, mixing, and sound design.', 'Get a Quote' ),
		4 => array( 'BRANDING & CONTENT', 'Visual identities, motion kits, and launches.', 'Get a Quote' ),
	);

	foreach ( $svc_defaults as $snum => $sdef ) {
		$wp_customize->add_setting( "m3_royal_svc_{$snum}_title", array( 'default' => $sdef[0], 'sanitize_callback' => 'sanitize_text_field' ) );
		$wp_customize->add_control( "m3_royal_svc_{$snum}_title", array( 'label' => "Service {$snum}: Title", 'section' => 'm3_royal_services_section', 'type' => 'text' ) );

		$wp_customize->add_setting( "m3_royal_svc_{$snum}_desc", array( 'default' => $sdef[1], 'sanitize_callback' => 'sanitize_text_field' ) );
		$wp_customize->add_control( "m3_royal_svc_{$snum}_desc", array( 'label' => "Service {$snum}: Summary", 'section' => 'm3_royal_services_section', 'type' => 'text' ) );

		$wp_customize->add_setting( "m3_royal_svc_{$snum}_meta", array( 'default' => $sdef[2], 'sanitize_callback' => 'sanitize_text_field' ) );
		$wp_customize->add_control( "m3_royal_svc_{$snum}_meta", array( 'label' => "Service {$snum}: Price / Label", 'section' => 'm3_royal_services_section', 'type' => 'text' ) );
	}

	// =========================================================================
	// 5. Location, Contact & Form Prices
	// =========================================================================
	$wp_customize->add_section(
		'm3_royal_contact_section',
		array(
			'title'    => __( 'Location, Contact & Form Prices', 'mileym3dia-royal-restrained' ),
			'panel'    => 'm3_royal_panel',
			'priority' => 25,
		)
	);

	$contact_fields = array(
		'm3_royal_email'         => array( 'Studio Email', 'hello@mileym3dia.com', 'sanitize_email', 'text' ),
		'm3_royal_location'      => array( 'Location Heading', 'Available Locally & Worldwide', 'sanitize_text_field', 'text' ),
		'm3_royal_location_desc' => array( 'Location Details', 'On-location video shoots and remote web, branding, and audio collaboration.', 'sanitize_textarea_field', 'textarea' ),
		'm3_royal_hours'         => array( 'Studio Hours', 'Mon–Fri · Replies within 24 hours', 'sanitize_text_field', 'text' ),
	);

	foreach ( $contact_fields as $cid => $cinfo ) {
		$wp_customize->add_setting( $cid, array( 'default' => $cinfo[1], 'sanitize_callback' => $cinfo[2] ) );
		$wp_customize->add_control( $cid, array( 'label' => $cinfo[0], 'section' => 'm3_royal_contact_section', 'type' => $cinfo[3] ) );
	}

	$wp_customize->add_setting(
		'm3_royal_service_options',
		array(
			'default'           => "Video Production\nWeb Design\nMusic Production\nBranding & Content\nFull Project Package",
			'sanitize_callback' => 'sanitize_textarea_field',
		)
	);
	$wp_customize->add_control( 'm3_royal_service_options', array( 'label' => __( 'Contact Form: Services (one per line)', 'mileym3dia-royal-restrained' ), 'section' => 'm3_royal_contact_section', 'type' => 'textarea' ) );

	$wp_customize->add_setting( 'm3_royal_show_budget', array( 'default' => true, 'sanitize_callback' => 'm3_royal_sanitize_checkbox' ) );
	$wp_customize->add_control( 'm3_royal_show_budget', array( 'label' => __( 'Show Budget / Price Dropdown on Contact Form', 'mileym3dia-royal-restrained' ), 'section' => 'm3_royal_contact_section', 'type' => 'checkbox' ) );

	$wp_customize->add_setting(
		'm3_royal_budget_options',
		array(
			'default'           => "Request Custom Quote\nUnder $1,500\n$1,500 – $3,500\n$3,500 – $7,500\n$7,500+",
			'sanitize_callback' => 'sanitize_textarea_field',
		)
	);
	$wp_customize->add_control( 'm3_royal_budget_options', array( 'label' => __( 'Contact Form: Budget / Price Options (one per line)', 'mileym3dia-royal-restrained' ), 'section' => 'm3_royal_contact_section', 'type' => 'textarea' ) );

	foreach ( array(
		'm3_royal_social_youtube'   => __( 'YouTube URL (optional)', 'mileym3dia-royal-restrained' ),
		'm3_royal_social_instagram' => __( 'Instagram URL (optional)', 'mileym3dia-royal-restrained' ),
		'm3_royal_social_github'    => __( 'GitHub URL (optional)', 'mileym3dia-royal-restrained' ),
	) as $sid => $slabel ) {
		$wp_customize->add_setting( $sid, array( 'default' => '', 'sanitize_callback' => 'esc_url_raw' ) );
		$wp_customize->add_control( $sid, array( 'label' => $slabel, 'section' => 'm3_royal_contact_section', 'type' => 'url' ) );
	}

	// =========================================================================
	// 6. Resources, Blog, CTA & Footer Copy
	// =========================================================================
	$wp_customize->add_section(
		'm3_royal_copy_section',
		array(
			'title'    => __( 'Resources, Blog, CTA & Footer Copy', 'mileym3dia-royal-restrained' ),
			'panel'    => 'm3_royal_panel',
			'priority' => 30,
		)
	);

	$copy_fields = array(
		'm3_royal_res_eyebrow'   => array( 'Resources Eyebrow', 'BUILT FOR CREATORS' ),
		'm3_royal_res_title'     => array( 'Resources Heading', 'TOOLS. RESOURCES. COMMUNITY.' ),
		'm3_royal_blog_eyebrow'  => array( 'Blog Eyebrow', 'LATEST FROM THE BLOG' ),
		'm3_royal_blog_title'    => array( 'Blog Heading', 'IDEAS. TOOLS. INSIGHTS.' ),
		'm3_royal_cta_eyebrow'   => array( 'Closing CTA Eyebrow', "LET'S WORK TOGETHER" ),
		'm3_royal_cta_title'     => array( 'Closing CTA Heading', 'BRING YOUR VISION TO LIFE.' ),
		'm3_royal_cta_desc'      => array( 'Closing CTA Description', "From one-off shoots and custom websites to long-term collaborations, we're here to help you create, capture and elevate your ideas." ),
		'm3_royal_footer_about'  => array( 'Footer About Summary', 'Video production, web design, branding, music production and digital tools for creators.' ),
		'm3_royal_footer_tag'    => array( 'Footer Bottom Tagline', 'CREATE · CAPTURE · ELEVATE' ),
	);

	foreach ( $copy_fields as $cfid => $cinfo ) {
		$wp_customize->add_setting( $cfid, array( 'default' => $cinfo[1], 'sanitize_callback' => 'sanitize_text_field' ) );
		$wp_customize->add_control( $cfid, array( 'label' => $cinfo[0], 'section' => 'm3_royal_copy_section', 'type' => 'text' ) );
	}
}
add_action( 'customize_register', 'm3_royal_customize_register' );
