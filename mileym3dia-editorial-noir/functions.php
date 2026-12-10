<?php
/**
 * MILEYM3DIA Editorial Noir — Core Theme Functions & Dynamic Permalinks
 *
 * Zero hardcoded URLs: every route resolves dynamically via WordPress page IDs,
 * assigned templates, and get_permalink().
 *
 * @package mileym3dia-editorial-noir
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'M3_NOIR_VERSION', '1.0.0' );

require_once get_theme_file_path( 'inc/customizer.php' );

/**
 * Set up theme defaults and register WordPress features.
 */
function m3_noir_setup() {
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
			'primary'          => __( 'Primary Studio Navigation', 'mileym3dia-editorial-noir' ),
			'footer_directory' => __( 'Footer — Directory Column', 'mileym3dia-editorial-noir' ),
			'footer_studio'    => __( 'Footer — Studio Column', 'mileym3dia-editorial-noir' ),
			'footer_editorial' => __( 'Footer — Editorial Column', 'mileym3dia-editorial-noir' ),
		)
	);
}
add_action( 'after_setup_theme', 'm3_noir_setup' );

/**
 * Enqueue self-hosted stylesheet, dynamic Customizer logo height CSS variable,
 * and accessible navigation / mode switcher / filter script.
 */
function m3_noir_enqueue_assets() {
	$style_path = get_theme_file_path( 'style.css' );
	$style_ver  = file_exists( $style_path ) ? (string) filemtime( $style_path ) : M3_NOIR_VERSION;

	wp_enqueue_style(
		'mileym3dia-editorial-noir-style',
		get_stylesheet_uri(),
		array(),
		$style_ver
	);

	$logo_height = absint( get_theme_mod( 'm3_noir_logo_height', 38 ) );
	if ( $logo_height < 24 || $logo_height > 68 ) {
		$logo_height = 38;
	}
	wp_add_inline_style(
		'mileym3dia-editorial-noir-style',
		':root { --logo-height: ' . $logo_height . 'px; }'
	);

	$script_path = get_theme_file_path( 'assets/js/navigation.js' );
	$script_ver  = file_exists( $script_path ) ? (string) filemtime( $script_path ) : M3_NOIR_VERSION;

	wp_enqueue_script(
		'mileym3dia-editorial-noir-js',
		get_theme_file_uri( 'assets/js/navigation.js' ),
		array(),
		$script_ver,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'm3_noir_enqueue_assets' );

/**
 * Register Curated Tool Resource & Studio Portfolio Custom Post Types.
 */
function m3_noir_register_content_types() {
	register_post_type(
		'm3_tool',
		array(
			'labels'       => array(
				'name'          => __( 'Tool Directory', 'mileym3dia-editorial-noir' ),
				'singular_name' => __( 'Tool Resource', 'mileym3dia-editorial-noir' ),
				'add_new_item'  => __( 'Add New Tool Resource', 'mileym3dia-editorial-noir' ),
				'edit_item'     => __( 'Edit Tool Resource', 'mileym3dia-editorial-noir' ),
			),
			'public'       => true,
			'has_archive'  => false,
			'menu_icon'    => 'dashicons-Index-card',
			'show_in_rest' => true,
			'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'custom-fields' ),
			'rewrite'      => array( 'slug' => 'tool' ),
		)
	);

	register_taxonomy(
		'tool_category',
		array( 'm3_tool' ),
		array(
			'labels'       => array(
				'name'          => __( 'Tool Categories', 'mileym3dia-editorial-noir' ),
				'singular_name' => __( 'Tool Category', 'mileym3dia-editorial-noir' ),
			),
			'public'       => true,
			'hierarchical' => true,
			'show_in_rest' => true,
		)
	);

	register_post_type(
		'm3_work',
		array(
			'labels'       => array(
				'name'          => __( 'Portfolio', 'mileym3dia-editorial-noir' ),
				'singular_name' => __( 'Case Study', 'mileym3dia-editorial-noir' ),
				'add_new_item'  => __( 'Add New Case Study', 'mileym3dia-editorial-noir' ),
				'edit_item'     => __( 'Edit Case Study', 'mileym3dia-editorial-noir' ),
			),
			'public'       => true,
			'has_archive'  => false,
			'menu_icon'    => 'dashicons-portfolio',
			'show_in_rest' => true,
			'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'custom-fields' ),
			'rewrite'      => array( 'slug' => 'work' ),
		)
	);

	register_taxonomy(
		'work_discipline',
		array( 'm3_work' ),
		array(
			'labels'       => array(
				'name'          => __( 'Disciplines', 'mileym3dia-editorial-noir' ),
				'singular_name' => __( 'Discipline', 'mileym3dia-editorial-noir' ),
			),
			'public'       => true,
			'hierarchical' => true,
			'show_in_rest' => true,
		)
	);
}
add_action( 'init', 'm3_noir_register_content_types' );

/**
 * Return child-theme-safe URI inside /assets/.
 *
 * @param string $relative_path Path inside assets/.
 * @return string
 */
function m3_noir_asset_url( $relative_path ) {
	return get_theme_file_uri( 'assets/' . ltrim( $relative_path, '/' ) );
}

/**
 * Return active M3 logo URL — prioritizes WordPress Custom Logo (Appearance -> Customize -> Site Identity)
 * and falls back cleanly to the bundled transparent M3 mark.
 *
 * @return string
 */
function m3_noir_logo_url() {
	$custom_logo_id = (int) get_theme_mod( 'custom_logo' );
	if ( $custom_logo_id > 0 ) {
		$custom_url = wp_get_attachment_image_url( $custom_logo_id, 'full' );
		if ( $custom_url ) {
			return $custom_url;
		}
	}
	return m3_noir_asset_url( 'images/m3-mark.png' );
}

/**
 * Render the changeable M3 logo mark in header or footer.
 */
function m3_noir_render_brand() {
	$dark_logo     = m3_noir_logo_url();
	$light_logo    = get_theme_mod( 'm3_noir_light_logo', '' );
	$show_wordmark = (bool) get_theme_mod( 'm3_noir_show_wordmark', false );
	$plate_class   = empty( $light_logo ) ? 'en-brand-mark en-brand-mark--auto-plate' : 'en-brand-mark';
	?>
	<a class="en-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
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
			<span class="en-brand-title"><?php bloginfo( 'name' ); ?></span>
		<?php endif; ?>
	</a>
	<?php
}

/**
 * Return active Hero Visual URL (respects Customizer image upload).
 *
 * @return string
 */
function m3_noir_hero_image_url() {
	$custom_hero = get_theme_mod( 'm3_noir_hero_image', '' );
	if ( ! empty( $custom_hero ) ) {
		return $custom_hero;
	}
	return m3_noir_asset_url( 'images/hero-fullbleed-noir.jpg' );
}

/**
 * Determine active Hero Configuration ('full-bleed', 'split-editorial', or 'editorial-stage').
 * Supports Customizer setting, per-page custom meta (_m3_hero_variant), and ?hero= preview query param.
 *
 * @return string
 */
function m3_noir_active_hero_variant() {
	$allowed = array( 'full-bleed', 'split-editorial', 'editorial-stage' );

	if ( isset( $_GET['hero'] ) ) {
		$req = sanitize_key( wp_unslash( $_GET['hero'] ) );
		if ( in_array( $req, $allowed, true ) ) {
			return $req;
		}
	}

	if ( is_singular() ) {
		$meta_variant = get_post_meta( get_queried_object_id(), '_m3_hero_variant', true );
		if ( in_array( $meta_variant, $allowed, true ) ) {
			return $meta_variant;
		}
	}

	$saved = get_theme_mod( 'm3_noir_hero_variant', 'full-bleed' );
	return in_array( $saved, $allowed, true ) ? $saved : 'full-bleed';
}

/**
 * Resolve logical studio route key to live WordPress Page ID (0 if unpublished).
 * Works across Plain Permalinks, Pretty Permalinks, subdirectory installs, and slug renames.
 *
 * @param string $key Logical route key ('home', 'about', 'services', 'portfolio', 'directory', 'blog', 'contact').
 * @return int
 */
function m3_noir_page_id( $key ) {
	static $cache = array();

	$key = sanitize_key( $key );
	if ( isset( $cache[ $key ] ) ) {
		return $cache[ $key ];
	}

	if ( 'home' === $key ) {
		$cache[ $key ] = (int) get_option( 'page_on_front' );
		return $cache[ $key ];
	}

	if ( 'blog' === $key || 'journal' === $key ) {
		$posts_id = (int) get_option( 'page_for_posts' );
		if ( $posts_id > 0 && 'publish' === get_post_status( $posts_id ) ) {
			$cache[ $key ] = $posts_id;
			return $posts_id;
		}
		foreach ( array( 'journal', 'blog' ) as $candidate_slug ) {
			$p = get_page_by_path( $candidate_slug );
			if ( $p instanceof WP_Post && 'publish' === $p->post_status ) {
				$cache[ $key ] = (int) $p->ID;
				return $cache[ $key ];
			}
		}
		$cache[ $key ] = 0;
		return 0;
	}

	$template_file = 'page-' . $key . '.php';
	$pages_by_tpl  = get_posts(
		array(
			'post_type'              => 'page',
			'post_status'            => 'publish',
			'posts_per_page'         => 1,
			'fields'                 => 'ids',
			'no_found_rows'          => true,
			'update_post_term_cache' => false,
			'meta_key'               => '_wp_page_template',
			'meta_value'             => $template_file,
		)
	);

	if ( ! empty( $pages_by_tpl ) ) {
		$cache[ $key ] = (int) $pages_by_tpl[0];
		return $cache[ $key ];
	}

	$page_by_slug = get_page_by_path( $key );
	if ( $page_by_slug instanceof WP_Post && 'publish' === $page_by_slug->post_status ) {
		$cache[ $key ] = (int) $page_by_slug->ID;
		return $cache[ $key ];
	}

	$cache[ $key ] = 0;
	return 0;
}

/**
 * Resolve any logical studio route dynamically via get_permalink().
 *
 * @param string $key        Logical route key.
 * @param array  $query_args Optional query parameters.
 * @return string
 */
function m3_noir_page_url( $key, $query_args = array() ) {
	if ( 'home' === $key ) {
		$url = home_url( '/' );
	} elseif ( 'blog' === $key || 'journal' === $key ) {
		$blog_id = m3_noir_page_id( 'blog' );
		if ( $blog_id > 0 ) {
			$url = get_permalink( $blog_id );
		} else {
			$archive = get_post_type_archive_link( 'post' );
			$url     = $archive ? $archive : home_url( '/' );
		}
	} else {
		$page_id = m3_noir_page_id( $key );
		$url     = $page_id > 0 ? get_permalink( $page_id ) : home_url( '/' );
	}

	if ( ! empty( $query_args ) && is_array( $query_args ) ) {
		$url = add_query_arg( $query_args, $url );
	}

	return $url;
}

/**
 * Return thumbnail URL — prioritizes WordPress Featured Image, then seeded studio photo meta,
 * then cycles through the 4 warm-noir color-graded studio photographs.
 *
 * @param int $post_id        Post ID.
 * @param int $fallback_index 0-based loop index.
 * @return string
 */
function m3_noir_card_image_url( $post_id = 0, $fallback_index = 0 ) {
	if ( $post_id > 0 && has_post_thumbnail( $post_id ) ) {
		$thumb = get_the_post_thumbnail_url( $post_id, 'large' );
		if ( $thumb ) {
			return $thumb;
		}
	}

	if ( $post_id > 0 ) {
		$photo = get_post_meta( $post_id, '_m3_noir_photo', true );
		if ( ! empty( $photo ) ) {
			return m3_noir_asset_url( 'images/' . sanitize_file_name( $photo ) );
		}
	}

	$pool = array(
		'images/hero-cinema.jpg',
		'images/card-web.jpg',
		'images/card-music.jpg',
		'images/card-branding.jpg',
	);

	return m3_noir_asset_url( $pool[ absint( $fallback_index ) % count( $pool ) ] );
}

/**
 * Dynamic fallback primary menu when no custom menu is assigned in Appearance -> Menus.
 */
function m3_noir_fallback_primary_menu() {
	$items = array(
		'home'      => __( 'Home', 'mileym3dia-editorial-noir' ),
		'directory' => __( 'Tool Index', 'mileym3dia-editorial-noir' ),
		'services'  => __( 'Services', 'mileym3dia-editorial-noir' ),
		'portfolio' => __( 'Portfolio', 'mileym3dia-editorial-noir' ),
		'about'     => __( 'Studio', 'mileym3dia-editorial-noir' ),
		'blog'      => __( 'Journal', 'mileym3dia-editorial-noir' ),
		'contact'   => __( 'Contact', 'mileym3dia-editorial-noir' ),
	);

	echo '<ul>';
	foreach ( $items as $key => $label ) {
		$url       = m3_noir_page_url( $key );
		$target_id = m3_noir_page_id( $key );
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
 * Securely process Studio Inquiry & Sunday Editorial Dispatch forms (Nonce + Honeypot).
 */
function m3_noir_handle_forms() {
	if ( 'POST' !== $_SERVER['REQUEST_METHOD'] || empty( $_POST['m3_noir_form_type'] ) ) {
		return;
	}

	$form_type = sanitize_key( wp_unslash( $_POST['m3_noir_form_type'] ) );
	if ( ! in_array( $form_type, array( 'studio_inquiry', 'editorial_dispatch' ), true ) ) {
		return;
	}

	if ( empty( $_POST['m3_noir_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['m3_noir_nonce'] ) ), 'm3_noir_form_action' ) ) {
		return;
	}

	// Honeypot trap.
	if ( ! empty( $_POST['m3_office_telex'] ) ) {
		return;
	}

	$name    = isset( $_POST['m3_name'] ) ? sanitize_text_field( wp_unslash( $_POST['m3_name'] ) ) : '';
	$email   = isset( $_POST['m3_email'] ) ? sanitize_email( wp_unslash( $_POST['m3_email'] ) ) : '';
	$scope   = isset( $_POST['m3_scope'] ) ? sanitize_text_field( wp_unslash( $_POST['m3_scope'] ) ) : '';
	$budget  = isset( $_POST['m3_budget'] ) ? sanitize_text_field( wp_unslash( $_POST['m3_budget'] ) ) : '';
	$message = isset( $_POST['m3_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['m3_message'] ) ) : '';

	if ( is_email( $email ) ) {
		$recipient = get_theme_mod( 'm3_noir_email', get_option( 'admin_email' ) );
		if ( ! is_email( $recipient ) ) {
			$recipient = get_option( 'admin_email' );
		}

		$subject = ( 'editorial_dispatch' === $form_type )
			? sprintf( '[MILEYM3DIA Dispatch] New Subscriber: %s', $email )
			: sprintf( '[MILEYM3DIA Studio Inquiry] %s — %s', $name ? $name : $email, $scope ? $scope : 'Commission' );

		$body  = "Name: {$name}\nEmail: {$email}\n";
		if ( $scope ) {
			$body .= "Discipline: {$scope}\n";
		}
		if ( $budget ) {
			$body .= "Estimated Scope: {$budget}\n";
		}
		if ( $message ) {
			$body .= "\nNotes:\n{$message}\n";
		}

		wp_mail( $recipient, $subject, $body, array( 'Reply-To: ' . $email ) );
	}

	if ( 'editorial_dispatch' === $form_type ) {
		$referer     = wp_get_referer();
		$base_target = $referer ? $referer : home_url( '/' );
		$redirect_to = add_query_arg( 'dispatch', 'subscribed', $base_target ) . '#editorial-cta';
	} else {
		$redirect_to = m3_noir_page_url( 'contact', array( 'inquiry' => 'received' ) );
	}

	wp_safe_redirect( $redirect_to );
	exit;
}
add_action( 'template_redirect', 'm3_noir_handle_forms' );

/**
 * Idempotent onboarding: creates pages, assigns templates, creates native WP Nav Menu
 * using Page Object IDs (zero hardcoded URLs), seeds Tool Directory, Portfolio, and Journal
 * entries once, and flushes rewrite rules.
 */
function m3_noir_seed_site() {
	if ( get_option( 'm3_noir_seeded_v1' ) ) {
		return;
	}

	m3_noir_register_content_types();

	$pages_blueprint = array(
		'home'      => array(
			'title'    => 'Home',
			'template' => '',
			'content'  => '',
		),
		'directory' => array(
			'title'    => 'Tool Index',
			'template' => 'page-directory.php',
			'content'  => '<p>Field-tested creative utilities, color LUTs, WordPress scaffolding tools, and production templates curated by MILEYM3DIA.</p>',
		),
		'services'  => array(
			'title'    => 'Services',
			'template' => 'page-services.php',
			'content'  => '<p>Visual identity systems, custom WordPress engineering, commercial cinematography, and original sound design.</p>',
		),
		'portfolio' => array(
			'title'    => 'Portfolio',
			'template' => 'page-portfolio.php',
			'content'  => '<p>Selected studio commissions across film, bespoke WordPress platforms, and brand systems.</p>',
		),
		'about'     => array(
			'title'    => 'Studio',
			'template' => 'page-about.php',
			'content'  => '<p>MILEYM3DIA is an independent creative media studio and digital engineering practice uniting film, web architecture, and curated creator tools.</p>',
		),
		'journal'   => array(
			'title'    => 'Journal',
			'template' => '',
			'content'  => '',
		),
		'contact'   => array(
			'title'    => 'Contact',
			'template' => 'page-contact.php',
			'content'  => '<p>Commission a studio sprint, request a production quote, or submit a utility to our curated index.</p>',
		),
	);

	$page_ids = array();

	foreach ( $pages_blueprint as $slug => $cfg ) {
		$existing = get_page_by_path( $slug );
		if ( $existing instanceof WP_Post ) {
			$pid = (int) $existing->ID;
		} else {
			$pid = (int) wp_insert_post(
				array(
					'post_type'    => 'page',
					'post_status'  => 'publish',
					'post_name'    => $slug,
					'post_title'   => $cfg['title'],
					'post_content' => $cfg['content'],
				)
			);
		}

		if ( $pid > 0 ) {
			$page_ids[ $slug ] = $pid;
			if ( ! empty( $cfg['template'] ) ) {
				update_post_meta( $pid, '_wp_page_template', $cfg['template'] );
			}
		}
	}

	if ( ! empty( $page_ids['home'] ) && ! empty( $page_ids['journal'] ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $page_ids['home'] );
		update_option( 'page_for_posts', $page_ids['journal'] );
	}

	// Create real WordPress Navigation Menu bound to Page Object IDs.
	$menu_name = 'MILEYM3DIA Editorial Menu';
	$menu_obj  = wp_get_nav_menu_object( $menu_name );
	$menu_id   = $menu_obj ? (int) $menu_obj->term_id : (int) wp_create_nav_menu( $menu_name );

	if ( $menu_id > 0 && ! is_wp_error( $menu_id ) ) {
		$items = wp_get_nav_menu_items( $menu_id );
		if ( empty( $items ) ) {
			$pos = 1;
			foreach ( array( 'home', 'directory', 'services', 'portfolio', 'about', 'journal', 'contact' ) as $slug ) {
				if ( empty( $page_ids[ $slug ] ) ) {
					continue;
				}
				wp_update_nav_menu_item(
					$menu_id,
					0,
					array(
						'menu-item-title'     => $pages_blueprint[ $slug ]['title'],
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

	// Move default untouched "Hello world!" aside so Journal starts with 3 balanced essays.
	$hello = get_page_by_path( 'hello-world', OBJECT, 'post' );
	if ( $hello instanceof WP_Post && 'Hello world!' === $hello->post_title ) {
		wp_update_post(
			array(
				'ID'          => $hello->ID,
				'post_status' => 'draft',
			)
		);
	}

	// Seed 6 Curated Tool Directory Cards (matches Section B of Editorial Noir Design System).
	$existing_tools = get_posts(
		array(
			'post_type'      => 'm3_tool',
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			'fields'         => 'ids',
		)
	);

	if ( empty( $existing_tools ) ) {
		$tools = array(
			array(
				'code'    => 'T01',
				'title'   => 'TypeScale Modular',
				'cat'     => 'Design',
				'badge'   => 'badge-curated',
				'meta'    => 'FREE · WEB APP',
				'excerpt' => 'Fluid CSS clamp() calculator with live editorial grid preview and one-click WordPress theme.json export.',
			),
			array(
				'code'    => 'T02',
				'title'   => 'BlockForge CLI',
				'cat'     => 'Engineering',
				'badge'   => 'badge-verified',
				'meta'    => 'OPEN SOURCE · CLI',
				'excerpt' => 'Dependency-lean scaffolding utility for custom WordPress hybrid themes, dynamic permalinks, and block patterns.',
			),
			array(
				'code'    => 'T03',
				'title'   => '500T Noir LUT & Grain Kit',
				'cat'     => 'Media',
				'badge'   => 'badge-editorial',
				'meta'    => '12 .CUBE LUTS · 4K',
				'excerpt' => 'Warm smoked-obsidian film emulation LUTs and perceptual 35mm grain scans calibrated for Resolve and Premiere.',
			),
			array(
				'code'    => 'T04',
				'title'   => 'Contrast Ledger',
				'cat'     => 'Design',
				'badge'   => 'badge-curated',
				'meta'    => 'OPEN · FIGMA & WEB',
				'excerpt' => 'WCAG AAA & APCA contrast matrix builder tailored for dual-mode dark obsidian and warm newsprint palettes.',
			),
			array(
				'code'    => 'T05',
				'title'   => 'IndexSearch Instant',
				'cat'     => 'Engineering',
				'badge'   => 'badge-verified',
				'meta'    => 'MIT · VANILLA JS',
				'excerpt' => 'Client-side taxonomy filter and instant search module under 4KB gzipped for curated WordPress directories.',
			),
			array(
				'code'    => 'T06',
				'title'   => 'Studio Stem & Foley Vault',
				'cat'     => 'Media',
				'badge'   => 'badge-editorial',
				'meta'    => '24-BIT WAV · 48KHZ',
				'excerpt' => 'Tactile analog transitions, warm sub-drops, and room-tone beds engineered for brand films and video essays.',
			),
		);

		foreach ( $tools as $tool ) {
			$tid = wp_insert_post(
				array(
					'post_type'    => 'm3_tool',
					'post_status'  => 'publish',
					'post_title'   => $tool['title'],
					'post_excerpt' => $tool['excerpt'],
					'post_content' => '<p>' . esc_html( $tool['excerpt'] ) . '</p>',
				)
			);

			if ( $tid && ! is_wp_error( $tid ) ) {
				$t_term = term_exists( $tool['cat'], 'tool_category' );
				if ( ! $t_term ) {
					$t_term = wp_insert_term( $tool['cat'], 'tool_category' );
				}
				if ( ! is_wp_error( $t_term ) && isset( $t_term['term_id'] ) ) {
					wp_set_object_terms( $tid, array( (int) $t_term['term_id'] ), 'tool_category' );
				}
				update_post_meta( $tid, '_m3_tool_code', $tool['code'] );
				update_post_meta( $tid, '_m3_tool_badge_style', $tool['badge'] );
				update_post_meta( $tid, '_m3_tool_spec', $tool['meta'] );
			}
		}
	}

	// Seed 6 Portfolio Case Studies.
	$existing_work = get_posts(
		array(
			'post_type'      => 'm3_work',
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			'fields'         => 'ids',
		)
	);

	if ( empty( $existing_work ) ) {
		$works = array(
			array(
				'title'   => 'Monolith Press — Editorial Flagship & Directory',
				'disc'    => 'WordPress & Systems',
				'photo'   => 'card-web.jpg',
				'spec'    => 'Custom WP Theme · 99 CWV',
				'excerpt' => 'Warm dark-mode publication and searchable 300-entry design index engineered natively on WordPress.',
			),
			array(
				'title'   => 'Kinetica — Anamorphic Brand Film & Original Score',
				'disc'    => 'Film & Direction',
				'photo'   => 'hero-cinema.jpg',
				'spec'    => '4K Cinema · Custom Score',
				'excerpt' => 'Principal cinematography, warm tungsten color grade, and analog synth score for a flagship hardware reveal.',
			),
			array(
				'title'   => 'Aether Audio — Acoustic Studio Identity & Launch',
				'disc'    => 'Sound & Identity',
				'photo'   => 'card-music.jpg',
				'spec'    => 'Identity · Audio Branding',
				'excerpt' => 'Sonic logo stems, tactile packaging typography, and high-conversion product showcase.',
			),
			array(
				'title'   => 'Vellum & Co. — Multi-Mode Design System',
				'disc'    => 'Brand & Systems',
				'photo'   => 'card-branding.jpg',
				'spec'    => 'Token System · Print & Web',
				'excerpt' => 'Cohesive Noir-and-Paper brand architecture spanning physical monographs and block editor templates.',
			),
			array(
				'title'   => 'Fieldhouse Documentary — Post & Dolby Mix',
				'disc'    => 'Film & Direction',
				'photo'   => 'hero-cinema.jpg',
				'spec'    => 'Editorial Cut · Sound Mix',
				'excerpt' => 'Long-form documentary finishing, custom foley design, and multi-format theatrical & social deliverables.',
			),
			array(
				'title'   => 'Foundry Commons — Open-Source Type Specimens',
				'disc'    => 'WordPress & Systems',
				'photo'   => 'card-web.jpg',
				'spec'    => 'Interactive Specimen Hub',
				'excerpt' => 'Self-hosted WOFF2 variable font tester and instant licensing storefront built on clean PHP templates.',
			),
		);

		foreach ( $works as $w ) {
			$wid = wp_insert_post(
				array(
					'post_type'    => 'm3_work',
					'post_status'  => 'publish',
					'post_title'   => $w['title'],
					'post_excerpt' => $w['excerpt'],
					'post_content' => '<p>' . esc_html( $w['excerpt'] ) . '</p>',
				)
			);

			if ( $wid && ! is_wp_error( $wid ) ) {
				$w_term = term_exists( $w['disc'], 'work_discipline' );
				if ( ! $w_term ) {
					$w_term = wp_insert_term( $w['disc'], 'work_discipline' );
				}
				if ( ! is_wp_error( $w_term ) && isset( $w_term['term_id'] ) ) {
					wp_set_object_terms( $wid, array( (int) $w_term['term_id'] ), 'work_discipline' );
				}
				update_post_meta( $wid, '_m3_noir_photo', $w['photo'] );
				update_post_meta( $wid, '_m3_work_spec', $w['spec'] );
			}
		}
	}

	// Seed 3 Editorial Journal Essays (matches Section D of Editorial Noir Design System).
	$existing_posts = get_posts(
		array(
			'post_type'      => 'post',
			'post_status'    => 'publish',
			'posts_per_page' => 3,
			'fields'         => 'ids',
		)
	);

	if ( count( $existing_posts ) < 3 ) {
		$essays = array(
			array(
				'slug'     => 'designing-dark-interfaces-that-read-like-warm-print',
				'title'    => 'Designing Dark Interfaces That Read Like Warm Print',
				'category' => 'Design Systems',
				'read'     => '6 MIN READ',
				'photo'    => 'card-branding.jpg',
				'excerpt'  => 'Moving past sterile blue-black dashboards with smoked-obsidian neutrals, warm ivory ink, and editorial serif counterpoints.',
				'content'  => '<p>Cold pure-black interfaces fatigue the eye because unnatural cyan undertones clash with long-form reading. Shifting the canvas to warm Smoked Obsidian (#0E0E0C) and pairing Space Grotesk headings with Warm Ivory (#F3EFE6) body type creates the calm authority of fine print.</p><h2>Why Warm Contrast Bands Matter</h2><p>Punctuating a dark scroll with a Newsprint Alabaster (#F2ECE1) call-to-action band resets visual attention naturally without resorting to garish neon.</p>',
			),
			array(
				'slug'     => 'mapping-css-custom-properties-into-wordpress-theme-json',
				'title'    => 'Mapping CSS Custom Properties Directly Into WordPress theme.json',
				'category' => 'WordPress Craft',
				'read'     => '8 MIN READ',
				'photo'    => 'card-web.jpg',
				'excerpt'  => 'A disciplined token handoff workflow from static art-direction boards to resilient, zero-hardlink WordPress themes.',
				'content'  => '<p>A WordPress theme should never break when an editor renames a page slug or switches permalink settings. Resolving internal routes through template metadata and native page IDs keeps navigation bulletproof from local staging to production.</p>',
			),
			array(
				'slug'     => 'cinematography-and-tactile-sound-for-brand-flagships',
				'title'    => 'Pairing Anamorphic Lighting With Tactile Brand Sound Design',
				'category' => 'Film & Sound',
				'read'     => '5 MIN READ',
				'photo'    => 'hero-cinema.jpg',
				'excerpt'  => 'How intentional negative fill, tungsten practicals, and custom foley stems give studio films unmistakable weight.',
				'content'  => '<p>Great studio reels leave space for typography and breath. Shaping warm practical light against deep negative fill gives hero frames natural depth while keeping overlaid editorial headlines effortlessly legible.</p>',
			),
		);

		foreach ( $essays as $essay ) {
			if ( get_page_by_path( $essay['slug'], OBJECT, 'post' ) ) {
				continue;
			}
			$pid = wp_insert_post(
				array(
					'post_type'    => 'post',
					'post_status'  => 'publish',
					'post_name'    => $essay['slug'],
					'post_title'   => $essay['title'],
					'post_excerpt' => $essay['excerpt'],
					'post_content' => $essay['content'],
				)
			);

			if ( $pid && ! is_wp_error( $pid ) ) {
				$cat_term = term_exists( $essay['category'], 'category' );
				if ( ! $cat_term ) {
					$cat_term = wp_insert_term( $essay['category'], 'category' );
				}
				if ( ! is_wp_error( $cat_term ) && isset( $cat_term['term_id'] ) ) {
					wp_set_object_terms( $pid, array( (int) $cat_term['term_id'] ), 'category' );
				}
				update_post_meta( $pid, '_m3_noir_photo', $essay['photo'] );
				update_post_meta( $pid, '_m3_read_time', $essay['read'] );
			}
		}
	}

	flush_rewrite_rules();
	update_option( 'm3_noir_seeded_v1', 1 );
}
add_action( 'after_switch_theme', 'm3_noir_seed_site' );
add_action( 'init', 'm3_noir_seed_site', 20 );

/**
 * Flush CPT rewrite rules (/tool/* and /work/*) automatically whenever the theme is activated.
 */
function m3_noir_flush_rewrites_on_switch() {
	m3_noir_register_content_types();
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'm3_noir_flush_rewrites_on_switch', 30 );
