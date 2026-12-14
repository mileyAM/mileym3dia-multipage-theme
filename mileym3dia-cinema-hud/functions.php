<?php
/**
 * MILEYM3DIA Studio (Cinema HUD Flagship) — Theme Functions, Dynamic Permalinks & CPT Architecture
 *
 * Zero hardcoded URLs: every internal route resolves dynamically through WordPress
 * Page IDs, assigned templates, and get_permalink().
 *
 * @package mileym3dia-hud
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'M3_STUDIO_VERSION', '5.1.0' );

require_once get_theme_file_path( 'inc/customizer.php' );
require_once get_theme_file_path( 'inc/services-cpt.php' );
require_once get_theme_file_path( 'inc/auth-portal.php' );
require_once get_theme_file_path( 'inc/block-patterns.php' );

/**
 * Set up theme defaults and register WordPress features.
 */
function m3_hud_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'customize-selective-refresh-widgets' );

	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);

	add_theme_support(
		'custom-logo',
		array(
			'height'      => 140,
			'width'       => 200,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	register_nav_menus(
		array(
			'primary'          => __( 'Primary Navigation', 'mileym3dia-hud' ),
			'footer_quick'     => __( 'Footer — Quick Links', 'mileym3dia-hud' ),
			'footer_services'  => __( 'Footer — Services', 'mileym3dia-hud' ),
			'footer_resources' => __( 'Footer — Resources', 'mileym3dia-hud' ),
		)
	);
}
add_action( 'after_setup_theme', 'm3_hud_setup' );

/**
 * Register Blog Sidebar widget area.
 */
function m3_hud_widgets_init() {
	register_sidebar(
		array(
			'name'          => __( 'Blog Sidebar', 'mileym3dia-hud' ),
			'id'            => 'blog-sidebar',
			'description'   => __( 'Appears alongside the Blog index, category archives, search results, and single blog posts. Leave empty to display the built-in MILEYM3DIA Studio widgets.', 'mileym3dia-hud' ),
			'before_widget' => '<section id="%1$s" class="m3-widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h3 class="m3-widget-title">',
			'after_title'   => '</h3>',
		)
	);
}
add_action( 'widgets_init', 'm3_hud_widgets_init' );

/**
 * Convert #RRGGBB hex string to "R, G, B" comma triplet for rgba() CSS rules.
 *
 * @param string $hex     Hex color.
 * @param string $default Fallback triplet.
 * @return string
 */
function m3_hud_hex_to_rgb( $hex, $default = '9, 10, 14' ) {
	$hex = ltrim( (string) $hex, '#' );
	if ( 3 === strlen( $hex ) ) {
		$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
	}
	if ( 6 !== strlen( $hex ) ) {
		return $default;
	}
	return hexdec( substr( $hex, 0, 2 ) ) . ', ' . hexdec( substr( $hex, 2, 2 ) ) . ', ' . hexdec( substr( $hex, 4, 2 ) );
}

/**
 * Build dynamic :root CSS variable overrides from Customizer Colors & Grid Box settings.
 *
 * @return string
 */
function m3_hud_build_dynamic_css() {
	$logo_height = max( 24, min( 72, absint( get_theme_mod( 'm3_logo_height', 38 ) ) ) );
	$preset      = get_theme_mod( 'm3_color_preset', 'custom' );

	$bg_dark    = sanitize_hex_color( get_theme_mod( 'm3_color_bg_dark', '#090A0E' ) ) ?: '#090A0E';
	$surface    = sanitize_hex_color( get_theme_mod( 'm3_color_surface', '#12141C' ) ) ?: '#12141C';
	$bg_light   = sanitize_hex_color( get_theme_mod( 'm3_color_bg_light', '#F5F6F8' ) ) ?: '#F5F6F8';
	$accent     = sanitize_hex_color( get_theme_mod( 'm3_color_accent', '#EE242B' ) ) ?: '#EE242B';
	$btn_bg     = sanitize_hex_color( get_theme_mod( 'm3_color_btn_bg', '#EE242B' ) ) ?: '#EE242B';
	$btn_text   = sanitize_hex_color( get_theme_mod( 'm3_color_btn_text', '#FFFFFF' ) ) ?: '#FFFFFF';
	$elevate    = sanitize_hex_color( get_theme_mod( 'm3_color_elevate', '#EE242B' ) ) ?: '#EE242B';
	$text_main  = sanitize_hex_color( get_theme_mod( 'm3_color_text_main', '#FFFFFF' ) ) ?: '#FFFFFF';
	$text_muted = sanitize_hex_color( get_theme_mod( 'm3_color_text_muted', '#A1A7B5' ) ) ?: '#A1A7B5';
	$text_dark  = sanitize_hex_color( get_theme_mod( 'm3_color_text_dark', '#0B0D13' ) ) ?: '#0B0D13';

	if ( 'royal-obsidian' === $preset ) {
		$bg_dark  = '#070B14';
		$surface  = '#0F172A';
		$bg_light = '#F1F5F9';
		$accent   = '#2563EB';
		$btn_bg   = '#EE242B';
		$elevate  = '#3B82F6';
	} elseif ( 'midnight-noir' === $preset ) {
		$bg_dark  = '#040406';
		$surface  = '#0D0E12';
		$bg_light = '#EFEFF2';
		$accent   = '#E11D48';
		$btn_bg   = '#E11D48';
		$elevate  = '#E11D48';
	} elseif ( 'studio-light' === $preset ) {
		$bg_dark    = '#F5F6F8';
		$surface    = '#FFFFFF';
		$bg_light   = '#EAECEF';
		$text_main  = '#0B0D13';
		$text_muted = '#4E5463';
	}

	$svc_ratio_map = array(
		'portrait'   => '4 / 4.6',
		'widescreen' => '16 / 10',
		'classic'    => '4 / 3',
		'square'     => '1 / 1',
	);
	$card_ratio_map = array(
		'16-10' => '16 / 10',
		'16-9'  => '16 / 9',
		'4-3'   => '4 / 3',
		'1-1'   => '1 / 1',
	);

	$svc_ratio_key  = get_theme_mod( 'm3_service_tile_ratio', 'portrait' );
	$card_ratio_key = get_theme_mod( 'm3_card_aspect_ratio', '16-10' );
	$svc_ratio      = isset( $svc_ratio_map[ $svc_ratio_key ] ) ? $svc_ratio_map[ $svc_ratio_key ] : '4 / 4.6';
	$card_ratio     = isset( $card_ratio_map[ $card_ratio_key ] ) ? $card_ratio_map[ $card_ratio_key ] : '16 / 10';
	$overlay_alpha  = round( max( 15, min( 95, intval( get_theme_mod( 'm3_hero_overlay_opacity', 78 ) ) ) ) / 100, 2 );

	$accent_rgb = m3_hud_hex_to_rgb( $accent, '238, 36, 43' );
	$bg_rgb     = m3_hud_hex_to_rgb( $bg_dark, '9, 10, 14' );

	return sprintf(
		':root { --m3-logo-height: %dpx; --m3-obsidian: %s; --m3-obsidian-rgb: %s; --m3-surface: %s; --m3-light-bg: %s; --m3-red: %s; --m3-red-soft: rgba(%s, 0.15); --m3-btn-bg: %s; --m3-btn-text: %s; --m3-elevate: %s; --m3-text: %s; --m3-text-sec: %s; --m3-text-dark: %s; --m3-service-tile-ratio: %s; --m3-card-ratio: %s; --m3-hero-overlay-alpha: %s; }',
		$logo_height,
		$bg_dark,
		$bg_rgb,
		$surface,
		$bg_light,
		$accent,
		$accent_rgb,
		$btn_bg,
		$btn_text,
		$elevate,
		$text_main,
		$text_muted,
		$text_dark,
		$svc_ratio,
		$card_ratio,
		(string) $overlay_alpha
	);
}

/**
 * Enqueue theme stylesheet, dynamic Customizer CSS variables, and navigation/slider script.
 */
function m3_hud_enqueue() {
	$style_path = get_theme_file_path( 'style.css' );
	$style_ver  = file_exists( $style_path ) ? (string) filemtime( $style_path ) : M3_STUDIO_VERSION;

	wp_enqueue_style(
		'm3-studio-style',
		get_stylesheet_uri(),
		array(),
		$style_ver
	);

	wp_add_inline_style( 'm3-studio-style', m3_hud_build_dynamic_css() );

	$script_path = get_theme_file_path( 'assets/js/navigation.js' );
	$script_ver  = file_exists( $script_path ) ? (string) filemtime( $script_path ) : M3_STUDIO_VERSION;

	wp_enqueue_script(
		'm3-studio-nav',
		get_theme_file_uri( 'assets/js/navigation.js' ),
		array(),
		$script_ver,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'm3_hud_enqueue' );

/**
 * Register Portfolio & Creator Resources Custom Post Types & Taxonomies.
 */
function m3_hud_register_cpts() {
	register_post_type(
		'm3_portfolio',
		array(
			'labels'       => array(
				'name'          => __( 'Portfolio', 'mileym3dia-hud' ),
				'singular_name' => __( 'Project', 'mileym3dia-hud' ),
				'add_new_item'  => __( 'Add New Project', 'mileym3dia-hud' ),
				'edit_item'     => __( 'Edit Project', 'mileym3dia-hud' ),
			),
			'public'       => true,
			'has_archive'  => false,
			'menu_icon'    => 'dashicons-format-video',
			'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ),
			'show_in_rest' => true,
			'rewrite'      => array( 'slug' => 'project' ),
		)
	);

	register_taxonomy(
		'project_type',
		array( 'm3_portfolio' ),
		array(
			'labels'       => array(
				'name'          => __( 'Project Categories', 'mileym3dia-hud' ),
				'singular_name' => __( 'Project Category', 'mileym3dia-hud' ),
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
				'name'          => __( 'Resources & Tools', 'mileym3dia-hud' ),
				'singular_name' => __( 'Resource', 'mileym3dia-hud' ),
				'add_new_item'  => __( 'Add New Resource', 'mileym3dia-hud' ),
				'edit_item'     => __( 'Edit Resource', 'mileym3dia-hud' ),
			),
			'public'       => true,
			'has_archive'  => false,
			'menu_icon'    => 'dashicons-download',
			'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ),
			'show_in_rest' => true,
			'rewrite'      => array( 'slug' => 'resource' ),
		)
	);

	register_taxonomy(
		'resource_type',
		array( 'm3_resource' ),
		array(
			'labels'       => array(
				'name'          => __( 'Resource Categories', 'mileym3dia-hud' ),
				'singular_name' => __( 'Resource Category', 'mileym3dia-hud' ),
			),
			'public'       => true,
			'hierarchical' => true,
			'show_in_rest' => true,
		)
	);
}
add_action( 'init', 'm3_hud_register_cpts' );

/**
 * Register clean WordPress Admin Meta Boxes for Resources/Downloads & Portfolio Projects.
 */
function m3_hud_register_meta_boxes() {
	add_meta_box(
		'm3_hud_resource_box',
		__( 'Resource Download, Specs & Pricing', 'mileym3dia-hud' ),
		'm3_hud_render_resource_meta_box',
		'm3_resource',
		'normal',
		'high'
	);

	add_meta_box(
		'm3_hud_portfolio_box',
		__( 'Project Specs & External Link', 'mileym3dia-hud' ),
		'm3_hud_render_portfolio_meta_box',
		'm3_portfolio',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'm3_hud_register_meta_boxes' );

/**
 * Render Resource meta box in WP Admin.
 *
 * @param WP_Post $post Current post.
 */
function m3_hud_render_resource_meta_box( $post ) {
	wp_nonce_field( 'm3_hud_save_resource_meta', 'm3_hud_resource_nonce' );

	$access  = get_post_meta( $post->ID, '_m3_resource_access', true );
	$badge   = get_post_meta( $post->ID, '_m3_resource_badge', true );
	$format  = get_post_meta( $post->ID, '_m3_resource_format', true );
	$compat  = get_post_meta( $post->ID, '_m3_resource_compat', true );
	$price   = get_post_meta( $post->ID, '_m3_resource_price', true );
	$dl_url  = get_post_meta( $post->ID, '_m3_resource_download_url', true );
	$btn_lbl = get_post_meta( $post->ID, '_m3_resource_btn_label', true );
	if ( '' === $access ) {
		$access = 'public';
	}
	?>
	<p>
		<label for="m3_resource_access"><strong><?php esc_html_e( 'Download Access Requirement (when Customizer is set to Per-Resource Toggle)', 'mileym3dia-hud' ); ?></strong></label><br />
		<select id="m3_resource_access" name="m3_resource_access">
			<option value="public" <?php selected( $access, 'public' ); ?>><?php esc_html_e( 'Open Public Download (No Login Required)', 'mileym3dia-hud' ); ?></option>
			<option value="members" <?php selected( $access, 'members' ); ?>><?php esc_html_e( 'Members Only — Require Login / Free Registration', 'mileym3dia-hud' ); ?></option>
		</select>
	</p>
	<p>
		<label for="m3_resource_badge"><strong><?php esc_html_e( 'Badge Label (e.g. FREE DOWNLOAD, STARTER KIT, AUDIO PRESETS)', 'mileym3dia-hud' ); ?></strong></label><br />
		<input type="text" id="m3_resource_badge" name="m3_resource_badge" value="<?php echo esc_attr( $badge ); ?>" class="regular-text" />
	</p>
	<p>
		<label for="m3_resource_format"><strong><?php esc_html_e( 'Format & File Summary (e.g. 12 .CUBE LUTs · 33-Point Precision)', 'mileym3dia-hud' ); ?></strong></label><br />
		<input type="text" id="m3_resource_format" name="m3_resource_format" value="<?php echo esc_attr( $format ); ?>" class="large-text" />
	</p>
	<p>
		<label for="m3_resource_compat"><strong><?php esc_html_e( 'Works With / Compatibility (e.g. Premiere Pro, DaVinci Resolve, Final Cut Pro)', 'mileym3dia-hud' ); ?></strong></label><br />
		<input type="text" id="m3_resource_compat" name="m3_resource_compat" value="<?php echo esc_attr( $compat ); ?>" class="large-text" />
	</p>
	<p>
		<label for="m3_resource_price"><strong><?php esc_html_e( 'Price / License Label (e.g. Free · Commercial & Personal Use, or $15)', 'mileym3dia-hud' ); ?></strong></label><br />
		<input type="text" id="m3_resource_price" name="m3_resource_price" value="<?php echo esc_attr( $price ); ?>" class="regular-text" />
	</p>
	<p>
		<label for="m3_resource_download_url"><strong><?php esc_html_e( 'Download File (Upload ZIP/PDF/Pack from Media Library or paste external URL)', 'mileym3dia-hud' ); ?></strong></label><br />
		<span style="display:flex; gap:8px; align-items:center; margin-top:4px;">
			<input type="url" id="m3_resource_download_url" name="m3_resource_download_url" value="<?php echo esc_attr( $dl_url ); ?>" class="large-text" style="flex:1;" placeholder="https://... (leave blank to serve automatic starter .ZIP)" />
			<button type="button" class="button button-secondary" id="m3_upload_resource_file_btn"><?php esc_html_e( 'Choose / Upload File', 'mileym3dia-hud' ); ?></button>
		</span>
	</p>
	<p>
		<label for="m3_resource_btn_label"><strong><?php esc_html_e( 'Download Button Label (default: DOWNLOAD FREE ↓)', 'mileym3dia-hud' ); ?></strong></label><br />
		<input type="text" id="m3_resource_btn_label" name="m3_resource_btn_label" value="<?php echo esc_attr( $btn_lbl ); ?>" class="regular-text" />
	</p>
	<script>
	(function(){
		var btn = document.getElementById('m3_upload_resource_file_btn');
		var inp = document.getElementById('m3_resource_download_url');
		if (!btn || !inp) return;
		var frame = null;
		btn.addEventListener('click', function(e){
			e.preventDefault();
			if (typeof wp === 'undefined' || !wp.media) return;
			if (frame) { frame.open(); return; }
			frame = wp.media({
				title: 'Select or Upload Downloadable File',
				button: { text: 'Use This File' },
				multiple: false
			});
			frame.on('select', function(){
				var att = frame.state().get('selection').first().toJSON();
				if (att && att.url) { inp.value = att.url; }
			});
			frame.open();
		});
	})();
	</script>
	<?php
}

/**
 * Enqueue WordPress Media Library uploader on m3_resource edit screens for 1-click file attachment.
 *
 * @param string $hook Current admin screen hook.
 */
function m3_hud_admin_enqueue_media( $hook ) {
	if ( in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
		if ( $screen && 'm3_resource' === $screen->post_type ) {
			wp_enqueue_media();
		}
	}
}
add_action( 'admin_enqueue_scripts', 'm3_hud_admin_enqueue_media' );

/**
 * Save Resource meta box fields.
 *
 * @param int $post_id Post ID.
 */
function m3_hud_save_resource_meta( $post_id ) {
	if ( ! isset( $_POST['m3_hud_resource_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['m3_hud_resource_nonce'] ) ), 'm3_hud_save_resource_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$map = array(
		'm3_resource_access'    => '_m3_resource_access',
		'm3_resource_badge'     => '_m3_resource_badge',
		'm3_resource_format'    => '_m3_resource_format',
		'm3_resource_compat'    => '_m3_resource_compat',
		'm3_resource_price'     => '_m3_resource_price',
		'm3_resource_btn_label' => '_m3_resource_btn_label',
	);
	foreach ( $map as $field => $meta_key ) {
		if ( isset( $_POST[ $field ] ) ) {
			update_post_meta( $post_id, $meta_key, sanitize_text_field( wp_unslash( $_POST[ $field ] ) ) );
		}
	}
	if ( isset( $_POST['m3_resource_download_url'] ) ) {
		update_post_meta( $post_id, '_m3_resource_download_url', esc_url_raw( wp_unslash( $_POST['m3_resource_download_url'] ) ) );
	}
}
add_action( 'save_post_m3_resource', 'm3_hud_save_resource_meta' );

/**
 * Render Portfolio meta box in WP Admin.
 *
 * @param WP_Post $post Current post.
 */
function m3_hud_render_portfolio_meta_box( $post ) {
	wp_nonce_field( 'm3_hud_save_portfolio_meta', 'm3_hud_portfolio_nonce' );

	$spec = get_post_meta( $post->ID, '_m3_project_spec', true );
	$url  = get_post_meta( $post->ID, '_m3_project_url', true );
	?>
	<p>
		<label for="m3_project_spec"><strong><?php esc_html_e( 'Production Specs / Tagline (e.g. 4K Anamorphic · Custom Film Grade)', 'mileym3dia-hud' ); ?></strong></label><br />
		<input type="text" id="m3_project_spec" name="m3_project_spec" value="<?php echo esc_attr( $spec ); ?>" class="large-text" />
	</p>
	<p>
		<label for="m3_project_url"><strong><?php esc_html_e( 'External Project / Video URL (optional)', 'mileym3dia-hud' ); ?></strong></label><br />
		<input type="url" id="m3_project_url" name="m3_project_url" value="<?php echo esc_attr( $url ); ?>" class="large-text" placeholder="https://..." />
	</p>
	<?php
}

/**
 * Save Portfolio meta box fields.
 *
 * @param int $post_id Post ID.
 */
function m3_hud_save_portfolio_meta( $post_id ) {
	if ( ! isset( $_POST['m3_hud_portfolio_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['m3_hud_portfolio_nonce'] ) ), 'm3_hud_save_portfolio_meta' ) ) {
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
add_action( 'save_post_m3_portfolio', 'm3_hud_save_portfolio_meta' );

/**
 * Return child-theme-safe asset URI inside /assets/.
 *
 * @param string $rel Relative path under assets/.
 * @return string
 */
function m3_hud_asset_url( $rel ) {
	return get_theme_file_uri( 'assets/' . ltrim( $rel, '/' ) );
}

/**
 * Return standalone M3 logo URL (respects WordPress Custom Logo in Site Identity if uploaded).
 *
 * @return string
 */
function m3_hud_logo_url() {
	$custom_logo_id = (int) get_theme_mod( 'custom_logo' );
	if ( $custom_logo_id > 0 ) {
		$custom_url = wp_get_attachment_image_url( $custom_logo_id, 'full' );
		if ( $custom_url ) {
			return $custom_url;
		}
	}
	return m3_hud_asset_url( 'images/m3-mark.png' );
}

/**
 * Render the header/footer brand link: standalone M3 mark by default,
 * plus optional MILEYM3DIA wordmark (white letters with ONLY the 3 in red) if enabled in Customizer.
 *
 * @param string $extra_class Optional extra CSS class.
 */
function m3_hud_render_brand( $extra_class = '' ) {
	$logo_src      = m3_hud_logo_url();
	$show_wordmark = (bool) get_theme_mod( 'm3_show_wordmark', false );
	$classes       = trim( 'm3-brand ' . $extra_class );
	?>
	<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="<?php echo esc_attr( $classes ); ?>" rel="home">
		<img
			src="<?php echo esc_url( $logo_src ); ?>"
			alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>"
			class="m3-logo-mark"
		/>
		<?php if ( $show_wordmark ) : ?>
			<span class="m3-wordmark">MILEYM<span class="m3-red-3">3</span>DIA</span>
		<?php endif; ?>
	</a>
	<?php
}

/**
 * Apply universal MILEYM3DIA red-3 rule AND universal "CREATE. CAPTURE. ELEVATE." highlight
 * on an already-escaped HTML text node.
 *
 * @param string $escaped_text Escaped text chunk.
 * @return string
 */
function m3_hud_apply_brand_tokens( $escaped_text ) {
	$out = (string) preg_replace(
		'/(?<![@\/.\w])MILEYM3DIA(?!(?:\.[a-z]{2,}|[\-\w]))/i',
		'<span class="m3-brand-inline">MILEYM<span class="m3-red-3">3</span>DIA</span>',
		$escaped_text
	);

	// Universal fluid motto rule: highlight ELEVATE (and optional trailing period) inside CREATE / CAPTURE / ELEVATE.
	$out = (string) preg_replace(
		'/(CREATE(?:\s*[.&bull;\x{2022},]\s*|\s+)CAPTURE(?:\s*[.&bull;\x{2022},]\s*(?:AND\s+)?|\s+))(ELEVATE\.?)/iu',
		'$1<span class="m3-elevate-word">$2</span>',
		$out
	);

	return $out;
}

/**
 * Escape plain text and style MILEYM3DIA (white + red 3) and CREATE. CAPTURE. ELEVATE. universally.
 *
 * @param string $text Raw plain text.
 * @return string Safe HTML.
 */
function m3_hud_brand_text( $text ) {
	return m3_hud_apply_brand_tokens( esc_html( (string) $text ) );
}

/**
 * Format headings/mottos where standalone "ELEVATE." or "CREATE. CAPTURE. ELEVATE." should highlight ELEVATE.
 *
 * @param string $text Raw heading/motto string.
 * @return string Safe HTML.
 */
function m3_hud_motto_text( $text ) {
	$out = m3_hud_brand_text( $text );
	if ( false === strpos( $out, 'm3-elevate-word' ) ) {
		$out = (string) preg_replace(
			'/\b(ELEVATE\.?)(?!\w)/i',
			'<span class="m3-elevate-word">$1</span>',
			$out
		);
	}
	return $out;
}

/**
 * Filter post/page HTML content so MILEYM3DIA and CREATE. CAPTURE. ELEVATE. follow universal brand styling.
 *
 * @param string $html Rendered HTML content.
 * @return string
 */
function m3_hud_filter_brand_html( $html ) {
	if ( empty( $html ) || ( false === stripos( $html, 'MILEYM3DIA' ) && false === stripos( $html, 'ELEVATE' ) ) ) {
		return $html;
	}

	$chunks    = wp_html_split( $html );
	$in_ignore = false;

	foreach ( $chunks as $i => $chunk ) {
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

		$chunks[ $i ] = m3_hud_apply_brand_tokens( $chunk );
	}

	return implode( '', $chunks );
}
add_filter( 'the_content', 'm3_hud_filter_brand_html', 20 );
add_filter( 'the_excerpt', 'm3_hud_filter_brand_html', 20 );

/**
 * Return Hero background photograph URL (respects Customizer upload).
 *
 * @param bool $fullbleed Whether requesting the widescreen full-bleed master.
 * @return string
 */
function m3_hud_hero_image_url( $fullbleed = true ) {
	$custom = get_theme_mod( 'm3_hero_bg_image', '' );
	if ( ! empty( $custom ) ) {
		return $custom;
	}
	return m3_hud_asset_url( $fullbleed ? 'images/hero-fullbleed.jpg' : 'images/hero-cinema.jpg' );
}

/**
 * Resolve Hero background video URL (checks Media Library video attachment first, then direct URL).
 *
 * @return string
 */
function m3_hud_get_hero_video_url() {
	$vid_id = absint( get_theme_mod( 'm3_hero_video_id', 0 ) );
	if ( $vid_id > 0 ) {
		$att_url = wp_get_attachment_url( $vid_id );
		if ( $att_url ) {
			return $att_url;
		}
	}
	$direct = trim( (string) get_theme_mod( 'm3_hero_video_url', '' ) );
	return $direct;
}

/**
 * Return structured Hero slides array with per-slide image URL, X% Left/Right shift, Y% Up/Down shift, and label.
 *
 * @param bool   $fullbleed  Whether fullbleed fallback photo should be used for Slide 1.
 * @param string $media_mode Optional override ('single', 'slider', 'video').
 * @return array<int, array{url:string, x:int, y:int, label:string}>
 */
function m3_hud_get_hero_slides( $fullbleed = true, $media_mode = '' ) {
	if ( '' === $media_mode ) {
		$media_mode = get_theme_mod( 'm3_hero_media_mode', 'single' );
	}

	$fallbacks = array(
		1 => m3_hud_hero_image_url( $fullbleed ),
		2 => m3_hud_asset_url( 'images/card-web.jpg' ),
		3 => m3_hud_asset_url( 'images/card-music.jpg' ),
	);

	$s1_x = m3_hud_sanitize_pct( get_theme_mod( 'm3_hero_slide_1_x', 68 ) );
	$s1_y = m3_hud_sanitize_pct( get_theme_mod( 'm3_hero_slide_1_y', 50 ) );
	$s1_l = get_theme_mod( 'm3_hero_slide_1_label', '01 · FILM & CINEMA' );

	$slides = array(
		array(
			'url'   => $fallbacks[1],
			'x'     => $s1_x,
			'y'     => $s1_y,
			'label' => $s1_l,
		),
	);

	if ( 'slider' === $media_mode ) {
		$s2_img = get_theme_mod( 'm3_hero_slide_2_image', '' );
		$s3_img = get_theme_mod( 'm3_hero_slide_3_image', '' );

		$slides[] = array(
			'url'   => ! empty( $s2_img ) ? $s2_img : $fallbacks[2],
			'x'     => m3_hud_sanitize_pct( get_theme_mod( 'm3_hero_slide_2_x', 50 ) ),
			'y'     => m3_hud_sanitize_pct( get_theme_mod( 'm3_hero_slide_2_y', 50 ) ),
			'label' => get_theme_mod( 'm3_hero_slide_2_label', '02 · WEB & PLATFORMS' ),
		);

		$slides[] = array(
			'url'   => ! empty( $s3_img ) ? $s3_img : $fallbacks[3],
			'x'     => m3_hud_sanitize_pct( get_theme_mod( 'm3_hero_slide_3_x', 50 ) ),
			'y'     => m3_hud_sanitize_pct( get_theme_mod( 'm3_hero_slide_3_y', 50 ) ),
			'label' => get_theme_mod( 'm3_hero_slide_3_label', '03 · SOUND & IDENTITY' ),
		);
	}

	return $slides;
}

/**
 * Helper to resolve default card image by key or post ID (Featured Image -> post meta -> cycled pool).
 *
 * @param string|int $key_or_id String key ('cinema', 'web', 'music', 'branding') or integer Post ID.
 * @param int        $fallback_idx Loop index for balanced photo fallback.
 * @return string
 */
function m3_hud_card_image( $key_or_id = 'cinema', $fallback_idx = 0 ) {
	$map = array(
		'cinema'   => 'images/hero-cinema.jpg',
		'web'      => 'images/card-web.jpg',
		'music'    => 'images/card-music.jpg',
		'branding' => 'images/card-branding.jpg',
	);

	if ( is_numeric( $key_or_id ) ) {
		$post_id = (int) $key_or_id;
		if ( $post_id > 0 && has_post_thumbnail( $post_id ) ) {
			$thumb = get_the_post_thumbnail_url( $post_id, 'large' );
			if ( $thumb ) {
				return $thumb;
			}
		}
		if ( $post_id > 0 ) {
			$saved_key = get_post_meta( $post_id, '_m3_card_img_key', true );
			if ( $saved_key && isset( $map[ $saved_key ] ) ) {
				return m3_hud_asset_url( $map[ $saved_key ] );
			}
		}
		$keys = array_values( $map );
		return m3_hud_asset_url( $keys[ absint( $fallback_idx ) % count( $keys ) ] );
	}

	$file = isset( $map[ $key_or_id ] ) ? $map[ $key_or_id ] : 'images/hero-cinema.jpg';
	return m3_hud_asset_url( $file );
}

/**
 * Resolve a logical studio page key to its live WordPress Page ID (0 if not found).
 *
 * @param string $key Logical key ('home', 'about', 'services', 'portfolio', 'resources', 'blog', 'creator-hub', 'contact').
 * @return int
 */
function m3_hud_page_id( $key ) {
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
		$by_slug = get_page_by_path( 'blog' );
		$cache[ $key ] = ( $by_slug instanceof WP_Post && 'publish' === $by_slug->post_status ) ? (int) $by_slug->ID : 0;
		return $cache[ $key ];
	}

	$tpl   = 'page-' . $key . '.php';
	$found = get_posts(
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
	if ( ! empty( $found ) ) {
		$cache[ $key ] = (int) $found[0];
		return $cache[ $key ];
	}

	$page = get_page_by_path( $key );
	$cache[ $key ] = ( $page instanceof WP_Post && 'publish' === $page->post_status ) ? (int) $page->ID : 0;
	return $cache[ $key ];
}

/**
 * Dynamically resolve any internal studio page URL via get_permalink() — zero hardcoded '/slug/' links.
 *
 * @param string $key        Logical page key.
 * @param array  $query_args Optional query params.
 * @return string
 */
function m3_hud_page_url( $key, $query_args = array() ) {
	if ( 'home' === $key ) {
		$url = home_url( '/' );
	} elseif ( 'blog' === $key ) {
		$bid = m3_hud_page_id( 'blog' );
		if ( $bid > 0 ) {
			$url = get_permalink( $bid );
		} else {
			$arch = get_post_type_archive_link( 'post' );
			$url  = $arch ? $arch : home_url( '/' );
		}
	} else {
		$pid = m3_hud_page_id( $key );
		$url = $pid > 0 ? get_permalink( $pid ) : home_url( '/' );
	}

	if ( ! empty( $query_args ) && is_array( $query_args ) ) {
		$url = add_query_arg( $query_args, $url );
	}
	return $url;
}

/**
 * Return active Blog Sidebar position ('right', 'left', or 'none').
 *
 * @param bool $is_single_post Whether rendering a single blog post.
 * @return string
 */
function m3_hud_blog_sidebar_layout( $is_single_post = false ) {
	if ( $is_single_post && ! get_theme_mod( 'm3_single_post_sidebar', true ) ) {
		return 'none';
	}
	$pos = get_theme_mod( 'm3_blog_sidebar_position', 'right' );
	return in_array( $pos, array( 'right', 'left', 'none' ), true ) ? $pos : 'right';
}

/**
 * Dynamic Fallback Primary Navigation (Zero hardcoded '/slug/' URLs).
 */
function m3_hud_fallback_menu() {
	$items = array(
		'home'        => __( 'Home', 'mileym3dia-hud' ),
		'about'       => __( 'About', 'mileym3dia-hud' ),
		'services'    => __( 'Services', 'mileym3dia-hud' ),
		'portfolio'   => __( 'Portfolio', 'mileym3dia-hud' ),
		'resources'   => __( 'Resources', 'mileym3dia-hud' ),
		'blog'        => __( 'Blog', 'mileym3dia-hud' ),
		'creator-hub' => __( 'Creator Hub', 'mileym3dia-hud' ),
		'contact'     => __( 'Contact', 'mileym3dia-hud' ),
	);

	echo '<ul>';
	foreach ( $items as $key => $label ) {
		$url       = m3_hud_page_url( $key );
		$target_id = m3_hud_page_id( $key );
		$active    = false;

		if ( 'home' === $key && is_front_page() ) {
			$active = true;
		} elseif ( 'services' === $key && is_singular( 'm3_service' ) ) {
			$active = true;
		} elseif ( 'blog' === $key && ( is_home() || is_singular( 'post' ) || is_category() || is_tag() ) ) {
			$active = true;
		} elseif ( 'resources' === $key && ( is_singular( 'm3_resource' ) || is_tax( 'resource_type' ) ) ) {
			$active = true;
		} elseif ( 'portfolio' === $key && ( is_singular( 'm3_portfolio' ) || is_tax( 'project_type' ) ) ) {
			$active = true;
		} elseif ( $target_id > 0 && is_page( $target_id ) ) {
			$active = true;
		}

		printf(
			'<li%1$s><a href="%2$s"%3$s>%4$s</a></li>',
			$active ? ' class="current-menu-item"' : '',
			esc_url( $url ),
			$active ? ' class="is-active"' : '',
			esc_html( $label )
		);
	}
	echo '</ul>';
}

/**
 * Highlight parent nav item on Single Service, Single Resource, Single Project, and Single Blog Post views.
 *
 * @param string[] $classes Menu item classes.
 * @param WP_Post  $item    Menu item object.
 * @return string[]
 */
function m3_hud_nav_active_classes( $classes, $item ) {
	if ( empty( $item->object_id ) ) {
		return $classes;
	}
	$oid = (int) $item->object_id;

	if ( is_singular( 'm3_service' ) && $oid === m3_hud_page_id( 'services' ) ) {
		$classes[] = 'current-menu-item';
	} elseif ( ( is_singular( 'm3_resource' ) || is_tax( 'resource_type' ) ) && $oid === m3_hud_page_id( 'resources' ) ) {
		$classes[] = 'current-menu-item';
	} elseif ( ( is_singular( 'm3_portfolio' ) || is_tax( 'project_type' ) ) && $oid === m3_hud_page_id( 'portfolio' ) ) {
		$classes[] = 'current-menu-item';
	} elseif ( ( is_singular( 'post' ) || is_category() || is_tag() ) && $oid === m3_hud_page_id( 'blog' ) ) {
		$classes[] = 'current-menu-item';
	}
	return $classes;
}
add_filter( 'nav_menu_css_class', 'm3_hud_nav_active_classes', 10, 2 );

/**
 * Secure Nonce + Honeypot Form Handler for Contact Inquiries and Creator Hub Signups.
 */
function m3_hud_handle_forms() {
	if ( 'POST' !== $_SERVER['REQUEST_METHOD'] || empty( $_POST['m3_hud_form_type'] ) ) {
		return;
	}

	$form_type = sanitize_key( wp_unslash( $_POST['m3_hud_form_type'] ) );
	if ( ! in_array( $form_type, array( 'contact_quote', 'creator_hub' ), true ) ) {
		return;
	}

	if ( empty( $_POST['m3_hud_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['m3_hud_nonce'] ) ), 'm3_hud_form_submit' ) ) {
		return;
	}

	if ( ! empty( $_POST['m3_company_fax'] ) ) {
		return;
	}

	$name    = isset( $_POST['m3_name'] ) ? sanitize_text_field( wp_unslash( $_POST['m3_name'] ) ) : '';
	$email   = isset( $_POST['m3_email'] ) ? sanitize_email( wp_unslash( $_POST['m3_email'] ) ) : '';
	$service = isset( $_POST['m3_service'] ) ? sanitize_text_field( wp_unslash( $_POST['m3_service'] ) ) : '';
	$budget  = isset( $_POST['m3_budget'] ) ? sanitize_text_field( wp_unslash( $_POST['m3_budget'] ) ) : '';
	$notes   = isset( $_POST['m3_notes'] ) ? sanitize_textarea_field( wp_unslash( $_POST['m3_notes'] ) ) : '';

	if ( is_email( $email ) ) {
		$to = get_theme_mod( 'm3_studio_email', get_option( 'admin_email' ) );
		if ( ! is_email( $to ) ) {
			$to = get_option( 'admin_email' );
		}

		$subject = ( 'creator_hub' === $form_type )
			? sprintf( '[MILEYM3DIA Creator Hub] New Member: %s', $email )
			: sprintf( '[MILEYM3DIA Inquiry] %s — %s', $service ? $service : 'Project', $name ? $name : $email );

		$body  = "Name: {$name}\nEmail: {$email}\n";
		if ( $service ) {
			$body .= "Service / Project Type: {$service}\n";
		}
		if ( $budget ) {
			$body .= "Estimated Budget: {$budget}\n";
		}
		if ( $notes ) {
			$body .= "\nMessage:\n{$notes}\n";
		}

		wp_mail( $to, $subject, $body, array( 'Reply-To: ' . $email ) );
	}

	$dest = ( 'creator_hub' === $form_type )
		? m3_hud_page_url( 'creator-hub', array( 'status' => 'joined' ) )
		: m3_hud_page_url( 'contact', array( 'status' => 'sent' ) );

	wp_safe_redirect( $dest );
	exit;
}
add_action( 'template_redirect', 'm3_hud_handle_forms' );

/**
 * Helper to ensure a hierarchical taxonomy term exists and assign it by integer term_id.
 *
 * @param int    $post_id   Post ID.
 * @param string $term_name Term name.
 * @param string $taxonomy  Taxonomy slug.
 */
function m3_hud_assign_term( $post_id, $term_name, $taxonomy ) {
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
 * Auto-Seed Core Pages, Dynamic Nav Menu, 4 Blog Articles, 6 Portfolio Projects,
 * and 6 Creator Resources/Downloads with Rich Single-Page Details.
 */
function m3_hud_seed_site() {
	if ( get_option( 'm3_hud_seeded_v40' ) ) {
		return;
	}

	m3_hud_register_cpts();

	$pages = array(
		'home'        => array( 'title' => 'Home', 'template' => '' ),
		'about'       => array( 'title' => 'About', 'template' => 'page-about.php' ),
		'services'    => array( 'title' => 'Services', 'template' => 'page-services.php' ),
		'portfolio'   => array( 'title' => 'Portfolio', 'template' => 'page-portfolio.php' ),
		'resources'   => array( 'title' => 'Resources', 'template' => 'page-resources.php' ),
		'blog'        => array( 'title' => 'Blog', 'template' => '' ),
		'creator-hub' => array( 'title' => 'Creator Hub', 'template' => 'page-creator-hub.php' ),
		'contact'     => array( 'title' => 'Contact', 'template' => 'page-contact.php' ),
	);

	$ids = array();
	foreach ( $pages as $slug => $info ) {
		$existing = get_page_by_path( $slug );
		$pid      = ( $existing instanceof WP_Post ) ? (int) $existing->ID : (int) wp_insert_post(
			array(
				'post_title'   => $info['title'],
				'post_name'    => $slug,
				'post_status'  => 'publish',
				'post_type'    => 'page',
				'post_content' => '',
			)
		);
		if ( $pid > 0 ) {
			$ids[ $slug ] = $pid;
			if ( ! empty( $info['template'] ) ) {
				update_post_meta( $pid, '_wp_page_template', $info['template'] );
			}
		}
	}

	if ( ! empty( $ids['home'] ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $ids['home'] );
		if ( ! empty( $ids['blog'] ) ) {
			update_option( 'page_for_posts', $ids['blog'] );
		}
	}

	// Build Primary Navigation Menu bound to WordPress Page IDs (zero hardcoded URLs).
	$menu_name = 'MILEYM3DIA Studio Menu';
	$menu_obj  = wp_get_nav_menu_object( $menu_name );
	$menu_id   = $menu_obj ? (int) $menu_obj->term_id : (int) wp_create_nav_menu( $menu_name );

	if ( $menu_id > 0 && ! is_wp_error( $menu_id ) ) {
		$existing_items = wp_get_nav_menu_items( $menu_id );
		if ( empty( $existing_items ) ) {
			$pos = 1;
			foreach ( array( 'home', 'about', 'services', 'portfolio', 'resources', 'blog', 'creator-hub', 'contact' ) as $slug ) {
				if ( empty( $ids[ $slug ] ) ) {
					continue;
				}
				wp_update_nav_menu_item(
					$menu_id,
					0,
					array(
						'menu-item-title'     => $pages[ $slug ]['title'],
						'menu-item-object'    => 'page',
						'menu-item-object-id' => $ids[ $slug ],
						'menu-item-type'      => 'post_type',
						'menu-item-status'    => 'publish',
						'menu-item-position'  => $pos++,
					)
				);
			}
		}

		$locs = get_theme_mod( 'nav_menu_locations', array() );
		if ( ! is_array( $locs ) ) {
			$locs = array();
		}
		$curr_menu = ! empty( $locs['primary'] ) ? wp_get_nav_menu_object( $locs['primary'] ) : false;
		if ( empty( $curr_menu ) || ( isset( $curr_menu->name ) && 0 === strpos( $curr_menu->name, 'MILEYM3DIA ' ) ) ) {
			$locs['primary'] = $menu_id;
			set_theme_mod( 'nav_menu_locations', $locs );
		}
	}

	// Draft default "Hello world!" if present.
	$hello = get_page_by_path( 'hello-world', OBJECT, 'post' );
	if ( $hello instanceof WP_Post && 'Hello world!' === $hello->post_title ) {
		wp_update_post(
			array(
				'ID'          => $hello->ID,
				'post_status' => 'draft',
			)
		);
	}

	// Seed 4 Clean Blog Articles.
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
				'slug'    => 'how-to-plan-a-video-shoot-on-a-budget',
				'title'   => 'How to Plan a Video Shoot on a Budget Without Cutting Quality',
				'cat'     => 'Video Production',
				'img_key' => 'cinema',
				'excerpt' => 'A practical pre-production checklist for clean lighting, crisp location sound, and intentional framing without overspending.',
				'content' => '<p>Great video work comes from clear pre-production long before shoot day. Locking your shot list, lighting contrast, and clean location audio makes even a lean single-day shoot look and feel high-end.</p><h2>1. Plan Every Setup Around the Edit</h2><p>Map each camera setup directly to an opening hook, key story beat, detail insert, and closing call to action so nothing gets wasted on set.</p><h2>2. Shape Light &amp; Protect Audio</h2><p>Negative fill and directional key light add instant depth, while clean lavalier and boom capture carry the authority of the final cut.</p>',
			),
			array(
				'slug'    => 'building-fast-custom-wordpress-websites',
				'title'   => 'What Makes a Custom WordPress Website Fast & Easy to Manage',
				'cat'     => 'Web & Digital',
				'img_key' => 'web',
				'excerpt' => 'Why self-hosted typography, clean custom templates, and simple Customizer controls beat heavy page-builder bloat.',
				'content' => '<p>A studio or business website should load fast on every phone and let you update prices, photos, and copy inside WordPress without digging through code.</p><h2>Keep the Stack Lean</h2><p>Self-hosted fonts, clean semantic HTML, and native WordPress Customizer controls keep performance snappy and maintenance stress-free.</p>',
			),
			array(
				'slug'    => 'layering-textures-in-music-production',
				'title'   => 'Layering Analog & Room Textures in Modern Music Production',
				'cat'     => 'Music & Audio',
				'img_key' => 'music',
				'excerpt' => 'How subtle room tone, foley layers, and bus saturation turn flat arrangements into wide, memorable records.',
				'content' => '<p>The difference between a stock loop and a record people replay often comes down to tactile movement—subtle room air, percussion foley, and warm bus compression.</p><h2>Export Stems for Visual Cuts</h2><p>Printing separate drum, bass, vocal, and instrumental stems makes cutting 60-second trailers and 15-second social versions effortless.</p>',
			),
			array(
				'slug'    => 'building-a-consistent-visual-identity-for-creators',
				'title'   => 'Building a Consistent Visual Identity Across Video, Web & Social',
				'cat'     => 'Branding',
				'img_key' => 'branding',
				'excerpt' => 'How a focused 3-color system, bold condensed typography, and repeatable templates make your brand recognizable anywhere.',
				'content' => '<p>When your video grades, website, cover art, and social reels all share one disciplined color and type system, viewers recognize your work before even reading your name.</p><h2>Pick One Signature Accent</h2><p>Anchor dark and light surfaces first, then reserve your primary brand color for key focal points and calls to action.</p>',
			),
		);

		foreach ( $starter_posts as $sp ) {
			if ( ! get_page_by_path( $sp['slug'], OBJECT, 'post' ) ) {
				$term   = wp_insert_term( $sp['cat'], 'category' );
				$cat_id = 0;
				if ( is_wp_error( $term ) && isset( $term->error_data['term_exists'] ) ) {
					$cat_id = (int) $term->error_data['term_exists'];
				} elseif ( is_array( $term ) && isset( $term['term_id'] ) ) {
					$cat_id = (int) $term['term_id'];
				}

				$post_id = wp_insert_post(
					array(
						'post_title'    => $sp['title'],
						'post_name'     => $sp['slug'],
						'post_excerpt'  => $sp['excerpt'],
						'post_content'  => $sp['content'],
						'post_status'   => 'publish',
						'post_type'     => 'post',
						'post_category' => $cat_id ? array( $cat_id ) : array(),
					)
				);
				if ( $post_id && ! is_wp_error( $post_id ) ) {
					update_post_meta( $post_id, '_m3_card_img_key', $sp['img_key'] );
				}
			}
		}
	}

	// Seed 6 Portfolio Projects (m3_portfolio).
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
				'slug'    => 'night-session-artist-music-video',
				'title'   => 'Night Session — Artist Music Video & Launch Campaign',
				'cat'     => 'Video',
				'img_key' => 'cinema',
				'spec'    => '4K Anamorphic · Directing & Custom Film Grade',
				'excerpt' => 'Night exterior performance shoot, anamorphic lens package, custom 500T color grade, and vertical release cutdowns.',
			),
			array(
				'slug'    => 'studio-flagship-wordpress-platform',
				'title'   => 'Brand Flagship — Custom WordPress Website',
				'cat'     => 'Websites',
				'img_key' => 'web',
				'spec'    => 'Custom WordPress Theme · Mobile-First UX',
				'excerpt' => 'Fast, responsive dark-mode WordPress build with custom project filtering, resource downloads, and full Customizer control.',
			),
			array(
				'slug'    => 'streetwear-capsule-brand-identity',
				'title'   => 'Streetwear Capsule — Visual Identity & Packaging',
				'cat'     => 'Branding',
				'img_key' => 'branding',
				'spec'    => 'Logo System · Apparel Graphics & Lookbook',
				'excerpt' => 'Complete logo lockup, garment tags, packaging system, and launch campaign art direction.',
			),
			array(
				'slug'    => 'commercial-product-launch-film',
				'title'   => 'Commercial Product Reveal & Sound Design',
				'cat'     => 'Video',
				'img_key' => 'cinema',
				'spec'    => 'Studio Lighting · Gimbal Cinema & Foley',
				'excerpt' => 'High-contrast studio lighting, precision camera movement, and custom tactile sound design for a flagship product launch.',
			),
			array(
				'slug'    => 'independent-ep-production-and-mix',
				'title'   => 'Independent EP — Original Production, Mix & Master',
				'cat'     => 'Music',
				'img_key' => 'music',
				'spec'    => 'Beat Production · Vocal Tracking & Mastering',
				'excerpt' => 'Full five-track production, vocal engineering, analog bus saturation, and streaming-ready masters.',
			),
			array(
				'slug'    => 'creator-toolkit-digital-storefront',
				'title'   => 'Creator Toolkit — Resource Library & Storefront',
				'cat'     => 'Websites',
				'img_key' => 'web',
				'spec'    => 'WordPress + Instant Digital Downloads',
				'excerpt' => 'Clean digital download library with single product pages, instant delivery, and member signup flows.',
			),
			array(
				'slug'    => 'documentary-short-soundtrack-and-grade',
				'title'   => 'City After Dark — Short Film Grade & Original Score',
				'cat'     => 'Music',
				'img_key' => 'music',
				'spec'    => 'Original Synth Score · 500T Color Grade',
				'excerpt' => 'Custom analog synth score, location sound mix, and theatrical color grade for an independent short documentary.',
			),
		);

		foreach ( $projects as $proj ) {
			$pid = wp_insert_post(
				array(
					'post_type'    => 'm3_portfolio',
					'post_status'  => 'publish',
					'post_name'    => $proj['slug'],
					'post_title'   => $proj['title'],
					'post_excerpt' => $proj['excerpt'],
					'post_content' => '<p>' . esc_html( $proj['excerpt'] ) . '</p><h2>Production Overview</h2><p>Produced end-to-end by MILEYM3DIA—combining creative direction, technical execution, and multi-format delivery ready for web, broadcast, and social platforms.</p>',
				)
			);
			if ( $pid && ! is_wp_error( $pid ) ) {
				m3_hud_assign_term( $pid, $proj['cat'], 'project_type' );
				update_post_meta( $pid, '_m3_card_img_key', $proj['img_key'] );
				update_post_meta( $pid, '_m3_project_spec', $proj['spec'] );
			}
		}
	}

	// Seed 6 Creator Resources / Tools / Downloads (m3_resource) with full Single Item Page specs.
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
				'slug'    => 'cinema-color-lut-pack',
				'title'   => 'Cinema Color LUT Pack',
				'cat'     => 'Presets & LUTs',
				'img_key' => 'cinema',
				'badge'   => 'FREE DOWNLOAD',
				'format'  => '12 .CUBE LUTs · 33-Point Precision',
				'compat'  => 'Premiere Pro, DaVinci Resolve, Final Cut Pro, CapCut',
				'price'   => 'Free · Commercial & Personal Use',
				'excerpt' => '12 signature cinema color grading LUTs built for Premiere Pro, DaVinci Resolve, and Final Cut with smooth highlight roll-off.',
				'content' => '<p>Designed by MILEYM3DIA for fast, repeatable color grading across music videos, brand films, and social reels. Each LUT preserves natural skin tones while adding rich shadow contrast.</p><h2>What Is Included</h2><ul><li>6 Tungsten &amp; Night Exterior .CUBE grading LUTs</li><li>6 Clean Daylight Commercial .CUBE LUTs</li><li>Rec.709 &amp; Log-input versions + quick PDF exposure guide</li></ul><h2>How to Use</h2><p>Import into DaVinci Resolve or Premiere Pro (Lumetri Color → Creative), balance exposure and white balance first, and set LUT intensity between 65% and 85%.</p>',
			),
			array(
				'slug'    => 'social-reel-and-cover-art-kit',
				'title'   => 'Social Reel & Cover Art Kit',
				'cat'     => 'Templates',
				'img_key' => 'branding',
				'badge'   => 'TEMPLATES',
				'format'  => 'PSD + PNG Overlays · 9:16, 1:1 & 16:9',
				'compat'  => 'Photoshop, Premiere Pro, DaVinci Resolve, Canva',
				'price'   => 'Free · Instant Download',
				'excerpt' => 'Modular vertical motion title frames, YouTube thumbnail layouts, safe-zone guides, and release cover templates.',
				'content' => '<p>Keep your visual releases sharp across Reels, Shorts, YouTube, and streaming platforms without rebuilding layouts from scratch every week.</p><h2>What Is Included</h2><ul><li>9:16 Vertical Reel Title Frames &amp; UI Safe-Zone Overlays</li><li>16:9 High-Contrast YouTube Thumbnail Grids</li><li>3000x3000 Single &amp; Album Release Cover Art Templates</li></ul>',
			),
			array(
				'slug'    => 'vocal-chain-and-mix-presets',
				'title'   => 'Vocal Chain & Mix Presets',
				'cat'     => 'Audio Tools',
				'img_key' => 'music',
				'badge'   => 'AUDIO PRESETS',
				'format'  => 'Vocal Chains + 25 Transition WAV Stems',
				'compat'  => 'Logic Pro, Ableton Live, FL Studio & All Video NLEs',
				'price'   => 'Free · 100% Royalty-Free',
				'excerpt' => 'Punchy studio vocal chains, drum bus saturation racks, and 24-bit transition SFX stems for producers and editors.',
				'content' => '<p>Dial in upfront vocals and clean transition energy fast using the exact stock-plugin vocal chains and 24-bit sound effects crafted inside MILEYM3DIA.</p><h2>What Is Included</h2><ul><li>Lead Vocal, Ad-Lib Width &amp; Master Bus Preset Chains</li><li>25 Royalty-Free Risers, Sub-Drops &amp; Tape Hit WAVs (48kHz / 24-bit)</li><li>Quick vocal level &amp; LUFS loudness reference sheet</li></ul>',
			),
			array(
				'slug'    => 'brand-identity-starter-kit',
				'title'   => 'Brand Identity Starter Kit',
				'cat'     => 'Templates',
				'img_key' => 'web',
				'badge'   => 'STARTER KIT',
				'format'  => '12-Slide Brand Deck · Figma & PDF',
				'compat'  => 'Figma, Google Slides, Keynote & PDF',
				'price'   => 'Free · Creator & Client Use',
				'excerpt' => 'Clean brand guidelines deck, color ratio sheet, and logo presentation grids for creators and client projects.',
				'content' => '<p>Present logos, color palettes, and typography systems with clarity. Built around the 60-30-10 color balance method so client presentations look cohesive immediately.</p><h2>What Is Included</h2><ul><li>12-Slide Editable Brand Identity Guidelines Template</li><li>Logo Clear-Space, Dark/Light Lockup &amp; Color Swatch Sheets</li></ul>',
			),
			array(
				'slug'    => 'production-shoot-checklist',
				'title'   => 'Production Shoot Checklist & Call Sheet',
				'cat'     => 'Checklists',
				'img_key' => 'cinema',
				'badge'   => 'CHECKLIST',
				'format'  => 'Call Sheet + Gear Matrix · Sheets & PDF',
				'compat'  => 'Google Sheets, Excel, Notion & Printable PDF',
				'price'   => 'Free · Studio Workflow Tool',
				'excerpt' => 'Complete pre-shoot camera, lighting, audio, battery, and call-sheet checklist so nothing gets left behind.',
				'content' => '<p>Run leaner, calmer shoot days with a single pre-flight checklist covering camera bodies, lenses, media cards, audio backup, lighting modifiers, and crew call times.</p><h2>What Is Included</h2><ul><li>1-Page Crew &amp; Talent Call Sheet Template</li><li>Pre-Shoot Gear Pack &amp; Media Backup Verification List</li></ul>',
			),
			array(
				'slug'    => 'content-planning-calendar',
				'title'   => '30-Day Content & Release Calendar',
				'cat'     => 'Checklists',
				'img_key' => 'web',
				'badge'   => 'PLANNER',
				'format'  => '30-Day Release Tracker · Sheets & CSV',
				'compat'  => 'Google Sheets, Notion & Excel',
				'price'   => 'Free · Instant Access',
				'excerpt' => '30-day multi-platform release planner for organizing shoots, edits, thumbnails, and launch dates in one view.',
				'content' => '<p>Plan music drops, client campaigns, or weekly creator uploads from scripting through final export without losing track of deliverables.</p><h2>What Is Included</h2><ul><li>30-Day Content Status Board (Idea → Shoot → Edit → Live)</li><li>Multi-Format Deliverable Checklist (16:9, 9:16, 4:5)</li></ul>',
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
				m3_hud_assign_term( $rid, $res['cat'], 'resource_type' );
				update_post_meta( $rid, '_m3_card_img_key', $res['img_key'] );
				update_post_meta( $rid, '_m3_resource_badge', $res['badge'] );
				update_post_meta( $rid, '_m3_resource_format', $res['format'] );
				update_post_meta( $rid, '_m3_resource_compat', $res['compat'] );
				update_post_meta( $rid, '_m3_resource_price', $res['price'] );
			}
		}
	}

	flush_rewrite_rules();
	update_option( 'm3_hud_seeded_v40', 1 );
}
add_action( 'after_switch_theme', 'm3_hud_seed_site' );
add_action( 'init', 'm3_hud_seed_site', 20 );

/**
 * Ensure core project_type & resource_type terms always exist and automatically
 * attach to any published Portfolio / Resource items (including items migrated
 * from previous themes using project_category / resource_category or created without terms).
 */
function m3_hud_ensure_filter_terms() {
	global $wpdb;

	foreach ( array( 'Video', 'Websites', 'Branding', 'Music' ) as $pt_name ) {
		if ( ! term_exists( $pt_name, 'project_type' ) ) {
			wp_insert_term( $pt_name, 'project_type' );
		}
	}

	foreach ( array( 'Presets & LUTs', 'Templates', 'Audio Tools', 'Checklists' ) as $rt_name ) {
		if ( ! term_exists( $rt_name, 'resource_type' ) ) {
			wp_insert_term( $rt_name, 'resource_type' );
		}
	}

	// Ensure existing Portfolio & Resources pages have the right template assigned.
	foreach ( array( 'portfolio' => 'page-portfolio.php', 'resources' => 'page-resources.php' ) as $p_slug => $p_tpl ) {
		$pg = get_page_by_path( $p_slug );
		if ( $pg instanceof WP_Post ) {
			$cur_tpl = get_post_meta( $pg->ID, '_wp_page_template', true );
			if ( empty( $cur_tpl ) || 'default' === $cur_tpl ) {
				update_post_meta( $pg->ID, '_wp_page_template', $p_tpl );
			}
		}
	}

	$portfolio_posts = get_posts(
		array(
			'post_type'      => 'm3_portfolio',
			'post_status'    => 'publish',
			'posts_per_page' => 50,
		)
	);

	foreach ( $portfolio_posts as $p_post ) {
		$cur_terms = get_the_terms( $p_post->ID, 'project_type' );
		if ( is_array( $cur_terms ) && ! empty( $cur_terms ) ) {
			continue;
		}

		// Check if post had a term in another theme's taxonomy (e.g. project_category).
		$legacy_name = $wpdb->get_var(
			$wpdb->prepare(
				"SELECT t.name FROM {$wpdb->terms} t
				 INNER JOIN {$wpdb->term_taxonomy} tt ON t.term_id = tt.term_id
				 INNER JOIN {$wpdb->term_relationships} tr ON tt.term_taxonomy_id = tr.term_taxonomy_id
				 WHERE tr.object_id = %d AND tt.taxonomy IN ('project_category', 'work_discipline')
				 LIMIT 1",
				$p_post->ID
			)
		);

		$haystack = strtolower( ( $legacy_name ? $legacy_name . ' ' : '' ) . $p_post->post_title . ' ' . get_post_meta( $p_post->ID, '_m3_project_spec', true ) );
		if ( preg_match( '/(web|wordpress|website|storefront|platform)/', $haystack ) ) {
			$inferred = 'Websites';
		} elseif ( preg_match( '/(original score|synth score|soundtrack|mix|master|\bep\b|beat|vocal)/', $haystack ) ) {
			$inferred = 'Music';
		} elseif ( preg_match( '/(video|film|anamorphic|gimbal|commercial|reel|shoot)/', $haystack ) ) {
			$inferred = 'Video';
		} elseif ( preg_match( '/(music|audio)/', $haystack ) ) {
			$inferred = 'Music';
		} elseif ( preg_match( '/(brand|identity|logo|packaging|streetwear|capsule)/', $haystack ) ) {
			$inferred = 'Branding';
		} else {
			$inferred = 'Video';
		}
		m3_hud_assign_term( $p_post->ID, $inferred, 'project_type' );
	}

	$resource_posts = get_posts(
		array(
			'post_type'      => 'm3_resource',
			'post_status'    => 'publish',
			'posts_per_page' => 50,
		)
	);

	foreach ( $resource_posts as $r_post ) {
		$cur_rterms = get_the_terms( $r_post->ID, 'resource_type' );
		if ( is_array( $cur_rterms ) && ! empty( $cur_rterms ) ) {
			continue;
		}

		$legacy_rname = $wpdb->get_var(
			$wpdb->prepare(
				"SELECT t.name FROM {$wpdb->terms} t
				 INNER JOIN {$wpdb->term_taxonomy} tt ON t.term_id = tt.term_id
				 INNER JOIN {$wpdb->term_relationships} tr ON tt.term_taxonomy_id = tr.term_taxonomy_id
				 WHERE tr.object_id = %d AND tt.taxonomy IN ('resource_category')
				 LIMIT 1",
				$r_post->ID
			)
		);

		$rhay = strtolower( ( $legacy_rname ? $legacy_rname . ' ' : '' ) . $r_post->post_title . ' ' . get_post_meta( $r_post->ID, '_m3_resource_badge', true ) );
		if ( preg_match( '/(lut|color|grade)/', $rhay ) ) {
			$rinferred = 'Presets & LUTs';
		} elseif ( preg_match( '/(audio|vocal|sfx|foley|riser|wav|mix)/', $rhay ) ) {
			$rinferred = 'Audio Tools';
		} elseif ( preg_match( '/(checklist|calendar|binder|guide|planner|audit)/', $rhay ) ) {
			$rinferred = 'Checklists';
		} else {
			$rinferred = 'Templates';
		}
		m3_hud_assign_term( $r_post->ID, $rinferred, 'resource_type' );
	}
}
add_action( 'init', 'm3_hud_ensure_filter_terms', 25 );

/**
 * Flush CPT rewrite rules cleanly on theme switch.
 */
function m3_hud_flush_rewrites() {
	m3_hud_register_cpts();
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'm3_hud_flush_rewrites', 30 );
