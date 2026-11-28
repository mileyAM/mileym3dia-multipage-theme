<?php
/**
 * Template Name: M3 Services — Studio Capabilities
 *
 * @package mileym3dia-hud
 */

get_header();
$img_dir = get_template_directory_uri() . '/assets/images/';
get_template_part(
	'template-parts/subpage-hud-header',
	null,
	array(
		'eyebrow'     => 'SERVICES',
		'headline'    => 'CREATIVE SOLUTIONS THAT',
		'accent_word' => 'ELEVATE.',
		'lead'        => 'Full-service video production, web design, branding, music production, and digital tools tailored to your goals.',
	)
);
?>

<main id="primary">
	<section class="m3-section-dark">
		<div class="m3-wrap m3-grid-3">
			<?php
			$services = array(
				array( 'hero-cinema.jpg', 'VIDEO', 'Video Production', 'Commercials, music videos, brand films, and social visuals shot and graded in-house.' ),
				array( 'card-web.jpg', 'DIGITAL', 'Web Design & WordPress', 'Modern, responsive custom websites and creator platforms built for speed and clarity.' ),
				array( 'card-branding.jpg', 'IDENTITY', 'Branding & Visual Design', 'Logos, visual systems, apparel graphics, and complete brand guidelines.' ),
				array( 'card-music.jpg', 'AUDIO', 'Music Production', 'Original beats, scoring, vocal mixing, mastering, and custom sound design.' ),
				array( 'hero-cinema.jpg', 'SOCIAL', 'Content Creation', 'Short-form reels, YouTube production, and ongoing monthly content packages.' ),
				array( 'card-web.jpg', 'TOOLKITS', 'Digital Tools & Presets', 'Custom LUTs, templates, presets, and creator utilities.' ),
			);
			foreach ( $services as $s ) :
				?>
				<article class="m3-card">
					<div class="m3-card-media">
						<img src="<?php echo esc_url( $img_dir . $s[0] ); ?>" alt="<?php echo esc_attr( $s[2] ); ?>" />
						<span class="m3-badge"><?php echo esc_html( $s[1] ); ?></span>
					</div>
					<div class="m3-card-body">
						<h2 class="m3-card-title"><?php echo esc_html( $s[2] ); ?></h2>
						<p class="m3-card-excerpt"><?php echo esc_html( $s[3] ); ?></p>
						<div class="m3-card-foot">
							<span>CUSTOM QUOTE</span>
							<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="m3-card-link">LEARN MORE →</a>
						</div>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</section>

	<section class="m3-cta">
		<div class="m3-wrap m3-cta-inner">
			<div>
				<span class="m3-eyebrow">HAVE A PROJECT IN MIND?</span>
				<h2 class="m3-h2">LET'S BRING IT TO LIFE.</h2>
			</div>
			<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="m3-btn m3-btn-primary">GET A QUOTE ›</a>
		</div>
	</section>
</main>

<?php
get_footer();
