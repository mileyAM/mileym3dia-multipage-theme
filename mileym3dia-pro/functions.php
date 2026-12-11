<?php
/**
 * MILEYM3DIA Pro — Theme Functions & Dynamic Permalink Architecture
 *
 * Zero hardcoded URLs: every internal route resolves dynamically through
 * WordPress page IDs, assigned templates, and get_permalink().
 *
 * @package mileym3dia-pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'M3_PRO_VERSION', '4.1.0' );

require_once get_theme_file_path( 'inc/customizer.php' );

/**
 * Set up theme defaults and register WordPress features.
 */
function m3_pro_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'customize-selective-refresh-widgets' );

	add_theme_support(
		'custom-logo',
		array(
			'height'      => 140,
			'width'       => 200,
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
			'primary'          => __( 'Primary Studio Navigation', 'mileym3dia-pro' ),
			'footer_quick'     => __( 'Footer — Quick Links', 'mileym3dia-pro' ),
			'footer_services'  => __( 'Footer — Services Links', 'mileym3dia-pro' ),
			'footer_resources' => __( 'Footer — Creator Resources', 'mileym3dia-pro' ),
		)
	);
}
add_action( 'after_setup_theme', 'm3_pro_setup' );

/**
 * Register Blog Sidebar widget area.
 */
function m3_pro_widgets_init() {
	register_sidebar(
		array(
			'name'          => __( 'Blog Sidebar', 'mileym3dia-pro' ),
			'id'            => 'blog-sidebar',
			'description'   => __( 'Appears alongside the Blog index, category archives, and single blog posts. Leave empty to display the built-in MILEYM3DIA Studio widgets.', 'mileym3dia-pro' ),
			'before_widget' => '<section id="%1$s" class="m3-widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h3 class="m3-widget-title">',
			'after_title'   => '</h3>',
		)
	);
}
add_action( 'widgets_init', 'm3_pro_widgets_init' );

/**
 * Enqueue theme stylesheet, Customizer dynamic CSS variables, and navigation script.
 */
function m3_pro_enqueue_assets() {
	$style_path = get_theme_file_path( 'style.css' );
	$style_ver  = file_exists( $style_path ) ? (string) filemtime( $style_path ) : M3_PRO_VERSION;

	wp_enqueue_style(
		'mileym3dia-pro-style',
		get_stylesheet_uri(),
		array(),
		$style_ver
	);

	$logo_height = max( 24, min( 72, absint( get_theme_mod( 'm3_logo_height', 38 ) ) ) );
	wp_add_inline_style(
		'mileym3dia-pro-style',
		':root { --m3-logo-height: ' . $logo_height . 'px; }'
	);

	$script_path = get_theme_file_path( 'assets/js/navigation.js' );
	$script_ver  = file_exists( $script_path ) ? (string) filemtime( $script_path ) : M3_PRO_VERSION;

	wp_enqueue_script(
		'mileym3dia-pro-navigation',
		get_theme_file_uri( 'assets/js/navigation.js' ),
		array(),
		$script_ver,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'm3_pro_enqueue_assets' );

/**
 * Register Portfolio and Creator Resource Custom Post Types & Taxonomies.
 */
function m3_pro_register_content_types() {
	register_post_type(
		'm3_portfolio',
		array(
			'labels'       => array(
				'name'          => __( 'Portfolio', 'mileym3dia-pro' ),
				'singular_name' => __( 'Project', 'mileym3dia-pro' ),
				'add_new_item'  => __( 'Add New Project', 'mileym3dia-pro' ),
				'edit_item'     => __( 'Edit Project', 'mileym3dia-pro' ),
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
		'project_type',
		array( 'm3_portfolio' ),
		array(
			'labels'       => array(
				'name'          => __( 'Project Types', 'mileym3dia-pro' ),
				'singular_name' => __( 'Project Type', 'mileym3dia-pro' ),
			),
			'public'       => true,
			'hierarchical' => true,
			'show_in_rest' => true,
		)
	);

	register_post_type(
		'm3_resource',
		array(
			'labels'       => array(
				'name'          => __( 'Creator Resources', 'mileym3dia-pro' ),
				'singular_name' => __( 'Resource', 'mileym3dia-pro' ),
				'add_new_item'  => __( 'Add New Resource', 'mileym3dia-pro' ),
				'edit_item'     => __( 'Edit Resource', 'mileym3dia-pro' ),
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
		'resource_type',
		array( 'm3_resource' ),
		array(
			'labels'       => array(
				'name'          => __( 'Resource Categories', 'mileym3dia-pro' ),
				'singular_name' => __( 'Resource Category', 'mileym3dia-pro' ),
			),
			'public'       => true,
			'hierarchical' => true,
			'show_in_rest' => true,
		)
	);
}
add_action( 'init', 'm3_pro_register_content_types' );

/**
 * Register clean WordPress Admin Meta Boxes for Creator Resources and Portfolio Projects
 * so every download link, badge, spec, price, and client detail is editable in WP Admin.
 */
function m3_pro_register_meta_boxes() {
	add_meta_box(
		'm3_resource_details_box',
		__( 'Resource Download, Specs & Pricing', 'mileym3dia-pro' ),
		'm3_pro_render_resource_meta_box',
		'm3_resource',
		'normal',
		'high'
	);

	add_meta_box(
		'm3_portfolio_details_box',
		__( 'Project Specs & External Link', 'mileym3dia-pro' ),
		'm3_pro_render_portfolio_meta_box',
		'm3_portfolio',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'm3_pro_register_meta_boxes' );

/**
 * Render Creator Resource meta box fields in WP Admin.
 *
 * @param WP_Post $post Current resource post object.
 */
function m3_pro_render_resource_meta_box( $post ) {
	wp_nonce_field( 'm3_pro_save_resource_meta', 'm3_pro_resource_meta_nonce' );

	$badge   = get_post_meta( $post->ID, '_m3_resource_badge', true );
	$format  = get_post_meta( $post->ID, '_m3_resource_format', true );
	$compat  = get_post_meta( $post->ID, '_m3_resource_compat', true );
	$price   = get_post_meta( $post->ID, '_m3_resource_price', true );
	$dl_url  = get_post_meta( $post->ID, '_m3_resource_download_url', true );
	$btn_lbl = get_post_meta( $post->ID, '_m3_resource_btn_label', true );
	?>
	<p>
		<label for="m3_resource_badge"><strong><?php esc_html_e( 'Card Badge (e.g. Free Download, Motion Kit)', 'mileym3dia-pro' ); ?></strong></label><br />
		<input type="text" id="m3_resource_badge" name="m3_resource_badge" value="<?php echo esc_attr( $badge ); ?>" class="regular-text" />
	</p>
	<p>
		<label for="m3_resource_format"><strong><?php esc_html_e( 'File Format & Summary (e.g. 12 .CUBE LUTs · Resolve & Premiere)', 'mileym3dia-pro' ); ?></strong></label><br />
		<input type="text" id="m3_resource_format" name="m3_resource_format" value="<?php echo esc_attr( $format ); ?>" class="large-text" />
	</p>
	<p>
		<label for="m3_resource_compat"><strong><?php esc_html_e( 'Software Compatibility (e.g. DaVinci Resolve, Premiere Pro, Final Cut Pro)', 'mileym3dia-pro' ); ?></strong></label><br />
		<input type="text" id="m3_resource_compat" name="m3_resource_compat" value="<?php echo esc_attr( $compat ); ?>" class="large-text" />
	</p>
	<p>
		<label for="m3_resource_price"><strong><?php esc_html_e( 'Price / License Label (e.g. Free · Commercial & Personal Use, or $19)', 'mileym3dia-pro' ); ?></strong></label><br />
		<input type="text" id="m3_resource_price" name="m3_resource_price" value="<?php echo esc_attr( $price ); ?>" class="regular-text" />
	</p>
	<p>
		<label for="m3_resource_download_url"><strong><?php esc_html_e( 'Direct Download / Checkout URL (Media Library ZIP, Google Drive, Gumroad, etc.)', 'mileym3dia-pro' ); ?></strong></label><br />
		<input type="url" id="m3_resource_download_url" name="m3_resource_download_url" value="<?php echo esc_attr( $dl_url ); ?>" class="large-text" placeholder="https://..." />
	</p>
	<p>
		<label for="m3_resource_btn_label"><strong><?php esc_html_e( 'Action Button Label (default: Download Resource ↓)', 'mileym3dia-pro' ); ?></strong></label><br />
		<input type="text" id="m3_resource_btn_label" name="m3_resource_btn_label" value="<?php echo esc_attr( $btn_lbl ); ?>" class="regular-text" placeholder="<?php esc_attr_e( 'Download Resource ↓', 'mileym3dia-pro' ); ?>" />
	</p>
	<?php
}

/**
 * Save Creator Resource meta box fields.
 *
 * @param int $post_id Post ID.
 */
function m3_pro_save_resource_meta( $post_id ) {
	if ( ! isset( $_POST['m3_pro_resource_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['m3_pro_resource_meta_nonce'] ) ), 'm3_pro_save_resource_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$text_fields = array(
		'm3_resource_badge'     => '_m3_resource_badge',
		'm3_resource_format'    => '_m3_resource_format',
		'm3_resource_compat'    => '_m3_resource_compat',
		'm3_resource_price'     => '_m3_resource_price',
		'm3_resource_btn_label' => '_m3_resource_btn_label',
	);

	foreach ( $text_fields as $input_key => $meta_key ) {
		if ( isset( $_POST[ $input_key ] ) ) {
			update_post_meta( $post_id, $meta_key, sanitize_text_field( wp_unslash( $_POST[ $input_key ] ) ) );
		}
	}

	if ( isset( $_POST['m3_resource_download_url'] ) ) {
		update_post_meta( $post_id, '_m3_resource_download_url', esc_url_raw( wp_unslash( $_POST['m3_resource_download_url'] ) ) );
	}
}
add_action( 'save_post_m3_resource', 'm3_pro_save_resource_meta' );

/**
 * Render Portfolio Project meta box fields in WP Admin.
 *
 * @param WP_Post $post Current portfolio post object.
 */
function m3_pro_render_portfolio_meta_box( $post ) {
	wp_nonce_field( 'm3_pro_save_portfolio_meta', 'm3_pro_portfolio_meta_nonce' );

	$spec = get_post_meta( $post->ID, '_m3_project_spec', true );
	$url  = get_post_meta( $post->ID, '_m3_project_url', true );
	?>
	<p>
		<label for="m3_project_spec"><strong><?php esc_html_e( 'Production Specs / Subtitle (e.g. 4K Anamorphic · Commercial Directing)', 'mileym3dia-pro' ); ?></strong></label><br />
		<input type="text" id="m3_project_spec" name="m3_project_spec" value="<?php echo esc_attr( $spec ); ?>" class="large-text" />
	</p>
	<p>
		<label for="m3_project_url"><strong><?php esc_html_e( 'External Live Project / Video Link (optional)', 'mileym3dia-pro' ); ?></strong></label><br />
		<input type="url" id="m3_project_url" name="m3_project_url" value="<?php echo esc_attr( $url ); ?>" class="large-text" placeholder="https://..." />
	</p>
	<?php
}

/**
 * Save Portfolio Project meta box fields.
 *
 * @param int $post_id Post ID.
 */
function m3_pro_save_portfolio_meta( $post_id ) {
	if ( ! isset( $_POST['m3_pro_portfolio_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['m3_pro_portfolio_meta_nonce'] ) ), 'm3_pro_save_portfolio_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	if ( isset( $_POST['m3_project_spec'] ) ) {
		update_post_meta( $post_id, '_m3_project_spec', sanitize_text_field( wp_unslash( $_POST['m3_project_spec'] ) ) );
	}
	if ( isset( $_POST['m3_project_url'] ) ) {
		update_post_meta( $post_id, '_m3_project_url', esc_url_raw( wp_unslash( $_POST['m3_project_url'] ) ) );
	}
}
add_action( 'save_post_m3_portfolio', 'm3_pro_save_portfolio_meta' );

/**
 * Return child-theme-safe asset URI inside /assets/.
 *
 * @param string $relative_path Path relative to assets/.
 * @return string
 */
function m3_pro_asset_url( $relative_path ) {
	return get_theme_file_uri( 'assets/' . ltrim( $relative_path, '/' ) );
}

/**
 * Return standalone M3 logo URL (respects WordPress Custom Logo in Site Identity if uploaded).
 *
 * @return string
 */
function m3_pro_logo_url() {
	$custom_logo_id = (int) get_theme_mod( 'custom_logo' );
	if ( $custom_logo_id > 0 ) {
		$custom_url = wp_get_attachment_image_url( $custom_logo_id, 'full' );
		if ( $custom_url ) {
			return $custom_url;
		}
	}
	return m3_pro_asset_url( 'images/m3-mark.png' );
}

/**
 * Render the header/footer brand link: standalone M3 logo mark by default,
 * plus optional MILEYM3DIA wordmark (white letters with ONLY the 3 in red) if enabled in Customizer.
 *
 * @param string $extra_class Optional extra class on the anchor.
 */
function m3_pro_render_brand( $extra_class = '' ) {
	$logo_src      = m3_pro_logo_url();
	$show_wordmark = (bool) get_theme_mod( 'm3_show_wordmark', false );
	$classes       = trim( 'm3-brand ' . $extra_class );
	?>
	<a class="<?php echo esc_attr( $classes ); ?>" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
		<img
			class="m3-logo-mark"
			src="<?php echo esc_url( $logo_src ); ?>"
			alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>"
		/>
		<?php if ( $show_wordmark ) : ?>
			<span class="m3-wordmark">MILEYM<span class="m3-red-3">3</span>DIA</span>
		<?php endif; ?>
	</a>
	<?php
}

/**
 * Escape plain text and style every brand occurrence of MILEYM3DIA so the entire
 * word is white (#FFFFFF) EXCEPT the '3', which is Studio Red (#EE242B).
 * Leaves email addresses and domain names (e.g. hello@mileym3dia.com) untouched.
 *
 * @param string $text Raw plain text.
 * @return string Safe HTML with styled MILEYM3DIA wordmark spans.
 */
function m3_pro_brand_text( $text ) {
	$escaped = esc_html( (string) $text );
	return (string) preg_replace(
		'/(?<![@.\w])MILEYM3DIA(?![.\-\w])/i',
		'<span class="m3-brand-inline">MILEYM<span class="m3-red-3">3</span>DIA</span>',
		$escaped
	);
}

/**
 * Filter post/page HTML content so any MILEYM3DIA text node renders white with ONLY the '3' in red,
 * without touching HTML tags, attributes, emails, or URLs.
 *
 * @param string $html Rendered HTML content.
 * @return string
 */
function m3_pro_filter_brand_html( $html ) {
	if ( empty( $html ) || false === stripos( $html, 'MILEYM3DIA' ) ) {
		return $html;
	}

	$chunks    = wp_html_split( $html );
	$in_ignore = false;

	foreach ( $chunks as $index => $chunk ) {
		if ( '' === $chunk ) {
			continue;
		}
		if ( '<' === $chunk[0] ) {
			if ( preg_match( '#^<(script|style|textarea|code|pre)\b#i', $chunk ) ) {
				$in_ignore = true;
			} elseif ( preg_match( '#^</(script|style|textarea|code|pre)>#i', $chunk ) ) {
				$in_ignore = false;
			}
			continue;
		}
		if ( $in_ignore ) {
			continue;
		}

		$chunks[ $index ] = (string) preg_replace(
			'/(?<![@.\w])MILEYM3DIA(?![.\-\w])/i',
			'<span class="m3-brand-inline">MILEYM<span class="m3-red-3">3</span>DIA</span>',
			$chunk
		);
	}

	return implode( '', $chunks );
}
add_filter( 'the_content', 'm3_pro_filter_brand_html', 20 );
add_filter( 'the_excerpt', 'm3_pro_filter_brand_html', 20 );

/**
 * Return harmonized banner URL for slots 1-4 (respects Customizer image overrides).
 *
 * @param int $slot Banner slot number (1, 2, 3, or 4).
 * @return string
 */
function m3_pro_banner_url( $slot ) {
	$slot     = (int) $slot;
	$override = get_theme_mod( 'm3_banner_' . $slot . '_image', '' );
	if ( ! empty( $override ) ) {
		return $override;
	}

	$defaults = array(
		1 => 'images/banner-1-red.jpg',
		2 => 'images/banner-2-recolored-red.jpg',
		3 => 'images/banner-3-volt.jpg',
		4 => 'images/banner-4-blue.jpg',
	);

	$file = isset( $defaults[ $slot ] ) ? $defaults[ $slot ] : $defaults[1];
	return m3_pro_asset_url( $file );
}

/**
 * Resolve a logical studio page key to its live WordPress Page ID (0 if not found).
 * Never relies on hardcoded URLs — works with Plain Permalinks, Pretty Permalinks,
 * subdirectory installs, and user-renamed slugs.
 *
 * @param string $key Logical key ('home', 'about', 'services', 'portfolio', 'resources', 'creator-hub', 'blog', 'contact').
 * @return int
 */
function m3_pro_page_id( $key ) {
	static $cache = array();

	$key = sanitize_key( $key );
	if ( isset( $cache[ $key ] ) ) {
		return $cache[ $key ];
	}

	if ( 'home' === $key ) {
		$front_id      = (int) get_option( 'page_on_front' );
		$cache[ $key ] = $front_id;
		return $front_id;
	}

	if ( 'blog' === $key ) {
		$posts_id = (int) get_option( 'page_for_posts' );
		if ( $posts_id > 0 && 'publish' === get_post_status( $posts_id ) ) {
			$cache[ $key ] = $posts_id;
			return $posts_id;
		}
		$blog_page = get_page_by_path( 'blog' );
		if ( $blog_page instanceof WP_Post && 'publish' === $blog_page->post_status ) {
			$cache[ $key ] = (int) $blog_page->ID;
			return $cache[ $key ];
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
 * Dynamically resolve any studio route via WordPress get_permalink().
 * Zero hardcoded '/slug/' links anywhere in the theme.
 *
 * @param string $key        Logical page key.
 * @param array  $query_args Optional query arguments appended via add_query_arg().
 * @return string
 */
function m3_pro_page_url( $key, $query_args = array() ) {
	if ( 'home' === $key ) {
		$url = home_url( '/' );
	} elseif ( 'blog' === $key ) {
		$blog_id = m3_pro_page_id( 'blog' );
		if ( $blog_id > 0 ) {
			$url = get_permalink( $blog_id );
		} else {
			$archive = get_post_type_archive_link( 'post' );
			$url     = $archive ? $archive : home_url( '/' );
		}
	} else {
		$page_id = m3_pro_page_id( $key );
		$url     = $page_id > 0 ? get_permalink( $page_id ) : home_url( '/' );
	}

	if ( ! empty( $query_args ) && is_array( $query_args ) ) {
		$url = add_query_arg( $query_args, $url );
	}

	return $url;
}

/**
 * Determine the active color-harmony zone class for the current WordPress request.
 *
 * @return string One of 'zone-red', 'zone-volt', or 'zone-blue'.
 */
function m3_pro_active_zone() {
	if ( is_page_template( 'page-resources.php' ) || is_page_template( 'page-creator-hub.php' ) || is_singular( 'm3_resource' ) || is_tax( 'resource_type' ) ) {
		return 'zone-volt';
	}

	if ( is_page_template( 'page-services.php' ) || is_page_template( 'page-contact.php' ) || is_home() || is_category() || is_tag() || is_search() || is_singular( 'post' ) ) {
		return 'zone-blue';
	}

	if ( is_page( array( 'resources', 'creator-hub' ) ) ) {
		return 'zone-volt';
	}

	if ( is_page( array( 'services', 'contact', 'blog' ) ) ) {
		return 'zone-blue';
	}

	return 'zone-red';
}

/**
 * Add the active zone class to <body> so header underlines, focus states,
 * and subpage accents harmonize automatically.
 *
 * @param string[] $classes Existing body classes.
 * @return string[]
 */
function m3_pro_body_classes( $classes ) {
	$classes[] = 'm3-pro-theme';
	$classes[] = m3_pro_active_zone();
	return $classes;
}
add_filter( 'body_class', 'm3_pro_body_classes' );

/**
 * Return the active Blog Sidebar position ('right', 'left', or 'none').
 *
 * @param bool $is_single_post Whether checking for a single blog post view.
 * @return string
 */
function m3_pro_blog_sidebar_layout( $is_single_post = false ) {
	if ( $is_single_post && ! get_theme_mod( 'm3_single_post_sidebar', true ) ) {
		return 'none';
	}
	$pos = get_theme_mod( 'm3_blog_sidebar_position', 'right' );
	return in_array( $pos, array( 'right', 'left', 'none' ), true ) ? $pos : 'right';
}

/**
 * Return card thumbnail URL — uses WordPress Featured Image first, then post meta
 * studio photo, then cycles cleanly through the 4 bundled dark-studio photographs.
 *
 * @param int $post_id        Post ID.
 * @param int $fallback_index 0-based loop index for balanced fallback photography.
 * @return string
 */
function m3_pro_card_image_url( $post_id = 0, $fallback_index = 0 ) {
	if ( $post_id > 0 && has_post_thumbnail( $post_id ) ) {
		$thumb = get_the_post_thumbnail_url( $post_id, 'large' );
		if ( $thumb ) {
			return $thumb;
		}
	}

	if ( $post_id > 0 ) {
		$demo_photo = get_post_meta( $post_id, '_m3_studio_photo', true );
		if ( ! empty( $demo_photo ) ) {
			return m3_pro_asset_url( 'images/' . sanitize_file_name( $demo_photo ) );
		}
	}

	$pool = array(
		'images/hero-cinema.jpg',
		'images/card-web.jpg',
		'images/card-music.jpg',
		'images/card-branding.jpg',
	);

	$slot = absint( $fallback_index ) % count( $pool );
	return m3_pro_asset_url( $pool[ $slot ] );
}

/**
 * Dynamic fallback navigation if the site owner unassigns the Primary Menu in WP Admin.
 */
function m3_pro_fallback_primary_menu() {
	$items = array(
		'home'        => __( 'Home', 'mileym3dia-pro' ),
		'about'       => __( 'About', 'mileym3dia-pro' ),
		'services'    => __( 'Services', 'mileym3dia-pro' ),
		'portfolio'   => __( 'Portfolio', 'mileym3dia-pro' ),
		'resources'   => __( 'Resources', 'mileym3dia-pro' ),
		'creator-hub' => __( 'Creator Hub', 'mileym3dia-pro' ),
		'blog'        => __( 'Blog', 'mileym3dia-pro' ),
		'contact'     => __( 'Contact', 'mileym3dia-pro' ),
	);

	echo '<ul>';
	foreach ( $items as $key => $label ) {
		$url       = m3_pro_page_url( $key );
		$target_id = m3_pro_page_id( $key );
		$is_active = false;

		if ( 'home' === $key && is_front_page() ) {
			$is_active = true;
		} elseif ( 'blog' === $key && ( is_home() || is_singular( 'post' ) || is_category() || is_tag() ) ) {
			$is_active = true;
		} elseif ( 'resources' === $key && ( is_singular( 'm3_resource' ) || is_tax( 'resource_type' ) ) ) {
			$is_active = true;
		} elseif ( 'portfolio' === $key && ( is_singular( 'm3_portfolio' ) || is_tax( 'project_type' ) ) ) {
			$is_active = true;
		} elseif ( $target_id > 0 && is_page( $target_id ) ) {
			$is_active = true;
		}

		$class_attr = $is_active ? ' class="current-menu-item"' : '';
		printf(
			'<li%1$s><a href="%2$s">%3$s</a></li>',
			$class_attr,
			esc_url( $url ),
			esc_html( $label )
		);
	}
	echo '</ul>';
}

/**
 * Ensure active nav highlight also lights up on Single Resource & Single Blog Post views
 * when using a real WordPress Navigation Menu.
 *
 * @param string[] $classes Menu item classes.
 * @param WP_Post  $item    Menu item object.
 * @return string[]
 */
function m3_pro_nav_menu_active_classes( $classes, $item ) {
	if ( empty( $item->object_id ) ) {
		return $classes;
	}
	$obj_id = (int) $item->object_id;

	if ( ( is_singular( 'm3_resource' ) || is_tax( 'resource_type' ) ) && $obj_id === m3_pro_page_id( 'resources' ) ) {
		$classes[] = 'current-menu-item';
	} elseif ( ( is_singular( 'm3_portfolio' ) || is_tax( 'project_type' ) ) && $obj_id === m3_pro_page_id( 'portfolio' ) ) {
		$classes[] = 'current-menu-item';
	} elseif ( ( is_singular( 'post' ) || is_category() || is_tag() ) && $obj_id === m3_pro_page_id( 'blog' ) ) {
		$classes[] = 'current-menu-item';
	}

	return $classes;
}
add_filter( 'nav_menu_css_class', 'm3_pro_nav_menu_active_classes', 10, 2 );

/**
 * Handle Project Quote & Creator Vault submissions securely (Nonce + Honeypot).
 */
function m3_pro_handle_forms() {
	if ( 'POST' !== $_SERVER['REQUEST_METHOD'] || empty( $_POST['m3_form_type'] ) ) {
		return;
	}

	$form_type = sanitize_key( wp_unslash( $_POST['m3_form_type'] ) );
	if ( ! in_array( $form_type, array( 'contact_quote', 'creator_vault' ), true ) ) {
		return;
	}

	if ( empty( $_POST['m3_pro_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['m3_pro_nonce'] ) ), 'm3_pro_form_submit' ) ) {
		return;
	}

	// Honeypot field must remain empty.
	if ( ! empty( $_POST['m3_company_fax'] ) ) {
		return;
	}

	$name    = isset( $_POST['m3_name'] ) ? sanitize_text_field( wp_unslash( $_POST['m3_name'] ) ) : '';
	$email   = isset( $_POST['m3_email'] ) ? sanitize_email( wp_unslash( $_POST['m3_email'] ) ) : '';
	$service = isset( $_POST['m3_service'] ) ? sanitize_text_field( wp_unslash( $_POST['m3_service'] ) ) : '';
	$budget  = isset( $_POST['m3_budget'] ) ? sanitize_text_field( wp_unslash( $_POST['m3_budget'] ) ) : '';
	$message = isset( $_POST['m3_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['m3_message'] ) ) : '';

	if ( is_email( $email ) ) {
		$recipient = get_theme_mod( 'm3_studio_email', get_option( 'admin_email' ) );
		if ( ! is_email( $recipient ) ) {
			$recipient = get_option( 'admin_email' );
		}

		$subject = ( 'creator_vault' === $form_type )
			? sprintf( '[MILEYM3DIA Creator Hub] New Vault Signup: %s', $email )
			: sprintf( '[MILEYM3DIA Inquiry] %s — %s', $name ? $name : $email, $service ? $service : 'Studio Project' );

		$body  = "Name: {$name}\n";
		$body .= "Email: {$email}\n";
		if ( $service ) {
			$body .= "Scope / Focus: {$service}\n";
		}
		if ( $budget ) {
			$body .= "Estimated Budget: {$budget}\n";
		}
		if ( $message ) {
			$body .= "\nProject Details:\n{$message}\n";
		}

		$headers = array( 'Reply-To: ' . $email );
		wp_mail( $recipient, $subject, $body, $headers );
	}

	$return_key  = ( 'creator_vault' === $form_type ) ? 'creator-hub' : 'contact';
	$status_flag = ( 'creator_vault' === $form_type ) ? 'joined' : 'sent';
	$redirect_to = m3_pro_page_url( $return_key, array( 'status' => $status_flag ) );

	wp_safe_redirect( $redirect_to );
	exit;
}
add_action( 'template_redirect', 'm3_pro_handle_forms' );

/**
 * Helper to ensure a hierarchical term exists and assign it by integer term_id.
 *
 * @param int    $post_id   Post ID.
 * @param string $term_name Human-readable term name.
 * @param string $taxonomy  Taxonomy slug.
 */
function m3_pro_assign_term_by_name( $post_id, $term_name, $taxonomy ) {
	$existing = term_exists( $term_name, $taxonomy );
	$term_id  = 0;

	if ( is_array( $existing ) && ! empty( $existing['term_id'] ) ) {
		$term_id = (int) $existing['term_id'];
	} elseif ( is_numeric( $existing ) ) {
		$term_id = (int) $existing;
	} else {
		$created = wp_insert_term( $term_name, $taxonomy );
		if ( is_array( $created ) && ! empty( $created['term_id'] ) ) {
			$term_id = (int) $created['term_id'];
		}
	}

	if ( $term_id > 0 ) {
		wp_set_object_terms( $post_id, array( $term_id ), $taxonomy );
	}
}

/**
 * Idempotent theme onboarding: creates core pages, assigns templates, builds a
 * real WordPress Navigation Menu using Page object IDs (zero hardcoded URLs),
 * and seeds balanced starter Portfolio, Resource, and Blog items once.
 */
function m3_pro_seed_site() {
	if ( get_option( 'm3_pro_seeded_v2' ) ) {
		return;
	}

	m3_pro_register_content_types();

	$pages_blueprint = array(
		'home'        => array(
			'title'    => 'Home',
			'template' => '',
			'content'  => '',
		),
		'about'       => array(
			'title'    => 'About',
			'template' => 'page-about.php',
			'content'  => '<p>MILEYM3DIA is a multidisciplinary production studio combining cinematic video, custom WordPress engineering, original music production, and digital creator tools under one roof.</p>',
		),
		'services'    => array(
			'title'    => 'Services',
			'template' => 'page-services.php',
			'content'  => '<p>End-to-end creative direction, commercial video production, high-speed WordPress platforms, sound design, and brand identity systems.</p>',
		),
		'portfolio'   => array(
			'title'    => 'Portfolio',
			'template' => 'page-portfolio.php',
			'content'  => '<p>Selected commercial productions, custom web builds, original scores, and visual identity launches.</p>',
		),
		'resources'   => array(
			'title'    => 'Resources',
			'template' => 'page-resources.php',
			'content'  => '<p>Production-tested LUTs, motion graphics templates, and studio pre-production checklists built by MILEYM3DIA.</p>',
		),
		'creator-hub' => array(
			'title'    => 'Creator Hub',
			'template' => 'page-creator-hub.php',
			'content'  => '<p>Access our creator toolkit, studio workflow drops, and first-project member perks.</p>',
		),
		'blog'        => array(
			'title'    => 'Blog',
			'template' => '',
			'content'  => '',
		),
		'contact'     => array(
			'title'    => 'Contact',
			'template' => 'page-contact.php',
			'content'  => '<p>Tell us about your project timeline, deliverables, and goals. We reply within one business day.</p>',
		),
	);

	$page_ids = array();

	foreach ( $pages_blueprint as $slug => $data ) {
		$existing = get_page_by_path( $slug );
		if ( $existing instanceof WP_Post ) {
			$page_id = (int) $existing->ID;
		} else {
			$page_id = (int) wp_insert_post(
				array(
					'post_type'    => 'page',
					'post_status'  => 'publish',
					'post_name'    => $slug,
					'post_title'   => $data['title'],
					'post_content' => $data['content'],
				)
			);
		}

		if ( $page_id > 0 ) {
			$page_ids[ $slug ] = $page_id;
			if ( ! empty( $data['template'] ) ) {
				update_post_meta( $page_id, '_wp_page_template', $data['template'] );
			}
		}
	}

	if ( ! empty( $page_ids['home'] ) && ! empty( $page_ids['blog'] ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $page_ids['home'] );
		update_option( 'page_for_posts', $page_ids['blog'] );
	}

	// Build a real WordPress Primary Menu bound to Page Object IDs (never raw URLs).
	$menu_name = 'MILEYM3DIA Primary Menu';
	$menu_obj  = wp_get_nav_menu_object( $menu_name );
	$menu_id   = $menu_obj ? (int) $menu_obj->term_id : (int) wp_create_nav_menu( $menu_name );

	if ( $menu_id > 0 && ! is_wp_error( $menu_id ) ) {
		$existing_items = wp_get_nav_menu_items( $menu_id );
		if ( empty( $existing_items ) ) {
			$order = 1;
			foreach ( array( 'home', 'about', 'services', 'portfolio', 'resources', 'creator-hub', 'blog', 'contact' ) as $slug ) {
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
						'menu-item-position'  => $order++,
					)
				);
			}
		}

		$locations = get_theme_mod( 'nav_menu_locations', array() );
		if ( ! is_array( $locations ) ) {
			$locations = array();
		}
		$current_primary = ! empty( $locations['primary'] ) ? wp_get_nav_menu_object( $locations['primary'] ) : false;
		if ( empty( $current_primary ) || ( isset( $current_primary->name ) && 0 === strpos( $current_primary->name, 'MILEYM3DIA ' ) ) ) {
			$locations['primary'] = $menu_id;
			set_theme_mod( 'nav_menu_locations', $locations );
		}
	}

	// Move untouched default "Hello world!" draft aside so the Blog grid starts clean and balanced.
	$hello_post = get_page_by_path( 'hello-world', OBJECT, 'post' );
	if ( $hello_post instanceof WP_Post && 'Hello world!' === $hello_post->post_title ) {
		wp_update_post(
			array(
				'ID'          => $hello_post->ID,
				'post_status' => 'draft',
			)
		);
	}

	// Seed 4 balanced Blog Articles (pairs cleanly in a 2-column main grid next to the Blog Sidebar!).
	$existing_posts = get_posts(
		array(
			'post_type'      => 'post',
			'post_status'    => 'publish',
			'posts_per_page' => 4,
			'fields'         => 'ids',
		)
	);

	if ( count( $existing_posts ) < 4 ) {
		$starter_posts = array(
			array(
				'slug'     => 'how-to-plan-a-commercial-video-shoot',
				'title'    => 'How to Plan a Commercial Video Shoot Without Wasting Budget',
				'category' => 'Video Production',
				'photo'    => 'hero-cinema.jpg',
				'excerpt'  => 'A practical pre-production checklist for shot lists, lighting setups, location sound, and efficient single-day shooting schedules.',
				'content'  => '<p>Strong commercial video rarely comes down to renting a more expensive camera body. It comes from clear pre-production: locked creative direction, realistic lighting turnarounds, and capturing clean audio on set.</p><h2>1. Build the Edit Before Shoot Day</h2><p>Every setup on your call sheet should map directly to a clear story beat—opening hook, visual proof, product detail, and closing call to action.</p><h2>2. Prioritize Lighting Contrast &amp; Sound</h2><p>Shape key and negative fill early, record room tone at every location, and frame simultaneously for 16:9 web and 9:16 social deliverables.</p>',
			),
			array(
				'slug'     => 'designing-fast-dark-mode-wordpress-sites',
				'title'    => 'Building Fast Dark-Mode WordPress Sites That Convert',
				'category' => 'Web & Tech',
				'photo'    => 'card-web.jpg',
				'excerpt'  => 'How clean color hierarchy, self-hosted fonts, and custom WordPress templates outperform heavy page-builder stacks.',
				'content'  => '<p>Dark-mode studio websites fail when every color competes for attention at once. Grouping accent colors into purposeful visual zones keeps contrast sharp and calls to action unmistakable.</p><h2>Self-Hosted Assets &amp; Dynamic Permalinks</h2><p>Serving local WOFF2 typography and resolving links dynamically through WordPress template lookups eliminates layout shift and broken URLs across staging and live domains.</p>',
			),
			array(
				'slug'     => 'layering-analog-textures-in-brand-sound-design',
				'title'    => 'Layering Analog Synth & Foley Textures in Brand Sound Design',
				'category' => 'Audio & Score',
				'photo'    => 'card-music.jpg',
				'excerpt'  => 'Why custom score stems, subtle foley transitions, and balanced mixes make visual edits feel memorable.',
				'content'  => '<p>Stock background loops flatten otherwise great cinematography. Designing custom rhythmic stems and tactile foley transitions locks the viewer into the pacing of your cut from the first frame.</p><h2>Delivering Stems for Multi-Format Cuts</h2><p>Exporting separate drum, bass, melody, and riser stems gives editors effortless flexibility across 60-second hero films and 15-second cutdowns.</p>',
			),
			array(
				'slug'     => 'color-grading-workflow-for-consistent-brand-visuals',
				'title'    => 'Color Grading Workflow for Consistent Brand Visuals Across Cameras',
				'category' => 'Color & Post',
				'photo'    => 'card-branding.jpg',
				'excerpt'  => 'How proper color space transforms, balanced skin-tone exposure, and subtle 500T film contrast unify mixed-camera shoots.',
				'content'  => '<p>Matching B-cam and drone shots to your main cinema camera starts long before applying a creative look. Converting every clip into a unified working color space first keeps highlights smooth and skin tones accurate.</p><h2>Keep Creative LUTs at the End of the Node Tree</h2><p>Balance exposure and white balance in clean primary nodes before applying your show LUT at 65–80% intensity for a polished commercial finish.</p>',
			),
		);

		foreach ( $starter_posts as $post_item ) {
			if ( get_page_by_path( $post_item['slug'], OBJECT, 'post' ) ) {
				continue;
			}
			$term   = wp_insert_term( $post_item['category'], 'category' );
			$cat_id = 0;
			if ( is_wp_error( $term ) && isset( $term->error_data['term_exists'] ) ) {
				$cat_id = (int) $term->error_data['term_exists'];
			} elseif ( is_array( $term ) && isset( $term['term_id'] ) ) {
				$cat_id = (int) $term['term_id'];
			}

			$new_post_id = wp_insert_post(
				array(
					'post_type'     => 'post',
					'post_status'   => 'publish',
					'post_name'     => $post_item['slug'],
					'post_title'    => $post_item['title'],
					'post_excerpt'  => $post_item['excerpt'],
					'post_content'  => $post_item['content'],
					'post_category' => $cat_id > 0 ? array( $cat_id ) : array(),
				)
			);

			if ( $new_post_id && ! is_wp_error( $new_post_id ) ) {
				update_post_meta( $new_post_id, '_m3_studio_photo', $post_item['photo'] );
			}
		}
	}

	// Seed 6 Portfolio Projects (3-column grid stays balanced with 6 items).
	$existing_portfolio = get_posts(
		array(
			'post_type'      => 'm3_portfolio',
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			'fields'         => 'ids',
		)
	);

	if ( empty( $existing_portfolio ) ) {
		$projects = array(
			array(
				'title'   => 'Apex Athletics — Brand Launch Film',
				'type'    => 'Video Production',
				'photo'   => 'hero-cinema.jpg',
				'meta'    => '4K Anamorphic · Commercial Directing',
				'excerpt' => 'Hero campaign film, color grade, and vertical social cutdowns for a national performance apparel release.',
			),
			array(
				'title'   => 'Vanguard Studio — Custom WordPress Platform',
				'type'    => 'Web Design',
				'photo'   => 'card-web.jpg',
				'meta'    => 'WordPress Theme · 99 Lighthouse Score',
				'excerpt' => 'Custom dark-mode WordPress architecture with portfolio filtering, booking flows, and sub-second page loads.',
			),
			array(
				'title'   => 'Nightshift Sessions — Original Score & Mix',
				'type'    => 'Audio & Score',
				'photo'   => 'card-music.jpg',
				'meta'    => 'Original Composition · Stereo & Stems',
				'excerpt' => 'Analog synth score, custom foley design, and broadcast-ready mastering for a five-part documentary series.',
			),
			array(
				'title'   => 'Monolith Coffee Roasters — Identity & Packaging',
				'type'    => 'Brand Identity',
				'photo'   => 'card-branding.jpg',
				'meta'    => 'Visual System · Packaging & Motion Kit',
				'excerpt' => 'Complete logo suite, retail packaging system, typography guidelines, and product launch photography.',
			),
			array(
				'title'   => 'Pulse Audio — Product Reveal & 3D Motion',
				'type'    => 'Video Production',
				'photo'   => 'hero-cinema.jpg',
				'meta'    => 'Tabletop Cinema · Sound Design',
				'excerpt' => 'Macro studio cinematography paired with synchronized tactile sound design for flagship studio monitors.',
			),
			array(
				'title'   => 'Creator Vault — Digital Downloads Storefront',
				'type'    => 'Web Design',
				'photo'   => 'card-web.jpg',
				'meta'    => 'WordPress + Digital Delivery',
				'excerpt' => 'Clean digital product catalog and instant download fulfillment built natively on WordPress.',
			),
		);

		foreach ( $projects as $proj ) {
			$pid = wp_insert_post(
				array(
					'post_type'    => 'm3_portfolio',
					'post_status'  => 'publish',
					'post_title'   => $proj['title'],
					'post_excerpt' => $proj['excerpt'],
					'post_content' => '<p>' . esc_html( $proj['excerpt'] ) . '</p>',
				)
			);

			if ( $pid && ! is_wp_error( $pid ) ) {
				m3_pro_assign_term_by_name( $pid, $proj['type'], 'project_type' );
				update_post_meta( $pid, '_m3_studio_photo', $proj['photo'] );
				update_post_meta( $pid, '_m3_project_spec', $proj['meta'] );
			}
		}
	}

	// Seed 6 Creator Resources with rich Single Item Page details.
	$existing_resources = get_posts(
		array(
			'post_type'      => 'm3_resource',
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			'fields'         => 'ids',
		)
	);

	if ( empty( $existing_resources ) ) {
		$resources = array(
			array(
				'slug'    => '500t-cinema-color-lut-pack',
				'title'   => '500T Cinema Color LUT Pack',
				'type'    => 'LUTs & Color',
				'photo'   => 'hero-cinema.jpg',
				'badge'   => 'Free Download',
				'format'  => '12 .CUBE LUTs · 33-Point Precision',
				'compat'  => 'DaVinci Resolve, Premiere Pro, Final Cut Pro, CapCut',
				'price'   => 'Free · Commercial & Personal Use',
				'excerpt' => 'Twelve balanced tungsten and daylight film-emulation grading LUTs tested across Sony S-Log3, RED, Canon C-Log, and Rec.709 footage.',
				'content' => '<p>Built by MILEYM3DIA for fast turnaround commercial grades, the 500T Cinema Color LUT Pack gives digital sensors smooth highlight roll-off, rich shadow density, and natural skin tones without clipping saturation.</p><h2>What Is Included</h2><ul><li>6 Tungsten-balanced 500T creative .CUBE LUTs (33x33x33)</li><li>6 Daylight-balanced clean commercial .CUBE LUTs</li><li>Rec.709 &amp; Log-input variants plus quick-start PDF exposure guide</li></ul><h2>How to Install &amp; Use</h2><p>Load the .CUBE files into DaVinci Resolve (Project Settings → Color Management → Open LUT Folder) or Premiere Pro (Lumetri Color → Creative → Browse). Dial intensity between 65% and 85% after balancing white balance and exposure.</p>',
			),
			array(
				'slug'    => '35mm-film-grain-and-framing-matte-kit',
				'title'   => '35mm Film Grain & Framing Matte Kit',
				'type'    => 'Motion & Templates',
				'photo'   => 'card-branding.jpg',
				'badge'   => 'Motion Kit',
				'format'  => '4K ProRes Overlays + PNG Mattes',
				'compat'  => 'Premiere Pro, DaVinci Resolve, After Effects, Final Cut Pro',
				'price'   => 'Free · Commercial & Personal Use',
				'excerpt' => 'Authentic 4K optical grain scans, clean aspect-ratio letterbox mattes, and minimal editorial title lower-thirds.',
				'content' => '<p>Add subtle organic texture and cinema framing to clean digital timelines in seconds. Every overlay is scanned at true 4K resolution and pre-neutralized for Overlay or Soft Light blending modes.</p><h2>What Is Included</h2><ul><li>Fine 35mm, Medium 16mm, and Clean Highlight Halation 4K loops</li><li>2.39:1, 2.00:1, 1.85:1, and 4:3 transparent PNG framing mattes</li><li>Quick blending-mode cheat sheet for Resolve and Premiere</li></ul>',
			),
			array(
				'slug'    => 'commercial-shoot-pre-production-binder',
				'title'   => 'Commercial Shoot Pre-Production Binder',
				'type'    => 'Guides & Checklists',
				'photo'   => 'card-web.jpg',
				'badge'   => 'Studio Template',
				'format'  => 'Call Sheet + Shot List · PDF & Sheets',
				'compat'  => 'Google Sheets, Excel, Notion & Printable PDF',
				'price'   => 'Free · Studio Workflow Template',
				'excerpt' => 'Our studio call sheet, shot-list matrix, gear prep checklist, and client sign-off schedule for smooth shoot days.',
				'content' => '<p>Keep cast, crew, and clients aligned before a single light stand goes up. This pre-production binder organizes call times, location contacts, shot priorities, and multi-format framing notes in one place.</p><h2>What Is Included</h2><ul><li>Editable 1-page Call Sheet template with crew &amp; talent schedule</li><li>Master Shot List &amp; Lighting Setup tracker (16:9 + 9:16 deliverables)</li><li>Camera, Audio &amp; Media Card pre-shoot pack list</li></ul>',
			),
			array(
				'slug'    => 'cinematic-risers-and-tactile-foley-pack',
				'title'   => 'Cinematic Risers & Tactile Foley Pack',
				'type'    => 'Audio & SFX',
				'photo'   => 'card-music.jpg',
				'badge'   => '24-Bit WAV',
				'format'  => '45 Royalty-Free Stems · 48kHz / 24-Bit',
				'compat'  => 'All Video NLEs & DAWs (Premiere, Resolve, Logic, Ableton)',
				'price'   => 'Free · 100% Royalty-Free',
				'excerpt' => 'Punchy sub-drops, analog tape hits, camera shutter transitions, and warm atmospheric beds for trailers and reels.',
				'content' => '<p>Sound carries half the emotion of every cut. Each stem in this pack was recorded and mastered at 48kHz / 24-bit by MILEYM3DIA so you can drag transitions directly onto your edit timeline without clipping.</p><h2>What Is Included</h2><ul><li>15 Analog Synth Risers &amp; Sub-Bass Impacts</li><li>18 Camera, Film Transport &amp; Foley Whoosh Transitions</li><li>12 Dark Ambient Drone Beds for intros and voiceovers</li></ul>',
			),
			array(
				'slug'    => 'wordpress-launch-and-performance-checklist',
				'title'   => 'WordPress Launch & Performance Checklist',
				'type'    => 'Guides & Checklists',
				'photo'   => 'card-web.jpg',
				'badge'   => 'Web Guide',
				'format'  => '32-Point QA Audit · PDF & Checklist',
				'compat'  => 'WordPress 6.x+, WooCommerce & Custom Themes',
				'price'   => 'Free · Web Launch Guide',
				'excerpt' => 'Pre-flight checklist covering Core Web Vitals, permalink testing, responsive breakpoints, SEO metadata, and backups.',
				'content' => '<p>Never launch a client or studio website with overlooked mobile spacing, unoptimized images, or broken permalinks. Walk through all 32 steps in under 20 minutes before flipping DNS live.</p><h2>What Is Included</h2><ul><li>Typography, image compression &amp; Core Web Vitals checks</li><li>Permalink, form nonce, email delivery &amp; 404 verification steps</li><li>Post-launch backup, SSL &amp; search indexing checklist</li></ul>',
			),
			array(
				'slug'    => 'social-cutdown-safe-zone-overlay-pack',
				'title'   => 'Social Cutdown Safe-Zone Overlay Pack',
				'type'    => 'Motion & Templates',
				'photo'   => 'card-branding.jpg',
				'badge'   => 'Free Tool',
				'format'  => '9:16 & 4:5 Transparent PNG Guides',
				'compat'  => 'Premiere Pro, DaVinci Resolve, Final Cut Pro, CapCut',
				'price'   => 'Free · Instant Download',
				'excerpt' => 'Transparent UI safe-zone guides for Reels, YouTube Shorts, and TikTok so captions and logos never get covered.',
				'content' => '<p>Drop these transparent PNG guides on your top video track while editing vertical cutdowns, position your subtitles and brand mark inside the safe frame, and toggle the guide track off before export.</p><h2>What Is Included</h2><ul><li>Instagram Reels 1080x1920 &amp; 4:5 Feed Safe-Zone Overlays</li><li>YouTube Shorts &amp; TikTok UI Button/Caption Clearance Guides</li></ul>',
			),
		);

		foreach ( $resources as $res ) {
			$rid = wp_insert_post(
				array(
					'post_type'    => 'm3_resource',
					'post_status'  => 'publish',
					'post_name'    => $res['slug'],
					'post_title'   => $res['title'],
					'post_excerpt' => $res['excerpt'],
					'post_content' => $res['content'],
				)
			);

			if ( $rid && ! is_wp_error( $rid ) ) {
				m3_pro_assign_term_by_name( $rid, $res['type'], 'resource_type' );
				update_post_meta( $rid, '_m3_studio_photo', $res['photo'] );
				update_post_meta( $rid, '_m3_resource_badge', $res['badge'] );
				update_post_meta( $rid, '_m3_resource_format', $res['format'] );
				update_post_meta( $rid, '_m3_resource_compat', $res['compat'] );
				update_post_meta( $rid, '_m3_resource_price', $res['price'] );
			}
		}
	}

	flush_rewrite_rules();
	update_option( 'm3_pro_seeded_v2', 1 );
}
add_action( 'after_switch_theme', 'm3_pro_seed_site' );
add_action( 'init', 'm3_pro_seed_site', 20 );

/**
 * Upgrade existing v1-seeded installs cleanly so taxonomy terms and new Resource metadata exist.
 */
function m3_pro_upgrade_existing_seed() {
	if ( get_option( 'm3_pro_upgraded_v41' ) ) {
		return;
	}

	$resources = get_posts(
		array(
			'post_type'      => 'm3_resource',
			'post_status'    => 'publish',
			'posts_per_page' => 20,
		)
	);

	foreach ( $resources as $res_post ) {
		if ( ! get_post_meta( $res_post->ID, '_m3_resource_compat', true ) ) {
			update_post_meta( $res_post->ID, '_m3_resource_compat', 'DaVinci Resolve, Premiere Pro, Final Cut Pro' );
		}
		if ( ! get_post_meta( $res_post->ID, '_m3_resource_price', true ) ) {
			update_post_meta( $res_post->ID, '_m3_resource_price', 'Free · Commercial & Personal Use' );
		}
	}

	update_option( 'm3_pro_upgraded_v41', 1 );
}
add_action( 'init', 'm3_pro_upgrade_existing_seed', 25 );

/**
 * Ensure CPT rewrite rules (/project/* and /resource/*) are always flushed on theme switch.
 */
function m3_pro_flush_rewrites_on_switch() {
	m3_pro_register_content_types();
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'm3_pro_flush_rewrites_on_switch', 30 );
