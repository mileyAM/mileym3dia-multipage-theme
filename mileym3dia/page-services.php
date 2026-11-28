<?php
/**
 * Template Name: M3 Services — Royal Blue
 *
 * Uses Original Royal Blue Banner 4 (#027DEE) + 6 Studio Capabilities Cards
 *
 * @package mileym3dia
 */

get_header();
get_template_part( 'template-parts/m3-banner' );
get_template_part( 'template-parts/sprocket-divider', null, array( 'label' => '[ STUDIO CAPABILITIES ] • YOUR VISION • OUR CREATION • 100% SATISFACTION' ) );
?>

<main id="primary">
	<section class="m3-section">
		<div class="m3-container">
			<div class="section-head">
				<div>
					<span class="eyebrow">CREATIVE SOLUTIONS</span>
					<h1 class="type-h2">BUILT TO BRING YOUR IDEAS TO LIFE.</h1>
				</div>
				<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn-m3 btn-accent btn-sm">REQUEST CUSTOM QUOTE ›</a>
			</div>

			<div class="grid-2">
				<?php
				$services = array(
					array( '01 // VIDEO', 'VIDEO PRODUCTION', 'Commercials, music videos, brand documentaries, event recaps, and short-form social visuals shot and graded with cinema precision.' ),
					array( '02 // DIGITAL', 'WEB DESIGN & WORDPRESS', 'Custom responsive WordPress themes, creator hubs, e-commerce stores, and high-converting landing pages built for speed.' ),
					array( '03 // IDENTITY', 'BRANDING & VISUAL SYSTEMS', 'Logos, street-cinema visual identities, merch & hoodie graphics, album artwork, and complete brand style guides.' ),
					array( '04 // SOUND', 'MUSIC & AUDIO PRODUCTION', 'Original instrumentals, film & commercial scoring, vocal mixing, mastering, and custom sound design.' ),
					array( '05 // SOCIAL', 'CONTENT CREATION & STRATEGY', 'Monthly retainer packages for vertical reels, YouTube production, and multi-platform growth strategy.' ),
					array( '06 // TOOLKITS', 'CUSTOM DIGITAL TOOLS', 'Bespoke LUTs, motion templates, presets, and interactive web utilities tailored for creator brands.' ),
				);
				foreach ( $services as $svc ) :
					?>
					<article class="m3-card">
						<div>
							<span class="m3-pill"><?php echo esc_html( $svc[0] ); ?></span>
							<h2 class="type-h3" style="margin-top: 0.9rem;"><?php echo esc_html( $svc[1] ); ?></h2>
							<p style="font-size: 0.92rem; color: var(--text-secondary); margin-top: 0.5rem;"><?php echo esc_html( $svc[2] ); ?></p>
						</div>
						<div class="m3-card-footer mono-tag">
							<span>CUSTOM SCOPE</span>
							<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" style="color: var(--page-accent);">BOOK THIS SERVICE →</a>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
