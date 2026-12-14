<?php
/**
 * Template Name: M3 Member Login & Register Portal
 *
 * Branded MILEYM3DIA Studio Login, Free Account Registration, and Member Access Dashboard.
 * Clearly shows visitors what is public vs. member-gated and lets logged-in members
 * access all unlocked studio downloads in one place.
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
$m3_welcome     = isset( $_GET['welcome'] ) && '1' === $_GET['welcome']; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$m3_access_mode = get_theme_mod( 'm3_downloads_access_mode', 'per_item' );
?>

<main id="primary" class="m3-section-dark m3-portal-section">
	<div class="m3-wrap">
		<?php if ( is_user_logged_in() ) : ?>
			<?php
			$m3_user = wp_get_current_user();
			$m3_all_res = new WP_Query(
				array(
					'post_type'      => 'm3_resource',
					'post_status'    => 'publish',
					'posts_per_page' => 12,
					'orderby'        => 'ID',
					'order'          => 'ASC',
				)
			);
			?>
			<div class="m3-portal-dashboard">
				<div class="m3-portal-dash-head">
					<div>
						<span class="m3-eyebrow"><?php esc_html_e( 'ACTIVE MEMBER SESSION', 'mileym3dia-hud' ); ?></span>
						<h1 class="m3-h1" style="font-size: clamp(2.2rem, 4vw, 3.2rem);">
							<?php echo esc_html( sprintf( __( 'WELCOME, %s.', 'mileym3dia-hud' ), strtoupper( $m3_user->display_name ?: $m3_user->user_login ) ) ); ?>
						</h1>
						<p style="color: var(--m3-text-sec); margin-top: 0.45rem;">
							<?php esc_html_e( 'Your account is active — all public and member-only downloads, presets, and studio tools are unlocked below.', 'mileym3dia-hud' ); ?>
						</p>
					</div>

					<div style="display: flex; flex-wrap: wrap; gap: 0.75rem;">
						<?php if ( current_user_can( 'edit_posts' ) ) : ?>
							<a href="<?php echo esc_url( admin_url() ); ?>" class="m3-btn m3-btn-outline m3-btn-sm">
								<?php esc_html_e( 'WP ADMIN DASHBOARD ↗', 'mileym3dia-hud' ); ?>
							</a>
						<?php endif; ?>
						<a href="<?php echo esc_url( wp_logout_url( home_url( '/' ) ) ); ?>" class="m3-btn m3-btn-primary m3-btn-sm">
							<?php esc_html_e( 'LOG OUT ›', 'mileym3dia-hud' ); ?>
						</a>
					</div>
				</div>

				<?php if ( $m3_welcome ) : ?>
					<div class="m3-portal-alert m3-portal-alert--ok">
						<?php echo wp_kses_post( m3_hud_brand_text( 'Welcome to MILEYM3DIA! Your member account is ready and all creator downloads are unlocked.' ) ); ?>
					</div>
				<?php endif; ?>

				<div class="m3-grid-3" style="margin-top: 1.75rem;">
					<?php
					if ( $m3_all_res->have_posts() ) :
						$r_i = 0;
						while ( $m3_all_res->have_posts() ) :
							$m3_all_res->the_post();
							$rid    = get_the_ID();
							$info   = m3_hud_resource_access_info( $rid );
							$format = get_post_meta( $rid, '_m3_resource_format', true );
							?>
							<article class="m3-card">
								<a href="<?php the_permalink(); ?>" class="m3-card-media">
									<img src="<?php echo esc_url( m3_hud_card_image( $rid, $r_i ) ); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy" />
									<span class="m3-badge"><?php echo esc_html( $info['status_label'] ); ?></span>
								</a>
								<div class="m3-card-body">
									<h3 class="m3-card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
									<?php if ( ! empty( $format ) ) : ?>
										<div class="m3-tool-spec-strip"><?php echo esc_html( $format ); ?></div>
									<?php endif; ?>
									<div class="m3-card-foot">
										<span><?php esc_html_e( 'UNLOCKED', 'mileym3dia-hud' ); ?></span>
										<a href="<?php the_permalink(); ?>" class="m3-card-link"><?php esc_html_e( 'OPEN & DOWNLOAD →', 'mileym3dia-hud' ); ?></a>
									</div>
								</div>
							</article>
							<?php
							$r_i++;
						endwhile;
						wp_reset_postdata();
					endif;
					?>
				</div>
			</div>

		<?php else : ?>
			<div class="m3-portal-shell">
				<!-- Left Brand & Access Clarity Panel -->
				<div class="m3-portal-brand-col">
					<div>
						<div style="margin-bottom: 1.4rem;">
							<?php m3_hud_render_brand(); ?>
						</div>
						<span class="m3-eyebrow"><?php echo wp_kses_post( m3_hud_brand_text( 'MILEYM3DIA ACCESS' ) ); ?></span>
						<h1 class="m3-h1" style="font-size: clamp(2.35rem, 4.2vw, 3.35rem); margin-bottom: 0.85rem;">
							<?php echo wp_kses_post( m3_hud_motto_text( get_theme_mod( 'm3_login_heading', 'STUDIO MEMBER PORTAL.' ) ) ); ?>
						</h1>
						<p style="color: var(--m3-text-sec); font-size: 0.98rem; max-width: 44ch;">
							<?php echo wp_kses_post( m3_hud_brand_text( get_theme_mod( 'm3_login_lead', 'Sign in or create a free MILEYM3DIA member account to unlock protected downloads, creator presets, and saved tools.' ) ) ); ?>
						</p>
					</div>

					<div class="m3-portal-access-box">
						<div class="m3-meta-mono" style="color: var(--m3-white); margin-bottom: 0.75rem;">
							<?php esc_html_e( 'WHAT YOU CAN VIEW & DOWNLOAD', 'mileym3dia-hud' ); ?>
						</div>
						<ul class="m3-portal-access-list">
							<li>
								<span class="m3-access-pill m3-access-pill--public"><?php esc_html_e( 'GUESTS', 'mileym3dia-hud' ); ?></span>
								<span><?php esc_html_e( 'Browse all Services, Mini-Jobs, Portfolio case studies, Blog guides, and Open Public Downloads.', 'mileym3dia-hud' ); ?></span>
							</li>
							<li>
								<span class="m3-access-pill m3-access-pill--unlocked"><?php esc_html_e( 'MEMBERS', 'mileym3dia-hud' ); ?></span>
								<span>
									<?php
									if ( 'all_public' === $m3_access_mode ) {
										esc_html_e( 'All downloads are currently open — sign in anytime to manage your studio account.', 'mileym3dia-hud' );
									} else {
										esc_html_e( 'Instant access to Member-Only LUTs, Vocal Chains, Brand Kits, and Creator Hub drops.', 'mileym3dia-hud' );
									}
									?>
								</span>
							</li>
						</ul>
					</div>

					<div class="m3-meta-mono" style="letter-spacing: 0.16em;">
						<?php echo wp_kses_post( m3_hud_motto_text( 'CREATE. CAPTURE. ELEVATE.' ) ); ?>
					</div>
				</div>

				<!-- Right Smooth Tabbed Login / Register Form Panel -->
				<div class="m3-portal-form-col" data-m3-auth-tabs>
					<div class="m3-portal-tabs" role="tablist">
						<button
							type="button"
							class="m3-portal-tab<?php echo 'login' === $m3_active_tab ? ' is-active' : ''; ?>"
							data-auth-tab="login"
							role="tab"
							aria-selected="<?php echo 'login' === $m3_active_tab ? 'true' : 'false'; ?>"
						>
							<?php esc_html_e( 'Sign In', 'mileym3dia-hud' ); ?>
						</button>
						<?php if ( $m3_can_register ) : ?>
							<button
								type="button"
								class="m3-portal-tab<?php echo 'register' === $m3_active_tab ? ' is-active' : ''; ?>"
								data-auth-tab="register"
								role="tab"
								aria-selected="<?php echo 'register' === $m3_active_tab ? 'true' : 'false'; ?>"
							>
								<?php esc_html_e( 'Create Account', 'mileym3dia-hud' ); ?>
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
							<?php esc_html_e( 'Sign in or create a free account below to continue straight to your requested download.', 'mileym3dia-hud' ); ?>
						</div>
					<?php endif; ?>

					<!-- TAB 1: SIGN IN -->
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
							<label for="m3_user_login"><?php esc_html_e( 'Username or Email Address *', 'mileym3dia-hud' ); ?></label>
							<input type="text" id="m3_user_login" name="m3_user_login" class="m3-input" required autocomplete="username" placeholder="you@example.com" />
						</div>

						<div class="m3-field">
							<div style="display:flex; justify-content:space-between; align-items:center;">
								<label for="m3_user_pass"><?php esc_html_e( 'Password *', 'mileym3dia-hud' ); ?></label>
								<a href="<?php echo esc_url( wp_lostpassword_url( m3_hud_login_url() ) ); ?>" style="font-size:0.76rem; color:var(--m3-text-sec);">
									<?php esc_html_e( 'Forgot password?', 'mileym3dia-hud' ); ?>
								</a>
							</div>
							<input type="password" id="m3_user_pass" name="m3_user_pass" class="m3-input" required autocomplete="current-password" placeholder="••••••••" />
						</div>

						<label class="m3-portal-remember">
							<input type="checkbox" name="m3_remember" value="1" checked />
							<span><?php esc_html_e( 'Keep me signed in on this device', 'mileym3dia-hud' ); ?></span>
						</label>

						<button type="submit" class="m3-btn m3-btn-primary" style="width:100%; justify-content:center; margin-top:0.5rem;">
							<?php esc_html_e( 'SIGN IN TO STUDIO ›', 'mileym3dia-hud' ); ?>
						</button>
					</form>

					<!-- TAB 2: CREATE FREE ACCOUNT -->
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
								<label for="m3_reg_name"><?php esc_html_e( 'Your Name / Artist Name', 'mileym3dia-hud' ); ?></label>
								<input type="text" id="m3_reg_name" name="m3_reg_name" class="m3-input" autocomplete="name" placeholder="Your name" />
							</div>

							<div class="m3-field">
								<label for="m3_reg_username"><?php esc_html_e( 'Username *', 'mileym3dia-hud' ); ?></label>
								<input type="text" id="m3_reg_username" name="m3_reg_username" class="m3-input" required autocomplete="username" placeholder="creator_handle" />
							</div>

							<div class="m3-field">
								<label for="m3_reg_email"><?php esc_html_e( 'Email Address *', 'mileym3dia-hud' ); ?></label>
								<input type="email" id="m3_reg_email" name="m3_reg_email" class="m3-input" required autocomplete="email" placeholder="you@example.com" />
							</div>

							<div class="m3-field">
								<label for="m3_reg_password"><?php esc_html_e( 'Create Password (min. 6 characters) *', 'mileym3dia-hud' ); ?></label>
								<input type="password" id="m3_reg_password" name="m3_reg_password" class="m3-input" required minlength="6" autocomplete="new-password" placeholder="Create a password" />
							</div>

							<button type="submit" class="m3-btn m3-btn-primary" style="width:100%; justify-content:center; margin-top:0.5rem;">
								<?php esc_html_e( 'CREATE FREE ACCOUNT & UNLOCK ›', 'mileym3dia-hud' ); ?>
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
