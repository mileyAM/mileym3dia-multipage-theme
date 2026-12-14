<?php
/**
 * Section Template: Latest From The Blog (3 Equal-Height Uniform Cards)
 *
 * @package mileym3dia-hud
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$m3_blog_url = m3_hud_page_url( 'blog' );
$m3_blog_q   = new WP_Query(
	array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => 3,
		'ignore_sticky_posts' => true,
	)
);
?>
<section class="m3-section-dark" data-m3-section="blog">
	<div class="m3-wrap">
		<div class="m3-sec-header">
			<div>
				<span class="m3-eyebrow"><?php esc_html_e( 'LATEST FROM THE BLOG', 'mileym3dia-hud' ); ?></span>
				<h2 class="m3-h2"><?php esc_html_e( 'IDEAS. TOOLS. INSIGHTS.', 'mileym3dia-hud' ); ?></h2>
			</div>
			<a href="<?php echo esc_url( $m3_blog_url ); ?>" class="m3-btn m3-btn-outline m3-btn-sm"><?php esc_html_e( 'VIEW ALL POSTS →', 'mileym3dia-hud' ); ?></a>
		</div>

		<div class="m3-grid-3">
			<?php
			$idx = 0;
			if ( $m3_blog_q->have_posts() ) :
				while ( $m3_blog_q->have_posts() ) :
					$m3_blog_q->the_post();
					$bid  = get_the_ID();
					$cats = get_the_category( $bid );
					?>
					<article class="m3-card">
						<a href="<?php the_permalink(); ?>" class="m3-card-media">
							<img src="<?php echo esc_url( m3_hud_card_image( $bid, $idx ) ); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy" />
							<span class="m3-badge"><?php echo esc_html( ! empty( $cats ) ? $cats[0]->name : 'STUDIO' ); ?></span>
						</a>
						<div class="m3-card-body">
							<h3 class="m3-card-title">
								<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
							</h3>
							<p class="m3-card-excerpt"><?php echo wp_kses_post( m3_hud_brand_text( wp_trim_words( wp_strip_all_tags( get_the_excerpt() ), 22 ) ) ); ?></p>
							<div class="m3-card-foot">
								<span><?php echo esc_html( get_the_date( 'M j, Y' ) ); ?></span>
								<a href="<?php the_permalink(); ?>" class="m3-card-link"><?php esc_html_e( 'READ →', 'mileym3dia-hud' ); ?></a>
							</div>
						</div>
					</article>
					<?php
					$idx++;
				endwhile;
				wp_reset_postdata();
			endif;
			?>
		</div>
	</div>
</section>
