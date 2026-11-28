<?php
/**
 * MILEYM3DIA Studio — Theme Setup, CPTs & Starter Content
 *
 * @package mileym3dia-hud
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'M3_STUDIO_VERSION', '3.0.0' );

function m3_hud_setup() {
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
			'primary' => __( 'Primary Navigation', 'mileym3dia-hud' ),
		)
	);
}
add_action( 'after_setup_theme', 'm3_hud_setup' );

function m3_hud_enqueue() {
	wp_enqueue_style(
		'm3-studio-style',
		get_stylesheet_uri(),
		array(),
		M3_STUDIO_VERSION
	);

	wp_enqueue_script(
		'm3-studio-nav',
		get_template_directory_uri() . '/assets/js/navigation.js',
		array(),
		M3_STUDIO_VERSION,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'm3_hud_enqueue' );

/**
 * Register Portfolio & Creator Resources Custom Post Types
 */
function m3_hud_register_cpts() {
	register_post_type(
		'm3_portfolio',
		array(
			'labels'       => array(
				'name'          => __( 'Portfolio', 'mileym3dia-hud' ),
				'singular_name' => __( 'Project', 'mileym3dia-hud' ),
			),
			'public'       => true,
			'menu_icon'    => 'dashicons-format-video',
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
				'name'          => __( 'Resources', 'mileym3dia-hud' ),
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
 * Helper to resolve default card image by index/topic when post has no featured thumbnail yet
 */
function m3_hud_card_image( $key = 'cinema' ) {
	$base = get_template_directory_uri() . '/assets/images/';
	$map  = array(
		'cinema'   => 'hero-cinema.jpg',
		'web'      => 'card-web.jpg',
		'music'    => 'card-music.jpg',
		'branding' => 'card-branding.jpg',
	);
	$file = isset( $map[ $key ] ) ? $map[ $key ] : 'hero-cinema.jpg';
	return $base . $file;
}

/**
 * Fallback Primary Navigation
 */
function m3_hud_fallback_menu() {
	$slug = is_singular() ? get_post_field( 'post_name', get_queried_object_id() ) : '';
	?>
	<ul>
		<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="<?php echo is_front_page() ? 'is-active' : ''; ?>">Home</a></li>
		<li><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>" class="<?php echo 'about' === $slug ? 'is-active' : ''; ?>">About</a></li>
		<li><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>" class="<?php echo 'services' === $slug ? 'is-active' : ''; ?>">Services</a></li>
		<li><a href="<?php echo esc_url( home_url( '/portfolio/' ) ); ?>" class="<?php echo 'portfolio' === $slug ? 'is-active' : ''; ?>">Portfolio</a></li>
		<li><a href="<?php echo esc_url( home_url( '/resources/' ) ); ?>" class="<?php echo 'resources' === $slug ? 'is-active' : ''; ?>">Resources</a></li>
		<li><a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>" class="<?php echo ( is_home() || is_singular( 'post' ) ) ? 'is-active' : ''; ?>">Blog</a></li>
		<li><a href="<?php echo esc_url( home_url( '/creator-hub/' ) ); ?>" class="<?php echo 'creator-hub' === $slug ? 'is-active' : ''; ?>">Creator Hub</a></li>
		<li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="<?php echo 'contact' === $slug ? 'is-active' : ''; ?>">Contact</a></li>
	</ul>
	<?php
}

/**
 * Auto-Seed Core Pages & 3 Balanced Starter Blog Articles on Theme Activation
 */
function m3_hud_seed_pages() {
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

	// Remove default "Hello world!" if untouched and seed 3 balanced studio articles
	$hello = get_page_by_path( 'hello-world', OBJECT, 'post' );
	if ( $hello ) {
		wp_delete_post( $hello->ID, true );
	}

	$starter_posts = array(
		array(
			'slug'    => 'how-to-plan-a-video-shoot-on-a-budget',
			'title'   => 'How to Plan a Video Shoot on a Budget',
			'cat'     => 'Creative Business',
			'img_key' => 'cinema',
			'excerpt' => 'A practical pre-production checklist for getting clean lighting, crisp audio, and cinematic framing without overspending.',
		),
		array(
			'slug'    => 'my-favorite-ai-and-web-tools-right-now',
			'title'   => 'My Favorite AI & Web Tools Right Now',
			'cat'     => 'Web & Tech',
			'img_key' => 'web',
			'excerpt' => 'The exact design, editing, and WordPress utilities we use every week to ship faster without sacrificing quality.',
		),
		array(
			'slug'    => 'layering-textures-in-music-production',
			'title'   => 'Layering Textures in Music Production',
			'cat'     => 'Music Production',
			'img_key' => 'music',
			'excerpt' => 'How subtle room tone, foley layers, and analog bus saturation turn flat beats into wide, dimensional records.',
		),
	);

	foreach ( $starter_posts as $sp ) {
		if ( ! get_page_by_path( $sp['slug'], OBJECT, 'post' ) ) {
			$term = term_exists( $sp['cat'], 'category' );
			if ( ! $term ) {
				$term = wp_insert_term( $sp['cat'], 'category' );
			}
			$cat_id = is_array( $term ) ? (int) $term['term_id'] : (int) $term;

			$post_id = wp_insert_post(
				array(
					'post_title'    => $sp['title'],
					'post_name'     => $sp['slug'],
					'post_excerpt'  => $sp['excerpt'],
					'post_content'  => '<p>' . esc_html( $sp['excerpt'] ) . '</p>',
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
add_action( 'after_switch_theme', 'm3_hud_seed_pages' );
