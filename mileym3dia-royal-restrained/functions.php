<?php
/**
 * MILEYM3DIA Royal Studio — Core Theme Engine & Dynamic Permalink Resolution
 *
 * Zero hardcoded URLs: every route resolves dynamically via WordPress page IDs,
 * assigned page templates, and get_permalink().
 *
 * @package mileym3dia-royal-restrained
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'M3_ROYAL_VERSION', '1.0.0' );

require_once get_theme_file_path( 'inc/customizer.php' );

/**
 * Set up theme defaults and register WordPress features.
 */
function m3_royal_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'align-wide' );

	add_theme_support(
		'custom-logo',
		array(
			'height'      => 120,
			'width'       => 160,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	register_nav_menus(
		array(
			'primary'          => __( 'Primary Navigation', 'mileym3dia-royal-restrained' ),
			'footer_quick'     => __( 'Footer — Quick Links', 'mileym3dia-royal-restrained' ),
			'footer_services'  => __( 'Footer — Services', 'mileym3dia-royal-restrained' ),
			'footer_resources' => __( 'Footer — Resources', 'mileym3dia-royal-restrained' ),
		)
	);
}
add_action( 'after_setup_theme', 'm3_royal_setup' );

/**
 * Enqueue self-hosted stylesheet, Customizer color/logo CSS variable overrides,
 * and interactive palette/navigation/filter script.
 */
function m3_royal_enqueue_assets() {
	$style_path = get_theme_file_path( 'style.css' );
	$style_ver  = file_exists( $style_path ) ? (string) filemtime( $style_path ) : M3_ROYAL_VERSION;

	wp_enqueue_style(
		'mileym3dia-royal-style',
		get_stylesheet_uri(),
		array(),
		$style_ver
	);

	$logo_height = absint( get_theme_mod( 'm3_royal_logo_height', 38 ) );
	if ( $logo_height < 24 || $logo_height > 68 ) {
		$logo_height = 38;
	}

	$inline_css = ':root { --logo-height: ' . $logo_height . 'px; }';

	$custom_primary = sanitize_hex_color( get_theme_mod( 'm3_royal_custom_primary', '' ) );
	$custom_spark   = sanitize_hex_color( get_theme_mod( 'm3_royal_custom_spark', '' ) );
	$custom_canvas  = sanitize_hex_color( get_theme_mod( 'm3_royal_custom_canvas', '' ) );

	$overrides = '';
	if ( $custom_primary ) {
		$overrides .= ' --accent-primary: ' . $custom_primary . ';';
	}
	if ( $custom_spark ) {
		$overrides .= ' --accent-spark: ' . $custom_spark . ';';
	}
	if ( $custom_canvas ) {
		$overrides .= ' --bg-void: ' . $custom_canvas . '; --bg-canvas: ' . $custom_canvas . ';';
	}
	if ( ! empty( $overrides ) ) {
		$inline_css .= ' html[data-palette] {' . $overrides . ' }';
	}

	wp_add_inline_style( 'mileym3dia-royal-style', $inline_css );

	$script_path = get_theme_file_path( 'assets/js/navigation.js' );
	$script_ver  = file_exists( $script_path ) ? (string) filemtime( $script_path ) : M3_ROYAL_VERSION;

	wp_enqueue_script(
		'mileym3dia-royal-js',
		get_theme_file_uri( 'assets/js/navigation.js' ),
		array(),
		$script_ver,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'm3_royal_enqueue_assets' );

/**
 * Register Creator Resource & Portfolio Custom Post Types and Taxonomies.
 */
function m3_royal_register_content_types() {
	register_post_type(
		'm3_resource',
		array(
			'labels'       => array(
				'name'          => __( 'Creator Resources', 'mileym3dia-royal-restrained' ),
				'singular_name' => __( 'Resource', 'mileym3dia-royal-restrained' ),
				'add_new_item'  => __( 'Add New Resource', 'mileym3dia-royal-restrained' ),
				'edit_item'     => __( 'Edit Resource', 'mileym3dia-royal-restrained' ),
			),
			'public'       => true,
			'has_archive'  => false,
			'menu_icon'    => 'dashicons-download',
			'show_in_rest' => true,
			'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'custom-fields' ),
			'rewrite'      => array( 'slug' => 'resource' ),
		)
	);

	register_taxonomy(
		'resource_category',
		array( 'm3_resource' ),
		array(
			'labels'       => array(
				'name'          => __( 'Resource Categories', 'mileym3dia-royal-restrained' ),
				'singular_name' => __( 'Resource Category', 'mileym3dia-royal-restrained' ),
			),
			'public'       => true,
			'hierarchical' => true,
			'show_in_rest' => true,
		)
	);

	register_post_type(
		'm3_portfolio',
		array(
			'labels'       => array(
				'name'          => __( 'Portfolio', 'mileym3dia-royal-restrained' ),
				'singular_name' => __( 'Project', 'mileym3dia-royal-restrained' ),
				'add_new_item'  => __( 'Add New Project', 'mileym3dia-royal-restrained' ),
				'edit_item'     => __( 'Edit Project', 'mileym3dia-royal-restrained' ),
			),
			'public'       => true,
			'has_archive'  => false,
			'menu_icon'    => 'dashicons-format-video',
			'show_in_rest' => true,
			'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'custom-fields' ),
			'rewrite'      => array( 'slug' => 'project' ),
		)
	);

	register_taxonomy(
		'project_category',
		array( 'm3_portfolio' ),
		array(
			'labels'       => array(
				'name'          => __( 'Project Categories', 'mileym3dia-royal-restrained' ),
				'singular_name' => __( 'Project Category', 'mileym3dia-royal-restrained' ),
			),
			'public'       => true,
			'hierarchical' => true,
			'show_in_rest' => true,
		)
	);
}
add_action( 'init', 'm3_royal_register_content_types' );

/**
 * Return child-theme-safe URI inside /assets/.
 *
 * @param string $relative_path Path inside assets/.
 * @return string
 */
function m3_royal_asset_url( $relative_path ) {
	return get_theme_file_uri( 'assets/' . ltrim( $relative_path, '/' ) );
}

/**
 * Return active M3 logo URL (Site Identity -> Logo first, fallback to bundled m3-mark.png).
 *
 * @return string
 */
function m3_royal_logo_url() {
	$custom_logo_id = (int) get_theme_mod( 'custom_logo' );
	if ( $custom_logo_id > 0 ) {
		$url = wp_get_attachment_image_url( $custom_logo_id, 'full' );
		if ( $url ) {
			return $url;
		}
	}
	return m3_royal_asset_url( 'images/m3-mark.png' );
}

/**
 * Render the changeable standalone M3 logo mark.
 */
function m3_royal_render_brand() {
	$dark_logo     = m3_royal_logo_url();
	$light_logo    = get_theme_mod( 'm3_royal_light_logo', '' );
	$show_wordmark = (bool) get_theme_mod( 'm3_royal_show_wordmark', false );
	$plate_class   = empty( $light_logo ) ? 'rs-brand-mark rs-brand-mark--auto-plate' : 'rs-brand-mark';
	?>
	<a class="rs-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
		<span class="<?php echo esc_attr( $plate_class ); ?>">
			<img
				src="<?php echo esc_url( $dark_logo ); ?>"
				<?php if ( ! empty( $light_logo ) ) : ?>
					data-dark-src="<?php echo esc_url( $dark_logo ); ?>"
					data-light-src="<?php echo esc_url( $light_logo ); ?>"
				<?php endif; ?>
				alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>"
			/>
		</span>
		<?php if ( $show_wordmark ) : ?>
			<span class="rs-brand-title"><?php bloginfo( 'name' ); ?></span>
		<?php endif; ?>
	</a>
	<?php
}

/**
 * Return active Hero Backdrop URL.
 *
 * @return string
 */
function m3_royal_hero_image_url() {
	$custom = get_theme_mod( 'm3_royal_hero_image', '' );
	return ! empty( $custom ) ? $custom : m3_royal_asset_url( 'images/hero-fullbleed-royal.jpg' );
}

/**
 * Return active Color Palette key (supports Customizer & ?palette= preview).
 *
 * @return string
 */
function m3_royal_active_palette() {
	$allowed = array(
		'royal-red-volt',
		'royal-volt-only',
		'royal-red-only',
		'obsidian-dark',
		'light-ice-red',
		'light-ice-royal',
	);

	if ( isset( $_GET['palette'] ) ) {
		$req = sanitize_key( wp_unslash( $_GET['palette'] ) );
		if ( in_array( $req, $allowed, true ) ) {
			return $req;
		}
	}

	$saved = get_theme_mod( 'm3_royal_palette', 'royal-red-volt' );
	return in_array( $saved, $allowed, true ) ? $saved : 'royal-red-volt';
}

/**
 * Return active Hero Configuration ('full-bleed', 'split-royal', or 'centered-stage').
 *
 * @return string
 */
function m3_royal_active_hero_variant() {
	$allowed = array( 'full-bleed', 'split-royal', 'centered-stage' );

	if ( isset( $_GET['hero'] ) ) {
		$req = sanitize_key( wp_unslash( $_GET['hero'] ) );
		if ( in_array( $req, $allowed, true ) ) {
			return $req;
		}
	}

	if ( is_singular() ) {
		$meta = get_post_meta( get_queried_object_id(), '_m3_hero_variant', true );
		if ( in_array( $meta, $allowed, true ) ) {
			return $meta;
		}
	}

	$saved = get_theme_mod( 'm3_royal_hero_variant', 'full-bleed' );
	return in_array( $saved, $allowed, true ) ? $saved : 'full-bleed';
}

/**
 * Resolve logical studio page key to live WordPress Page ID (0 if unpublished).
 *
 * @param string $key Logical key ('home', 'services', 'portfolio', 'resources', 'creator-hub', 'blog', 'contact').
 * @return int
 */
function m3_royal_page_id( $key ) {
	static $cache = array();

	$key = sanitize_key( $key );
	if ( isset( $cache[ $key ] ) ) {
		return $cache[ $key ];
	}

	if ( 'home' === $key ) {
		$cache[ $key ] = (int) get_option( 'page_on_front' );
		return $cache[ $key ];
	}

	if ( 'blog' === $key ) {
		$posts_id = (int) get_option( 'page_for_posts' );
		if ( $posts_id > 0 && 'publish' === get_post_status( $posts_id ) ) {
			$cache[ $key ] = $posts_id;
			return $posts_id;
		}
		$bp = get_page_by_path( 'blog' );
		if ( $bp instanceof WP_Post && 'publish' === $bp->post_status ) {
			$cache[ $key ] = (int) $bp->ID;
			return $cache[ $key ];
		}
		$cache[ $key ] = 0;
		return 0;
	}

	$tpl  = 'page-' . $key . '.php';
	$ids  = get_posts(
		array(
			'post_type'              => 'page',
			'post_status'            => 'publish',
			'posts_per_page'         => 1,
			'fields'                 => 'ids',
			'no_found_rows'          => true,
			'update_post_term_cache' => false,
			'meta_key'               => '_wp_page_template',
			'meta_value'             => $tpl,
		)
	);

	if ( ! empty( $ids ) ) {
		$cache[ $key ] = (int) $ids[0];
		return $cache[ $key ];
	}

	$by_slug = get_page_by_path( $key );
	if ( $by_slug instanceof WP_Post && 'publish' === $by_slug->post_status ) {
		$cache[ $key ] = (int) $by_slug->ID;
		return $cache[ $key ];
	}

	$cache[ $key ] = 0;
	return 0;
}

/**
 * Dynamically resolve any internal studio route via WordPress get_permalink().
 * Zero hardcoded '/slug/' links anywhere in the theme.
 *
 * @param string $key        Logical route key.
 * @param array  $query_args Optional query arguments.
 * @return string
 */
function m3_royal_page_url( $key, $query_args = array() ) {
	if ( 'home' === $key ) {
		$url = home_url( '/' );
	} elseif ( 'blog' === $key ) {
		$bid = m3_royal_page_id( 'blog' );
		if ( $bid > 0 ) {
			$url = get_permalink( $bid );
		} else {
			$arch = get_post_type_archive_link( 'post' );
			$url  = $arch ? $arch : home_url( '/' );
		}
	} else {
		$pid = m3_royal_page_id( $key );
		$url = $pid > 0 ? get_permalink( $pid ) : home_url( '/' );
	}

	if ( ! empty( $query_args ) && is_array( $query_args ) ) {
		$url = add_query_arg( $query_args, $url );
	}

	return $url;
}

/**
 * Return card thumbnail URL (Featured Image -> studio photo meta -> balanced fallback).
 *
 * @param int $post_id        Post ID.
 * @param int $fallback_index 0-based loop index.
 * @return string
 */
function m3_royal_card_image_url( $post_id = 0, $fallback_index = 0 ) {
	if ( $post_id > 0 && has_post_thumbnail( $post_id ) ) {
		$thumb = get_the_post_thumbnail_url( $post_id, 'large' );
		if ( $thumb ) {
			return $thumb;
		}
	}

	if ( $post_id > 0 ) {
		$photo = get_post_meta( $post_id, '_m3_royal_photo', true );
		if ( ! empty( $photo ) ) {
			return m3_royal_asset_url( 'images/' . sanitize_file_name( $photo ) );
		}
	}

	$pool = array(
		'images/hero-cinema.jpg',
		'images/card-web.jpg',
		'images/card-music.jpg',
		'images/card-branding.jpg',
	);

	return m3_royal_asset_url( $pool[ absint( $fallback_index ) % count( $pool ) ] );
}

/**
 * Dynamic fallback navigation if no menu is assigned in Appearance -> Menus.
 */
function m3_royal_fallback_primary_menu() {
	$items = array(
		'home'        => __( 'Home', 'mileym3dia-royal-restrained' ),
		'services'    => __( 'Services', 'mileym3dia-royal-restrained' ),
		'portfolio'   => __( 'Portfolio', 'mileym3dia-royal-restrained' ),
		'resources'   => __( 'Resources', 'mileym3dia-royal-restrained' ),
		'creator-hub' => __( 'Creator Hub', 'mileym3dia-royal-restrained' ),
		'blog'        => __( 'Blog', 'mileym3dia-royal-restrained' ),
		'contact'     => __( 'Contact', 'mileym3dia-royal-restrained' ),
	);

	echo '<ul>';
	foreach ( $items as $key => $label ) {
		$url       = m3_royal_page_url( $key );
		$target_id = m3_royal_page_id( $key );
		$is_active = false;

		if ( 'home' === $key && is_front_page() ) {
			$is_active = true;
		} elseif ( 'blog' === $key && ( is_home() || is_singular( 'post' ) ) ) {
			$is_active = true;
		} elseif ( $target_id > 0 && is_page( $target_id ) ) {
			$is_active = true;
		}

		printf(
			'<li%1$s><a href="%2$s">%3$s</a></li>',
			$is_active ? ' class="current-menu-item"' : '',
			esc_url( $url ),
			esc_html( $label )
		);
	}
	echo '</ul>';
}

/**
 * Handle Contact & Creator Hub form submissions securely (Nonce + Honeypot).
 */
function m3_royal_handle_forms() {
	if ( 'POST' !== $_SERVER['REQUEST_METHOD'] || empty( $_POST['m3_royal_form_type'] ) ) {
		return;
	}

	$form_type = sanitize_key( wp_unslash( $_POST['m3_royal_form_type'] ) );
	if ( ! in_array( $form_type, array( 'studio_quote', 'creator_vault' ), true ) ) {
		return;
	}

	if ( empty( $_POST['m3_royal_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['m3_royal_nonce'] ) ), 'm3_royal_form_action' ) ) {
		return;
	}

	if ( ! empty( $_POST['m3_company_fax'] ) ) {
		return;
	}

	$name    = isset( $_POST['m3_name'] ) ? sanitize_text_field( wp_unslash( $_POST['m3_name'] ) ) : '';
	$email   = isset( $_POST['m3_email'] ) ? sanitize_email( wp_unslash( $_POST['m3_email'] ) ) : '';
	$service = isset( $_POST['m3_service'] ) ? sanitize_text_field( wp_unslash( $_POST['m3_service'] ) ) : '';
	$budget  = isset( $_POST['m3_budget'] ) ? sanitize_text_field( wp_unslash( $_POST['m3_budget'] ) ) : '';
	$message = isset( $_POST['m3_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['m3_message'] ) ) : '';

	if ( is_email( $email ) ) {
		$recipient = get_theme_mod( 'm3_royal_email', get_option( 'admin_email' ) );
		if ( ! is_email( $recipient ) ) {
			$recipient = get_option( 'admin_email' );
		}

		$subject = ( 'creator_vault' === $form_type )
			? sprintf( '[MILEYM3DIA Creator Hub] New Member: %s', $email )
			: sprintf( '[MILEYM3DIA Quote Request] %s — %s', $name ? $name : $email, $service ? $service : 'Project' );

		$body = "Name: {$name}\nEmail: {$email}\n";
		if ( $service ) {
			$body .= "Service: {$service}\n";
		}
		if ( $budget ) {
			$body .= "Budget: {$budget}\n";
		}
		if ( $message ) {
			$body .= "\nDetails:\n{$message}\n";
		}

		wp_mail( $recipient, $subject, $body, array( 'Reply-To: ' . $email ) );
	}

	$target_key = ( 'creator_vault' === $form_type ) ? 'creator-hub' : 'contact';
	$status_val = ( 'creator_vault' === $form_type ) ? 'joined' : 'sent';
	wp_safe_redirect( m3_royal_page_url( $target_key, array( 'status' => $status_val ) ) );
	exit;
}
add_action( 'template_redirect', 'm3_royal_handle_forms' );

/**
 * Idempotent site onboarding: creates pages, assigns templates, creates native WP Menu
 * bound to Page Object IDs, seeds starter Portfolio, Resources, and Blog Posts once,
 * and flushes rewrite rules.
 */
function m3_royal_seed_site() {
	if ( get_option( 'm3_royal_seeded_v1' ) ) {
		return;
	}

	m3_royal_register_content_types();

	$pages = array(
		'home'        => array( 'title' => 'Home', 'tpl' => '' ),
		'services'    => array( 'title' => 'Services', 'tpl' => 'page-services.php' ),
		'portfolio'   => array( 'title' => 'Portfolio', 'tpl' => 'page-portfolio.php' ),
		'resources'   => array( 'title' => 'Resources', 'tpl' => 'page-resources.php' ),
		'creator-hub' => array( 'title' => 'Creator Hub', 'tpl' => 'page-creator-hub.php' ),
		'blog'        => array( 'title' => 'Blog', 'tpl' => '' ),
		'contact'     => array( 'title' => 'Contact', 'tpl' => 'page-contact.php' ),
	);

	$page_ids = array();
	foreach ( $pages as $slug => $cfg ) {
		$existing = get_page_by_path( $slug );
		if ( $existing instanceof WP_Post ) {
			$pid = (int) $existing->ID;
		} else {
			$pid = (int) wp_insert_post(
				array(
					'post_type'   => 'page',
					'post_status' => 'publish',
					'post_name'   => $slug,
					'post_title'  => $cfg['title'],
				)
			);
		}
		if ( $pid > 0 ) {
			$page_ids[ $slug ] = $pid;
			if ( ! empty( $cfg['tpl'] ) ) {
				update_post_meta( $pid, '_wp_page_template', $cfg['tpl'] );
			}
		}
	}

	if ( ! empty( $page_ids['home'] ) && ! empty( $page_ids['blog'] ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $page_ids['home'] );
		update_option( 'page_for_posts', $page_ids['blog'] );
	}

	$menu_name = 'MILEYM3DIA Royal Menu';
	$menu_obj  = wp_get_nav_menu_object( $menu_name );
	$menu_id   = $menu_obj ? (int) $menu_obj->term_id : (int) wp_create_nav_menu( $menu_name );

	if ( $menu_id > 0 && ! is_wp_error( $menu_id ) ) {
		$items = wp_get_nav_menu_items( $menu_id );
		if ( empty( $items ) ) {
			$pos = 1;
			foreach ( array( 'home', 'services', 'portfolio', 'resources', 'creator-hub', 'blog', 'contact' ) as $slug ) {
				if ( empty( $page_ids[ $slug ] ) ) {
					continue;
				}
				wp_update_nav_menu_item(
					$menu_id,
					0,
					array(
						'menu-item-title'     => $pages[ $slug ]['title'],
						'menu-item-object'    => 'page',
						'menu-item-object-id' => $page_ids[ $slug ],
						'menu-item-type'      => 'post_type',
						'menu-item-status'    => 'publish',
						'menu-item-position'  => $pos++,
					)
				);
			}
		}
		$locations = get_theme_mod( 'nav_menu_locations', array() );
		if ( ! is_array( $locations ) ) {
			$locations = array();
		}
		$locations['primary'] = $menu_id;
		set_theme_mod( 'nav_menu_locations', $locations );
	}

	$hello = get_page_by_path( 'hello-world', OBJECT, 'post' );
	if ( $hello instanceof WP_Post && 'Hello world!' === $hello->post_title ) {
		wp_update_post( array( 'ID' => $hello->ID, 'post_status' => 'draft' ) );
	}

	// Seed 3 Creator Resources (matches Section C of design-system-v2-restrained.html).
	$existing_res = get_posts( array( 'post_type' => 'm3_resource', 'post_status' => 'publish', 'posts_per_page' => 1, 'fields' => 'ids' ) );
	if ( empty( $existing_res ) ) {
		$resources = array(
			array(
				'title'   => 'Cinema Midnight LUT Pack',
				'cat'     => 'Presets & LUTs',
				'badge'   => 'FREE DOWNLOAD',
				'spark'   => 1,
				'photo'   => 'hero-cinema.jpg',
				'format'  => 'FREE · .CUBE',
				'excerpt' => '12 royal-shadow & film contrast LUTs for Premiere Pro & DaVinci Resolve.',
			),
			array(
				'title'   => 'Social Reel & Cover Art Kit',
				'cat'     => 'Templates',
				'badge'   => 'TEMPLATE KIT',
				'spark'   => 1,
				'photo'   => 'card-branding.jpg',
				'format'  => 'FIGMA / PSD',
				'excerpt' => 'Modular title frames, YouTube thumbnails, and single cover layouts.',
			),
			array(
				'title'   => 'Studio Vocal & Bus Presets',
				'cat'     => 'Audio',
				'badge'   => 'CREATOR HUB',
				'spark'   => 1,
				'photo'   => 'card-music.jpg',
				'format'  => 'ABLETON / LOGIC',
				'excerpt' => 'Clean vocal chains, drum bus punch racks, and transition SFX.',
			),
			array(
				'title'   => 'WordPress Launch QA Checklist',
				'cat'     => 'Templates',
				'badge'   => 'FREE GUIDE',
				'spark'   => 0,
				'photo'   => 'card-web.jpg',
				'format'  => 'PDF / NOTION',
				'excerpt' => 'Pre-launch checklist covering responsive breakpoints, backups, and permalinks.',
			),
			array(
				'title'   => '35mm Grain & Framing Overlays',
				'cat'     => 'Presets & LUTs',
				'badge'   => '4K PRORES',
				'spark'   => 1,
				'photo'   => 'hero-cinema.jpg',
				'format'  => '4K OVERLAYS',
				'excerpt' => 'Drag-and-drop 4K optical grain scans and clean aspect-ratio mattes.',
			),
			array(
				'title'   => 'Sub-Drops & Transition SFX Pack',
				'cat'     => 'Audio',
				'badge'   => '24-BIT WAV',
				'spark'   => 0,
				'photo'   => 'card-music.jpg',
				'format'  => '48KHZ WAV',
				'excerpt' => 'Tactile risers, analog hits, and clean transition stems for video edits.',
			),
		);

		foreach ( $resources as $res ) {
			$rid = wp_insert_post(
				array(
					'post_type'    => 'm3_resource',
					'post_status'  => 'publish',
					'post_title'   => $res['title'],
					'post_excerpt' => $res['excerpt'],
					'post_content' => '<p>' . esc_html( $res['excerpt'] ) . '</p>',
				)
			);
			if ( $rid && ! is_wp_error( $rid ) ) {
				$term = term_exists( $res['cat'], 'resource_category' );
				if ( ! $term ) {
					$term = wp_insert_term( $res['cat'], 'resource_category' );
				}
				if ( ! is_wp_error( $term ) && isset( $term['term_id'] ) ) {
					wp_set_object_terms( $rid, array( (int) $term['term_id'] ), 'resource_category' );
				}
				update_post_meta( $rid, '_m3_royal_photo', $res['photo'] );
				update_post_meta( $rid, '_m3_res_badge', $res['badge'] );
				update_post_meta( $rid, '_m3_res_spark', $res['spark'] );
				update_post_meta( $rid, '_m3_res_format', $res['format'] );
			}
		}
	}

	// Seed 6 Portfolio Projects.
	$existing_port = get_posts( array( 'post_type' => 'm3_portfolio', 'post_status' => 'publish', 'posts_per_page' => 1, 'fields' => 'ids' ) );
	if ( empty( $existing_port ) ) {
		$projects = array(
			array( 'Apex Athletics — Launch Film', 'Video Production', 'hero-cinema.jpg', '4K Commercial', 'Commercial hero film, color grade, and vertical social cutdowns.' ),
			array( 'Vanguard Studio — WordPress Build', 'Web Design', 'card-web.jpg', 'Custom WP Theme', 'Fast dark-mode WordPress platform with custom filtering and booking flow.' ),
			array( 'Nightshift — Original Score & Mix', 'Music Production', 'card-music.jpg', 'Score & Foley', 'Analog synth score and broadcast-ready mixing for a five-part series.' ),
			array( 'Monolith Roasters — Brand Identity', 'Branding', 'card-branding.jpg', 'Identity & Print', 'Complete logo system, packaging guidelines, and launch photography.' ),
			array( 'Pulse Audio — Product Reveal', 'Video Production', 'hero-cinema.jpg', 'Studio Cinema', 'Tabletop cinematography paired with custom tactile sound design.' ),
			array( 'Creator Vault — Digital Storefront', 'Web Design', 'card-web.jpg', 'WordPress Store', 'Clean digital download catalog and instant license fulfillment.' ),
		);

		foreach ( $projects as $p ) {
			$pid = wp_insert_post(
				array(
					'post_type'    => 'm3_portfolio',
					'post_status'  => 'publish',
					'post_title'   => $p[0],
					'post_excerpt' => $p[4],
					'post_content' => '<p>' . esc_html( $p[4] ) . '</p>',
				)
			);
			if ( $pid && ! is_wp_error( $pid ) ) {
				$term = term_exists( $p[1], 'project_category' );
				if ( ! $term ) {
					$term = wp_insert_term( $p[1], 'project_category' );
				}
				if ( ! is_wp_error( $term ) && isset( $term['term_id'] ) ) {
					wp_set_object_terms( $pid, array( (int) $term['term_id'] ), 'project_category' );
				}
				update_post_meta( $pid, '_m3_royal_photo', $p[2] );
				update_post_meta( $pid, '_m3_proj_spec', $p[3] );
			}
		}
	}

	// Seed 3 Blog Articles (matches Section D of design-system-v2-restrained.html).
	$existing_posts = get_posts( array( 'post_type' => 'post', 'post_status' => 'publish', 'posts_per_page' => 3, 'fields' => 'ids' ) );
	if ( count( $existing_posts ) < 3 ) {
		$articles = array(
			array(
				'slug'    => 'how-to-plan-a-video-shoot-on-a-budget',
				'title'   => 'How to Plan a Video Shoot on a Budget',
				'cat'     => 'Creative Business',
				'photo'   => 'hero-cinema.jpg',
				'excerpt' => 'Practical pre-production tips for shot lists, lighting setups, and single-day shooting schedules.',
			),
			array(
				'slug'    => 'building-fast-wordpress-sites-that-convert',
				'title'   => 'Building Fast WordPress Sites That Convert',
				'cat'     => 'Web & Tech',
				'photo'   => 'card-web.jpg',
				'excerpt' => 'Why restrained color hierarchy, self-hosted fonts, and clean PHP templates beat bloated builders.',
			),
			array(
				'slug'    => 'layering-textures-in-music-production',
				'title'   => 'Layering Textures in Music Production',
				'cat'     => 'Music Production',
				'photo'   => 'card-music.jpg',
				'excerpt' => 'Combining analog synth layers, subtle foley, and clean bus compression for depth.',
			),
		);

		foreach ( $articles as $art ) {
			if ( get_page_by_path( $art['slug'], OBJECT, 'post' ) ) {
				continue;
			}
			$aid = wp_insert_post(
				array(
					'post_type'    => 'post',
					'post_status'  => 'publish',
					'post_name'    => $art['slug'],
					'post_title'   => $art['title'],
					'post_excerpt' => $art['excerpt'],
					'post_content' => '<p>' . esc_html( $art['excerpt'] ) . '</p>',
				)
			);
			if ( $aid && ! is_wp_error( $aid ) ) {
				$term = term_exists( $art['cat'], 'category' );
				if ( ! $term ) {
					$term = wp_insert_term( $art['cat'], 'category' );
				}
				if ( ! is_wp_error( $term ) && isset( $term['term_id'] ) ) {
					wp_set_object_terms( $aid, array( (int) $term['term_id'] ), 'category' );
				}
				update_post_meta( $aid, '_m3_royal_photo', $art['photo'] );
			}
		}
	}

	flush_rewrite_rules();
	update_option( 'm3_royal_seeded_v1', 1 );
}
add_action( 'after_switch_theme', 'm3_royal_seed_site' );
add_action( 'init', 'm3_royal_seed_site', 20 );

/**
 * Flush CPT rewrite rules automatically on theme switch.
 */
function m3_royal_flush_rewrites_on_switch() {
	m3_royal_register_content_types();
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'm3_royal_flush_rewrites_on_switch', 30 );
