<?php
/**
 * MILEYM3DIA Studio v5.0 (Cinema HUD Flagship) — Complete WordPress Customizer Engine
 *
 * Includes:
 *   1. Logo, Header & Constant Login/Logout Controls
 *   2. Full Site Color Customizer (Backgrounds, Surfaces, Light Sections, Buttons, Text, ELEVATE Color)
 *   3. Multi-Hero Engine: Video Background, 3-Image Slider, Per-Slide X/Y Shift, Brush "DIFFERENT."
 *   4. Homepage Sections Manager (Add, Remove & Reorder Sections)
 *   5. Uniform Grid Box Aspect-Ratio Lock & Per-Page Card Layouts
 *   6. Member Login Portal & Download Access Toggle
 *   7. Contact, Job Pricing & Location
 *   8. Homepage & Footer Copy
 *   9. Blog & Sidebar Settings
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
 * Sanitize percentage integer (0..100).
 *
 * @param mixed $val Raw value.
 * @return int
 */
function m3_hud_sanitize_pct( $val ) {
	return max( 0, min( 100, intval( $val ) ) );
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
			'Branding & Content Design',
			'Social Content Packages',
			'Custom LUTs, Presets & Templates',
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
			'description' => __( 'Control every detail of your site: colors, M3 logo, Hero Video & 3-Image Slider with X/Y shift, Homepage section add/remove/order, uniform grid sizes, member login & download gating, pricing, and blog sidebar.', 'mileym3dia-hud' ),
			'priority'    => 25,
		)
	);

	/* -------------------------------------------------------------------------
	 * Section 1: Logo, Header & Constant Login/Logout Bar
	 * ------------------------------------------------------------------------- */
	$wp_customize->add_section(
		'm3_hud_logo_section',
		array(
			'title'       => __( '1. Logo, Header & Login Bar', 'mileym3dia-hud' ),
			'description' => __( 'Swap the logo anytime under Site Identity -> Logo, adjust size, and configure the constant Header Login/Register & Quote buttons.', 'mileym3dia-hud' ),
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
			'input_attrs' => array( 'min' => 24, 'max' => 72, 'step' => 1 ),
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
			'description' => __( 'Off by default so only the standalone M3 mark displays.', 'mileym3dia-hud' ),
			'section'     => 'm3_hud_logo_section',
			'type'        => 'checkbox',
		)
	);

	$wp_customize->add_setting(
		'm3_show_header_auth',
		array(
			'default'           => true,
			'sanitize_callback' => 'm3_hud_sanitize_checkbox',
		)
	);
	$wp_customize->add_control(
		'm3_show_header_auth',
		array(
			'label'       => __( 'Show Constant Login / Register & Logout in Header', 'mileym3dia-hud' ),
			'description' => __( 'Displays Login/Register when signed out, and Member Name + Logout when signed in (desktop & mobile menu).', 'mileym3dia-hud' ),
			'section'     => 'm3_hud_logo_section',
			'type'        => 'checkbox',
		)
	);

	$wp_customize->add_setting(
		'm3_header_login_text',
		array(
			'default'           => 'LOGIN / REGISTER',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'm3_header_login_text',
		array(
			'label'   => __( 'Header Login / Register Button Label', 'mileym3dia-hud' ),
			'section' => 'm3_hud_logo_section',
			'type'    => 'text',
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
	 * Section 2: Site Colors & Brand Palette (Backgrounds, Buttons, Text, Accents)
	 * ------------------------------------------------------------------------- */
	$wp_customize->add_section(
		'm3_hud_colors_section',
		array(
			'title'       => __( '2. Site Colors & Brand Palette', 'mileym3dia-hud' ),
			'description' => __( 'Customize backgrounds, card surfaces, light contrast sections, buttons, text colors, and the universal "ELEVATE" accent color. Choose a preset or use the custom color pickers below.', 'mileym3dia-hud' ),
			'panel'       => 'm3_hud_panel',
			'priority'    => 12,
		)
	);

	$wp_customize->add_setting(
		'm3_color_preset',
		array(
			'default'           => 'custom',
			'sanitize_callback' => 'm3_hud_sanitize_choice',
		)
	);
	$wp_customize->add_control(
		'm3_color_preset',
		array(
			'label'       => __( 'Color Palette Mode / Preset', 'mileym3dia-hud' ),
			'description' => __( 'Leave on "Custom Color Pickers Below" to freely edit every color below, or quick-switch to a curated studio preset.', 'mileym3dia-hud' ),
			'section'     => 'm3_hud_colors_section',
			'type'        => 'select',
			'choices'     => array(
				'custom'         => __( 'Custom Color Pickers Below (Default: Obsidian + M3 Red)', 'mileym3dia-hud' ),
				'royal-obsidian' => __( 'Preset: Obsidian + Royal Blue & Red', 'mileym3dia-hud' ),
				'midnight-noir'  => __( 'Preset: Deep Pitch Black + Crimson', 'mileym3dia-hud' ),
				'studio-light'   => __( 'Preset: Light Editorial Studio Base', 'mileym3dia-hud' ),
			),
		)
	);

	$color_controls = array(
		'm3_color_bg_dark'    => array( __( 'Primary Dark Background', 'mileym3dia-hud' ), '#090A0E' ),
		'm3_color_surface'    => array( __( 'Card & Panel Surface Color', 'mileym3dia-hud' ), '#12141C' ),
		'm3_color_bg_light'   => array( __( 'Contrast Light Section Background', 'mileym3dia-hud' ), '#F5F6F8' ),
		'm3_color_accent'     => array( __( 'Primary Brand Accent (Eyebrows, Borders, Highlights)', 'mileym3dia-hud' ), '#EE242B' ),
		'm3_color_btn_bg'     => array( __( 'Primary Button Background', 'mileym3dia-hud' ), '#EE242B' ),
		'm3_color_btn_text'   => array( __( 'Primary Button Text Color', 'mileym3dia-hud' ), '#FFFFFF' ),
		'm3_color_elevate'    => array( __( 'Universal "ELEVATE" Word Color (Across All Pages)', 'mileym3dia-hud' ), '#EE242B' ),
		'm3_color_text_main'  => array( __( 'Primary Heading & Text Color (Dark Sections)', 'mileym3dia-hud' ), '#FFFFFF' ),
		'm3_color_text_muted' => array( __( 'Secondary / Body Text Color (Dark Sections)', 'mileym3dia-hud' ), '#A1A7B5' ),
		'm3_color_text_dark'  => array( __( 'Text Color on Light Contrast Sections', 'mileym3dia-hud' ), '#0B0D13' ),
	);

	foreach ( $color_controls as $cid => $cpair ) {
		$wp_customize->add_setting(
			$cid,
			array(
				'default'           => $cpair[1],
				'sanitize_callback' => 'sanitize_hex_color',
			)
		);
		$wp_customize->add_control(
			new WP_Customize_Color_Control(
				$wp_customize,
				$cid,
				array(
					'label'   => $cpair[0],
					'section' => 'm3_hud_colors_section',
				)
			)
		);
	}

	/* -------------------------------------------------------------------------
	 * Section 3: Hero Layout, Video, 3-Image Slider & Focal Shift
	 * ------------------------------------------------------------------------- */
	$wp_customize->add_section(
		'm3_hud_hero_section',
		array(
			'title'       => __( '3. Hero Layout, Video & 3-Image Slider', 'mileym3dia-hud' ),
			'description' => __( 'Choose Full-Bleed, Split, or Centered Hero; switch between Single Photo, 3-Image Slider, or Background Video; and shift each image Left/Right (X%) or Up/Down (Y%).', 'mileym3dia-hud' ),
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
			'label'   => __( 'Front-Page Hero Layout', 'mileym3dia-hud' ),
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
		'm3_hero_different_style',
		array(
			'default'           => 'brush',
			'sanitize_callback' => 'm3_hud_sanitize_choice',
		)
	);
	$wp_customize->add_control(
		'm3_hero_different_style',
		array(
			'label'   => __( 'Homepage Red Accent Word ("DIFFERENT.") Style', 'mileym3dia-hud' ),
			'section' => 'm3_hud_hero_section',
			'type'    => 'select',
			'choices' => array(
				'brush'     => __( 'Street Brush Script (Default)', 'mileym3dia-hud' ),
				'outline'   => __( 'Slanted Hollow Outline + Red Glow', 'mileym3dia-hud' ),
				'condensed' => __( 'Bold Condensed Display', 'mileym3dia-hud' ),
			),
		)
	);

	$wp_customize->add_setting(
		'm3_hero_media_mode',
		array(
			'default'           => 'single',
			'sanitize_callback' => 'm3_hud_sanitize_choice',
		)
	);
	$wp_customize->add_control(
		'm3_hero_media_mode',
		array(
			'label'   => __( 'Hero Media Type (Photo / 3-Slide Slider / Video)', 'mileym3dia-hud' ),
			'section' => 'm3_hud_hero_section',
			'type'    => 'select',
			'choices' => array(
				'single' => __( 'Single Hero Image (Default)', 'mileym3dia-hud' ),
				'slider' => __( '3-Image Interactive Hero Slider', 'mileym3dia-hud' ),
				'video'  => __( 'Background Cinema Video (MP4 / WebM)', 'mileym3dia-hud' ),
			),
		)
	);

	$wp_customize->add_setting(
		'm3_hero_overlay_opacity',
		array(
			'default'           => 78,
			'sanitize_callback' => 'm3_hud_sanitize_pct',
		)
	);
	$wp_customize->add_control(
		'm3_hero_overlay_opacity',
		array(
			'label'       => __( 'Hero Dark Overlay Strength (%)', 'mileym3dia-hud' ),
			'description' => __( 'Lower for a brighter photo/video, higher for stronger text contrast.', 'mileym3dia-hud' ),
			'section'     => 'm3_hud_hero_section',
			'type'        => 'number',
			'input_attrs' => array( 'min' => 15, 'max' => 95, 'step' => 5 ),
		)
	);

	// Video Media Library upload + direct URL fallback
	$wp_customize->add_setting(
		'm3_hero_video_id',
		array(
			'default'           => 0,
			'sanitize_callback' => 'absint',
		)
	);
	if ( class_exists( 'WP_Customize_Media_Control' ) ) {
		$wp_customize->add_control(
			new WP_Customize_Media_Control(
				$wp_customize,
				'm3_hero_video_id',
				array(
					'label'       => __( 'Hero Background Video File (MP4 / WebM)', 'mileym3dia-hud' ),
					'description' => __( 'Used when Hero Media Type is set to "Background Cinema Video". Slide 1 image acts as the video poster.', 'mileym3dia-hud' ),
					'section'     => 'm3_hud_hero_section',
					'mime_type'   => 'video',
				)
			)
		);
	}

	$wp_customize->add_setting(
		'm3_hero_video_url',
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		)
	);
	$wp_customize->add_control(
		'm3_hero_video_url',
		array(
			'label'       => __( 'Or Direct Hero Video URL (MP4 / WebM)', 'mileym3dia-hud' ),
			'description' => __( 'Paste an external or CDN MP4/WebM link if not uploading to Media Library.', 'mileym3dia-hud' ),
			'section'     => 'm3_hud_hero_section',
			'type'        => 'url',
		)
	);

	// Slide 1 (also primary Single Image & Video Poster) + Slide 2 + Slide 3 with X% & Y% Shift
	$slides_cfg = array(
		1 => array(
			'img_id'    => 'm3_hero_bg_image',
			'img_label' => __( 'Hero Image / Slide 1 (or Video Poster)', 'mileym3dia-hud' ),
			'def_x'     => 68,
			'def_y'     => 50,
			'def_tag'   => '01 · FILM & CINEMA',
		),
		2 => array(
			'img_id'    => 'm3_hero_slide_2_image',
			'img_label' => __( 'Hero Slider — Slide 2 Image', 'mileym3dia-hud' ),
			'def_x'     => 50,
			'def_y'     => 50,
			'def_tag'   => '02 · WEB & PLATFORMS',
		),
		3 => array(
			'img_id'    => 'm3_hero_slide_3_image',
			'img_label' => __( 'Hero Slider — Slide 3 Image', 'mileym3dia-hud' ),
			'def_x'     => 50,
			'def_y'     => 50,
			'def_tag'   => '03 · SOUND & IDENTITY',
		),
	);

	foreach ( $slides_cfg as $snum => $sc ) {
		$wp_customize->add_setting(
			$sc['img_id'],
			array(
				'default'           => '',
				'sanitize_callback' => 'esc_url_raw',
			)
		);
		$wp_customize->add_control(
			new WP_Customize_Image_Control(
				$wp_customize,
				$sc['img_id'],
				array(
					'label'   => $sc['img_label'],
					'section' => 'm3_hud_hero_section',
				)
			)
		);

		$wp_customize->add_setting(
			"m3_hero_slide_{$snum}_x",
			array(
				'default'           => $sc['def_x'],
				'sanitize_callback' => 'm3_hud_sanitize_pct',
			)
		);
		$wp_customize->add_control(
			"m3_hero_slide_{$snum}_x",
			array(
				'label'       => sprintf( __( 'Slide %d — Shift Left / Right X (0%% = Left, 50%% = Center, 100%% = Right)', 'mileym3dia-hud' ), $snum ),
				'section'     => 'm3_hud_hero_section',
				'type'        => 'number',
				'input_attrs' => array( 'min' => 0, 'max' => 100, 'step' => 1 ),
			)
		);

		$wp_customize->add_setting(
			"m3_hero_slide_{$snum}_y",
			array(
				'default'           => $sc['def_y'],
				'sanitize_callback' => 'm3_hud_sanitize_pct',
			)
		);
		$wp_customize->add_control(
			"m3_hero_slide_{$snum}_y",
			array(
				'label'       => sprintf( __( 'Slide %d — Shift Up / Down Y (0%% = Top, 50%% = Center, 100%% = Bottom)', 'mileym3dia-hud' ), $snum ),
				'section'     => 'm3_hud_hero_section',
				'type'        => 'number',
				'input_attrs' => array( 'min' => 0, 'max' => 100, 'step' => 1 ),
			)
		);

		$wp_customize->add_setting(
			"m3_hero_slide_{$snum}_label",
			array(
				'default'           => $sc['def_tag'],
				'sanitize_callback' => 'sanitize_text_field',
			)
		);
		$wp_customize->add_control(
			"m3_hero_slide_{$snum}_label",
			array(
				'label'   => sprintf( __( 'Slide %d Indicator Label (3-Slide Mode)', 'mileym3dia-hud' ), $snum ),
				'section' => 'm3_hud_hero_section',
				'type'    => 'text',
			)
		);
	}

	$wp_customize->add_setting(
		'm3_hero_slider_autoplay',
		array(
			'default'           => true,
			'sanitize_callback' => 'm3_hud_sanitize_checkbox',
		)
	);
	$wp_customize->add_control(
		'm3_hero_slider_autoplay',
		array(
			'label'   => __( 'Autoplay 3-Image Hero Slider', 'mileym3dia-hud' ),
			'section' => 'm3_hud_hero_section',
			'type'    => 'checkbox',
		)
	);

	$wp_customize->add_setting(
		'm3_hero_slider_interval',
		array(
			'default'           => 6,
			'sanitize_callback' => 'absint',
		)
	);
	$wp_customize->add_control(
		'm3_hero_slider_interval',
		array(
			'label'       => __( 'Slider Autoplay Speed (Seconds)', 'mileym3dia-hud' ),
			'section'     => 'm3_hud_hero_section',
			'type'        => 'number',
			'input_attrs' => array( 'min' => 3, 'max' => 15, 'step' => 1 ),
		)
	);

	$hero_text_fields = array(
		'm3_hero_eyebrow'       => array( 'Hero Eyebrow', 'CREATIVE STUDIO' ),
		'm3_hero_line_1'        => array( 'Headline Line 1', 'WE CREATE' ),
		'm3_hero_line_2'        => array( 'Headline Line 2', 'VISUALS THAT' ),
		'm3_hero_line_3_prefix' => array( 'Headline Line 3 (White Word)', 'HIT' ),
		'm3_hero_line_3_accent' => array( 'Headline Line 3 (Brush Accent Word)', 'DIFFERENT.' ),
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
	 * Section 4: Homepage Sections — Add, Remove & Reorder
	 * ------------------------------------------------------------------------- */
	$wp_customize->add_section(
		'm3_hud_sections_manager',
		array(
			'title'       => __( '4. Homepage Sections (Add, Remove & Reorder)', 'mileym3dia-hud' ),
			'description' => __( 'Toggle any homepage section on or off, enable optional extra sections (Pillars / Process), reorder them below, or insert standalone "MILEYM3DIA Section Templates" inside the Gutenberg editor on any page.', 'mileym3dia-hud' ),
			'panel'       => 'm3_hud_panel',
			'priority'    => 18,
		)
	);

	$sec_toggles = array(
		'm3_show_sec_hero'      => array( __( 'Show Hero Banner', 'mileym3dia-hud' ), true ),
		'm3_show_sec_partners'  => array( __( 'Show Partner & Gear Strip', 'mileym3dia-hud' ), true ),
		'm3_show_sec_services'  => array( __( 'Show Services Grid', 'mileym3dia-hud' ), true ),
		'm3_show_sec_pillars'   => array( __( 'Show 4-Pillar Capability Row (Optional Extra Section)', 'mileym3dia-hud' ), false ),
		'm3_show_sec_work'      => array( __( 'Show Featured Work / Showreel Split', 'mileym3dia-hud' ), true ),
		'm3_show_sec_resources' => array( __( 'Show Creator Tools & Downloads Grid', 'mileym3dia-hud' ), true ),
		'm3_show_sec_about'     => array( __( 'Show About MILEYM3DIA Story Split', 'mileym3dia-hud' ), true ),
		'm3_show_sec_process'   => array( __( 'Show 3-Step Studio Process Band (Optional Extra Section)', 'mileym3dia-hud' ), false ),
		'm3_show_sec_content'   => array( __( 'Show WordPress Block Editor Content on Home Page', 'mileym3dia-hud' ), false ),
		'm3_show_sec_blog'      => array( __( 'Show Latest From The Blog Grid', 'mileym3dia-hud' ), true ),
		'm3_show_sec_cta'       => array( __( 'Show Closing Call-To-Action Banner', 'mileym3dia-hud' ), true ),
	);

	foreach ( $sec_toggles as $tid => $tpair ) {
		$wp_customize->add_setting(
			$tid,
			array(
				'default'           => $tpair[1],
				'sanitize_callback' => 'm3_hud_sanitize_checkbox',
			)
		);
		$wp_customize->add_control(
			$tid,
			array(
				'label'   => $tpair[0],
				'section' => 'm3_hud_sections_manager',
				'type'    => 'checkbox',
			)
		);
	}

	$wp_customize->add_setting(
		'm3_home_section_order',
		array(
			'default'           => 'partners, services, pillars, work, resources, about, process, blog, cta',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'm3_home_section_order',
		array(
			'label'       => __( 'Homepage Section Display Order (Comma-Separated Keys)', 'mileym3dia-hud' ),
			'description' => __( 'Available keys: partners, services, pillars, work, resources, about, process, content, blog, cta. Rearrange in any order.', 'mileym3dia-hud' ),
			'section'     => 'm3_hud_sections_manager',
			'type'        => 'text',
		)
	);

	/* -------------------------------------------------------------------------
	 * Section 5: Uniform Grid Box Sizes & Page Card Configurations
	 * ------------------------------------------------------------------------- */
	$wp_customize->add_section(
		'm3_hud_cards_section',
		array(
			'title'       => __( '5. Grid Box Sizes & Card Layouts', 'mileym3dia-hud' ),
			'description' => __( 'All grid boxes lock to a uniform image aspect ratio and equal card height so mismatched photo dimensions never make one card tall and another short.', 'mileym3dia-hud' ),
			'panel'       => 'm3_hud_panel',
			'priority'    => 20,
		)
	);

	$wp_customize->add_setting(
		'm3_service_tile_ratio',
		array(
			'default'           => 'portrait',
			'sanitize_callback' => 'm3_hud_sanitize_choice',
		)
	);
	$wp_customize->add_control(
		'm3_service_tile_ratio',
		array(
			'label'   => __( 'Homepage Service Cards Aspect Ratio', 'mileym3dia-hud' ),
			'section' => 'm3_hud_cards_section',
			'type'    => 'select',
			'choices' => array(
				'portrait'   => __( 'Tall Studio Portrait (4 : 4.6 — Default)', 'mileym3dia-hud' ),
				'widescreen' => __( 'Widescreen Landscape (16 : 10)', 'mileym3dia-hud' ),
				'classic'    => __( 'Classic Editorial (4 : 3)', 'mileym3dia-hud' ),
				'square'     => __( 'Uniform Square (1 : 1)', 'mileym3dia-hud' ),
			),
		)
	);

	$wp_customize->add_setting(
		'm3_card_aspect_ratio',
		array(
			'default'           => '16-10',
			'sanitize_callback' => 'm3_hud_sanitize_choice',
		)
	);
	$wp_customize->add_control(
		'm3_card_aspect_ratio',
		array(
			'label'   => __( 'Standard Content Cards Image Aspect Ratio (Portfolio, Resources, Blog)', 'mileym3dia-hud' ),
			'section' => 'm3_hud_cards_section',
			'type'    => 'select',
			'choices' => array(
				'16-10' => __( 'Studio Widescreen (16 : 10 — Default)', 'mileym3dia-hud' ),
				'16-9'  => __( 'Cinema HD (16 : 9)', 'mileym3dia-hud' ),
				'4-3'   => __( 'Classic Editorial (4 : 3)', 'mileym3dia-hud' ),
				'1-1'   => __( 'Uniform Square (1 : 1)', 'mileym3dia-hud' ),
			),
		)
	);

	$wp_customize->add_setting(
		'm3_home_services_count',
		array(
			'default'           => 4,
			'sanitize_callback' => 'absint',
		)
	);
	$wp_customize->add_control(
		'm3_home_services_count',
		array(
			'label'       => __( 'Number of Service Cards on Homepage', 'mileym3dia-hud' ),
			'description' => __( 'Pulls from WP Admin -> Services (sorted by Menu Order).', 'mileym3dia-hud' ),
			'section'     => 'm3_hud_cards_section',
			'type'        => 'number',
			'input_attrs' => array( 'min' => 2, 'max' => 8, 'step' => 1 ),
		)
	);

	$card_layouts = array(
		'm3_services_card_layout'  => array(
			'label'   => __( 'Services Page Card Style', 'mileym3dia-hud' ),
			'default' => 'editorial-rows',
			'choices' => array(
				'editorial-rows' => __( 'Horizontal Numbered Split Rows + Deliverable Pills (Default)', 'mileym3dia-hud' ),
				'grid-cards'     => __( 'Uniform 3-Column Studio Media Cards', 'mileym3dia-hud' ),
			),
		),
		'm3_portfolio_card_layout' => array(
			'label'   => __( 'Portfolio Page Card Style', 'mileym3dia-hud' ),
			'default' => 'cinema-bento',
			'choices' => array(
				'cinema-bento' => __( 'Featured Widescreen Span + 2-Col Cinema Overlay Plates (Default)', 'mileym3dia-hud' ),
				'classic-grid' => __( 'Uniform 3-Column Case Study Cards', 'mileym3dia-hud' ),
			),
		),
		'm3_resources_card_layout' => array(
			'label'   => __( 'Resources / Downloads Card Style', 'mileym3dia-hud' ),
			'default' => 'classic-grid',
			'choices' => array(
				'classic-grid'         => __( 'Uniform 3-Column Resource Grid (Default)', 'mileym3dia-hud' ),
				'spotlight-plus-tools' => __( 'Featured Top Spotlight Banner + 3-Column Grid', 'mileym3dia-hud' ),
			),
		),
		'm3_blog_card_layout'      => array(
			'label'   => __( 'Blog Feed Card Style (Beside Sidebar)', 'mileym3dia-hud' ),
			'default' => 'editorial-list',
			'choices' => array(
				'editorial-list' => __( 'Horizontal Editorial Story Cards (Default)', 'mileym3dia-hud' ),
				'two-col-grid'   => __( 'Uniform 2-Column Stacked Magazine Cards', 'mileym3dia-hud' ),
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
	 * Section 6: Member Login Portal & Download Access
	 * ------------------------------------------------------------------------- */
	$wp_customize->add_section(
		'm3_hud_auth_section',
		array(
			'title'       => __( '6. Member Login & Download Access', 'mileym3dia-hud' ),
			'description' => __( 'Control who can download Resources & Tools, toggle member registration on your branded /login/ portal, and customize portal text.', 'mileym3dia-hud' ),
			'panel'       => 'm3_hud_panel',
			'priority'    => 22,
		)
	);

	$wp_customize->add_setting(
		'm3_downloads_access_mode',
		array(
			'default'           => 'per_item',
			'sanitize_callback' => 'm3_hud_sanitize_choice',
		)
	);
	$wp_customize->add_control(
		'm3_downloads_access_mode',
		array(
			'label'       => __( 'Resources & Downloads Login Requirement', 'mileym3dia-hud' ),
			'description' => __( 'Choose whether downloads are controlled per item (in WP Admin -> Resources & Tools), locked for members across the whole site, or open to everyone.', 'mileym3dia-hud' ),
			'section'     => 'm3_hud_auth_section',
			'type'        => 'select',
			'choices'     => array(
				'per_item'    => __( 'Per-Resource Toggle (Mix Public & Member-Only Items — Default)', 'mileym3dia-hud' ),
				'all_members' => __( 'Require Login / Register For ALL Downloads', 'mileym3dia-hud' ),
				'all_public'  => __( 'All Downloads Public (No Login Required)', 'mileym3dia-hud' ),
			),
		)
	);

	$wp_customize->add_setting(
		'm3_allow_portal_registration',
		array(
			'default'           => true,
			'sanitize_callback' => 'm3_hud_sanitize_checkbox',
		)
	);
	$wp_customize->add_control(
		'm3_allow_portal_registration',
		array(
			'label'   => __( 'Allow Visitors to Register Free Member Accounts on /login/', 'mileym3dia-hud' ),
			'section' => 'm3_hud_auth_section',
			'type'    => 'checkbox',
		)
	);

	$wp_customize->add_setting(
		'm3_login_heading',
		array(
			'default'           => 'STUDIO MEMBER PORTAL.',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'm3_login_heading',
		array(
			'label'   => __( 'Login Portal Heading', 'mileym3dia-hud' ),
			'section' => 'm3_hud_auth_section',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting(
		'm3_login_lead',
		array(
			'default'           => 'Sign in or create a free MILEYM3DIA member account to unlock protected downloads, creator presets, and saved tools.',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'm3_login_lead',
		array(
			'label'   => __( 'Login Portal Intro Text', 'mileym3dia-hud' ),
			'section' => 'm3_hud_auth_section',
			'type'    => 'text',
		)
	);

	/* -------------------------------------------------------------------------
	 * Section 7: Contact, Job Pricing & Location
	 * ------------------------------------------------------------------------- */
	$wp_customize->add_section(
		'm3_hud_contact_section',
		array(
			'title'       => __( '7. Contact, Job Pricing & Location', 'mileym3dia-hud' ),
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
			'label'   => __( 'Selectable Services / Project Types (One Per Line)', 'mileym3dia-hud' ),
			'section' => 'm3_hud_contact_section',
			'type'    => 'textarea',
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
	 * Section 8: Homepage & Footer Copy
	 * ------------------------------------------------------------------------- */
	$wp_customize->add_section(
		'm3_hud_copy_section',
		array(
			'title'    => __( '8. Homepage & Footer Copy', 'mileym3dia-hud' ),
			'panel'    => 'm3_hud_panel',
			'priority' => 30,
		)
	);

	$home_copy = array(
		'm3_services_heading' => array( 'Services Section Heading', 'CREATE. CAPTURE. ELEVATE.' ),
		'm3_services_sub'     => array( 'Services Section Intro', 'A full-service creative studio built to help you bring ideas to life — from visuals and websites to sound, branding, and beyond.' ),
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
	 * Section 9: Blog & Sidebar Settings
	 * ------------------------------------------------------------------------- */
	$wp_customize->add_section(
		'm3_hud_blog_section',
		array(
			'title'       => __( '9. Blog & Sidebar', 'mileym3dia-hud' ),
			'description' => __( 'Control Blog Sidebar position and built-in studio sidebar widgets.', 'mileym3dia-hud' ),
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
		'm3_blog_accent'        => array( 'Blog Header Accent Word', 'INSIGHTS.' ),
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
