<?php
/**
 * Default Standard Page Template
 *
 * @package mileym3dia-hud
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();
	get_template_part(
		'template-parts/subpage-hud-header',
		null,
		array(
			'eyebrow'     => get_bloginfo( 'name' ),
			'headline'    => get_the_title(),
			'accent_word' => '',
		)
	);
	?>
	<main id="primary" class="m3-section-dark">
		<div class="m3-wrap">
			<div class="m3-prose">
				<?php the_content(); ?>
			</div>
		</div>
	</main>
	<?php
endwhile;

get_footer();
