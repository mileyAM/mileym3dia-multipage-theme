<?php
/**
 * MILEYM3DIA Studio — Clean Login / Register Portal & Instant File Download Engine
 *
 * Provides:
 *   1. Real instant file download endpoint (?m3_download=<id>) with local file streaming,
 *      external URL redirect, and pure-PHP starter .ZIP package generation out of the box
 *   2. Toggleable Download access rules (Global Customizer mode + Per-Resource setting)
 *   3. Front-end Sign In & Create Account processing for page-login.php (/login/)
 *   4. Branded MILEYM3DIA styling on native WordPress wp-login.php
 *
 * @package mileym3dia-hud
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Resolve the Studio Login / Register page URL.
 *
 * @param string $redirect_to Optional URL to return to after login/register.
 * @param string $tab         Optional active tab ('login' or 'register').
 * @return string
 */
function m3_hud_login_url( $redirect_to = '', $tab = '' ) {
	$url = m3_hud_page_url( 'login' );
	if ( empty( $url ) || ( home_url( '/login/' ) === $url && ! get_page_by_path( 'login' ) ) ) {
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

	if ( 'register' === $tab ) {
		$url = add_query_arg( 'tab', 'register', $url );
	}
	if ( ! empty( $redirect_to ) ) {
		$url = add_query_arg( 'redirect_to', rawurlencode( $redirect_to ), $url );
	}
	return $url;
}

/**
 * Determine whether a Resource / Download requires a logged-in account.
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
 * Return direct download endpoint URL for a Resource post.
 *
 * @param int $post_id Resource post ID.
 * @return string
 */
function m3_hud_resource_download_endpoint( $post_id ) {
	return add_query_arg( 'm3_download', (int) $post_id, home_url( '/' ) );
}

/**
 * Return clean, non-redundant access & download action details for a Resource item.
 *
 * @param int $post_id Resource post ID.
 * @return array{requires_login:bool, is_logged_in:bool, can_download:bool, card_badge:string, action_url:string, button_label:string, is_external:bool}
 */
function m3_hud_resource_access_info( $post_id ) {
	$post_id        = (int) $post_id;
	$requires_login = m3_hud_resource_requires_login( $post_id );
	$logged_in      = is_user_logged_in();
	$can_download   = ( ! $requires_login || $logged_in );

	$raw_badge      = trim( (string) get_post_meta( $post_id, '_m3_resource_badge', true ) );
	$dl_url         = trim( (string) get_post_meta( $post_id, '_m3_resource_download_url', true ) );
	$btn_lbl        = trim( (string) get_post_meta( $post_id, '_m3_resource_btn_label', true ) );
	$price_lbl      = trim( (string) get_post_meta( $post_id, '_m3_resource_price', true ) );
	$item_permalink = get_permalink( $post_id );

	$card_badge = $requires_login && ! $logged_in
		? __( 'MEMBERS ONLY', 'mileym3dia-hud' )
		: ( '' !== $raw_badge ? $raw_badge : __( 'FREE DOWNLOAD', 'mileym3dia-hud' ) );

	$is_free = ( '' === $price_lbl || false !== stripos( $price_lbl, 'free' ) );

	if ( ! $can_download ) {
		$action_url   = m3_hud_login_url( $item_permalink );
		$button_label = __( 'LOGIN TO DOWNLOAD →', 'mileym3dia-hud' );
		$is_external  = false;
	} else {
		$uploads     = wp_get_upload_dir();
		$base_url    = ! empty( $uploads['baseurl'] ) ? $uploads['baseurl'] : home_url( '/wp-content/uploads' );
		$is_external = ( '' !== $dl_url && 0 !== strpos( $dl_url, $base_url ) && 0 !== strpos( $dl_url, home_url( '/' ) ) );

		$action_url   = m3_hud_resource_download_endpoint( $post_id );
		$default_btn  = $is_free ? __( 'DOWNLOAD FREE ↓', 'mileym3dia-hud' ) : __( 'DOWNLOAD ↓', 'mileym3dia-hud' );
		$button_label = '' !== $btn_lbl ? $btn_lbl : $default_btn;
	}

	return array(
		'requires_login' => $requires_login,
		'is_logged_in'   => $logged_in,
		'can_download'   => $can_download,
		'card_badge'     => $card_badge,
		'action_url'     => $action_url,
		'button_label'   => $button_label,
		'is_external'    => $is_external,
	);
}

/**
 * Pure-PHP valid PKZIP archive builder (zero dependency on ext-zip so downloads work on 100% of hosts).
 *
 * @param array<string, string> $files Map of filename => file contents.
 * @return string Binary ZIP archive bytes.
 */
function m3_hud_build_zip_bytes( array $files ) {
	$data_parts = array();
	$central    = array();
	$offset     = 0;

	foreach ( $files as $name => $content ) {
		$name    = str_replace( '\\', '/', ltrim( (string) $name, '/' ) );
		$content = (string) $content;
		$len     = strlen( $content );
		$crc     = crc32( $content );
		if ( $crc < 0 ) {
			$crc += 4294967296;
		}
		$nlen = strlen( $name );

		$local = pack( 'VvvvvvVVVvv', 0x04034b50, 20, 0, 0, 0, 0, $crc, $len, $len, $nlen, 0 ) . $name . $content;
		$data_parts[] = $local;

		$central[] = pack( 'VvvvvvvVVVvvvvvVV', 0x02014b50, 20, 20, 0, 0, 0, 0, $crc, $len, $len, $nlen, 0, 0, 0, 0, 32, $offset ) . $name;
		$offset   += strlen( $local );
	}

	$central_blob = implode( '', $central );
	$count        = count( $central );
	$eocd         = pack( 'VvvvvVVv', 0x06054b50, 0, 0, $count, $count, strlen( $central_blob ), $offset, 0 );

	return implode( '', $data_parts ) . $central_blob . $eocd;
}

/**
 * Generate real, usable starter files inside a downloadable .ZIP when no custom upload is attached yet.
 *
 * @param WP_Post $post Resource post object.
 * @return array<string, string>
 */
function m3_hud_build_starter_pack_files( WP_Post $post ) {
	$slug    = $post->post_name;
	$title   = $post->post_title;
	$format  = (string) get_post_meta( $post->ID, '_m3_resource_format', true );
	$compat  = (string) get_post_meta( $post->ID, '_m3_resource_compat', true );
	$summary = wp_strip_all_tags( $post->post_excerpt ? $post->post_excerpt : $post->post_content );
	$body    = trim( wp_strip_all_tags( $post->post_content ) );

	$readme  = "============================================================\r\n";
	$readme .= "MILEYM3DIA STUDIO — " . strtoupper( $title ) . "\r\n";
	$readme .= "CREATE. CAPTURE. ELEVATE.\r\n";
	$readme .= "============================================================\r\n\r\n";
	if ( $format ) {
		$readme .= "Format:        " . $format . "\r\n";
	}
	if ( $compat ) {
		$readme .= "Compatibility: " . $compat . "\r\n";
	}
	$readme .= "Published By:  " . home_url( '/' ) . "\r\n\r\n";
	$readme .= "OVERVIEW\r\n--------\r\n" . wordwrap( $summary, 74, "\r\n" ) . "\r\n\r\n";
	if ( $body && $body !== $summary ) {
		$readme .= "DETAILS & NOTES\r\n---------------\r\n" . wordwrap( $body, 74, "\r\n" ) . "\r\n\r\n";
	}

	$files = array(
		'README-MILEYM3DIA.txt' => $readme,
	);

	if ( false !== strpos( $slug, 'lut' ) ) {
		$lut_warm = "TITLE \"MILEYM3DIA Cinema Warm Contrast\"\nLUT_3D_SIZE 2\nDOMAIN_MIN 0.0 0.0 0.0\nDOMAIN_MAX 1.0 1.0 1.0\n"
			. "0.020000 0.018000 0.024000\n0.985000 0.040000 0.035000\n0.030000 0.965000 0.030000\n0.995000 0.970000 0.045000\n"
			. "0.025000 0.030000 0.950000\n0.985000 0.045000 0.955000\n0.035000 0.970000 0.960000\n1.000000 0.985000 0.965000\n";
		$lut_clean = "TITLE \"MILEYM3DIA Clean Daylight Rec709\"\nLUT_3D_SIZE 2\nDOMAIN_MIN 0.0 0.0 0.0\nDOMAIN_MAX 1.0 1.0 1.0\n"
			. "0.012000 0.014000 0.018000\n0.990000 0.025000 0.025000\n0.020000 0.985000 0.022000\n1.000000 0.990000 0.030000\n"
			. "0.018000 0.024000 0.985000\n0.990000 0.030000 0.988000\n0.025000 0.988000 0.992000\n1.000000 1.000000 1.000000\n";
		$files['M3-Cinema-Warm-Contrast.cube']  = $lut_warm;
		$files['M3-Clean-Daylight-Rec709.cube'] = $lut_clean;
	} elseif ( false !== strpos( $slug, 'checklist' ) ) {
		$files['M3-Pre-Shoot-Checklist.csv'] = "Category,Item,Packed,Notes\r\n"
			. "Camera,Primary Camera Body + Cage,No,Format media after dual backup check\r\n"
			. "Camera,Prime / Zoom Lens Kit + ND Filters,No,Clean front & rear glass\r\n"
			. "Power,4x Camera Batteries + V-Mount + Chargers,No,Charge 100% night before\r\n"
			. "Media,Dual High-Speed Cards + Rugged SSD,No,Label Card A / Card B\r\n"
			. "Audio,Wireless Lav Kit + Shotgun Boom + Recorder,No,Fresh batteries + test levels\r\n"
			. "Lighting,Key Light + Softbox + Negative Fill + Stands,No,Pack sandbags for exterior\r\n"
			. "Production,Printed Call Sheet + Shot List + Releases,No,Share PDF with crew 24h prior\r\n";
		$files['M3-Crew-Call-Sheet.csv'] = "Role,Name,Call Time,Phone,Notes\r\n"
			. "Director / DP,,08:00 AM,,Setup & blocking\r\n"
			. "Audio / Gaffer,,08:15 AM,,Lighting & wireless check\r\n"
			. "Talent / Client,,09:00 AM,,Wardrobe ready\r\n";
	} elseif ( false !== strpos( $slug, 'calendar' ) ) {
		$csv = "Day,Platform,Content Format,Topic / Hook,Status,Publish Date\r\n";
		for ( $d = 1; $d <= 30; $d++ ) {
			$fmt = ( 0 === $d % 3 ) ? 'YouTube / Long-Form' : '9:16 Vertical Reel / Short';
			$csv .= sprintf( "Day %02d,Instagram / YouTube / TikTok,%s,,Planned,\r\n", $d, $fmt );
		}
		$files['M3-30-Day-Content-Release-Calendar.csv'] = $csv;
	} elseif ( false !== strpos( $slug, 'brand' ) ) {
		$files['M3-Brand-System-Worksheet.txt'] = "MILEYM3DIA BRAND IDENTITY STARTER SHEET\r\n"
			. "---------------------------------------\r\n"
			. "1. Primary Surface (60%):   #090A0E (Obsidian Dark)\r\n"
			. "2. Secondary Surface (30%): #12141C (Elevated Card)\r\n"
			. "3. Primary Accent (10%):    #EE242B (Signature Accent)\r\n\r\n"
			. "Typography Pairing:\r\n"
			. "- Display Headlines: Bold Condensed Uppercase\r\n"
			. "- Body Copy:         Clean Sans-Serif (16px, 1.65 line-height)\r\n";
	} else {
		$files[ sanitize_file_name( $slug ) . '-guide.txt' ] = $readme;
	}

	return $files;
}

/**
 * Serve instant file download when ?m3_download=<post_id> is requested.
 */
function m3_hud_handle_resource_download() {
	if ( empty( $_GET['m3_download'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		return;
	}

	$post_id = absint( wp_unslash( $_GET['m3_download'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( $post_id <= 0 ) {
		return;
	}

	$post = get_post( $post_id );
	if ( ! ( $post instanceof WP_Post ) || 'm3_resource' !== $post->post_type || 'publish' !== $post->post_status ) {
		return;
	}

	// Respect Member Gating if enabled on this item or globally.
	if ( m3_hud_resource_requires_login( $post_id ) && ! is_user_logged_in() ) {
		wp_safe_redirect( m3_hud_login_url( get_permalink( $post_id ) ) );
		exit;
	}

	$dl_url = trim( (string) get_post_meta( $post_id, '_m3_resource_download_url', true ) );

	// 1. If a custom file URL is set, stream local uploads as a real file download or redirect external URLs.
	if ( '' !== $dl_url ) {
		$uploads = wp_get_upload_dir();
		if ( ! empty( $uploads['baseurl'] ) && ! empty( $uploads['basedir'] ) && 0 === strpos( $dl_url, $uploads['baseurl'] ) ) {
			$rel_path   = ltrim( substr( $dl_url, strlen( $uploads['baseurl'] ) ), '/' );
			$local_file = wp_normalize_path( trailingslashit( $uploads['basedir'] ) . $rel_path );
			$base_dir   = wp_normalize_path( trailingslashit( $uploads['basedir'] ) );

			if ( 0 === strpos( $local_file, $base_dir ) && is_file( $local_file ) && is_readable( $local_file ) ) {
				$filename = basename( $local_file );
				nocache_headers();
				header( 'Content-Description: File Transfer' );
				header( 'Content-Type: application/octet-stream' );
				header( 'Content-Disposition: attachment; filename="' . str_replace( '"', '', $filename ) . '"' );
				header( 'Content-Length: ' . (string) filesize( $local_file ) );
				readfile( $local_file ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_readfile
				exit;
			}
		}

		wp_redirect( esc_url_raw( $dl_url ) ); // phpcs:ignore WordPress.Security.SafeRedirect.wp_redirect_wp_redirect
		exit;
	}

	// 2. No custom upload attached yet -> deliver a clean, valid starter .ZIP download immediately.
	$zip_bytes = m3_hud_build_zip_bytes( m3_hud_build_starter_pack_files( $post ) );
	$zip_name  = 'mileym3dia-' . sanitize_file_name( $post->post_name ? $post->post_name : 'resource-' . $post_id ) . '.zip';

	nocache_headers();
	header( 'Content-Description: File Transfer' );
	header( 'Content-Type: application/zip' );
	header( 'Content-Disposition: attachment; filename="' . $zip_name . '"' );
	header( 'Content-Length: ' . (string) strlen( $zip_bytes ) );
	echo $zip_bytes; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	exit;
}
add_action( 'init', 'm3_hud_handle_resource_download', 14 );

/**
 * Process Sign In & Create Account submissions from the /login/ page.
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
	$safe_dest    = ! empty( $raw_redirect ) ? wp_validate_redirect( $raw_redirect, m3_hud_page_url( 'resources' ) ) : m3_hud_page_url( 'resources' );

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
			$GLOBALS['m3_portal_error'] = __( 'Invalid username/email or password. Please try again.', 'mileym3dia-hud' );
			return;
		}

		wp_safe_redirect( $safe_dest );
		exit;
	}

	if ( 'register' === $action ) {
		if ( ! (bool) get_theme_mod( 'm3_allow_portal_registration', true ) ) {
			$GLOBALS['m3_portal_error'] = __( 'Registration is currently closed by the site administrator.', 'mileym3dia-hud' );
			return;
		}

		$username = isset( $_POST['m3_reg_username'] ) ? sanitize_user( wp_unslash( $_POST['m3_reg_username'] ), true ) : '';
		$email    = isset( $_POST['m3_reg_email'] ) ? sanitize_email( wp_unslash( $_POST['m3_reg_email'] ) ) : '';
		$password = isset( $_POST['m3_reg_password'] ) ? (string) wp_unslash( $_POST['m3_reg_password'] ) : '';
		$name     = isset( $_POST['m3_reg_name'] ) ? sanitize_text_field( wp_unslash( $_POST['m3_reg_name'] ) ) : '';

		if ( strlen( $username ) < 3 ) {
			$GLOBALS['m3_portal_error'] = __( 'Please choose a username with at least 3 characters.', 'mileym3dia-hud' );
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
			$GLOBALS['m3_portal_error'] = __( 'That username is already taken. Try another or Sign In.', 'mileym3dia-hud' );
			return;
		}
		if ( email_exists( $email ) ) {
			$GLOBALS['m3_portal_error'] = __( 'An account with that email already exists. Please Sign In.', 'mileym3dia-hud' );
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

		wp_safe_redirect( $safe_dest );
		exit;
	}
}
add_action( 'init', 'm3_hud_handle_auth_forms', 15 );

/**
 * Ensure the /login/ page exists, ensure all default Free Downloads are unlocked out of the box,
 * and clean up any leftover starter hero placeholder content inside the Home page.
 */
function m3_hud_ensure_login_page() {
	if ( ! get_option( 'm3_hud_login_seeded_v50' ) ) {
		$existing = get_page_by_path( 'login' );
		$pid      = ( $existing instanceof WP_Post ) ? (int) $existing->ID : (int) wp_insert_post(
			array(
				'post_title'   => 'Login',
				'post_name'    => 'login',
				'post_status'  => 'publish',
				'post_type'    => 'page',
				'post_content' => '',
			)
		);
		if ( $pid > 0 ) {
			update_post_meta( $pid, '_wp_page_template', 'page-login.php' );
		}
		update_option( 'm3_hud_login_seeded_v50', 1 );
	}

	// Ensure starter free downloads default to public (free instant download) unless admin locks one later.
	if ( ! get_option( 'm3_hud_downloads_unlocked_v51' ) ) {
		$starter_slugs = array(
			'cinema-color-lut-pack',
			'social-reel-and-cover-art-kit',
			'vocal-chain-and-mix-presets',
			'brand-identity-starter-kit',
			'production-shoot-checklist',
			'content-planning-calendar',
		);
		foreach ( $starter_slugs as $r_slug ) {
			$rp = get_page_by_path( $r_slug, OBJECT, 'm3_resource' );
			if ( $rp instanceof WP_Post ) {
				update_post_meta( $rp->ID, '_m3_resource_access', 'public' );
			}
		}

		// Clean leftover starter hero block text from an earlier theme if present on the front page.
		$front_id = (int) get_option( 'page_on_front' );
		if ( $front_id > 0 ) {
			$front_post = get_post( $front_id );
			if ( $front_post instanceof WP_Post && (
				false !== stripos( $front_post->post_content, 'Click any text here to rewrite it' ) ||
				false !== stripos( $front_post->post_content, 'CLICK THIS HERO BACKGROUND' )
			) ) {
				wp_update_post(
					array(
						'ID'           => $front_id,
						'post_content' => '',
					)
				);
			}
		}

		update_option( 'm3_hud_downloads_unlocked_v51', 1 );
	}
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
