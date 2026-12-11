<?php
/**
 * MILEYM3DIA Pro — Dedicated Blog Sidebar (sidebar.php)
 *
 * Displays user-configured WordPress widgets when assigned to "Blog Sidebar",
 * or clean built-in MILEYM3DIA studio widgets out of the box.
 *
 * @package mileym3dia-pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$m3_sidebar_bio = get_theme_mod(
	'm3_sidebar_about_text',
	'Commercial video production, custom WordPress web design, original sound, and digital tools for creators.'
);
$m3_promo_code = get_theme_mod( 'm3_promo_code', 'M3FIRST10' );
$m3_promo_head = get_theme_mod( 'm3_promo_headline', '10% Off Your First Studio Project' );
?>

<aside id="secondary" class="m3-sidebar" aria-label="<?php esc_attr_e( 'Blog Sidebar', 'mileym3dia-pro' ); ?>">
	<?php if ( is_active_sidebar( 'blog-sidebar' ) ) : ?>
		<?php dynamic_sidebar( 'blog-sidebar' ); ?>
	<?php else : ?>
		<!-- Widget 1: Search -->
		<section class="m3-widget">
			<h3 class="m3-widget-title"><?php esc_html_e( 'Search Journal', 'mileym3dia-pro' ); ?></h3>
			<?php get_search_form(); ?>
		</section>

		<!-- Widget 2: About MILEYM3DIA -->
		<section class="m3-widget">
			<h3 class="m3-widget-title">
				<span><?php echo wp_kses_post( m3_pro_brand_text( 'About MILEYM3DIA' ) ); ?></span>
			</h3>
			<div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 0.85rem;">
				<img
					src="<?php echo esc_url( m3_pro_logo_url() ); ?>"
					alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>"
					style="height: 34px; width: auto; object-fit: contain;"
				/>
				<span class="m3-wordmark" style="font-size: 1.3rem;">MILEYM<span class="m3-red-3">3</span>DIA</span>
			</div>
			<p style="font-size: 0.88rem; color: var(--text-secondary); margin-bottom: 1rem;">
				<?php echo wp_kses_post( m3_pro_brand_text( $m3_sidebar_bio ) ); ?>
			</p>
			<div style="display: flex; flex-wrap: wrap; gap: 0.55rem;">
				<a class="m3-btn m3-btn-blue m3-btn-sm" href="<?php echo esc_url( m3_pro_page_url( 'contact' ) ); ?>">
					<?php esc_html_e( 'Get a Quote ›', 'mileym3dia-pro' ); ?>
				</a>
				<a class="m3-btn m3-btn-ghost m3-btn-sm" href="<?php echo esc_url( m3_pro_page_url( 'about' ) ); ?>">
					<?php esc_html_e( 'About Studio', 'mileym3dia-pro' ); ?>
				</a>
			</div>
		</section>

		<!-- Widget 3: Categories -->
		<?php
		$m3_categories = get_categories(
			array(
				'orderby'    => 'count',
				'order'      => 'DESC',
				'hide_empty' => true,
			)
		);
		if ( ! empty( $m3_categories ) ) :
			?>
			<section class="m3-widget">
				<h3 class="m3-widget-title"><?php esc_html_e( 'Topics', 'mileym3dia-pro' ); ?></h3>
				<ul class="m3-cat-list">
					<?php foreach ( $m3_categories as $cat_obj ) : ?>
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
		$m3_recent_posts = new WP_Query(
			array(
				'post_type'           => 'post',
				'post_status'         => 'publish',
				'posts_per_page'      => 3,
				'ignore_sticky_posts' => true,
				'post__not_in'        => is_singular( 'post' ) ? array( get_the_ID() ) : array(),
			)
		);
		if ( $m3_recent_posts->have_posts() ) :
			?>
			<section class="m3-widget">
				<h3 class="m3-widget-title"><?php esc_html_e( 'Recent Articles', 'mileym3dia-pro' ); ?></h3>
				<div class="m3-recent-list">
					<?php
					$rp_idx = 0;
					while ( $m3_recent_posts->have_posts() ) :
						$m3_recent_posts->the_post();
						$rp_id = get_the_ID();
						?>
						<a class="m3-recent-item" href="<?php the_permalink(); ?>">
							<div class="m3-recent-thumb">
								<img
									src="<?php echo esc_url( m3_pro_card_image_url( $rp_id, $rp_idx ) ); ?>"
									alt="<?php the_title_attribute(); ?>"
									loading="lazy"
								/>
							</div>
							<div>
								<div class="m3-recent-title"><?php the_title(); ?></div>
								<span class="m3-meta" style="font-size: 0.65rem;">
									<?php echo esc_html( get_the_date( 'M j, Y' ) ); ?>
								</span>
							</div>
						</a>
						<?php
						$rp_idx++;
					endwhile;
					wp_reset_postdata();
					?>
				</div>
			</section>
		<?php endif; ?>

		<!-- Widget 5: Free Creator Downloads & Promo Offer -->
		<section class="m3-widget" style="border-color: rgba(204, 234, 8, 0.35);">
			<span class="m3-eyebrow" style="color: var(--m3-volt); margin-bottom: 0.35rem;">
				<?php esc_html_e( 'Creator Downloads & Perks', 'mileym3dia-pro' ); ?>
			</span>
			<h3 class="m3-h3" style="margin-bottom: 0.45rem;">
				<?php echo esc_html( $m3_promo_head ); ?>
			</h3>
			<p style="font-size: 0.86rem; color: var(--text-secondary); margin-bottom: 0.95rem;">
				<?php
				/* translators: %s: promo code */
				printf( esc_html__( 'Explore free LUTs, motion kits, and checklists—or use code %s on your first booking.', 'mileym3dia-pro' ), esc_html( $m3_promo_code ) );
				?>
			</p>
			<div style="display: flex; flex-wrap: wrap; gap: 0.55rem;">
				<a class="m3-btn m3-btn-volt m3-btn-sm" href="<?php echo esc_url( m3_pro_page_url( 'resources' ) ); ?>">
					<?php esc_html_e( 'Free Downloads ›', 'mileym3dia-pro' ); ?>
				</a>
				<a class="m3-btn m3-btn-ghost m3-btn-sm" href="<?php echo esc_url( m3_pro_page_url( 'contact', array( 'promo' => $m3_promo_code ) ) ); ?>">
					<?php echo esc_html( $m3_promo_code ); ?>
				</a>
			</div>
		</section>
	<?php endif; ?>
</aside>
