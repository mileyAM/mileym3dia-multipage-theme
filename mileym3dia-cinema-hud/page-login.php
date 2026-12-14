<?php
/**
 * Template Name: M3 Member Login & Register Portal
 *
 * Clean, straightforward MILEYM3DIA Sign In & Create Account page.
 *
 * @package mileym3dia-hud
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$m3_can_register = (bool) get_theme_mod( 'm3_allow_portal_registration', true );
$m3_active_tab   = isset( $GLOBALS['m3_portal_active_tab'] ) ? $GLOBALS['m3_portal_active_tab'] : ( isset( $_GET['tab'] ) && 'register' === $_GET['tab'] ? 'register' : 'login' ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
if ( ! $m3_can_register ) {
	$m3_active_tab = 'login';
}

$m3_error_msg   = isset( $GLOBALS['m3_portal_error'] ) ? (string) $GLOBALS['m3_portal_error'] : '';
$m3_redirect_to = isset( $_GET['redirect_to'] ) ? esc_url_raw( wp_unslash( $_GET['redirect_to'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
?>

<main id="primary" class="m3-section-dark m3-portal-section">
	<div class="m3-wrap">
		<?php if ( is_user_logged_in() ) : ?>
			<div class="m3-portal-loggedin-card">
				<span class="m3-eyebrow"><?php esc_html_e( 'ACCOUNT', 'mileym3dia-hud' ); ?></span>
				<h1 class="m3-h2" style="margin-bottom: 0.6rem;"><?php esc_html_e( 'YOU ARE SIGNED IN.', 'mileym3dia-hud' ); ?></h1>
				<p style="color: var(--m3-text-sec); max-width: 48ch; margin-bottom: 1.5rem;">
					<?php esc_html_e( 'Your account is active. You have full access to all downloads and resources across the site.', 'mileym3dia-hud' ); ?>
				</p>
				<div style="display: flex; flex-wrap: wrap; gap: 0.75rem;">
					<a href="<?php echo esc_url( m3_hud_page_url( 'resources' ) ); ?>" class="m3-btn m3-btn-primary">
						<?php esc_html_e( 'BROWSE DOWNLOADS ›', 'mileym3dia-hud' ); ?>
					</a>
					<?php if ( current_user_can( 'edit_posts' ) ) : ?>
						<a href="<?php echo esc_url( admin_url() ); ?>" class="m3-btn m3-btn-outline">
							<?php esc_html_e( 'WP ADMIN ↗', 'mileym3dia-hud' ); ?>
						</a>
					<?php endif; ?>
					<a href="<?php echo esc_url( wp_logout_url( home_url( '/' ) ) ); ?>" class="m3-btn m3-btn-outline">
						<?php esc_html_e( 'LOG OUT', 'mileym3dia-hud' ); ?>
					</a>
				</div>
			</div>
		<?php else : ?>
			<div class="m3-portal-shell">
				<!-- Left Brand Panel -->
				<div class="m3-portal-brand-col">
					<div>
						<div style="margin-bottom: 1.5rem;">
							<?php m3_hud_render_brand(); ?>
						</div>
						<span class="m3-eyebrow"><?php echo wp_kses_post( m3_hud_brand_text( 'MILEYM3DIA' ) ); ?></span>
						<h1 class="m3-h1" style="font-size: clamp(2.25rem, 4vw, 3.2rem); margin-bottom: 0.85rem;">
							<?php echo wp_kses_post( m3_hud_motto_text( get_theme_mod( 'm3_login_heading', 'SIGN IN OR REGISTER.' ) ) ); ?>
						</h1>
						<p style="color: var(--m3-text-sec); font-size: 0.98rem; max-width: 42ch;">
							<?php echo wp_kses_post( m3_hud_brand_text( get_theme_mod( 'm3_login_lead', 'Sign in to your account or register in seconds for full access to member downloads and studio updates.' ) ) ); ?>
						</p>
					</div>

					<div class="m3-meta-mono" style="letter-spacing: 0.16em;">
						<?php echo wp_kses_post( m3_hud_motto_text( 'CREATE. CAPTURE. ELEVATE.' ) ); ?>
					</div>
				</div>

				<!-- Right Tabbed Login / Register Form Panel -->
				<div class="m3-portal-form-col" data-m3-auth-tabs>
					<div class="m3-portal-tabs" role="tablist">
						<button
							type="button"
							class="m3-portal-tab<?php echo 'login' === $m3_active_tab ? ' is-active' : ''; ?>"
							data-auth-tab="login"
							role="tab"
							aria-selected="<?php echo 'login' === $m3_active_tab ? 'true' : 'false'; ?>"
						>
							<?php esc_html_e( 'Login', 'mileym3dia-hud' ); ?>
						</button>
						<?php if ( $m3_can_register ) : ?>
							<button
								type="button"
								class="m3-portal-tab<?php echo 'register' === $m3_active_tab ? ' is-active' : ''; ?>"
								data-auth-tab="register"
								role="tab"
								aria-selected="<?php echo 'register' === $m3_active_tab ? 'true' : 'false'; ?>"
							>
								<?php esc_html_e( 'Register', 'mileym3dia-hud' ); ?>
							</button>
						<?php endif; ?>
					</div>

					<?php if ( ! empty( $m3_error_msg ) ) : ?>
						<div class="m3-portal-alert m3-portal-alert--err" role="alert">
							<?php echo esc_html( $m3_error_msg ); ?>
						</div>
					<?php endif; ?>

					<?php if ( ! empty( $m3_redirect_to ) && empty( $m3_error_msg ) ) : ?>
						<div class="m3-portal-alert m3-portal-alert--info">
							<?php esc_html_e( 'Sign in or register below to continue to your download.', 'mileym3dia-hud' ); ?>
						</div>
					<?php endif; ?>

					<!-- TAB 1: LOGIN -->
					<form
						method="post"
						action="<?php echo esc_url( m3_hud_login_url() ); ?>"
						class="m3-portal-pane<?php echo 'login' === $m3_active_tab ? ' is-active' : ''; ?>"
						data-auth-pane="login"
					>
						<?php wp_nonce_field( 'm3_hud_portal_auth', 'm3_auth_nonce' ); ?>
						<input type="hidden" name="m3_portal_action" value="login" />
						<input type="hidden" name="redirect_to" value="<?php echo esc_attr( $m3_redirect_to ); ?>" />

						<div class="m3-field">
							<label for="m3_user_login"><?php esc_html_e( 'Username or Email *', 'mileym3dia-hud' ); ?></label>
							<input type="text" id="m3_user_login" name="m3_user_login" class="m3-input" required autocomplete="username" placeholder="you@example.com" />
						</div>

						<div class="m3-field">
							<div style="display:flex; justify-content:space-between; align-items:center;">
								<label for="m3_user_pass"><?php esc_html_e( 'Password *', 'mileym3dia-hud' ); ?></label>
								<a href="<?php echo esc_url( wp_lostpassword_url( m3_hud_login_url() ) ); ?>" style="font-size:0.78rem; color:var(--m3-text-sec);">
									<?php esc_html_e( 'Forgot password?', 'mileym3dia-hud' ); ?>
								</a>
							</div>
							<input type="password" id="m3_user_pass" name="m3_user_pass" class="m3-input" required autocomplete="current-password" placeholder="••••••••" />
						</div>

						<label class="m3-portal-remember">
							<input type="checkbox" name="m3_remember" value="1" checked />
							<span><?php esc_html_e( 'Remember me', 'mileym3dia-hud' ); ?></span>
						</label>

						<button type="submit" class="m3-btn m3-btn-primary" style="width:100%; justify-content:center; margin-top:0.5rem;">
							<?php esc_html_e( 'LOG IN ›', 'mileym3dia-hud' ); ?>
						</button>
					</form>

					<!-- TAB 2: REGISTER -->
					<?php if ( $m3_can_register ) : ?>
						<form
							method="post"
							action="<?php echo esc_url( m3_hud_login_url() ); ?>"
							class="m3-portal-pane<?php echo 'register' === $m3_active_tab ? ' is-active' : ''; ?>"
							data-auth-pane="register"
						>
							<?php wp_nonce_field( 'm3_hud_portal_auth', 'm3_auth_nonce' ); ?>
							<input type="hidden" name="m3_portal_action" value="register" />
							<input type="hidden" name="redirect_to" value="<?php echo esc_attr( $m3_redirect_to ); ?>" />

							<div class="m3-field">
								<label for="m3_reg_name"><?php esc_html_e( 'Name', 'mileym3dia-hud' ); ?></label>
								<input type="text" id="m3_reg_name" name="m3_reg_name" class="m3-input" autocomplete="name" placeholder="Your name" />
							</div>

							<div class="m3-field">
								<label for="m3_reg_username"><?php esc_html_e( 'Username *', 'mileym3dia-hud' ); ?></label>
								<input type="text" id="m3_reg_username" name="m3_reg_username" class="m3-input" required autocomplete="username" placeholder="username" />
							</div>

							<div class="m3-field">
								<label for="m3_reg_email"><?php esc_html_e( 'Email *', 'mileym3dia-hud' ); ?></label>
								<input type="email" id="m3_reg_email" name="m3_reg_email" class="m3-input" required autocomplete="email" placeholder="you@example.com" />
							</div>

							<div class="m3-field">
								<label for="m3_reg_password"><?php esc_html_e( 'Password (min. 6 characters) *', 'mileym3dia-hud' ); ?></label>
								<input type="password" id="m3_reg_password" name="m3_reg_password" class="m3-input" required minlength="6" autocomplete="new-password" placeholder="Create a password" />
							</div>

							<button type="submit" class="m3-btn m3-btn-primary" style="width:100%; justify-content:center; margin-top:0.5rem;">
								<?php esc_html_e( 'REGISTER ›', 'mileym3dia-hud' ); ?>
							</button>
						</form>
					<?php endif; ?>
				</div>
			</div>
		<?php endif; ?>
	</div>
</main>

<?php
get_footer();
