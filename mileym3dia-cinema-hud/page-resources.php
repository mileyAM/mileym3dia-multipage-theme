<?php
/**
 * Template Name: M3 Resources — Downloads
 *
 * Distinct Architecture: Flagship Download Spotlight Banner + Filterable Spec-Strip
 * Utility Cards — every card opens its own Single Resource / Download Page (the_permalink()).
 *
 * @package mileym3dia-hud
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$m3_card_layout = get_theme_mod( 'm3_resources_card_layout', 'spotlight-plus-tools' );
$m3_res_terms   = get_terms(
	array(
		'taxonomy'   => 'resource_type',
		'hide_empty' => true,
	)
);

get_template_part(
	'template-parts/subpage-hud-header',
	null,
	array(
		'eyebrow'     => 'RESOURCES & TOOLS',
		'headline'    => 'TOOLS, TEMPLATES &',
		'accent_word' => 'FREE DOWNLOADS.',
		'lead'        => 'Presets, LUTs, templates, and practical guides built to speed up your creative workflow. Click any item to inspect specs and download.',
	)
);

$m3_res_query = new WP_Query(
	array(
		'post_type'      => 'm3_resource',
		'post_status'    => 'publish',
		'posts_per_page' => 12,
		'orderby'        => 'ID',
		'order'          => 'ASC',
	)
);
?>

<main id="primary" class="m3-section-dark">
	<div class="m3-wrap">
		<?php
		if ( 'spotlight-plus-tools' === $m3_card_layout && $m3_res_query->have_posts() ) :
			$m3_res_query->the_post();
			$spot_id     = get_the_ID();
			$spot_badge  = get_post_meta( $spot_id, '_m3_resource_badge', true );
			$spot_format = get_post_meta( $spot_id, '_m3_resource_format', true );
			$spot_compat = get_post_meta( $spot_id, '_m3_resource_compat', true );
			?>
			<!-- Flagship Featured Download Spotlight -->
			<article class="m3-resource-spotlight">
				<a href="<?php the_permalink(); ?>" class="m3-resource-spotlight-media">
					<img src="<?php echo esc_url( m3_hud_card_image( $spot_id, 0 ) ); ?>" alt="<?php the_title_attribute(); ?>" />
				</a>
				<div class="m3-resource-spotlight-body">
					<div style="display: flex; flex-wrap: wrap; align-items: center; gap: 0.6rem;">
						<span class="m3-badge"><span class="m3-badge-dot"></span> <?php echo esc_html( $spot_badge ? $spot_badge : 'FEATURED DOWNLOAD' ); ?></span>
						<?php if ( ! empty( $spot_format ) ) : ?>
							<span class="m3-meta-mono"><?php echo esc_html( $spot_format ); ?></span>
						<?php endif; ?>
					</div>
					<h2 class="m3-h2" style="font-size: clamp(1.85rem, 2.8vw, 2.45rem);">
						<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
					</h2>
					<p style="color: var(--m3-text-sec); font-size: 0.95rem;">
						<?php echo wp_kses_post( m3_hud_brand_text( wp_strip_all_tags( get_the_excerpt() ) ) ); ?>
					</p>
					<?php if ( ! empty( $spot_compat ) ) : ?>
						<div class="m3-tool-spec-strip" style="margin-top: 0;">
							<?php echo esc_html( 'WORKS WITH: ' . $spot_compat ); ?>
						</div>
					<?php endif; ?>
					<div style="display: flex; flex-wrap: wrap; gap: 0.75rem; padding-top: 0.25rem;">
						<a href="<?php the_permalink(); ?>" class="m3-btn m3-btn-primary m3-btn-sm">
							<?php esc_html_e( 'OPEN & DOWNLOAD ›', 'mileym3dia-hud' ); ?>
						</a>
						<a href="<?php echo esc_url( m3_hud_page_url( 'creator-hub' ) ); ?>" class="m3-btn m3-btn-outline m3-btn-sm">
							<?php esc_html_e( 'JOIN CREATOR HUB', 'mileym3dia-hud' ); ?>
						</a>
					</div>
				</div>
			</article>
			<?php
			$m3_res_query->rewind_posts();
		endif;
		?>

		<?php if ( ! is_wp_error( $m3_res_terms ) && ! empty( $m3_res_terms ) ) : ?>
			<div class="m3-filters" data-m3-filters="hudResGrid" role="toolbar" aria-label="<?php esc_attr_e( 'Filter resources by type', 'mileym3dia-hud' ); ?>">
				<button type="button" class="m3-filter-btn is-active" data-filter="all" aria-pressed="true"><?php esc_html_e( 'All Tools', 'mileym3dia-hud' ); ?></button>
				<?php foreach ( $m3_res_terms as $rt ) : ?>
					<button type="button" class="m3-filter-btn" data-filter="<?php echo esc_attr( $rt->slug ); ?>" aria-pressed="false">
						<?php echo esc_html( $rt->name ); ?>
					</button>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<div class="m3-grid-3" id="hudResGrid">
			<?php
			if ( $m3_res_query->have_posts() ) :
				$idx = 0;
				while ( $m3_res_query->have_posts() ) :
					$m3_res_query->the_post();
					$rid     = get_the_ID();
					$r_terms = get_the_terms( $rid, 'resource_type' );
					$r_slugs = array();
					$r_cat   = __( 'RESOURCE', 'mileym3dia-hud' );
					if ( is_array( $r_terms ) && ! empty( $r_terms ) ) {
						$r_cat = $r_terms[0]->name;
						foreach ( $r_terms as $t_item ) {
							$r_slugs[] = $t_item->slug;
						}
					}

					$r_badge  = get_post_meta( $rid, '_m3_resource_badge', true );
					$r_format = get_post_meta( $rid, '_m3_resource_format', true );
					$r_price  = get_post_meta( $rid, '_m3_resource_price', true );
					?>
					<article class="m3-card" data-cat="<?php echo esc_attr( implode( ' ', $r_slugs ) ); ?>">
						<a href="<?php the_permalink(); ?>" class="m3-card-media">
							<img src="<?php echo esc_url( m3_hud_card_image( $rid, $idx ) ); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy" />
							<span class="m3-badge"><span class="m3-badge-dot"></span> <?php echo esc_html( $r_badge ? $r_badge : $r_cat ); ?></span>
						</a>
						<div class="m3-card-body">
							<h2 class="m3-card-title">
								<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
							</h2>
							<p class="m3-card-excerpt"><?php echo wp_kses_post( m3_hud_brand_text( wp_strip_all_tags( get_the_excerpt() ) ) ); ?></p>
							<?php if ( ! empty( $r_format ) ) : ?>
								<div class="m3-tool-spec-strip"><?php echo esc_html( $r_format ); ?></div>
							<?php endif; ?>
							<div class="m3-card-foot">
								<span><?php echo esc_html( $r_price ? strtok( $r_price, '·' ) : $r_cat ); ?></span>
								<a href="<?php the_permalink(); ?>" class="m3-card-link"><?php esc_html_e( 'OPEN ITEM →', 'mileym3dia-hud' ); ?></a>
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
</main>

<?php
get_footer();
