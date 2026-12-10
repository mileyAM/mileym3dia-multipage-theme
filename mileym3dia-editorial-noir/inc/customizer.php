<?php
/**
 * MILEYM3DIA Editorial Noir — WordPress Customizer Configuration
 *
 * Every studio text block, location, contact detail, service item, budget/price tier,
 * hero metric, and CTA copy is editable directly in Appearance -> Customize.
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
			'description' => __( 'Edit logo display, hero layouts, services, pricing/budget options, location, and studio copy.', 'mileym3dia-editorial-noir' ),
			'priority'    => 28,
		)
	);

	// =========================================================================
	// 1. Logo & Header Controls
	// =========================================================================
	$wp_customize->add_section(
		'm3_noir_brand_section',
		array(
			'title'       => __( 'Logo & Header Controls', 'mileym3dia-editorial-noir' ),
			'description' => __( 'Swap the M3 logo anytime under Site Identity -> Logo, and adjust sizing or contrast mode here.', 'mileym3dia-editorial-noir' ),
			'panel'       => 'm3_noir_panel',
			'priority'    => 10,
		)
	);

	$wp_customize->add_setting( 'm3_noir_logo_height', array( 'default' => 38, 'sanitize_callback' => 'absint' ) );
	$wp_customize->add_control(
		'm3_noir_logo_height',
		array(
			'label'       => __( 'Logo Height (px)', 'mileym3dia-editorial-noir' ),
			'section'     => 'm3_noir_brand_section',
			'type'        => 'number',
			'input_attrs' => array( 'min' => 24, 'max' => 68, 'step' => 1 ),
		)
	);

	$wp_customize->add_setting( 'm3_noir_show_wordmark', array( 'default' => false, 'sanitize_callback' => 'm3_noir_sanitize_checkbox' ) );
	$wp_customize->add_control(
		'm3_noir_show_wordmark',
		array(
			'label'   => __( 'Display Site Title Text Next to M3 Logo', 'mileym3dia-editorial-noir' ),
			'section' => 'm3_noir_brand_section',
			'type'    => 'checkbox',
		)
	);

	$wp_customize->add_setting( 'm3_noir_light_logo', array( 'default' => '', 'sanitize_callback' => 'esc_url_raw' ) );
	$wp_customize->add_control(
		new WP_Customize_Image_Control(
			$wp_customize,
			'm3_noir_light_logo',
			array(
				'label'       => __( 'Optional Paper-Light Mode Logo', 'mileym3dia-editorial-noir' ),
				'description' => __( 'Optional dark-ink logo for Paper Light mode. When empty, the M3 mark renders on a dark badge plate in Paper mode.', 'mileym3dia-editorial-noir' ),
				'section'     => 'm3_noir_brand_section',
			)
		)
	);

	$wp_customize->add_setting( 'm3_noir_default_mode', array( 'default' => 'noir', 'sanitize_callback' => 'm3_noir_sanitize_select' ) );
	$wp_customize->add_control(
		'm3_noir_default_mode',
		array(
			'label'   => __( 'Default Color Mode', 'mileym3dia-editorial-noir' ),
			'section' => 'm3_noir_brand_section',
			'type'    => 'select',
			'choices' => array(
				'noir'  => __( 'Editorial Noir (Dark)', 'mileym3dia-editorial-noir' ),
				'paper' => __( 'Editorial Paper (Light)', 'mileym3dia-editorial-noir' ),
			),
		)
	);

	$wp_customize->add_setting( 'm3_noir_show_mode_toggle', array( 'default' => true, 'sanitize_callback' => 'm3_noir_sanitize_checkbox' ) );
	$wp_customize->add_control(
		'm3_noir_show_mode_toggle',
		array(
			'label'   => __( 'Show Noir / Paper Switcher in Header', 'mileym3dia-editorial-noir' ),
			'section' => 'm3_noir_brand_section',
			'type'    => 'checkbox',
		)
	);

	$wp_customize->add_setting( 'm3_noir_header_cta', array( 'default' => 'Start Inquiry →', 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control(
		'm3_noir_header_cta',
		array(
			'label'   => __( 'Header CTA Button Label', 'mileym3dia-editorial-noir' ),
			'section' => 'm3_noir_brand_section',
			'type'    => 'text',
		)
	);

	// =========================================================================
	// 2. Multi-Hero Configuration & Metrics
	// =========================================================================
	$wp_customize->add_section(
		'm3_noir_hero_section',
		array(
			'title'       => __( 'Multi-Hero Layout & Copy', 'mileym3dia-editorial-noir' ),
			'description' => __( 'Switch between Full-Bleed Cinema, Split Editorial + Search, or Centered Stage, and customize all hero headlines and stats.', 'mileym3dia-editorial-noir' ),
			'panel'       => 'm3_noir_panel',
			'priority'    => 20,
		)
	);

	$wp_customize->add_setting( 'm3_noir_hero_variant', array( 'default' => 'full-bleed', 'sanitize_callback' => 'm3_noir_sanitize_select' ) );
	$wp_customize->add_control(
		'm3_noir_hero_variant',
		array(
			'label'   => __( 'Front-Page Hero Layout', 'mileym3dia-editorial-noir' ),
			'section' => 'm3_noir_hero_section',
			'type'    => 'select',
			'choices' => array(
				'full-bleed'      => __( '1. Full-Bleed Cinema Hero (100vw Edge-to-Edge)', 'mileym3dia-editorial-noir' ),
				'split-editorial' => __( '2. Split Editorial + Search Hero', 'mileym3dia-editorial-noir' ),
				'editorial-stage' => __( '3. Centered Editorial Masthead + 21:9 Stage', 'mileym3dia-editorial-noir' ),
			),
		)
	);

	$wp_customize->add_setting( 'm3_noir_hero_image', array( 'default' => '', 'sanitize_callback' => 'esc_url_raw' ) );
	$wp_customize->add_control(
		new WP_Customize_Image_Control(
			$wp_customize,
			'm3_noir_hero_image',
			array(
				'label'   => __( 'Hero Visual / Full-Bleed Backdrop', 'mileym3dia-editorial-noir' ),
				'section' => 'm3_noir_hero_section',
			)
		)
	);

	$hero_fields = array(
		'm3_noir_hero_eyebrow'         => array( 'Hero Eyebrow Label', 'CREATIVE MEDIA STUDIO & RESOURCE HUB' ),
		'm3_noir_hero_title_start'     => array( 'Hero Headline (Opening)', 'Where creative' ),
		'm3_noir_hero_title_serif'     => array( 'Hero Headline (Italic Serif Word)', 'studios' ),
		'm3_noir_hero_title_end'       => array( 'Hero Headline (Closing)', '& essential tools converge.' ),
		'm3_noir_hero_summary'         => array( 'Hero Lead Paragraph', 'MILEYM3DIA produces commercial video, custom WordPress websites, original music, and practical creative tools.' ),
		'm3_noir_booking_status'       => array( 'Booking Status Badge', 'Studio Booking Open' ),
		'm3_noir_hero_stat1_val'       => array( 'Hero Highlight 1 (Value)', 'Film · Web · Sound' ),
		'm3_noir_hero_stat1_lbl'       => array( 'Hero Highlight 1 (Label)', 'Full-Service Production' ),
		'm3_noir_hero_stat2_val'       => array( 'Hero Highlight 2 (Value)', 'Custom WP' ),
		'm3_noir_hero_stat2_lbl'       => array( 'Hero Highlight 2 (Label)', 'Fast, Responsive Builds' ),
		'm3_noir_hero_stat3_val'       => array( 'Hero Highlight 3 (Value)', 'Creator Hub' ),
		'm3_noir_hero_stat3_lbl'       => array( 'Hero Highlight 3 (Label)', 'LUTs, Kits & Templates' ),
		'm3_noir_hero_spotlight_title' => array( 'Split/Stage Feature Caption Title', 'Commercial Film, Web Design & Original Sound' ),
		'm3_noir_hero_spotlight_sub'   => array( 'Split/Stage Feature Caption Subtitle', 'Explore recent client projects and studio releases' ),
	);

	foreach ( $hero_fields as $fid => $finfo ) {
		$wp_customize->add_setting( $fid, array( 'default' => $finfo[1], 'sanitize_callback' => 'sanitize_text_field' ) );
		$wp_customize->add_control(
			$fid,
			array(
				'label'   => $finfo[0],
				'section' => 'm3_noir_hero_section',
				'type'    => 'text',
			)
		);
	}

	// =========================================================================
	// 3. Services & Pricing / Timelines (Editable in WP Admin)
	// =========================================================================
	$wp_customize->add_section(
		'm3_noir_services_section',
		array(
			'title'       => __( 'Services, Pricing & Timelines', 'mileym3dia-editorial-noir' ),
			'description' => __( 'Edit service titles, deliverables (comma-separated), descriptions, and your own pricing or turnaround labels.', 'mileym3dia-editorial-noir' ),
			'panel'       => 'm3_noir_panel',
			'priority'    => 25,
		)
	);

	$svc_headers = array(
		'm3_noir_services_eyebrow' => array( 'Services Eyebrow', 'What We Do' ),
		'm3_noir_services_title'   => array( 'Services Heading', 'Services & Capabilities' ),
		'm3_noir_services_intro'   => array( 'Services Intro Text', 'We partner with brands, artists, and creators to deliver video production, custom websites, and original sound.' ),
	);

	foreach ( $svc_headers as $shid => $shinfo ) {
		$wp_customize->add_setting( $shid, array( 'default' => $shinfo[1], 'sanitize_callback' => 'sanitize_text_field' ) );
		$wp_customize->add_control(
			$shid,
			array(
				'label'   => $shinfo[0],
				'section' => 'm3_noir_services_section',
				'type'    => 'text',
			)
		);
	}

	$service_defaults = array(
		1 => array(
			'title' => 'Visual Identity & Design Systems',
			'tags'  => 'Logo Systems, Color & Type, Brand Guidelines',
			'desc'  => 'Cohesive brand identities built for clarity across print, social, and web.',
			'cta'   => 'Get a Quote →',
		),
		2 => array(
			'title' => 'Custom WordPress Web Design',
			'tags'  => 'Bespoke Themes, Mobile-First UX, Fast Performance',
			'desc'  => 'Clean, easy-to-manage WordPress websites engineered without bloated page builders.',
			'cta'   => 'Get a Quote →',
		),
		3 => array(
			'title' => 'Commercial Video & Original Sound',
			'tags'  => '4K Video Production, Color Grading, Original Music & Mix',
			'desc'  => 'On-location shooting, editing, custom music scoring, and sound design under one roof.',
			'cta'   => 'Get a Quote →',
		),
		4 => array(
			'title' => 'Resource Hubs & Digital Storefronts',
			'tags'  => 'Searchable Libraries, Digital Downloads, Member Access',
			'desc'  => 'Custom directories, creator tool hubs, and digital product storefronts built on WordPress.',
			'cta'   => 'Get a Quote →',
		),
	);

	foreach ( $service_defaults as $idx => $sdef ) {
		$wp_customize->add_setting( "m3_noir_svc_{$idx}_title", array( 'default' => $sdef['title'], 'sanitize_callback' => 'sanitize_text_field' ) );
		$wp_customize->add_control( "m3_noir_svc_{$idx}_title", array( 'label' => "Service {$idx}: Title", 'section' => 'm3_noir_services_section', 'type' => 'text' ) );

		$wp_customize->add_setting( "m3_noir_svc_{$idx}_tags", array( 'default' => $sdef['tags'], 'sanitize_callback' => 'sanitize_text_field' ) );
		$wp_customize->add_control( "m3_noir_svc_{$idx}_tags", array( 'label' => "Service {$idx}: Deliverables (comma-separated)", 'section' => 'm3_noir_services_section', 'type' => 'text' ) );

		$wp_customize->add_setting( "m3_noir_svc_{$idx}_desc", array( 'default' => $sdef['desc'], 'sanitize_callback' => 'sanitize_textarea_field' ) );
		$wp_customize->add_control( "m3_noir_svc_{$idx}_desc", array( 'label' => "Service {$idx}: Description", 'section' => 'm3_noir_services_section', 'type' => 'textarea' ) );

		$wp_customize->add_setting( "m3_noir_svc_{$idx}_cta", array( 'default' => $sdef['cta'], 'sanitize_callback' => 'sanitize_text_field' ) );
		$wp_customize->add_control( "m3_noir_svc_{$idx}_cta", array( 'label' => "Service {$idx}: Price / Button Label", 'section' => 'm3_noir_services_section', 'type' => 'text' ) );
	}

	// =========================================================================
	// 4. Studio Contact, Location, Prices & Form Options
	// =========================================================================
	$wp_customize->add_section(
		'm3_noir_contact_section',
		array(
			'title'       => __( 'Location, Contact & Form Prices', 'mileym3dia-editorial-noir' ),
			'description' => __( 'Update your studio email, location, business hours, and the service/budget options shown on the Contact page.', 'mileym3dia-editorial-noir' ),
			'panel'       => 'm3_noir_panel',
			'priority'    => 30,
		)
	);

	$contact_fields = array(
		'm3_noir_email'         => array( 'Studio Inquiry Email', 'hello@mileym3dia.com', 'sanitize_email', 'text' ),
		'm3_noir_location'      => array( 'Studio Location Heading', 'Available Locally & Worldwide', 'sanitize_text_field', 'text' ),
		'm3_noir_location_desc' => array( 'Studio Location Description', 'Available for on-location video shoots and remote web, branding, and audio collaboration.', 'sanitize_textarea_field', 'textarea' ),
		'm3_noir_hours'         => array( 'Response Window / Hours', 'Mon–Fri · Replies within 1 business day', 'sanitize_text_field', 'text' ),
	);

	foreach ( $contact_fields as $cid => $cinfo ) {
		$wp_customize->add_setting( $cid, array( 'default' => $cinfo[1], 'sanitize_callback' => $cinfo[2] ) );
		$wp_customize->add_control( $cid, array( 'label' => $cinfo[0], 'section' => 'm3_noir_contact_section', 'type' => $cinfo[3] ) );
	}

	$wp_customize->add_setting(
		'm3_noir_service_options',
		array(
			'default'           => "Custom WordPress Web Design\nCommercial Video Production\nOriginal Music & Sound Design\nVisual Identity & Branding\nSubmit a Tool to the Index",
			'sanitize_callback' => 'sanitize_textarea_field',
		)
	);
	$wp_customize->add_control(
		'm3_noir_service_options',
		array(
			'label'       => __( 'Contact Form: Service Options (one per line)', 'mileym3dia-editorial-noir' ),
			'section'     => 'm3_noir_contact_section',
			'type'        => 'textarea',
		)
	);

	$wp_customize->add_setting( 'm3_noir_show_budget_field', array( 'default' => true, 'sanitize_callback' => 'm3_noir_sanitize_checkbox' ) );
	$wp_customize->add_control(
		'm3_noir_show_budget_field',
		array(
			'label'   => __( 'Show Budget Range Dropdown on Contact Form', 'mileym3dia-editorial-noir' ),
			'section' => 'm3_noir_contact_section',
			'type'    => 'checkbox',
		)
	);

	$wp_customize->add_setting(
		'm3_noir_budget_options',
		array(
			'default'           => "Request Custom Quote\nUnder $1,500\n$1,500 – $3,500\n$3,500 – $7,500\n$7,500+",
			'sanitize_callback' => 'sanitize_textarea_field',
		)
	);
	$wp_customize->add_control(
		'm3_noir_budget_options',
		array(
			'label'       => __( 'Contact Form: Budget / Price Options (one per line)', 'mileym3dia-editorial-noir' ),
			'section'     => 'm3_noir_contact_section',
			'type'        => 'textarea',
		)
	);

	foreach ( array(
		'm3_noir_social_youtube'   => __( 'YouTube URL (optional)', 'mileym3dia-editorial-noir' ),
		'm3_noir_social_instagram' => __( 'Instagram URL (optional)', 'mileym3dia-editorial-noir' ),
		'm3_noir_social_github'    => __( 'GitHub URL (optional)', 'mileym3dia-editorial-noir' ),
	) as $sid => $slabel ) {
		$wp_customize->add_setting( $sid, array( 'default' => '', 'sanitize_callback' => 'esc_url_raw' ) );
		$wp_customize->add_control( $sid, array( 'label' => $slabel, 'section' => 'm3_noir_contact_section', 'type' => 'url' ) );
	}

	// =========================================================================
	// 5. Journal, Newsletter CTA & Footer Copy
	// =========================================================================
	$wp_customize->add_section(
		'm3_noir_editorial_section',
		array(
			'title'    => __( 'Journal, CTA Band & Footer Copy', 'mileym3dia-editorial-noir' ),
			'panel'    => 'm3_noir_panel',
			'priority' => 35,
		)
	);

	$editorial_fields = array(
		'm3_noir_journal_eyebrow'  => array( 'Journal Eyebrow', 'Studio Journal' ),
		'm3_noir_journal_title'    => array( 'Journal Heading', 'Latest Articles & Guides' ),
		'm3_noir_journal_lead'     => array( 'Journal Page Subtitle', 'Notes on video production, web design, branding, sound, and creative workflows.' ),
		'm3_noir_cta_eyebrow'      => array( 'Bottom CTA Eyebrow', 'Work With Us' ),
		'm3_noir_cta_title_start'  => array( 'Bottom CTA Headline (Opening)', 'Build something' ),
		'm3_noir_cta_title_serif'  => array( 'Bottom CTA Headline (Italic Serif)', 'unmistakable' ),
		'm3_noir_cta_title_end'    => array( 'Bottom CTA Headline (Closing)', '—or join our creative list.' ),
		'm3_noir_cta_desc'         => array( 'Bottom CTA Description', 'Start a conversation about your next film, website, or brand launch—or get new tools and studio updates in your inbox.' ),
		'm3_noir_newsletter_title' => array( 'Newsletter Box Title', 'Studio Updates & Free Tools' ),
		'm3_noir_newsletter_desc'  => array( 'Newsletter Box Description', 'New LUT packs, production guides, and studio notes. Zero spam.' ),
		'm3_noir_footer_about'     => array( 'Footer About Summary', 'Creative media studio, custom WordPress engineering, and practical tools for creators and brands.' ),
		'm3_noir_footer_tagline'   => array( 'Footer Bottom Tagline', 'VIDEO · WEB DESIGN · MUSIC · BRANDING' ),
	);

	foreach ( $editorial_fields as $efid => $einfo ) {
		$wp_customize->add_setting( $efid, array( 'default' => $einfo[1], 'sanitize_callback' => 'sanitize_text_field' ) );
		$wp_customize->add_control( $efid, array( 'label' => $einfo[0], 'section' => 'm3_noir_editorial_section', 'type' => 'text' ) );
	}
}
add_action( 'customize_register', 'm3_noir_customize_register' );
