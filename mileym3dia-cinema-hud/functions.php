<?php
/**
 * MILEYM3DIA — Official M3 Cinema HUD Theme Functions
 *
 * Implements the 3-Pillar Zone Architecture from "Design System":
 * - Zone 01: M3 Studio   (#FF2825 Red)
 * - Zone 02: Creator Hub (#0088FF Blue)
 * - Zone 03: Insights    (#00DF59 Green)
 *
 * @package mileym3dia-hud
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'M3_HUD_VERSION', '2.0.0' );

function m3_hud_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);

	register_nav_menus(
		array(
			'primary' => __( 'Primary Studio Navigation', 'mileym3dia-hud' ),
		)
	);
}
add_action( 'after_setup_theme', 'm3_hud_setup' );

function m3_hud_enqueue() {
	wp_enqueue_style(
		'm3-hud-fonts',
		'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600;700&family=Syne:wght@700;800&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'm3-hud-style',
		get_stylesheet_uri(),
		array( 'm3-hud-fonts' ),
		M3_HUD_VERSION
	);

	wp_enqueue_script(
		'm3-hud-nav',
		get_template_directory_uri() . '/assets/js/navigation.js',
		array(),
		M3_HUD_VERSION,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'm3_hud_enqueue' );

/**
 * Register Portfolio Projects & Creator Hub Resources CPTs
 */
function m3_hud_register_cpts() {
	register_post_type(
		'm3_portfolio',
		array(
			'labels'       => array(
				'name'          => __( 'Portfolio Reels', 'mileym3dia-hud' ),
				'singular_name' => __( 'Project', 'mileym3dia-hud' ),
			),
			'public'       => true,
			'menu_icon'    => 'dashicons-video-alt3',
			'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
			'show_in_rest' => true,
		)
	);

	register_taxonomy(
		'project_type',
		'm3_portfolio',
		array(
			'label'        => __( 'Project Categories', 'mileym3dia-hud' ),
			'hierarchical' => true,
			'show_in_rest' => true,
		)
	);

	register_post_type(
		'm3_resource',
		array(
			'labels'       => array(
				'name'          => __( 'Hub Resources', 'mileym3dia-hud' ),
				'singular_name' => __( 'Resource', 'mileym3dia-hud' ),
			),
			'public'       => true,
			'menu_icon'    => 'dashicons-download',
			'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
			'show_in_rest' => true,
		)
	);

	register_taxonomy(
		'resource_type',
		'm3_resource',
		array(
			'label'        => __( 'Resource Types', 'mileym3dia-hud' ),
			'hierarchical' => true,
			'show_in_rest' => true,
		)
	);
}
add_action( 'init', 'm3_hud_register_cpts' );

/**
 * Resolve Active Pillar Zone (#FF2825 Studio, #0088FF Creator Hub, #00DF59 Insights)
 */
function m3_hud_get_zone( $post_id = null ) {
	if ( ! $post_id && is_singular() ) {
		$post_id = get_queried_object_id();
	}

	$slug     = $post_id ? get_post_field( 'post_name', $post_id ) : '';
	$template = $post_id ? get_page_template_slug( $post_id ) : '';

	$zones = array(
		'studio'   => array(
			'key'    => 'studio',
			'label'  => 'ZONE 01 // M3 STUDIO',
			'accent' => '#FF2825',
			'ink'    => '#FFFFFF',
			'slate'  => '[ SCENE 01 | TAKE 01 | 16MM ]',
		),
		'hub'      => array(
			'key'    => 'hub',
			'label'  => 'ZONE 02 // CREATOR HUB',
			'accent' => '#0088FF',
			'ink'    => '#FFFFFF',
			'slate'  => '[ SCENE 02 | HUB VAULT | 4K ]',
		),
		'insights' => array(
			'key'    => 'insights',
			'label'  => 'ZONE 03 // INSIGHTS & FIELD NOTES',
			'accent' => '#00DF59',
			'ink'    => '#060608',
			'slate'  => '[ SCENE 03 | DISPATCH | 24FPS ]',
		),
	);

	$active = 'studio';
	if ( in_array( $template, array( 'page-creator-hub.php', 'page-resources.php' ), true ) || in_array( $slug, array( 'creator-hub', 'resources' ), true ) || is_singular( 'm3_resource' ) ) {
		$active = 'hub';
	} elseif ( is_home() || is_archive() || is_singular( 'post' ) || 'blog' === $slug || 'insights' === $slug ) {
		$active = 'insights';
	}

	if ( $post_id ) {
		$override = get_post_meta( $post_id, '_m3_zone_key', true );
		if ( isset( $zones[ $override ] ) ) {
			$active = $override;
		}
	}

	return $zones[ $active ];
}

/**
 * Page Editor Meta Box for Assigning Any Page to Zone 01, Zone 02, or Zone 03
 */
function m3_hud_add_meta_box() {
	add_meta_box(
		'm3_hud_zone_box',
		__( 'M3 Pillar Zone Assignment', 'mileym3dia-hud' ),
		'm3_hud_render_zone_box',
		'page',
		'side',
		'high'
	);
}
add_action( 'add_meta_boxes', 'm3_hud_add_meta_box' );

function m3_hud_render_zone_box( $post ) {
	wp_nonce_field( 'm3_hud_save_zone', 'm3_hud_zone_nonce' );
	$val = get_post_meta( $post->ID, '_m3_zone_key', true );
	?>
	<p>
		<select name="m3_zone_key" style="width:100%;">
			<option value="" <?php selected( $val, '' ); ?>><?php esc_html_e( 'Automatic by Template', 'mileym3dia-hud' ); ?></option>
			<option value="studio" <?php selected( $val, 'studio' ); ?>><?php esc_html_e( 'Zone 01: M3 Studio (#FF2825 Red)', 'mileym3dia-hud' ); ?></option>
			<option value="hub" <?php selected( $val, 'hub' ); ?>><?php esc_html_e( 'Zone 02: Creator Hub (#0088FF Blue)', 'mileym3dia-hud' ); ?></option>
			<option value="insights" <?php selected( $val, 'insights' ); ?>><?php esc_html_e( 'Zone 03: Insights (#00DF59 Green)', 'mileym3dia-hud' ); ?></option>
		</select>
	</p>
	<?php
}

function m3_hud_save_zone( $post_id ) {
	if ( ! isset( $_POST['m3_hud_zone_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['m3_hud_zone_nonce'] ) ), 'm3_hud_save_zone' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_page', $post_id ) ) {
		return;
	}
	if ( isset( $_POST['m3_zone_key'] ) ) {
		update_post_meta( $post_id, '_m3_zone_key', sanitize_key( wp_unslash( $_POST['m3_zone_key'] ) ) );
	}
}
add_action( 'save_post_page', 'm3_hud_save_zone' );

/**
 * Fallback Navigation Menu
 */
function m3_hud_fallback_menu() {
	$slug = is_singular() ? get_post_field( 'post_name', get_queried_object_id() ) : '';
	?>
	<ul>
		<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="<?php echo is_front_page() ? 'is-active' : ''; ?>">Studio</a></li>
		<li><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>" class="<?php echo 'about' === $slug ? 'is-active' : ''; ?>">About</a></li>
		<li><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>" class="<?php echo 'services' === $slug ? 'is-active' : ''; ?>">Services</a></li>
		<li><a href="<?php echo esc_url( home_url( '/portfolio/' ) ); ?>" class="<?php echo 'portfolio' === $slug ? 'is-active' : ''; ?>">Portfolio</a></li>
		<li><a href="<?php echo esc_url( home_url( '/creator-hub/' ) ); ?>" class="<?php echo 'creator-hub' === $slug ? 'is-active' : ''; ?>">Creator Hub</a></li>
		<li><a href="<?php echo esc_url( home_url( '/resources/' ) ); ?>" class="<?php echo 'resources' === $slug ? 'is-active' : ''; ?>">Resources</a></li>
		<li><a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>" class="<?php echo ( is_home() || is_singular( 'post' ) ) ? 'is-active' : ''; ?>">Insights</a></li>
		<li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="<?php echo 'contact' === $slug ? 'is-active' : ''; ?>">Contact</a></li>
	</ul>
	<?php
}

/**
 * Auto-Seed Core Pages on Theme Activation
 */
function m3_hud_seed_pages() {
	$pages = array(
		'home'        => array( 'title' => 'Home', 'template' => '' ),
		'about'       => array( 'title' => 'About', 'template' => 'page-about.php' ),
		'services'    => array( 'title' => 'Services', 'template' => 'page-services.php' ),
		'portfolio'   => array( 'title' => 'Portfolio', 'template' => 'page-portfolio.php' ),
		'creator-hub' => array( 'title' => 'Creator Hub', 'template' => 'page-creator-hub.php' ),
		'resources'   => array( 'title' => 'Resources', 'template' => 'page-resources.php' ),
		'blog'        => array( 'title' => 'Insights', 'template' => '' ),
		'contact'     => array( 'title' => 'Contact', 'template' => 'page-contact.php' ),
	);

	$ids = array();
	foreach ( $pages as $slug => $info ) {
		$existing = get_page_by_path( $slug );
		$pid      = $existing ? $existing->ID : wp_insert_post(
			array(
				'post_title'   => $info['title'],
				'post_name'    => $slug,
				'post_status'  => 'publish',
				'post_type'    => 'page',
				'post_content' => '',
			)
		);
		if ( $pid && ! is_wp_error( $pid ) ) {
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
}
add_action( 'after_switch_theme', 'm3_hud_seed_pages' );
