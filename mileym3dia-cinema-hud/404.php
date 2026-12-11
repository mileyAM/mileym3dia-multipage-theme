<?php
/**
 * 404 Not Found Template
 *
 * @package mileym3dia-hud
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

get_template_part(
	'template-parts/subpage-hud-header',
	null,
	array(
		'eyebrow'     => 'ERROR 404',
		'headline'    => 'PAGE NOT',
		'accent_word' => 'FOUND.',
		'lead'        => 'The page you requested may have moved or no longer exists.',
	)
);
?>

<main id="primary" class="m3-section-dark">
	<div class="m3-wrap">
		<div class="m3-feature-box" style="max-width: 620px;">
			<div>
				<h2 class="m3-h3" style="margin-bottom: 0.45rem;"><?php esc_html_e( 'JUMP BACK IN', 'mileym3dia-hud' ); ?></h2>
				<p style="color: var(--m3-text-sec); margin-bottom: 1.25rem;">
					<?php esc_html_e( 'Head back to the homepage, explore free creator resources, or reach out about a project.', 'mileym3dia-hud' ); ?>
				</p>
			</div>
			<div style="display: flex; flex-wrap: wrap; gap: 0.75rem;">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="m3-btn m3-btn-primary"><?php esc_html_e( 'RETURN HOME ›', 'mileym3dia-hud' ); ?></a>
				<a href="<?php echo esc_url( m3_hud_page_url( 'resources' ) ); ?>" class="m3-btn m3-btn-outline"><?php esc_html_e( 'RESOURCES ›', 'mileym3dia-hud' ); ?></a>
				<a href="<?php echo esc_url( m3_hud_page_url( 'contact' ) ); ?>" class="m3-btn m3-btn-outline"><?php esc_html_e( 'CONTACT ›', 'mileym3dia-hud' ); ?></a>
			</div>
		</div>
	</div>
</main>

<?php
get_footer();
