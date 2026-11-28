<?php
/**
 * Template Name: M3 Services — Studio Capabilities
 *
 * Zone 01: M3 Studio (#FF2825)
 *
 * @package mileym3dia-hud
 */

get_header();
get_template_part(
	'template-parts/subpage-hud-header',
	null,
	array(
		'headline'    => 'CREATE. CAPTURE.',
		'accent_word' => 'ELEVATE.',
		'lead'        => 'Full-spectrum creative production—from 4K cinema shoots and custom WordPress platforms to music scoring and brand identity.',
	)
);
?>

<main id="primary">
	<section class="m3-zone-section">
		<div class="m3-wrap m3-grid-2">
			<?php
			$services = array(
				array( '01 // FILM', 'VIDEO PRODUCTION', 'Commercials, music videos, brand films, and vertical social reels shot with cinema lighting and color grading.' ),
				array( '02 // DIGITAL', 'WEB DESIGN & WORDPRESS', 'Bespoke dark-mode studio sites, creator directories, and lightning-fast custom WordPress themes.' ),
				array( '03 // SOUND', 'MUSIC SCORE & AUDIO', 'Original beats, commercial scoring, vocal chains, mixing, and mastering.' ),
				array( '04 // IDENTITY', 'BRANDING & GRAPHICS', 'Logo lockups, street-cinema visual systems, apparel graphics, and release artwork.' ),
			);
			foreach ( $services as $s ) :
				?>
				<article class="m3-card">
					<div>
						<span class="m3-tag"><?php echo esc_html( $s[0] ); ?></span>
						<h2 class="m3-h3" style="margin-top: 0.85rem;"><?php echo esc_html( $s[1] ); ?></h2>
						<p style="font-size: 0.92rem; color: var(--m3-sec); margin-top: 0.45rem;"><?php echo esc_html( $s[2] ); ?></p>
					</div>
					<div class="m3-card-foot m3-mono">
						<span>CUSTOM SCOPE</span>
						<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" style="color: var(--m3-red);">BOOK SERVICE →</a>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</section>

	<!-- Editorial White Process Band -->
	<section class="m3-editorial-white">
		<div class="m3-wrap">
			<div class="m3-sec-head">
				<div>
					<div class="m3-eyebrow" style="color: #08080B;">
						<span class="m3-eyebrow-bar" style="background: var(--m3-red);"></span>
						<span>PRODUCTION WORKFLOW</span>
					</div>
					<h2 class="m3-h2">HOW WE SHIP.</h2>
				</div>
			</div>

			<div class="m3-grid-3">
				<div class="m3-service-tile">
					<span class="m3-mono">STEP 01</span>
					<div><h3 class="m3-h3">BLUEPRINT &amp; TREATMENT</h3><p style="font-size:0.84rem; color:var(--m3-sec); margin-top:0.35rem;">Creative direction, shot lists, wireframes, and sonic palette.</p></div>
				</div>
				<div class="m3-service-tile">
					<span class="m3-mono">STEP 02</span>
					<div><h3 class="m3-h3">CAPTURE &amp; ENGINEER</h3><p style="font-size:0.84rem; color:var(--m3-sec); margin-top:0.35rem;">On-set cinema capture, studio tracking, and clean front-end code.</p></div>
				</div>
				<div class="m3-service-tile">
					<span class="m3-mono">STEP 03</span>
					<div><h3 class="m3-h3">GRADE, MASTER &amp; LAUNCH</h3><p style="font-size:0.84rem; color:var(--m3-sec); margin-top:0.35rem;">500T color finish, final mixdown, and multi-platform rollout.</p></div>
				</div>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
