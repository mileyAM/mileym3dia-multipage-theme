<?php
/**
 * MILEYM3DIA Pro — Default Standard Page Template
 *
 * Ensures any new WordPress page added via Pages -> Add New renders cleanly.
 *
 * @package mileym3dia-pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="primary" class="<?php echo esc_attr( m3_pro_active_zone() ); ?>">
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
		<section class="m3-section">
			<div class="m3-container">
				<div class="m3-prose">
					<?php
					the_content();

					wp_link_pages(
						array(
							'before' => '<div class="m3-meta">' . esc_html__( 'Pages:', 'mileym3dia-pro' ),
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
