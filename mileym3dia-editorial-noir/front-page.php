<?php
/**
 * MILEYM3DIA Editorial Noir — Front Page Template
 *
 * Implements the full Editorial Noir blueprint with Multi-Hero Configuration
 * (Full-Bleed Cinema, Split Editorial + Search, or Centered Widescreen Stage),
 * 3-Column Curated Tool Grid, Architectural Services Ledger, Editorial Journal,
 * and Inverted Newsprint Alabaster CTA band.
 *
 * @package mileym3dia-editorial-noir
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$m3_hero_variant = m3_noir_active_hero_variant();
?>

<main id="primary">
	<?php
	// 1. Multi-Hero Section (Switchable in Appearance -> Customize -> Multi-Hero Configuration).
	get_template_part( 'template-parts/hero-' . $m3_hero_variant );
	?>

	<!-- 2. 3-Column Curated Tool & Utility Grid -->
	<section class="en-section" id="curated-tools" aria-labelledby="en-tools-heading">
		<div class="en-container">
			<?php
			$m3_tool_terms = get_terms(
				array(
					'taxonomy'   => 'tool_category',
					'hide_empty' => true,
				)
			);
			?>
			<div class="en-section-head">
				<div>
					<span class="sg-index"><?php esc_html_e( 'Curated Directory', 'mileym3dia-editorial-noir' ); ?></span>
					<h2 id="en-tools-heading" class="type-h2"><?php esc_html_e( 'Field-Tested Tools & Utilities', 'mileym3dia-editorial-noir' ); ?></h2>
				</div>

				<?php if ( ! is_wp_error( $m3_tool_terms ) && ! empty( $m3_tool_terms ) ) : ?>
					<div class="filter-bar" data-en-filters="#en-home-tool-grid" role="group" aria-label="<?php esc_attr_e( 'Filter curated tools', 'mileym3dia-editorial-noir' ); ?>">
						<button type="button" class="filter-tag is-active" data-filter="all" aria-pressed="true">
							<?php esc_html_e( 'All', 'mileym3dia-editorial-noir' ); ?>
						</button>
						<?php foreach ( $m3_tool_terms as $t_term ) : ?>
							<button type="button" class="filter-tag" data-filter="<?php echo esc_attr( $t_term->slug ); ?>" aria-pressed="false">
								<?php echo esc_html( $t_term->name ); ?>
							</button>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>

			<?php
			$m3_tools_query = new WP_Query(
				array(
					'post_type'           => 'm3_tool',
					'post_status'         => 'publish',
					'posts_per_page'      => 6,
					'orderby'             => 'ID',
					'order'               => 'ASC',
					'ignore_sticky_posts' => true,
				)
			);
			?>

			<div class="en-grid-3" id="en-home-tool-grid">
				<?php
				if ( $m3_tools_query->have_posts() ) :
					$t_idx = 1;
					while ( $m3_tools_query->have_posts() ) :
						$m3_tools_query->the_post();
						$tid         = get_the_ID();
						$code        = get_post_meta( $tid, '_m3_tool_code', true );
						$badge_style = get_post_meta( $tid, '_m3_tool_badge_style', true );
						$spec        = get_post_meta( $tid, '_m3_tool_spec', true );
						$terms       = get_the_terms( $tid, 'tool_category' );
						$slugs       = array();
						$cat_name    = __( 'Utility', 'mileym3dia-editorial-noir' );

						if ( is_array( $terms ) && ! empty( $terms ) ) {
							$cat_name = $terms[0]->name;
							foreach ( $terms as $trm ) {
								$slugs[] = $trm->slug;
							}
						}
						if ( empty( $code ) ) {
							$code = sprintf( 'T%02d', $t_idx );
						}
						if ( ! in_array( $badge_style, array( 'badge-curated', 'badge-verified', 'badge-editorial' ), true ) ) {
							$badge_style = 'badge-curated';
						}
						?>
						<article class="en-tool-card" data-category="<?php echo esc_attr( implode( ' ', $slugs ) ); ?>">
							<div>
								<div class="en-card-top-meta" style="margin-bottom: 1rem;">
									<div class="en-tool-icon"><?php echo esc_html( $code ); ?></div>
									<span class="badge <?php echo esc_attr( $badge_style ); ?>"><?php echo esc_html( $cat_name ); ?></span>
								</div>
								<h3 class="type-h4">
									<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
								</h3>
								<p class="en-card-excerpt"><?php echo esc_html( wp_strip_all_tags( get_the_excerpt() ) ); ?></p>
							</div>
							<div class="en-card-foot">
								<span><?php echo esc_html( $spec ? $spec : 'STUDIO UTILITY' ); ?></span>
								<a class="en-arrow-link" href="<?php the_permalink(); ?>">
									<?php esc_html_e( 'Inspect →', 'mileym3dia-editorial-noir' ); ?>
								</a>
							</div>
						</article>
						<?php
						$t_idx++;
					endwhile;
					wp_reset_postdata();
				endif;
				?>
			</div>
		</div>
	</section>

	<!-- 3. Services Offered -->
	<section class="en-section" id="studio-services" aria-labelledby="en-services-heading">
		<div class="en-container">
			<div class="en-section-head">
				<div>
					<span class="sg-index"><?php echo esc_html( get_theme_mod( 'm3_noir_services_eyebrow', 'What We Do' ) ); ?></span>
					<h2 id="en-services-heading" class="type-h2"><?php echo esc_html( get_theme_mod( 'm3_noir_services_title', 'Services & Capabilities' ) ); ?></h2>
				</div>
				<p class="type-body" style="max-width: 44ch;">
					<?php echo esc_html( get_theme_mod( 'm3_noir_services_intro', 'We partner with brands, artists, and creators to deliver video production, custom websites, and original sound.' ) ); ?>
				</p>
			</div>

			<?php
			$m3_svc_defaults = array(
				1 => array( 'Visual Identity & Design Systems', 'Logo Systems, Color & Type, Brand Guidelines', 'Cohesive brand identities built for clarity across print, social, and web.', 'Get a Quote →' ),
				2 => array( 'Custom WordPress Web Design', 'Bespoke Themes, Mobile-First UX, Fast Performance', 'Clean, easy-to-manage WordPress websites engineered without bloated page builders.', 'Get a Quote →' ),
				3 => array( 'Commercial Video & Original Sound', '4K Video Production, Color Grading, Original Music & Mix', 'On-location shooting, editing, custom music scoring, and sound design under one roof.', 'Get a Quote →' ),
				4 => array( 'Resource Hubs & Digital Storefronts', 'Searchable Libraries, Digital Downloads, Member Access', 'Custom directories, creator tool hubs, and digital product storefronts built on WordPress.', 'Get a Quote →' ),
			);
			$m3_ledger = array();
			foreach ( $m3_svc_defaults as $s_num => $s_def ) {
				$s_title = get_theme_mod( "m3_noir_svc_{$s_num}_title", $s_def[0] );
				$s_tags  = array_filter( array_map( 'trim', explode( ',', get_theme_mod( "m3_noir_svc_{$s_num}_tags", $s_def[1] ) ) ) );
				$s_desc  = get_theme_mod( "m3_noir_svc_{$s_num}_desc", $s_def[2] );
				$s_cta   = get_theme_mod( "m3_noir_svc_{$s_num}_cta", $s_def[3] );
				$m3_ledger[] = array(
					'num'   => sprintf( '[%02d]', $s_num ),
					'title' => $s_title,
					'chips' => $s_tags,
					'desc'  => $s_desc,
					'scope' => $s_cta,
				);
			}
			?>

			<div class="en-services-ledger">
				<?php foreach ( $m3_ledger as $row ) : ?>
					<div class="en-service-row">
						<span class="en-service-num"><?php echo esc_html( $row['num'] ); ?></span>
						<div>
							<h3 class="type-h3"><?php echo esc_html( $row['title'] ); ?></h3>
							<div class="en-deliverables">
								<?php foreach ( $row['chips'] as $chip ) : ?>
									<span class="en-chip-mini"><?php echo esc_html( $chip ); ?></span>
								<?php endforeach; ?>
							</div>
						</div>
						<p class="type-body en-service-desc" style="font-size: 0.91rem;">
							<?php echo esc_html( $row['desc'] ); ?>
						</p>
						<div class="en-service-action">
							<a class="btn btn-editorial btn-sm" href="<?php echo esc_url( m3_noir_page_url( 'contact', array( 'topic' => $row['title'] ) ) ); ?>">
								<?php echo esc_html( $row['scope'] ); ?>
							</a>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<!-- 4. Studio Journal — 3-Column Article Card Grid -->
	<section class="en-section" id="editorial-journal" aria-labelledby="en-journal-heading">
		<div class="en-container">
			<div class="en-section-head">
				<div>
					<span class="sg-index"><?php echo esc_html( get_theme_mod( 'm3_noir_journal_eyebrow', 'Studio Journal' ) ); ?></span>
					<h2 id="en-journal-heading" class="type-h2"><?php echo esc_html( get_theme_mod( 'm3_noir_journal_title', 'Latest Articles & Guides' ) ); ?></h2>
				</div>
				<a class="btn btn-secondary btn-sm" href="<?php echo esc_url( m3_noir_page_url( 'blog' ) ); ?>">
					<?php esc_html_e( 'View All Articles →', 'mileym3dia-editorial-noir' ); ?>
				</a>
			</div>

			<?php
			$m3_journal_query = new WP_Query(
				array(
					'post_type'           => 'post',
					'post_status'         => 'publish',
					'posts_per_page'      => 3,
					'ignore_sticky_posts' => true,
				)
			);
			?>

			<div class="en-grid-3">
				<?php
				if ( $m3_journal_query->have_posts() ) :
					$j_idx  = 0;
					$colors = array( 'var(--color-primary)', 'var(--color-secondary)', 'var(--color-accent)' );
					while ( $m3_journal_query->have_posts() ) :
						$m3_journal_query->the_post();
						$jid       = get_the_ID();
						$cats      = get_the_category( $jid );
						$cat_label = ! empty( $cats ) ? $cats[0]->name : __( 'Dispatch', 'mileym3dia-editorial-noir' );
						$read_time = get_post_meta( $jid, '_m3_read_time', true );
						$cat_color = $colors[ $j_idx % count( $colors ) ];
						?>
						<article <?php post_class( 'en-media-card' ); ?>>
							<a class="en-card-thumb" href="<?php the_permalink(); ?>">
								<img
									src="<?php echo esc_url( m3_noir_card_image_url( $jid, $j_idx ) ); ?>"
									alt="<?php the_title_attribute(); ?>"
									loading="lazy"
								/>
							</a>
							<div class="en-card-body">
								<div class="en-card-top-meta">
									<span class="meta-label" style="color: <?php echo esc_attr( $cat_color ); ?>; font-weight: 700;">
										<?php echo esc_html( $cat_label ); ?>
									</span>
									<span class="meta-label"><?php echo esc_html( $read_time ? $read_time : '5 MIN READ' ); ?></span>
								</div>
								<h3 class="type-h4">
									<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
								</h3>
								<p class="en-card-excerpt"><?php echo esc_html( wp_strip_all_tags( get_the_excerpt() ) ); ?></p>
								<div class="en-card-foot">
									<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
										<?php echo esc_html( strtoupper( get_the_date( 'M j, Y' ) ) ); ?>
									</time>
									<a class="en-arrow-link" href="<?php the_permalink(); ?>">
										<?php esc_html_e( 'Read →', 'mileym3dia-editorial-noir' ); ?>
									</a>
								</div>
							</div>
						</article>
						<?php
						$j_idx++;
					endwhile;
					wp_reset_postdata();
				endif;
				?>
			</div>
		</div>
	</section>

	<?php get_template_part( 'template-parts/cta-paper' ); ?>
</main>

<?php
get_footer();
