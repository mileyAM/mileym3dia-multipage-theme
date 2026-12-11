<?php
/**
 * MILEYM3DIA Studio (Cinema HUD Flagship) — WordPress Customizer Settings
 *
 * Exposes standalone M3 logo controls, 3 switchable Hero layouts (Full-Bleed default),
 * per-page distinct card configurations, lowered & editable Contact job pricing,
 * studio location/email/hours, Blog Sidebar settings, and homepage/footer copy.
 *
 * @package mileym3dia-hud
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Sanitize boolean checkbox values.
 *
 * @param mixed $checked Raw value.
 * @return bool
 */
function m3_hud_sanitize_checkbox( $checked ) {
	return ( isset( $checked ) && true === (bool) $checked );
}

/**
 * Sanitize select choices against control's defined choices array.
 *
 * @param string               $input   Raw value.
 * @param WP_Customize_Setting $setting Setting object.
 * @return string
 */
function m3_hud_sanitize_choice( $input, $setting ) {
	$key     = sanitize_key( $input );
	$control = $setting->manager->get_control( $setting->id );
	if ( $control && ! empty( $control->choices ) && array_key_exists( $key, $control->choices ) ) {
		return $key;
	}
	return $setting->default;
}

/**
 * Default Contact Form Service options (one per line).
 *
 * @return string
 */
function m3_hud_default_services_list() {
	return implode(
		"\n",
		array(
			'Video Production',
			'Web Design & WordPress',
			'Music & Audio Production',
			'Branding & Visual Design',
			'Social Content Package',
			'Custom Project',
		)
	);
}

/**
 * Default Contact Form Budget / Price options (approachable starting tiers, one per line).
 *
 * @return string
 */
function m3_hud_default_budgets_list() {
	return implode(
		"\n",
		array(
			'Under $250',
			'$250 – $500',
			'$500 – $1,000',
			'$1,000 – $2,500',
			'$2,500+',
			'Need a Custom Quote',
		)
	);
}

/**
 * Parse newline-separated textarea options into a clean array.
 *
 * @param string $raw Multiline string.
 * @return string[]
 */
function m3_hud_parse_lines( $raw ) {
	$lines = preg_split( '/\r\n|\r|\n/', (string) $raw );
	$out   = array();
	if ( is_array( $lines ) ) {
		foreach ( $lines as $line ) {
			$item = trim( wp_strip_all_tags( $line ) );
			if ( '' !== $item ) {
				$out[] = $item;
			}
		}
	}
	return $out;
}

/**
 * Register all MILEYM3DIA Studio Customizer panels, sections, settings, and controls.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager instance.
 */
function m3_hud_customize_register( $wp_customize ) {
	$wp_customize->add_panel(
		'm3_hud_panel',
		array(
			'title'       => __( 'MILEYM3DIA Studio Settings', 'mileym3dia-hud' ),
			'description' => __( 'Configure your M3 logo, Full-Bleed / Multi-Hero layout, per-page card configurations, job inquiry pricing, location, blog sidebar, and studio copy.', 'mileym3dia-hud' ),
			'priority'    => 30,
		)
	);

	/* -------------------------------------------------------------------------
	 * Section 1: Logo & Header
	 * ------------------------------------------------------------------------- */
	$wp_customize->add_section(
		'm3_hud_logo_section',
		array(
			'title'       => __( '1. Logo & Header', 'mileym3dia-hud' ),
			'description' => __( 'Swap the logo image anytime under Site Identity -> Logo, or use the built-in standalone M3 mark.', 'mileym3dia-hud' ),
			'panel'       => 'm3_hud_panel',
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
			'label'       => __( 'Logo Height (px)', 'mileym3dia-hud' ),
			'section'     => 'm3_hud_logo_section',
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
			'sanitize_callback' => 'm3_hud_sanitize_checkbox',
		)
	);
	$wp_customize->add_control(
		'm3_show_wordmark',
		array(
			'label'       => __( 'Show MILEYM3DIA Text Beside M3 Logo', 'mileym3dia-hud' ),
			'description' => __( 'Off by default so only the standalone M3 mark displays. When enabled, MILEYM and DIA are white and only 3 is red.', 'mileym3dia-hud' ),
			'section'     => 'm3_hud_logo_section',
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
			'label'   => __( 'Header CTA Button Label', 'mileym3dia-hud' ),
			'section' => 'm3_hud_logo_section',
			'type'    => 'text',
		)
	);

	/* -------------------------------------------------------------------------
	 * Section 2: Multi-Hero Layout & Copy (Full-Bleed Default)
	 * ------------------------------------------------------------------------- */
	$wp_customize->add_section(
		'm3_hud_hero_section',
		array(
			'title'       => __( '2. Hero Layout & Copy', 'mileym3dia-hud' ),
			'description' => __( 'Switch between Full-Bleed Cinema (default), Split Studio Frame, and Centered Widescreen Stage heroes.', 'mileym3dia-hud' ),
			'panel'       => 'm3_hud_panel',
			'priority'    => 15,
		)
	);

	$wp_customize->add_setting(
		'm3_hero_variant',
		array(
			'default'           => 'fullbleed',
			'sanitize_callback' => 'm3_hud_sanitize_choice',
		)
	);
	$wp_customize->add_control(
		'm3_hero_variant',
		array(
			'label'   => __( 'Front-Page Hero Version', 'mileym3dia-hud' ),
			'section' => 'm3_hud_hero_section',
			'type'    => 'select',
			'choices' => array(
				'fullbleed' => __( 'Full-Bleed Cinema Hero (Default)', 'mileym3dia-hud' ),
				'split'     => __( 'Split 2-Column Studio Frame', 'mileym3dia-hud' ),
				'centered'  => __( 'Centered Widescreen Stage', 'mileym3dia-hud' ),
			),
		)
	);

	$wp_customize->add_setting(
		'm3_hero_bg_image',
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Image_Control(
			$wp_customize,
			'm3_hero_bg_image',
			array(
				'label'       => __( 'Custom Hero Photograph (Optional)', 'mileym3dia-hud' ),
				'description' => __( 'Leave blank to use the built-in dark ARRI cinema photograph.', 'mileym3dia-hud' ),
				'section'     => 'm3_hud_hero_section',
			)
		)
	);

	$hero_text_fields = array(
		'm3_hero_eyebrow'       => array( 'Hero Eyebrow', 'CREATIVE STUDIO' ),
		'm3_hero_line_1'        => array( 'Headline Line 1', 'WE CREATE' ),
		'm3_hero_line_2'        => array( 'Headline Line 2', 'VISUALS THAT' ),
		'm3_hero_line_3_prefix' => array( 'Headline Line 3 (White Word)', 'HIT' ),
		'm3_hero_line_3_accent' => array( 'Headline Line 3 (Red Accent Word)', 'DIFFERENT.' ),
		'm3_hero_lead'          => array( 'Hero Summary Paragraph', 'Video production, web design, branding, music production, and digital tools for creators, businesses, and independent artists.' ),
		'm3_hero_btn_1'         => array( 'Primary Hero Button', 'OUR SERVICES ›' ),
		'm3_hero_btn_2'         => array( 'Secondary Hero Button', 'VIEW WORK ›' ),
		'm3_hero_stat_1_label'  => array( 'Hero Bar 01 Label', '01 · FILM & VIDEO' ),
		'm3_hero_stat_1_val'    => array( 'Hero Bar 01 Detail', '4K Commercial & Music Visuals' ),
		'm3_hero_stat_2_label'  => array( 'Hero Bar 02 Label', '02 · WEB & DIGITAL' ),
		'm3_hero_stat_2_val'    => array( 'Hero Bar 02 Detail', 'Custom WordPress Platforms' ),
		'm3_hero_stat_3_label'  => array( 'Hero Bar 03 Label', '03 · SOUND & BRAND' ),
		'm3_hero_stat_3_val'    => array( 'Hero Bar 03 Detail', 'Original Audio, Identity & Tools' ),
		'm3_partners_label'     => array( 'Workflow / Gear Strip Label', 'TRUSTED BY CREATORS & BRANDS' ),
		'm3_partners_list'      => array( 'Workflow / Gear Names (Comma-Separated)', 'SONY, Adobe, DJI, RØDE, GoPro, Splice, Ableton, YouTube' ),
	);

	foreach ( $hero_text_fields as $id => $pair ) {
		$wp_customize->add_setting(
			$id,
			array(
				'default'           => $pair[1],
				'sanitize_callback' => 'sanitize_text_field',
			)
		);
		$wp_customize->add_control(
			$id,
			array(
				'label'   => $pair[0],
				'section' => 'm3_hud_hero_section',
				'type'    => 'text',
			)
		);
	}

	/* -------------------------------------------------------------------------
	 * Section 3: Page Card Configurations (Distinct Architecture Per Page)
	 * ------------------------------------------------------------------------- */
	$wp_customize->add_section(
		'm3_hud_cards_section',
		array(
			'title'       => __( '3. Page Card Configurations', 'mileym3dia-hud' ),
			'description' => __( 'Each page uses a distinct card architecture out of the box so pages never feel repetitive. You can switch any page layout here.', 'mileym3dia-hud' ),
			'panel'       => 'm3_hud_panel',
			'priority'    => 20,
		)
	);

	$card_layouts = array(
		'm3_services_card_layout'  => array(
			'label'   => __( 'Services Page Card Style', 'mileym3dia-hud' ),
			'default' => 'editorial-rows',
			'choices' => array(
				'editorial-rows' => __( 'Horizontal Numbered Split Rows + Deliverable Pills (Default)', 'mileym3dia-hud' ),
				'grid-cards'     => __( '3-Column Studio Media Cards', 'mileym3dia-hud' ),
			),
		),
		'm3_portfolio_card_layout' => array(
			'label'   => __( 'Portfolio Page Card Style', 'mileym3dia-hud' ),
			'default' => 'cinema-bento',
			'choices' => array(
				'cinema-bento' => __( 'Featured Widescreen Span + 2-Col Cinema Overlay Plates (Default)', 'mileym3dia-hud' ),
				'classic-grid' => __( '3-Column Case Study Cards', 'mileym3dia-hud' ),
			),
		),
		'm3_resources_card_layout' => array(
			'label'   => __( 'Resources / Downloads Card Style', 'mileym3dia-hud' ),
			'default' => 'spotlight-plus-tools',
			'choices' => array(
				'spotlight-plus-tools' => __( 'Featured Flagship Spotlight + Spec-Bar Tool Cards (Default)', 'mileym3dia-hud' ),
				'classic-grid'         => __( 'Uniform 3-Column Resource Grid', 'mileym3dia-hud' ),
			),
		),
		'm3_blog_card_layout'      => array(
			'label'   => __( 'Blog Feed Card Style (Beside Sidebar)', 'mileym3dia-hud' ),
			'default' => 'editorial-list',
			'choices' => array(
				'editorial-list' => __( 'Horizontal Editorial Story Cards (Default)', 'mileym3dia-hud' ),
				'two-col-grid'   => __( '2-Column Stacked Magazine Cards', 'mileym3dia-hud' ),
			),
		),
	);

	foreach ( $card_layouts as $id => $cfg ) {
		$wp_customize->add_setting(
			$id,
			array(
				'default'           => $cfg['default'],
				'sanitize_callback' => 'm3_hud_sanitize_choice',
			)
		);
		$wp_customize->add_control(
			$id,
			array(
				'label'   => $cfg['label'],
				'section' => 'm3_hud_cards_section',
				'type'    => 'select',
				'choices' => $cfg['choices'],
			)
		);
	}

	/* -------------------------------------------------------------------------
	 * Section 4: Contact, Job Pricing & Location
	 * ------------------------------------------------------------------------- */
	$wp_customize->add_section(
		'm3_hud_contact_section',
		array(
			'title'       => __( '4. Contact, Job Pricing & Location', 'mileym3dia-hud' ),
			'description' => __( 'Edit project inquiry budget tiers, selectable services, studio email, location, and response hours.', 'mileym3dia-hud' ),
			'panel'       => 'm3_hud_panel',
			'priority'    => 25,
		)
	);

	$contact_fields = array(
		'm3_studio_email'         => array( 'Studio Contact Email', 'hello@mileym3dia.com', 'sanitize_email' ),
		'm3_studio_location'      => array( 'Studio Location Line', 'Telford, PA • Available Worldwide', 'sanitize_text_field' ),
		'm3_studio_hours'         => array( 'Response Time / Hours', 'Mon–Fri • Replies within 24 hours', 'sanitize_text_field' ),
		'm3_contact_heading'      => array( 'Contact Section Heading', 'START YOUR PROJECT.', 'sanitize_text_field' ),
		'm3_contact_lead'         => array( 'Contact Section Intro', "From video production and custom websites to music production and branding, tell us what you're building.", 'sanitize_text_field' ),
		'm3_contact_budget_label' => array( 'Budget Dropdown Label', 'Estimated Budget Range', 'sanitize_text_field' ),
		'm3_contact_submit_label' => array( 'Submit Button Label', 'SEND MESSAGE ›', 'sanitize_text_field' ),
	);

	foreach ( $contact_fields as $id => $triple ) {
		$wp_customize->add_setting(
			$id,
			array(
				'default'           => $triple[1],
				'sanitize_callback' => $triple[2],
			)
		);
		$wp_customize->add_control(
			$id,
			array(
				'label'   => $triple[0],
				'section' => 'm3_hud_contact_section',
				'type'    => 'text',
			)
		);
	}

	$wp_customize->add_setting(
		'm3_show_budget_field',
		array(
			'default'           => true,
			'sanitize_callback' => 'm3_hud_sanitize_checkbox',
		)
	);
	$wp_customize->add_control(
		'm3_show_budget_field',
		array(
			'label'   => __( 'Show Budget / Price Dropdown on Contact Form', 'mileym3dia-hud' ),
			'section' => 'm3_hud_contact_section',
			'type'    => 'checkbox',
		)
	);

	$wp_customize->add_setting(
		'm3_contact_budgets',
		array(
			'default'           => m3_hud_default_budgets_list(),
			'sanitize_callback' => 'sanitize_textarea_field',
		)
	);
	$wp_customize->add_control(
		'm3_contact_budgets',
		array(
			'label'       => __( 'Job / Project Price Ranges (One Per Line)', 'mileym3dia-hud' ),
			'description' => __( 'Enter each budget option on its own line. Edit prices anytime.', 'mileym3dia-hud' ),
			'section'     => 'm3_hud_contact_section',
			'type'        => 'textarea',
		)
	);

	$wp_customize->add_setting(
		'm3_contact_services',
		array(
			'default'           => m3_hud_default_services_list(),
			'sanitize_callback' => 'sanitize_textarea_field',
		)
	);
	$wp_customize->add_control(
		'm3_contact_services',
		array(
			'label'       => __( 'Selectable Services / Project Types (One Per Line)', 'mileym3dia-hud' ),
			'section'     => 'm3_hud_contact_section',
			'type'        => 'textarea',
		)
	);

	$socials = array(
		'm3_social_youtube'   => __( 'YouTube URL (optional)', 'mileym3dia-hud' ),
		'm3_social_instagram' => __( 'Instagram URL (optional)', 'mileym3dia-hud' ),
		'm3_social_tiktok'    => __( 'TikTok URL (optional)', 'mileym3dia-hud' ),
		'm3_social_github'    => __( 'GitHub URL (optional)', 'mileym3dia-hud' ),
	);
	foreach ( $socials as $id => $label ) {
		$wp_customize->add_setting(
			$id,
			array(
				'default'           => '',
				'sanitize_callback' => 'esc_url_raw',
			)
		);
		$wp_customize->add_control(
			$id,
			array(
				'label'   => $label,
				'section' => 'm3_hud_contact_section',
				'type'    => 'url',
			)
		);
	}

	/* -------------------------------------------------------------------------
	 * Section 5: Homepage & Footer Copy
	 * ------------------------------------------------------------------------- */
	$wp_customize->add_section(
		'm3_hud_copy_section',
		array(
			'title'    => __( '5. Homepage & Footer Copy', 'mileym3dia-hud' ),
			'panel'    => 'm3_hud_panel',
			'priority' => 30,
		)
	);

	$home_copy = array(
		'm3_services_heading' => array( 'Services Section Heading', 'CREATE. CAPTURE. ELEVATE.' ),
		'm3_services_sub'     => array( 'Services Section Intro', 'A full-service creative studio built to help you bring ideas to life — from visuals and websites to sound, branding, and beyond.' ),
		'm3_svc_1_title'      => array( 'Service Tile 01 Title', 'VIDEO PRODUCTION' ),
		'm3_svc_2_title'      => array( 'Service Tile 02 Title', 'WEB DESIGN' ),
		'm3_svc_3_title'      => array( 'Service Tile 03 Title', 'MUSIC PRODUCTION' ),
		'm3_svc_4_title'      => array( 'Service Tile 04 Title', 'BRANDING & CONTENT' ),
		'm3_work_heading'     => array( 'Featured Work Heading', 'REAL PROJECTS. REAL RESULTS.' ),
		'm3_work_sub'         => array( 'Featured Work Intro', 'A look at recent projects across commercial video, custom web design, branding, music production, and creator visuals.' ),
		'm3_tools_heading'    => array( 'Creator Tools Heading', 'TOOLS. RESOURCES. COMMUNITY.' ),
		'm3_tools_sub'        => array( 'Creator Tools Intro', 'Everything you need to create, learn, download, and grow.' ),
		'm3_cta_heading'      => array( 'Closing CTA Heading', 'BRING YOUR VISION TO LIFE.' ),
		'm3_cta_sub'          => array( 'Closing CTA Subtitle', "From one-off projects to long-term collaborations, we're here to help you create, capture, and elevate your ideas." ),
		'm3_footer_blurb'     => array( 'Footer Studio Description', 'Video production, web design, branding, music production, and digital tools for creators, businesses, and independent artists.' ),
	);

	foreach ( $home_copy as $id => $pair ) {
		$wp_customize->add_setting(
			$id,
			array(
				'default'           => $pair[1],
				'sanitize_callback' => 'sanitize_text_field',
			)
		);
		$wp_customize->add_control(
			$id,
			array(
				'label'   => $pair[0],
				'section' => 'm3_hud_copy_section',
				'type'    => 'text',
			)
		);
	}

	/* -------------------------------------------------------------------------
	 * Section 6: Blog & Sidebar Settings
	 * ------------------------------------------------------------------------- */
	$wp_customize->add_section(
		'm3_hud_blog_section',
		array(
			'title'       => __( '6. Blog & Sidebar', 'mileym3dia-hud' ),
			'description' => __( 'Control Blog Sidebar position and built-in studio sidebar widgets (or add custom widgets under Appearance -> Widgets -> Blog Sidebar).', 'mileym3dia-hud' ),
			'panel'       => 'm3_hud_panel',
			'priority'    => 35,
		)
	);

	$wp_customize->add_setting(
		'm3_blog_sidebar_position',
		array(
			'default'           => 'right',
			'sanitize_callback' => 'm3_hud_sanitize_choice',
		)
	);
	$wp_customize->add_control(
		'm3_blog_sidebar_position',
		array(
			'label'   => __( 'Blog Sidebar Position', 'mileym3dia-hud' ),
			'section' => 'm3_hud_blog_section',
			'type'    => 'select',
			'choices' => array(
				'right' => __( 'Right Sidebar (Default)', 'mileym3dia-hud' ),
				'left'  => __( 'Left Sidebar', 'mileym3dia-hud' ),
				'none'  => __( 'Full Width (Hide Sidebar)', 'mileym3dia-hud' ),
			),
		)
	);

	$wp_customize->add_setting(
		'm3_single_post_sidebar',
		array(
			'default'           => true,
			'sanitize_callback' => 'm3_hud_sanitize_checkbox',
		)
	);
	$wp_customize->add_control(
		'm3_single_post_sidebar',
		array(
			'label'   => __( 'Show Blog Sidebar on Single Blog Posts', 'mileym3dia-hud' ),
			'section' => 'm3_hud_blog_section',
			'type'    => 'checkbox',
		)
	);

	$blog_copy = array(
		'm3_blog_headline'      => array( 'Blog Header Headline (White)', 'IDEAS. TOOLS.' ),
		'm3_blog_accent'        => array( 'Blog Header Accent Word (Red)', 'INSIGHTS.' ),
		'm3_blog_lead'          => array( 'Blog Header Intro', 'Practical guides, studio workflows, and straightforward advice for creators and independent artists.' ),
		'm3_sidebar_about_text' => array( 'Sidebar Studio Bio', 'Independent creative studio producing commercial video, custom WordPress websites, original sound, and digital tools for creators.' ),
	);

	foreach ( $blog_copy as $id => $pair ) {
		$wp_customize->add_setting(
			$id,
			array(
				'default'           => $pair[1],
				'sanitize_callback' => 'sanitize_text_field',
			)
		);
		$wp_customize->add_control(
			$id,
			array(
				'label'   => $pair[0],
				'section' => 'm3_hud_blog_section',
				'type'    => 'text',
			)
		);
	}
}
add_action( 'customize_register', 'm3_hud_customize_register' );
