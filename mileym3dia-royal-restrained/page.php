<?php
/**
 * MILEYM3DIA Royal Studio — Default Page Template
 *
 * @package mileym3dia-royal-restrained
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
		<section class="rs-dark-band">
			<div class="rs-container">
				<div class="rs-prose">
					<?php the_content(); ?>
					<?php wp_link_pages(); ?>
				</div>
			</div>
		</section>
	<?php endwhile; ?>
</main>

<?php
get_footer();
