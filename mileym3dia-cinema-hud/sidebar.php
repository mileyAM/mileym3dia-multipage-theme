<?php
/**
 * MILEYM3DIA Studio — Dedicated Blog Sidebar (sidebar.php)
 *
 * Renders user-assigned WordPress widgets when present in "Blog Sidebar",
 * or clean built-in MILEYM3DIA Studio widgets out of the box.
 *
 * @package mileym3dia-hud
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$m3_sidebar_bio = get_theme_mod(
	'm3_sidebar_about_text',
	'Independent creative studio producing commercial video, custom WordPress websites, original sound, and digital tools for creators.'
);
?>

<aside id="secondary" class="m3-sidebar" aria-label="<?php esc_attr_e( 'Blog Sidebar', 'mileym3dia-hud' ); ?>">
	<?php if ( is_active_sidebar( 'blog-sidebar' ) ) : ?>
		<?php dynamic_sidebar( 'blog-sidebar' ); ?>
	<?php else : ?>
		<!-- Widget 1: Search -->
		<section class="m3-widget">
			<h3 class="m3-widget-title"><?php esc_html_e( 'Search Blog', 'mileym3dia-hud' ); ?></h3>
			<?php get_search_form(); ?>
		</section>

		<!-- Widget 2: About MILEYM3DIA -->
		<section class="m3-widget">
			<h3 class="m3-widget-title">
				<span><?php echo wp_kses_post( m3_hud_brand_text( 'About MILEYM3DIA' ) ); ?></span>
			</h3>
			<div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 0.85rem;">
				<img
					src="<?php echo esc_url( m3_hud_logo_url() ); ?>"
					alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>"
					style="height: 34px; width: auto; object-fit: contain;"
				/>
				<span class="m3-wordmark" style="font-size: 1.3rem;">MILEYM<span class="m3-red-3">3</span>DIA</span>
			</div>
			<p style="font-size: 0.88rem; color: var(--m3-text-sec); margin-bottom: 1rem;">
				<?php echo wp_kses_post( m3_hud_brand_text( $m3_sidebar_bio ) ); ?>
			</p>
			<div style="display: flex; flex-wrap: wrap; gap: 0.55rem;">
				<a class="m3-btn m3-btn-primary m3-btn-sm" href="<?php echo esc_url( m3_hud_page_url( 'contact' ) ); ?>">
					<?php esc_html_e( 'GET A QUOTE ›', 'mileym3dia-hud' ); ?>
				</a>
				<a class="m3-btn m3-btn-outline m3-btn-sm" href="<?php echo esc_url( m3_hud_page_url( 'about' ) ); ?>">
					<?php esc_html_e( 'ABOUT STUDIO', 'mileym3dia-hud' ); ?>
				</a>
			</div>
		</section>

		<!-- Widget 3: Categories -->
		<?php
		$m3_cats = get_categories(
			array(
				'orderby'    => 'count',
				'order'      => 'DESC',
				'hide_empty' => true,
			)
		);
		if ( ! empty( $m3_cats ) ) :
			?>
			<section class="m3-widget">
				<h3 class="m3-widget-title"><?php esc_html_e( 'Categories', 'mileym3dia-hud' ); ?></h3>
				<ul class="m3-cat-list">
					<?php foreach ( $m3_cats as $cat_obj ) : ?>
						<li>
							<a href="<?php echo esc_url( get_category_link( $cat_obj->term_id ) ); ?>">
								<span><?php echo esc_html( $cat_obj->name ); ?></span>
								<span class="m3-cat-count"><?php echo esc_html( (string) $cat_obj->count ); ?></span>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			</section>
		<?php endif; ?>

		<!-- Widget 4: Recent Articles -->
		<?php
		$m3_recent = new WP_Query(
			array(
				'post_type'           => 'post',
				'post_status'         => 'publish',
				'posts_per_page'      => 3,
				'ignore_sticky_posts' => true,
				'post__not_in'        => is_singular( 'post' ) ? array( get_the_ID() ) : array(),
			)
		);
		if ( $m3_recent->have_posts() ) :
			?>
			<section class="m3-widget">
				<h3 class="m3-widget-title"><?php esc_html_e( 'Recent Posts', 'mileym3dia-hud' ); ?></h3>
				<div class="m3-recent-list">
					<?php
					$r_i = 0;
					while ( $m3_recent->have_posts() ) :
						$m3_recent->the_post();
						$rpid = get_the_ID();
						?>
						<a class="m3-recent-item" href="<?php the_permalink(); ?>">
							<div class="m3-recent-thumb">
								<img src="<?php echo esc_url( m3_hud_card_image( $rpid, $r_i ) ); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy" />
							</div>
							<div>
								<div class="m3-recent-title"><?php the_title(); ?></div>
								<span class="m3-meta-mono" style="font-size: 0.65rem;"><?php echo esc_html( get_the_date( 'M j, Y' ) ); ?></span>
							</div>
						</a>
						<?php
						$r_i++;
					endwhile;
					wp_reset_postdata();
					?>
				</div>
			</section>
		<?php endif; ?>

		<!-- Widget 5: Free Creator Downloads CTA -->
		<section class="m3-widget" style="border-color: rgba(238, 36, 43, 0.35);">
			<span class="m3-eyebrow" style="margin-bottom: 0.35rem;"><?php esc_html_e( 'CREATOR RESOURCES', 'mileym3dia-hud' ); ?></span>
			<h3 class="m3-h3" style="margin-bottom: 0.45rem;"><?php esc_html_e( 'FREE LUTS, PRESETS & KITS', 'mileym3dia-hud' ); ?></h3>
			<p style="font-size: 0.86rem; color: var(--m3-text-sec); margin-bottom: 0.95rem;">
				<?php esc_html_e( 'Download our cinema LUT pack, social reel templates, vocal chains, and production checklists.', 'mileym3dia-hud' ); ?>
			</p>
			<div style="display: flex; flex-wrap: wrap; gap: 0.55rem;">
				<a class="m3-btn m3-btn-primary m3-btn-sm" href="<?php echo esc_url( m3_hud_page_url( 'resources' ) ); ?>">
					<?php esc_html_e( 'BROWSE DOWNLOADS ›', 'mileym3dia-hud' ); ?>
				</a>
				<a class="m3-btn m3-btn-outline m3-btn-sm" href="<?php echo esc_url( m3_hud_page_url( 'creator-hub' ) ); ?>">
					<?php esc_html_e( 'CREATOR HUB', 'mileym3dia-hud' ); ?>
				</a>
			</div>
		</section>
	<?php endif; ?>
</aside>
