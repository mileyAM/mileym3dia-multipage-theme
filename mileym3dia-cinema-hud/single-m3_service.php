<?php
/**
 * Dedicated Single Service Category & Mini-Jobs Template (single-m3_service.php)
 *
 * Displays the selected Service Category overview, deliverable pills, and all editable
 * Mini-Jobs / Sub-Services under that category—each clickable to book on Contact.
 *
 * @package mileym3dia-hud
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$m3_services_url = m3_hud_page_url( 'services' );
$m3_contact_url  = m3_hud_page_url( 'contact' );
?>

<main id="primary">
	<?php
	while ( have_posts() ) :
		the_post();
		$m3_sid      = get_the_ID();
		$m3_num      = get_post_meta( $m3_sid, '_m3_service_num', true );
		$m3_tag      = get_post_meta( $m3_sid, '_m3_service_tag', true );
		$m3_rate     = get_post_meta( $m3_sid, '_m3_service_rate', true );
		$m3_pills    = m3_hud_get_service_pills( $m3_sid );
		$m3_minijobs = m3_hud_get_service_minijobs( $m3_sid );
		$m3_title    = get_the_title();
		?>

		<section class="m3-page-hero">
			<div class="m3-wrap m3-grid-2">
				<div>
					<div style="margin-bottom: 1.1rem;">
						<a class="m3-meta-mono" href="<?php echo esc_url( $m3_services_url ); ?>" style="color: var(--m3-text-sec);">
							<?php esc_html_e( '← BACK TO ALL SERVICES', 'mileym3dia-hud' ); ?>
						</a>
					</div>
					<div style="display: flex; flex-wrap: wrap; align-items: center; gap: 0.65rem; margin-bottom: 0.75rem;">
						<span class="m3-eyebrow" style="margin-bottom: 0;">
							<?php echo esc_html( ( $m3_num ? $m3_num . ' · ' : '' ) . ( $m3_tag ? $m3_tag : 'STUDIO SERVICE' ) ); ?>
						</span>
						<?php if ( ! empty( $m3_rate ) ) : ?>
							<span class="m3-badge"><span class="m3-badge-dot"></span> <?php echo esc_html( $m3_rate ); ?></span>
						<?php endif; ?>
					</div>

					<h1 class="m3-h1"><?php echo esc_html( $m3_title ); ?></h1>

					<?php if ( has_excerpt() ) : ?>
						<p style="color: var(--m3-text-sec); font-size: 1.04rem; margin-top: 0.9rem; max-width: 54ch;">
							<?php echo wp_kses_post( m3_hud_brand_text( wp_strip_all_tags( get_the_excerpt() ) ) ); ?>
						</p>
					<?php endif; ?>

					<?php if ( ! empty( $m3_pills ) ) : ?>
						<div class="m3-deliverable-pills" style="margin-top: 1.15rem;">
							<?php foreach ( $m3_pills as $pill ) : ?>
								<span class="m3-deliverable-pill"><?php echo esc_html( $pill ); ?></span>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>

					<div style="display: flex; flex-wrap: wrap; gap: 0.85rem; margin-top: 1.65rem;">
						<?php if ( ! empty( $m3_minijobs ) ) : ?>
							<a href="#m3-minijobs" class="m3-btn m3-btn-primary">
								<?php echo esc_html( sprintf( __( 'BROWSE %d MINI-JOBS ↓', 'mileym3dia-hud' ), count( $m3_minijobs ) ) ); ?>
							</a>
						<?php endif; ?>
						<a href="<?php echo esc_url( add_query_arg( 'service', rawurlencode( $m3_title ), $m3_contact_url ) ); ?>" class="m3-btn m3-btn-outline">
							<?php esc_html_e( 'REQUEST CUSTOM QUOTE ›', 'mileym3dia-hud' ); ?>
						</a>
					</div>
				</div>

				<div class="m3-hero-media" style="width: 100%;">
					<img src="<?php echo esc_url( m3_hud_card_image( $m3_sid, 0 ) ); ?>" alt="<?php the_title_attribute(); ?>" />
					<div class="m3-hero-caption">
						<span><?php echo wp_kses_post( m3_hud_brand_text( 'MILEYM3DIA STUDIO' ) ); ?></span>
						<span><?php echo wp_kses_post( m3_hud_motto_text( 'CREATE • CAPTURE • ELEVATE' ) ); ?></span>
					</div>
				</div>
			</div>
		</section>

		<?php if ( ! empty( $m3_minijobs ) ) : ?>
			<section id="m3-minijobs" class="m3-section-dark">
				<div class="m3-wrap">
					<div class="m3-sec-header">
						<div>
							<span class="m3-eyebrow"><?php echo esc_html( strtoupper( $m3_title ) . ' · MINI-JOBS & PACKAGES' ); ?></span>
							<h2 class="m3-h2">
								<?php echo wp_kses_post( m3_hud_motto_text( 'PICK A FOCUSED JOB TO ELEVATE.' ) ); ?>
							</h2>
							<p style="color: var(--m3-text-sec); margin-top: 0.45rem; max-width: 58ch;">
								<?php esc_html_e( 'Select any specific mini-job below to launch an inquiry pre-filled with that exact package, or combine multiple deliverables.', 'mileym3dia-hud' ); ?>
							</p>
						</div>
					</div>

					<div class="m3-minijob-grid">
						<?php foreach ( $m3_minijobs as $mj_idx => $mj ) : ?>
							<?php
							$mj_code = ( $m3_num ? $m3_num : '01' ) . '.' . ( $mj_idx + 1 );
							$mj_book = add_query_arg(
								array(
									'service' => $m3_title,
									'minijob' => $mj['title'] . ( ! empty( $mj['price'] ) ? ' (' . $mj['price'] . ')' : '' ),
								),
								$m3_contact_url
							);
							?>
							<article class="m3-minijob-card">
								<div class="m3-minijob-top">
									<span class="m3-meta-mono" style="color: var(--m3-text-muted);"><?php echo esc_html( 'JOB ' . $mj_code ); ?></span>
									<?php if ( ! empty( $mj['price'] ) ) : ?>
										<span class="m3-minijob-price"><?php echo esc_html( $mj['price'] ); ?></span>
									<?php endif; ?>
								</div>

								<h3 class="m3-h3" style="font-size: 1.42rem; margin-bottom: 0.45rem;">
									<?php echo esc_html( $mj['title'] ); ?>
								</h3>

								<?php if ( ! empty( $mj['spec'] ) ) : ?>
									<div class="m3-tool-spec-strip" style="margin-bottom: 0.75rem;">
										<?php echo esc_html( $mj['spec'] ); ?>
									</div>
								<?php endif; ?>

								<?php if ( ! empty( $mj['desc'] ) ) : ?>
									<p class="m3-minijob-desc">
										<?php echo wp_kses_post( m3_hud_brand_text( $mj['desc'] ) ); ?>
									</p>
								<?php endif; ?>

								<div class="m3-minijob-foot">
									<span class="m3-meta-mono"><?php echo esc_html( $m3_title ); ?></span>
									<a href="<?php echo esc_url( $mj_book ); ?>" class="m3-btn m3-btn-primary m3-btn-sm">
										<?php esc_html_e( 'BOOK THIS JOB ›', 'mileym3dia-hud' ); ?>
									</a>
								</div>
							</article>
						<?php endforeach; ?>
					</div>
				</div>
			</section>
		<?php endif; ?>

		<?php if ( '' !== trim( get_the_content() ) ) : ?>
			<section class="m3-section-dark" style="padding-top: 2.5rem;">
				<div class="m3-wrap">
					<div class="m3-prose" style="max-width: 78ch;">
						<span class="m3-eyebrow"><?php esc_html_e( 'WHAT TO EXPECT', 'mileym3dia-hud' ); ?></span>
						<?php the_content(); ?>
					</div>
				</div>
			</section>
		<?php endif; ?>

		<?php get_template_part( 'template-parts/sections/section-process' ); ?>

		<?php
		$m3_other_svcs = new WP_Query(
			array(
				'post_type'           => 'm3_service',
				'post_status'         => 'publish',
				'posts_per_page'      => 3,
				'post__not_in'        => array( $m3_sid ),
				'orderby'             => array( 'menu_order' => 'ASC', 'ID' => 'ASC' ),
				'ignore_sticky_posts' => true,
			)
		);
		if ( $m3_other_svcs->have_posts() ) :
			?>
			<section class="m3-section-dark">
				<div class="m3-wrap">
					<div class="m3-sec-header">
						<div>
							<span class="m3-eyebrow"><?php esc_html_e( 'EXPLORE MORE CAPABILITIES', 'mileym3dia-hud' ); ?></span>
							<h2 class="m3-h2"><?php esc_html_e( 'OTHER STUDIO SERVICES', 'mileym3dia-hud' ); ?></h2>
						</div>
						<a class="m3-btn m3-btn-outline m3-btn-sm" href="<?php echo esc_url( $m3_services_url ); ?>">
							<?php esc_html_e( 'VIEW ALL SERVICES →', 'mileym3dia-hud' ); ?>
						</a>
					</div>

					<div class="m3-grid-3">
						<?php
						$os_idx = 0;
						while ( $m3_other_svcs->have_posts() ) :
							$m3_other_svcs->the_post();
							$os_id  = get_the_ID();
							$os_tag = get_post_meta( $os_id, '_m3_service_tag', true );
							$os_mjs = count( m3_hud_get_service_minijobs( $os_id ) );
							?>
							<article class="m3-card">
								<a href="<?php the_permalink(); ?>" class="m3-card-media">
									<img src="<?php echo esc_url( m3_hud_card_image( $os_id, $os_idx ) ); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy" />
									<span class="m3-badge"><?php echo esc_html( $os_tag ? $os_tag : 'SERVICE' ); ?></span>
								</a>
								<div class="m3-card-body">
									<h3 class="m3-card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
									<p class="m3-card-excerpt"><?php echo wp_kses_post( m3_hud_brand_text( wp_strip_all_tags( get_the_excerpt() ) ) ); ?></p>
									<div class="m3-card-foot">
										<span><?php echo esc_html( sprintf( _n( '%d MINI-JOB', '%d MINI-JOBS', $os_mjs, 'mileym3dia-hud' ), $os_mjs ) ); ?></span>
										<a href="<?php the_permalink(); ?>" class="m3-card-link"><?php esc_html_e( 'VIEW PACKAGES →', 'mileym3dia-hud' ); ?></a>
									</div>
								</div>
							</article>
							<?php
							$os_idx++;
						endwhile;
						wp_reset_postdata();
						?>
					</div>
				</div>
			</section>
		<?php endif; ?>

		<?php get_template_part( 'template-parts/sections/section-cta' ); ?>
	<?php endwhile; ?>
</main>

<?php
get_footer();
