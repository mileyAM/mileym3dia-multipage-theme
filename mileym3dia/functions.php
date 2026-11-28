<?php
/**
 * MILEYM3DIA Studio & Creator Hub — Theme Functions & Multi-Page Color Engine
 *
 * @package mileym3dia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MILEYM3DIA_VERSION', '1.0.0' );

/**
 * 1. Theme Setup & Navigation Menus
 */
function mileym3dia_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 128,
			'width'       => 128,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	register_nav_menus(
		array(
			'primary'       => __( 'Primary Studio Navigation', 'mileym3dia' ),
			'footer_links'  => __( 'Footer Quick Links', 'mileym3dia' ),
			'footer_hub'    => __( 'Footer Creator Hub Links', 'mileym3dia' ),
		)
	);
}
add_action( 'after_setup_theme', 'mileym3dia_setup' );

/**
 * 2. Enqueue Fonts, Styles & Scripts
 */
function mileym3dia_enqueue_assets() {
	wp_enqueue_style(
		'mileym3dia-google-fonts',
		'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;700&family=Syne:wght@700;800&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'mileym3dia-style',
		get_stylesheet_uri(),
		array( 'mileym3dia-google-fonts' ),
		MILEYM3DIA_VERSION
	);

	wp_enqueue_script(
		'mileym3dia-navigation',
		get_template_directory_uri() . '/assets/js/navigation.js',
		array(),
		MILEYM3DIA_VERSION,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'mileym3dia_enqueue_assets' );

/**
 * 3. Register Portfolio & Creator Resource Custom Post Types
 */
function mileym3dia_register_cpts() {
	register_post_type(
		'm3_portfolio',
		array(
			'labels'       => array(
				'name'          => __( 'Portfolio Projects', 'mileym3dia' ),
				'singular_name' => __( 'Project', 'mileym3dia' ),
				'add_new_item'  => __( 'Add New Project', 'mileym3dia' ),
			),
			'public'       => true,
			'has_archive'  => false,
			'menu_icon'    => 'dashicons-video-alt3',
			'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
			'show_in_rest' => true,
		)
	);

	register_taxonomy(
		'project_type',
		'm3_portfolio',
		array(
			'label'        => __( 'Project Categories', 'mileym3dia' ),
			'hierarchical' => true,
			'show_in_rest' => true,
		)
	);

	register_post_type(
		'm3_resource',
		array(
			'labels'       => array(
				'name'          => __( 'Creator Resources', 'mileym3dia' ),
				'singular_name' => __( 'Resource', 'mileym3dia' ),
				'add_new_item'  => __( 'Add New Resource / Download', 'mileym3dia' ),
			),
			'public'       => true,
			'has_archive'  => false,
			'menu_icon'    => 'dashicons-download',
			'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ),
			'show_in_rest' => true,
		)
	);

	register_taxonomy(
		'resource_type',
		'm3_resource',
		array(
			'label'        => __( 'Resource Types', 'mileym3dia' ),
			'hierarchical' => true,
			'show_in_rest' => true,
		)
	);
}
add_action( 'init', 'mileym3dia_register_cpts' );

/**
 * 4. Multi-Page Signature Color & Banner Resolver
 * Automatically assigns each page its locked-in color & banner, with full
 * override support via the WordPress Page Editor Meta Box!
 */
function mileym3dia_is_light_accent( $hex ) {
	$hex = ltrim( $hex, '#' );
	if ( strlen( $hex ) !== 6 ) {
		return false;
	}
	$r = hexdec( substr( $hex, 0, 2 ) );
	$g = hexdec( substr( $hex, 2, 2 ) );
	$b = hexdec( substr( $hex, 4, 2 ) );
	$luminance = ( 0.299 * $r + 0.587 * $g + 0.114 * $b ) / 255;
	return $luminance > 0.62;
}

function mileym3dia_get_page_config( $post_id = null ) {
	if ( ! $post_id && is_singular() ) {
		$post_id = get_queried_object_id();
	}

	$slug     = $post_id ? get_post_field( 'post_name', $post_id ) : '';
	$template = $post_id ? get_page_template_slug( $post_id ) : '';

	// Default: Home / Studio Red
	$config = array(
		'accent'       => '#EE242B',
		'ink'          => '#FFFFFF',
		'banner_mode'  => 'engine',
		'banner_img'   => 'banner-1-red.jpg',
		'title_line_1' => get_the_title( $post_id ) ?: 'MILEYM3DIA',
		'title_accent' => 'CREATE. CAPTURE. ELEVATE.',
		'subtitle'     => 'VIDEO PRODUCTION • WEB DESIGN • BRANDING • DIGITAL TOOLS',
		'hud_line_1'   => 'M3 STUDIO',
		'hud_line_2'   => 'REAL IMPACT.',
		'hud_line_3'   => 'BOOKING OPEN',
	);

	if ( is_front_page() ) {
		$config['accent']      = '#EE242B';
		$config['banner_mode'] = 'image';
		$config['banner_img']  = 'banner-1-red.jpg';
	} elseif ( 'page-about.php' === $template || 'about' === $slug ) {
		$config['accent']       = '#00D4FF';
		$config['banner_mode']  = 'engine';
		$config['title_line_1'] = 'MORE THAN A STUDIO.';
		$config['title_accent'] = "IT'S A MINDSET.";
		$config['subtitle']     = 'INDEPENDENT CREATIVE STUDIO • VISUALS • SOUND • DIGITAL TOOLS';
		$config['hud_line_1']   = 'STUDIO MANIFESTO';
		$config['hud_line_2']   = 'ORIGINAL IDENTITY.';
		$config['hud_line_3']   = 'CREATE • CAPTURE • ELEVATE';
	} elseif ( 'page-portfolio.php' === $template || 'portfolio' === $slug ) {
		$config['accent']      = '#9D2BFF';
		$config['banner_mode'] = 'image';
		$config['banner_img']  = 'banner-2-purple.jpg';
	} elseif ( 'page-creator-hub.php' === $template || 'creator-hub' === $slug ) {
		$config['accent']       = '#00FF66';
		$config['banner_mode']  = 'engine';
		$config['title_line_1'] = 'CREATOR HUB.';
		$config['title_accent'] = 'CONNECT & LEVEL UP.';
		$config['subtitle']     = 'EXCLUSIVE DOWNLOADS • TUTORIALS • COMMUNITY FEEDBACK • VIP DROPS';
		$config['hud_line_1']   = 'MEMBERSHIP PERKS';
		$config['hud_line_2']   = '50+ FREE ASSETS.';
		$config['hud_line_3']   = 'JOIN THE COMMUNITY';
	} elseif ( 'page-resources.php' === $template || 'resources' === $slug ) {
		$config['accent']      = '#CCEA08';
		$config['banner_mode'] = 'image';
		$config['banner_img']  = 'banner-3-volt.jpg';
	} elseif ( 'page-services.php' === $template || 'services' === $slug ) {
		$config['accent']      = '#027DEE';
		$config['banner_mode'] = 'image';
		$config['banner_img']  = 'banner-4-blue.jpg';
	} elseif ( 'page-contact.php' === $template || 'contact' === $slug ) {
		$config['accent']       = '#027DEE';
		$config['banner_mode']  = 'engine';
		$config['title_line_1'] = 'GET IN TOUCH.';
		$config['title_accent'] = "LET'S WORK TOGETHER.";
		$config['subtitle']     = 'CUSTOM QUOTES • COLLABORATIONS • STUDIO INQUIRIES';
		$config['hud_line_1']   = 'DIRECT STUDIO LINE';
		$config['hud_line_2']   = 'FAST TURNAROUND.';
		$config['hud_line_3']   = 'HELLO@MILEYM3DIA.COM';
	} elseif ( is_home() || is_archive() || is_single() || 'blog' === $slug ) {
		$config['accent']       = '#FF7A00';
		$config['banner_mode']  = 'engine';
		$config['title_line_1'] = 'IDEAS & INSIGHTS.';
		$config['title_accent'] = 'REAL TALK FOR CREATORS.';
		$config['subtitle']     = 'PRODUCTION GUIDES • GEAR BENCHMARKS • AI & WEB WORKFLOWS';
		$config['hud_line_1']   = 'EDITORIAL DESK';
		$config['hud_line_2']   = 'FIELD TESTED.';
		$config['hud_line_3']   = 'UPDATED WEEKLY';
	}

	// Check per-page custom overrides saved in WP Admin Meta Box
	if ( $post_id ) {
		$custom_accent = get_post_meta( $post_id, '_m3_page_accent', true );
		if ( ! empty( $custom_accent ) ) {
			$config['accent'] = sanitize_hex_color( $custom_accent ) ?: $config['accent'];
		}
		$custom_mode = get_post_meta( $post_id, '_m3_banner_mode', true );
		if ( in_array( $custom_mode, array( 'image', 'engine', 'none' ), true ) ) {
			$config['banner_mode'] = $custom_mode;
		}
		$custom_t2 = get_post_meta( $post_id, '_m3_banner_accent_line', true );
		if ( ! empty( $custom_t2 ) ) {
			$config['title_accent'] = $custom_t2;
		}
		$custom_sub = get_post_meta( $post_id, '_m3_banner_subtitle', true );
		if ( ! empty( $custom_sub ) ) {
			$config['subtitle'] = $custom_sub;
		}
	}

	$config['ink'] = mileym3dia_is_light_accent( $config['accent'] ) ? '#050507' : '#FFFFFF';
	return $config;
}

/**
 * 5. WordPress Page Editor Meta Box: Pick Any Page Accent Color & M3 Banner Copy
 */
function mileym3dia_add_meta_boxes() {
	add_meta_box(
		'mileym3dia_page_style',
		__( 'M3 Page Signature Color & Banner Engine', 'mileym3dia' ),
		'mileym3dia_render_page_meta_box',
		'page',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'mileym3dia_add_meta_boxes' );

function mileym3dia_render_page_meta_box( $post ) {
	wp_nonce_field( 'mileym3dia_save_meta', 'mileym3dia_meta_nonce' );
	$accent = get_post_meta( $post->ID, '_m3_page_accent', true );
	$mode   = get_post_meta( $post->ID, '_m3_banner_mode', true );
	$line2  = get_post_meta( $post->ID, '_m3_banner_accent_line', true );
	$sub    = get_post_meta( $post->ID, '_m3_banner_subtitle', true );
	?>
	<p><strong><?php esc_html_e( 'Signature Page Accent Hex (leave blank for automatic template color):', 'mileym3dia' ); ?></strong></p>
	<p>
		<input type="text" name="m3_page_accent" value="<?php echo esc_attr( $accent ); ?>" placeholder="#00FF66" style="width: 140px;" />
		<span style="margin-left:10px; color:#666;">Presets: <code>#EE242B</code> Red · <code>#00D4FF</code> Cyan · <code>#9D2BFF</code> Purple · <code>#00FF66</code> Neon Green · <code>#CCEA08</code> Volt · <code>#027DEE</code> Blue · <code>#FF7A00</code> Orange</span>
	</p>
	<p><strong><?php esc_html_e( 'Hero Banner Mode:', 'mileym3dia' ); ?></strong></p>
	<p>
		<select name="m3_banner_mode">
			<option value="" <?php selected( $mode, '' ); ?>><?php esc_html_e( 'Automatic (Template Default)', 'mileym3dia' ); ?></option>
			<option value="engine" <?php selected( $mode, 'engine' ); ?>><?php esc_html_e( 'Dynamic HTML/CSS M3 Banner Engine', 'mileym3dia' ); ?></option>
			<option value="image" <?php selected( $mode, 'image' ); ?>><?php esc_html_e( 'Uploaded M3 Graphic Banner', 'mileym3dia' ); ?></option>
			<option value="none" <?php selected( $mode, 'none' ); ?>><?php esc_html_e( 'No Hero Banner', 'mileym3dia' ); ?></option>
		</select>
	</p>
	<p><strong><?php esc_html_e( 'Dynamic Banner Colored Second Line (optional):', 'mileym3dia' ); ?></strong></p>
	<p><input type="text" name="m3_banner_accent_line" value="<?php echo esc_attr( $line2 ); ?>" placeholder="e.g., CONNECT & LEVEL UP." style="width: 100%;" /></p>
	<p><strong><?php esc_html_e( 'Dynamic Banner Tactical Subtitle (optional):', 'mileym3dia' ); ?></strong></p>
	<p><input type="text" name="m3_banner_subtitle" value="<?php echo esc_attr( $sub ); ?>" placeholder="e.g., EXCLUSIVE DOWNLOADS • TUTORIALS • COMMUNITY" style="width: 100%;" /></p>
	<?php
}

function mileym3dia_save_page_meta( $post_id ) {
	if ( ! isset( $_POST['mileym3dia_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['mileym3dia_meta_nonce'] ) ), 'mileym3dia_save_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_page', $post_id ) ) {
		return;
	}

	if ( isset( $_POST['m3_page_accent'] ) ) {
		update_post_meta( $post_id, '_m3_page_accent', sanitize_hex_color( wp_unslash( $_POST['m3_page_accent'] ) ) );
	}
	if ( isset( $_POST['m3_banner_mode'] ) ) {
		update_post_meta( $post_id, '_m3_banner_mode', sanitize_text_field( wp_unslash( $_POST['m3_banner_mode'] ) ) );
	}
	if ( isset( $_POST['m3_banner_accent_line'] ) ) {
		update_post_meta( $post_id, '_m3_banner_accent_line', sanitize_text_field( wp_unslash( $_POST['m3_banner_accent_line'] ) ) );
	}
	if ( isset( $_POST['m3_banner_subtitle'] ) ) {
		update_post_meta( $post_id, '_m3_banner_subtitle', sanitize_text_field( wp_unslash( $_POST['m3_banner_subtitle'] ) ) );
	}
}
add_action( 'save_post_page', 'mileym3dia_save_page_meta' );

/**
 * 6. Fallback Primary Menu (Highlights active page automatically)
 */
function mileym3dia_fallback_menu() {
	$current_slug = is_singular() ? get_post_field( 'post_name', get_queried_object_id() ) : '';
	?>
	<ul>
		<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="<?php echo is_front_page() ? 'is-active' : ''; ?>">Home</a></li>
		<li><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>" class="<?php echo 'about' === $current_slug ? 'is-active' : ''; ?>">About</a></li>
		<li><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>" class="<?php echo 'services' === $current_slug ? 'is-active' : ''; ?>">Services</a></li>
		<li><a href="<?php echo esc_url( home_url( '/portfolio/' ) ); ?>" class="<?php echo 'portfolio' === $current_slug ? 'is-active' : ''; ?>">Portfolio</a></li>
		<li><a href="<?php echo esc_url( home_url( '/resources/' ) ); ?>" class="<?php echo 'resources' === $current_slug ? 'is-active' : ''; ?>">Resources</a></li>
		<li><a href="<?php echo esc_url( home_url( '/creator-hub/' ) ); ?>" class="<?php echo 'creator-hub' === $current_slug ? 'is-active' : ''; ?>">Creator Hub</a></li>
		<li><a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>" class="<?php echo ( is_home() || is_single() || 'blog' === $current_slug ) ? 'is-active' : ''; ?>">Blog</a></li>
		<li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="<?php echo 'contact' === $current_slug ? 'is-active' : ''; ?>">Contact</a></li>
	</ul>
	<?php
}

/**
 * 7. Auto-Seed Core Studio Pages on Theme Activation
 */
function mileym3dia_seed_default_pages() {
	$pages = array(
		'home'        => array( 'title' => 'Home', 'template' => '' ),
		'about'       => array( 'title' => 'About', 'template' => 'page-about.php' ),
		'services'    => array( 'title' => 'Services', 'template' => 'page-services.php' ),
		'portfolio'   => array( 'title' => 'Portfolio', 'template' => 'page-portfolio.php' ),
		'resources'   => array( 'title' => 'Resources', 'template' => 'page-resources.php' ),
		'creator-hub' => array( 'title' => 'Creator Hub', 'template' => 'page-creator-hub.php' ),
		'blog'        => array( 'title' => 'Blog', 'template' => '' ),
		'contact'     => array( 'title' => 'Contact', 'template' => 'page-contact.php' ),
	);

	$created_ids = array();
	foreach ( $pages as $slug => $info ) {
		$existing = get_page_by_path( $slug );
		if ( $existing ) {
			$page_id = $existing->ID;
		} else {
			$page_id = wp_insert_post(
				array(
					'post_title'   => $info['title'],
					'post_name'    => $slug,
					'post_status'  => 'publish',
					'post_type'    => 'page',
					'post_content' => '',
				)
			);
		}
		if ( $page_id && ! is_wp_error( $page_id ) ) {
			$created_ids[ $slug ] = $page_id;
			if ( ! empty( $info['template'] ) ) {
				update_post_meta( $page_id, '_wp_page_template', $info['template'] );
			}
		}
	}

	if ( ! empty( $created_ids['home'] ) && 'posts' === get_option( 'show_on_front' ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $created_ids['home'] );
		if ( ! empty( $created_ids['blog'] ) ) {
			update_option( 'page_for_posts', $created_ids['blog'] );
		}
	}
}
add_action( 'after_switch_theme', 'mileym3dia_seed_default_pages' );
