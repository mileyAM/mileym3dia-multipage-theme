<?php
/**
 * MILEYM3DIA Studio — Constant Auth Controls, Branded Login/Register Portal & Download Gating
 *
 * Provides:
 *   1. Front-end Sign In & Create Account processing for page-login.php (/login/)
 *   2. Toggleable Download / Resource access rules (Global Customizer mode + Per-Item meta)
 *   3. Clear visual status helpers so visitors always know what is public vs. member-only
 *   4. Branded MILEYM3DIA styling on native WordPress wp-login.php
 *
 * @package mileym3dia-hud
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Resolve the branded Studio Login / Register portal URL.
 *
 * @param string $redirect_to Optional URL to return to after login/register.
 * @param string $tab         Optional active tab ('login' or 'register').
 * @return string
 */
function m3_hud_login_url( $redirect_to = '', $tab = '' ) {
	$url = m3_hud_page_url( 'login' );
	if ( empty( $url ) || home_url( '/login/' ) === $url && ! get_page_by_path( 'login' ) ) {
		$tpl_pages = get_posts(
			array(
				'post_type'      => 'page',
				'post_status'    => 'publish',
				'posts_per_page' => 1,
				'fields'         => 'ids',
				'meta_key'       => '_wp_page_template',
				'meta_value'     => 'page-login.php',
			)
		);
		if ( ! empty( $tpl_pages ) ) {
			$url = get_permalink( (int) $tpl_pages[0] );
		} else {
			$url = wp_login_url();
		}
	}

	if ( ! empty( $tab ) && 'register' === $tab ) {
		$url = add_query_arg( 'tab', 'register', $url );
	}
	if ( ! empty( $redirect_to ) ) {
		$url = add_query_arg( 'redirect_to', rawurlencode( $redirect_to ), $url );
	}
	return $url;
}

/**
 * Determine whether a Resource / Download requires a logged-in member account.
 *
 * Controlled globally in Customizer -> Member Login & Download Access:
 *   - 'per_item'    (Default): Uses each Resource's own Access Level meta box setting
 *   - 'all_members' : Every Resource download requires login
 *   - 'all_public'  : Every Resource download is public without login
 *
 * @param int $post_id Resource post ID.
 * @return bool
 */
function m3_hud_resource_requires_login( $post_id ) {
	$mode = get_theme_mod( 'm3_downloads_access_mode', 'per_item' );
	if ( 'all_public' === $mode ) {
		return false;
	}
	if ( 'all_members' === $mode ) {
		return true;
	}
	$item_access = get_post_meta( (int) $post_id, '_m3_resource_access', true );
	return ( 'members' === $item_access );
}

/**
 * Return structured access status, badge text, and action URL for any Resource item.
 *
 * @param int $post_id Resource post ID.
 * @return array{requires_login:bool, is_logged_in:bool, can_download:bool, status_label:string, status_class:string, action_url:string, button_label:string, is_external:bool}
 */
function m3_hud_resource_access_info( $post_id ) {
	$post_id        = (int) $post_id;
	$requires_login = m3_hud_resource_requires_login( $post_id );
	$logged_in      = is_user_logged_in();
	$can_download   = ( ! $requires_login || $logged_in );

	$dl_url  = (string) get_post_meta( $post_id, '_m3_resource_download_url', true );
	$btn_lbl = (string) get_post_meta( $post_id, '_m3_resource_btn_label', true );
	$item_permalink = get_permalink( $post_id );

	if ( ! $requires_login ) {
		$status_label = __( 'OPEN DOWNLOAD', 'mileym3dia-hud' );
		$status_class = 'm3-access-pill--public';
	} elseif ( $logged_in ) {
		$status_label = __( 'MEMBER UNLOCKED', 'mileym3dia-hud' );
		$status_class = 'm3-access-pill--unlocked';
	} else {
		$status_label = __( 'LOGIN TO DOWNLOAD', 'mileym3dia-hud' );
		$status_class = 'm3-access-pill--locked';
	}

	if ( ! $can_download ) {
		$action_url   = m3_hud_login_url( $item_permalink );
		$button_label = __( 'LOGIN / REGISTER TO DOWNLOAD →', 'mileym3dia-hud' );
		$is_external  = false;
	} else {
		$hub_url      = m3_hud_page_url( 'creator-hub' );
		$action_url   = ! empty( $dl_url ) ? $dl_url : add_query_arg( 'resource', get_post_field( 'post_name', $post_id ), $hub_url );
		$button_label = ! empty( $btn_lbl ) ? $btn_lbl : ( ! empty( $dl_url ) ? __( 'DOWNLOAD RESOURCE ↓', 'mileym3dia-hud' ) : __( 'GET INSTANT ACCESS ›', 'mileym3dia-hud' ) );
		$is_external  = ! empty( $dl_url );
	}

	return array(
		'requires_login' => $requires_login,
		'is_logged_in'   => $logged_in,
		'can_download'   => $can_download,
		'status_label'   => $status_label,
		'status_class'   => $status_class,
		'action_url'     => $action_url,
		'button_label'   => $button_label,
		'is_external'    => $is_external,
	);
}

/**
 * Process Sign In & Create Account submissions from the branded /login/ portal
 * early on 'init' so authentication cookies set cleanly before output begins.
 */
function m3_hud_handle_auth_forms() {
	if ( 'POST' !== ( isset( $_SERVER['REQUEST_METHOD'] ) ? $_SERVER['REQUEST_METHOD'] : '' ) ) {
		return;
	}
	if ( empty( $_POST['m3_portal_action'] ) ) {
		return;
	}

	$action = sanitize_key( wp_unslash( $_POST['m3_portal_action'] ) );
	if ( ! in_array( $action, array( 'login', 'register' ), true ) ) {
		return;
	}

	$GLOBALS['m3_portal_active_tab'] = $action;

	if ( ! isset( $_POST['m3_auth_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['m3_auth_nonce'] ) ), 'm3_hud_portal_auth' ) ) {
		$GLOBALS['m3_portal_error'] = __( 'Security check expired. Please try submitting again.', 'mileym3dia-hud' );
		return;
	}

	$raw_redirect = isset( $_POST['redirect_to'] ) ? esc_url_raw( wp_unslash( $_POST['redirect_to'] ) ) : '';
	$safe_dest    = ! empty( $raw_redirect ) ? wp_validate_redirect( $raw_redirect, m3_hud_page_url( 'resources' ) ) : m3_hud_login_url();

	if ( 'login' === $action ) {
		$login_user = isset( $_POST['m3_user_login'] ) ? sanitize_text_field( wp_unslash( $_POST['m3_user_login'] ) ) : '';
		$login_pass = isset( $_POST['m3_user_pass'] ) ? (string) wp_unslash( $_POST['m3_user_pass'] ) : '';
		$remember   = ! empty( $_POST['m3_remember'] );

		if ( '' === $login_user || '' === $login_pass ) {
			$GLOBALS['m3_portal_error'] = __( 'Please enter both your username/email and password.', 'mileym3dia-hud' );
			return;
		}

		$user = wp_signon(
			array(
				'user_login'    => $login_user,
				'user_password' => $login_pass,
				'remember'      => $remember,
			),
			is_ssl()
		);

		if ( is_wp_error( $user ) ) {
			$GLOBALS['m3_portal_error'] = __( 'Invalid username/email or password. Please check your credentials and try again.', 'mileym3dia-hud' );
			return;
		}

		wp_safe_redirect( $safe_dest );
		exit;
	}

	if ( 'register' === $action ) {
		if ( ! (bool) get_theme_mod( 'm3_allow_portal_registration', true ) ) {
			$GLOBALS['m3_portal_error'] = __( 'New member registration is currently closed by the studio administrator.', 'mileym3dia-hud' );
			return;
		}

		$username = isset( $_POST['m3_reg_username'] ) ? sanitize_user( wp_unslash( $_POST['m3_reg_username'] ), true ) : '';
		$email    = isset( $_POST['m3_reg_email'] ) ? sanitize_email( wp_unslash( $_POST['m3_reg_email'] ) ) : '';
		$password = isset( $_POST['m3_reg_password'] ) ? (string) wp_unslash( $_POST['m3_reg_password'] ) : '';
		$name     = isset( $_POST['m3_reg_name'] ) ? sanitize_text_field( wp_unslash( $_POST['m3_reg_name'] ) ) : '';

		if ( strlen( $username ) < 3 ) {
			$GLOBALS['m3_portal_error'] = __( 'Please choose a username with at least 3 characters (letters, numbers, underscores).', 'mileym3dia-hud' );
			return;
		}
		if ( ! is_email( $email ) ) {
			$GLOBALS['m3_portal_error'] = __( 'Please enter a valid email address.', 'mileym3dia-hud' );
			return;
		}
		if ( strlen( $password ) < 6 ) {
			$GLOBALS['m3_portal_error'] = __( 'Please choose a password with at least 6 characters.', 'mileym3dia-hud' );
			return;
		}
		if ( username_exists( $username ) ) {
			$GLOBALS['m3_portal_error'] = __( 'That username is already taken. Try another or switch to Sign In.', 'mileym3dia-hud' );
			return;
		}
		if ( email_exists( $email ) ) {
			$GLOBALS['m3_portal_error'] = __( 'An account with that email already exists. Please Sign In instead.', 'mileym3dia-hud' );
			return;
		}

		$user_id = wp_create_user( $username, $password, $email );
		if ( is_wp_error( $user_id ) ) {
			$GLOBALS['m3_portal_error'] = $user_id->get_error_message();
			return;
		}

		if ( '' !== $name ) {
			wp_update_user(
				array(
					'ID'           => $user_id,
					'display_name' => $name,
					'first_name'   => $name,
				)
			);
		}

		wp_set_current_user( $user_id );
		wp_set_auth_cookie( $user_id, true, is_ssl() );

		$welcome_dest = ! empty( $raw_redirect ) ? $safe_dest : add_query_arg( 'welcome', '1', m3_hud_login_url() );
		wp_safe_redirect( $welcome_dest );
		exit;
	}
}
add_action( 'init', 'm3_hud_handle_auth_forms', 15 );

/**
 * Ensure the /login/ Member Portal page exists on both fresh and upgraded WordPress sites,
 * and seed mixed public/member-gated example state on Resources once so gating is immediately clear.
 */
function m3_hud_ensure_login_page() {
	if ( get_option( 'm3_hud_login_seeded_v50' ) ) {
		return;
	}

	$existing = get_page_by_path( 'login' );
	$pid      = ( $existing instanceof WP_Post ) ? (int) $existing->ID : (int) wp_insert_post(
		array(
			'post_title'   => 'Member Login',
			'post_name'    => 'login',
			'post_status'  => 'publish',
			'post_type'    => 'page',
			'post_content' => '',
		)
	);

	if ( $pid > 0 ) {
		update_post_meta( $pid, '_wp_page_template', 'page-login.php' );
	}

	// Set sensible initial _m3_resource_access meta on any existing resources without overwriting user choices.
	$resources = get_posts(
		array(
			'post_type'      => 'm3_resource',
			'post_status'    => 'publish',
			'posts_per_page' => 50,
		)
	);
	foreach ( $resources as $idx => $res ) {
		$cur = get_post_meta( $res->ID, '_m3_resource_access', true );
		if ( '' === $cur ) {
			// Mark 2 pro kits as free member downloads by default so visitors see clear public vs member badges;
			// admin can toggle per-item or flip all public / all member-only in 1 click in Customizer.
			$is_member_pack = ( 2 === $idx || 3 === $idx );
			update_post_meta( $res->ID, '_m3_resource_access', $is_member_pack ? 'members' : 'public' );
		}
	}

	update_option( 'm3_hud_login_seeded_v50', 1 );
}
add_action( 'init', 'm3_hud_ensure_login_page', 23 );

/**
 * Style native WordPress wp-login.php to match MILEYM3DIA Studio branding.
 */
function m3_hud_custom_wp_login_styles() {
	$logo   = esc_url( m3_hud_logo_url() );
	$bg     = sanitize_hex_color( get_theme_mod( 'm3_color_bg_dark', '#090A0E' ) ) ?: '#090A0E';
	$surf   = sanitize_hex_color( get_theme_mod( 'm3_color_surface', '#12141C' ) ) ?: '#12141C';
	$accent = sanitize_hex_color( get_theme_mod( 'm3_color_btn_bg', '#EE242B' ) ) ?: '#EE242B';
	?>
	<style>
		body.login {
			background: radial-gradient(circle at 70% 25%, rgba(238,36,43,0.16), transparent 52%), <?php echo esc_html( $bg ); ?> !important;
			color: #FFFFFF;
			font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
		}
		body.login div#login h1 a {
			background-image: url('<?php echo $logo; ?>') !important;
			background-size: contain !important;
			background-position: center !important;
			width: 120px !important;
			height: 64px !important;
		}
		body.login form {
			background: <?php echo esc_html( $surf ); ?> !important;
			border: 1px solid rgba(255,255,255,0.14) !important;
			border-radius: 10px !important;
			box-shadow: 0 24px 60px rgba(0,0,0,0.65) !important;
			color: #FFFFFF !important;
		}
		body.login label { color: #A1A7B5 !important; font-weight: 600; }
		body.login input[type="text"],
		body.login input[type="password"],
		body.login input[type="email"] {
			background: <?php echo esc_html( $bg ); ?> !important;
			border: 1px solid rgba(255,255,255,0.18) !important;
			color: #FFFFFF !important;
			border-radius: 6px !important;
		}
		body.login .wp-core-ui .button-primary {
			background: <?php echo esc_html( $accent ); ?> !important;
			border-color: <?php echo esc_html( $accent ); ?> !important;
			color: #FFFFFF !important;
			font-weight: 700 !important;
			text-transform: uppercase !important;
			letter-spacing: 0.06em !important;
			text-shadow: none !important;
			box-shadow: none !important;
		}
		body.login #nav a, body.login #backtoblog a { color: #A1A7B5 !important; }
		body.login #nav a:hover, body.login #backtoblog a:hover { color: #FFFFFF !important; }
	</style>
	<?php
}
add_action( 'login_enqueue_scripts', 'm3_hud_custom_wp_login_styles' );
add_filter( 'login_headerurl', function() { return home_url( '/' ); } );
add_filter( 'login_headertext', function() { return get_bloginfo( 'name' ); } );
