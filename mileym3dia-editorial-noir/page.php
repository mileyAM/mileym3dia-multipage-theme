<?php
/**
 * MILEYM3DIA Editorial Noir — Default Page Template
 *
 * @package mileym3dia-editorial-noir
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="primary">
	<?php
	while ( have_posts() ) :
		the_post();
		get_template_part(
			'template-parts/subpage-header',
			null,
			array(
				'eyebrow' => get_bloginfo( 'name' ),
				'title'   => get_the_title(),
				'lead'    => has_excerpt() ? wp_strip_all_tags( get_the_excerpt() ) : '',
			)
		);
		?>
		<section class="en-section">
			<div class="en-container">
				<div class="en-prose">
					<?php
					the_content();

					wp_link_pages(
						array(
							'before' => '<div class="meta-label">' . esc_html__( 'Pages:', 'mileym3dia-editorial-noir' ),
							'after'  => '</div>',
						)
					);
					?>
				</div>
			</div>
		</section>
	<?php endwhile; ?>
</main>

<?php
get_footer();
