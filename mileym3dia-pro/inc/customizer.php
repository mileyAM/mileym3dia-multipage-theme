<?php
/**
 * MILEYM3DIA Pro — WordPress Customizer Settings
 *
 * Exposes logo sizing & wordmark toggle, contact details, job/project pricing tiers,
 * service dropdown options, homepage & blog copy, blog sidebar controls, promo codes,
 * social links, and all 4 harmonized banners in Appearance -> Customize.
 *
 * @package mileym3dia-pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Sanitize boolean checkbox values in Customizer.
 *
 * @param mixed $checked Raw value.
 * @return bool
 */
function m3_pro_sanitize_checkbox( $checked ) {
	return ( ( isset( $checked ) && true === (bool) $checked ) ? true : false );
}

/**
 * Sanitize sidebar position choice.
 *
 * @param string $value Raw value.
 * @return string
 */
function m3_pro_sanitize_sidebar_pos( $value ) {
	$allowed = array( 'right', 'left', 'none' );
	return in_array( $value, $allowed, true ) ? $value : 'right';
}

/**
 * Default Contact Form Service options (one per line).
 *
 * @return string
 */
function m3_pro_default_contact_services() {
	return implode(
		"\n",
		array(
			'Video Production & Editing',
			'Custom WordPress Website',
			'Music & Sound Design',
			'Branding & Visual Identity',
			'Full Project Package',
		)
	);
}

/**
 * Default Contact Form Budget / Price options (approachable starting tiers, one per line).
 *
 * @return string
 */
function m3_pro_default_contact_budgets() {
	return implode(
		"\n",
		array(
			'Under $250',
			'$250 – $500',
			'$500 – $1,000',
			'$1,000 – $2,500',
			'$2,500+',
			'Request a Custom Quote',
		)
	);
}

/**
 * Parse a newline-separated Customizer textarea setting into a clean non-empty array.
 *
 * @param string $raw_text Multiline string.
 * @return string[]
 */
function m3_pro_parse_lines( $raw_text ) {
	$lines  = preg_split( '/\r\n|\r|\n/', (string) $raw_text );
	$output = array();
	if ( is_array( $lines ) ) {
		foreach ( $lines as $line ) {
			$clean = trim( wp_strip_all_tags( $line ) );
			if ( '' !== $clean ) {
				$output[] = $clean;
			}
		}
	}
	return $output;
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
			'description' => __( 'Customize your M3 logo display, job inquiry pricing, location, blog sidebar, studio copy, and harmonized banner artwork.', 'mileym3dia-pro' ),
			'priority'    => 30,
		)
	);

	/* -------------------------------------------------------------------------
	 * Section 1: Logo & Header Controls
	 * ------------------------------------------------------------------------- */
	$wp_customize->add_section(
		'm3_pro_logo_section',
		array(
			'title'       => __( '1. Logo & Header', 'mileym3dia-pro' ),
			'description' => __( 'Upload a replacement logo anytime under Site Identity -> Logo, or use the built-in standalone M3 mark.', 'mileym3dia-pro' ),
			'panel'       => 'm3_pro_panel',
			'priority'    => 10,
		)
	);

	$wp_customize->add_setting(
		'm3_logo_height',
		array(
			'default'           => 38,
			'sanitize_callback' => 'absint',
		)
	);

	$wp_customize->add_control(
		'm3_logo_height',
		array(
			'label'       => __( 'Logo Height (px)', 'mileym3dia-pro' ),
			'section'     => 'm3_pro_logo_section',
			'type'        => 'number',
			'input_attrs' => array(
				'min'  => 24,
				'max'  => 72,
				'step' => 1,
			),
		)
	);

	$wp_customize->add_setting(
		'm3_show_wordmark',
		array(
			'default'           => false,
			'sanitize_callback' => 'm3_pro_sanitize_checkbox',
		)
	);

	$wp_customize->add_control(
		'm3_show_wordmark',
		array(
			'label'       => __( 'Show MILEYM3DIA Text Beside M3 Logo', 'mileym3dia-pro' ),
			'description' => __( 'Off by default so only the standalone M3 logo mark shows. When enabled, MILEYM and DIA are white and only 3 is red.', 'mileym3dia-pro' ),
			'section'     => 'm3_pro_logo_section',
			'type'        => 'checkbox',
		)
	);

	$wp_customize->add_setting(
		'm3_header_cta_text',
		array(
			'default'           => 'GET A QUOTE ›',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);

	$wp_customize->add_control(
		'm3_header_cta_text',
		array(
			'label'   => __( 'Header CTA Button Label', 'mileym3dia-pro' ),
			'section' => 'm3_pro_logo_section',
			'type'    => 'text',
		)
	);

	/* -------------------------------------------------------------------------
	 * Section 2: Contact, Job Pricing & Location
	 * ------------------------------------------------------------------------- */
	$wp_customize->add_section(
		'm3_pro_identity_section',
		array(
			'title'       => __( '2. Contact, Job Pricing & Location', 'mileym3dia-pro' ),
			'description' => __( 'Edit project inquiry budget ranges, service options, studio email, location, hours, and promo offer.', 'mileym3dia-pro' ),
			'panel'       => 'm3_pro_panel',
			'priority'    => 15,
		)
	);

	$contact_text_settings = array(
		'm3_studio_email'         => array(
			'label'    => __( 'Studio Contact Email', 'mileym3dia-pro' ),
			'default'  => 'hello@mileym3dia.com',
			'sanitize' => 'sanitize_email',
		),
		'm3_studio_location'      => array(
			'label'   => __( 'Location Headline', 'mileym3dia-pro' ),
			'default' => 'Available Locally & Remote',
		),
		'm3_studio_location_desc' => array(
			'label'   => __( 'Location Subtext (Contact Page)', 'mileym3dia-pro' ),
			'default' => 'On-location video production and remote web design, branding, and audio collaboration.',
		),
		'm3_studio_hours'         => array(
			'label'   => __( 'Response Window / Studio Hours', 'mileym3dia-pro' ),
			'default' => 'Mon–Fri · Replies within 24 hours',
		),
		'm3_promo_code'           => array(
			'label'   => __( 'Active Studio Promo Code', 'mileym3dia-pro' ),
			'default' => 'M3FIRST10',
		),
		'm3_promo_headline'       => array(
			'label'   => __( 'Promo Offer Headline', 'mileym3dia-pro' ),
			'default' => '10% Off Your First Studio Project',
		),
		'm3_contact_heading'      => array(
			'label'   => __( 'Contact Page Main Heading', 'mileym3dia-pro' ),
			'default' => "Let's Build Something Memorable.",
		),
		'm3_contact_lead'         => array(
			'label'   => __( 'Contact Page Intro Text', 'mileym3dia-pro' ),
			'default' => 'Share your project details, timeline, and goals below. Every inquiry goes straight to our studio.',
		),
		'm3_contact_budget_label' => array(
			'label'   => __( 'Budget Dropdown Label', 'mileym3dia-pro' ),
			'default' => 'Estimated Budget Range',
		),
		'm3_contact_submit_label' => array(
			'label'   => __( 'Form Submit Button Label', 'mileym3dia-pro' ),
			'default' => 'Send Project Inquiry ›',
		),
	);

	foreach ( $contact_text_settings as $setting_id => $config ) {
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

	$wp_customize->add_setting(
		'm3_show_budget_field',
		array(
			'default'           => true,
			'sanitize_callback' => 'm3_pro_sanitize_checkbox',
		)
	);

	$wp_customize->add_control(
		'm3_show_budget_field',
		array(
			'label'   => __( 'Show Budget / Price Dropdown on Inquiry Form', 'mileym3dia-pro' ),
			'section' => 'm3_pro_identity_section',
			'type'    => 'checkbox',
		)
	);

	$wp_customize->add_setting(
		'm3_contact_budgets',
		array(
			'default'           => m3_pro_default_contact_budgets(),
			'sanitize_callback' => 'sanitize_textarea_field',
		)
	);

	$wp_customize->add_control(
		'm3_contact_budgets',
		array(
			'label'       => __( 'Job / Project Price Ranges (One Per Line)', 'mileym3dia-pro' ),
			'description' => __( 'Enter each budget option on its own line. Edit prices anytime.', 'mileym3dia-pro' ),
			'section'     => 'm3_pro_identity_section',
			'type'        => 'textarea',
		)
	);

	$wp_customize->add_setting(
		'm3_contact_services',
		array(
			'default'           => m3_pro_default_contact_services(),
			'sanitize_callback' => 'sanitize_textarea_field',
		)
	);

	$wp_customize->add_control(
		'm3_contact_services',
		array(
			'label'       => __( 'Service / Job Discipline Options (One Per Line)', 'mileym3dia-pro' ),
			'description' => __( 'Enter each selectable service on its own line.', 'mileym3dia-pro' ),
			'section'     => 'm3_pro_identity_section',
			'type'        => 'textarea',
		)
	);

	// Optional Social URLs (only rendered when populated — zero dead '#' links).
	$social_settings = array(
		'm3_social_youtube'   => __( 'YouTube Channel URL (optional)', 'mileym3dia-pro' ),
		'm3_social_instagram' => __( 'Instagram Profile URL (optional)', 'mileym3dia-pro' ),
		'm3_social_tiktok'    => __( 'TikTok Profile URL (optional)', 'mileym3dia-pro' ),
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

	/* -------------------------------------------------------------------------
	 * Section 3: Homepage & Studio Copy
	 * ------------------------------------------------------------------------- */
	$wp_customize->add_section(
		'm3_pro_copy_section',
		array(
			'title'    => __( '3. Homepage & Footer Copy', 'mileym3dia-pro' ),
			'panel'    => 'm3_pro_panel',
			'priority' => 20,
		)
	);

	$copy_settings = array(
		'm3_hero_eyebrow'     => array(
			'label'   => __( 'Front-Page Eyebrow Label', 'mileym3dia-pro' ),
			'default' => 'Full-Service Creative Media Studio',
		),
		'm3_hero_summary'     => array(
			'label'   => __( 'Front-Page Studio Summary', 'mileym3dia-pro' ),
			'default' => 'Video production, custom WordPress web design, brand identity, music production & creator tools.',
		),
		'm3_services_eyebrow' => array(
			'label'   => __( 'Services Section Eyebrow', 'mileym3dia-pro' ),
			'default' => 'What We Do',
		),
		'm3_services_heading' => array(
			'label'   => __( 'Services Section Heading', 'mileym3dia-pro' ),
			'default' => 'Create. Capture. Elevate.',
		),
		'm3_svc_1_title'      => array(
			'label'   => __( 'Service Tile 01 Title', 'mileym3dia-pro' ),
			'default' => 'Video Production',
		),
		'm3_svc_1_sub'        => array(
			'label'   => __( 'Service Tile 01 Subtitle', 'mileym3dia-pro' ),
			'default' => 'Commercials, Brand Films & Edits',
		),
		'm3_svc_2_title'      => array(
			'label'   => __( 'Service Tile 02 Title', 'mileym3dia-pro' ),
			'default' => 'Web Design',
		),
		'm3_svc_2_sub'        => array(
			'label'   => __( 'Service Tile 02 Subtitle', 'mileym3dia-pro' ),
			'default' => 'Custom WordPress & Digital Platforms',
		),
		'm3_svc_3_title'      => array(
			'label'   => __( 'Service Tile 03 Title', 'mileym3dia-pro' ),
			'default' => 'Music & Score',
		),
		'm3_svc_3_sub'        => array(
			'label'   => __( 'Service Tile 03 Subtitle', 'mileym3dia-pro' ),
			'default' => 'Original Composition, Foley & Mix',
		),
		'm3_svc_4_title'      => array(
			'label'   => __( 'Service Tile 04 Title', 'mileym3dia-pro' ),
			'default' => 'Branding & Content',
		),
		'm3_svc_4_sub'        => array(
			'label'   => __( 'Service Tile 04 Subtitle', 'mileym3dia-pro' ),
			'default' => 'Visual Identity, Motion & Launch Kits',
		),
		'm3_hub_heading'      => array(
			'label'   => __( 'Creator Toolkit Section Heading', 'mileym3dia-pro' ),
			'default' => 'Tools. LUT Packs. Templates.',
		),
		'm3_journal_heading'  => array(
			'label'   => __( 'Blog / Journal Section Heading', 'mileym3dia-pro' ),
			'default' => 'Ideas. Tools. Insights.',
		),
		'm3_closing_cta_text' => array(
			'label'   => __( 'Closing CTA Strip Headline', 'mileym3dia-pro' ),
			'default' => 'Ready to bring your next film, website, or brand launch to life?',
		),
		'm3_footer_blurb'     => array(
			'label'   => __( 'Footer Studio Description', 'mileym3dia-pro' ),
			'default' => 'Creative media production, custom WordPress web design, original sound, and digital tools built for ambitious brands and creators.',
		),
	);

	foreach ( $copy_settings as $setting_id => $config ) {
		$wp_customize->add_setting(
			$setting_id,
			array(
				'default'           => $config['default'],
				'sanitize_callback' => 'sanitize_text_field',
			)
		);

		$wp_customize->add_control(
			$setting_id,
			array(
				'label'   => $config['label'],
				'section' => 'm3_pro_copy_section',
				'type'    => 'text',
			)
		);
	}

	/* -------------------------------------------------------------------------
	 * Section 4: Blog & Sidebar Settings
	 * ------------------------------------------------------------------------- */
	$wp_customize->add_section(
		'm3_pro_blog_section',
		array(
			'title'       => __( '4. Blog & Sidebar', 'mileym3dia-pro' ),
			'description' => __( 'Control blog sidebar layout and default studio sidebar widgets (or add custom WordPress widgets in Appearance -> Widgets -> Blog Sidebar).', 'mileym3dia-pro' ),
			'panel'       => 'm3_pro_panel',
			'priority'    => 25,
		)
	);

	$wp_customize->add_setting(
		'm3_blog_sidebar_position',
		array(
			'default'           => 'right',
			'sanitize_callback' => 'm3_pro_sanitize_sidebar_pos',
		)
	);

	$wp_customize->add_control(
		'm3_blog_sidebar_position',
		array(
			'label'   => __( 'Blog Sidebar Position', 'mileym3dia-pro' ),
			'section' => 'm3_pro_blog_section',
			'type'    => 'select',
			'choices' => array(
				'right' => __( 'Right Sidebar (Default)', 'mileym3dia-pro' ),
				'left'  => __( 'Left Sidebar', 'mileym3dia-pro' ),
				'none'  => __( 'Full Width (Hide Sidebar)', 'mileym3dia-pro' ),
			),
		)
	);

	$wp_customize->add_setting(
		'm3_single_post_sidebar',
		array(
			'default'           => true,
			'sanitize_callback' => 'm3_pro_sanitize_checkbox',
		)
	);

	$wp_customize->add_control(
		'm3_single_post_sidebar',
		array(
			'label'   => __( 'Show Blog Sidebar on Single Blog Posts', 'mileym3dia-pro' ),
			'section' => 'm3_pro_blog_section',
			'type'    => 'checkbox',
		)
	);

	$blog_text_settings = array(
		'm3_blog_title'         => array(
			'label'   => __( 'Blog Page Heading', 'mileym3dia-pro' ),
			'default' => 'Ideas. Tools. Insights.',
		),
		'm3_blog_lead'          => array(
			'label'   => __( 'Blog Page Intro Text', 'mileym3dia-pro' ),
			'default' => 'Practical guides on commercial video production, fast WordPress builds, sound design, and studio workflows.',
		),
		'm3_sidebar_about_text' => array(
			'label'   => __( 'Sidebar Studio Bio Text', 'mileym3dia-pro' ),
			'default' => 'Commercial video production, custom WordPress web design, original sound, and digital tools for creators.',
		),
	);

	foreach ( $blog_text_settings as $setting_id => $config ) {
		$wp_customize->add_setting(
			$setting_id,
			array(
				'default'           => $config['default'],
				'sanitize_callback' => 'sanitize_text_field',
			)
		);

		$wp_customize->add_control(
			$setting_id,
			array(
				'label'   => $config['label'],
				'section' => 'm3_pro_blog_section',
				'type'    => 'text',
			)
		);
	}

	/* -------------------------------------------------------------------------
	 * Section 5: Harmonized Studio Banners
	 * ------------------------------------------------------------------------- */
	$wp_customize->add_section(
		'm3_pro_banners_section',
		array(
			'title'       => __( '5. Harmonized Studio Banners', 'mileym3dia-pro' ),
			'description' => __( 'Upload replacement banners anytime, or leave blank to use the built-in Banner-Harmonized artwork.', 'mileym3dia-pro' ),
			'panel'       => 'm3_pro_panel',
			'priority'    => 30,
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
