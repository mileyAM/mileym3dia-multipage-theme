<?php
/**
 * Template Name: Services
 *
 * MILEYM3DIA Royal Studio — Services Page (Customizer-Editable)
 *
 * @package mileym3dia-royal-restrained
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$m3_contact_url = m3_royal_page_url( 'contact' );
?>

<main id="primary">
	<?php
	get_template_part(
		'template-parts/subpage-header',
		null,
		array(
			'eyebrow'   => get_theme_mod( 'm3_royal_svc_eyebrow', 'WHAT WE DO' ),
			'title'     => get_theme_mod( 'm3_royal_svc_title', 'CREATE. CAPTURE. ELEVATE.' ),
			'lead'      => get_theme_mod( 'm3_royal_svc_desc', 'A full-service creative studio built to help you bring ideas to life — from visuals and websites to sound, branding and beyond.' ),
			'cta_url'   => $m3_contact_url,
			'cta_label' => get_theme_mod( 'm3_royal_header_cta', 'Get a Quote ›' ),
		)
	);

	$m3_svcs = array(
		1 => array( 'VIDEO PRODUCTION', 'Commercials, brand films, and social reels.', 'Get a Quote', 'hero-cinema.jpg' ),
		2 => array( 'WEB DESIGN', 'Custom WordPress builds and digital storefronts.', 'Get a Quote', 'card-web.jpg' ),
		3 => array( 'MUSIC PRODUCTION', 'Original scoring, mixing, and sound design.', 'Get a Quote', 'card-music.jpg' ),
		4 => array( 'BRANDING & CONTENT', 'Visual identities, motion kits, and launches.', 'Get a Quote', 'card-branding.jpg' ),
	);
	?>

	<section class="rs-dark-band">
		<div class="rs-container">
			<div class="rs-grid-2" style="gap: 1.5rem; align-items: stretch;">
				<?php foreach ( $m3_svcs as $snum => $sdef ) :
					$stitle = get_theme_mod( "m3_royal_svc_{$snum}_title", $sdef[0] );
					$sdesc  = get_theme_mod( "m3_royal_svc_{$snum}_desc", $sdef[1] );
					$smeta  = get_theme_mod( "m3_royal_svc_{$snum}_meta", $sdef[2] );
					?>
					<article id="service-<?php echo esc_attr( $snum ); ?>" class="rs-card">
						<div class="rs-card-thumb">
							<img src="<?php echo esc_url( m3_royal_asset_url( 'images/' . $sdef[3] ) ); ?>" alt="<?php echo esc_attr( $stitle ); ?>" loading="lazy" />
							<span class="tag-neutral"><span class="spark-dot"></span> <?php echo esc_html( sprintf( '0%d', $snum ) ); ?></span>
						</div>
						<div class="rs-card-body">
							<h2 class="type-h3" style="margin-bottom: 0.4rem;"><?php echo esc_html( $stitle ); ?></h2>
							<p class="rs-card-excerpt"><?php echo esc_html( $sdesc ); ?></p>
							<div class="rs-card-foot">
								<span><?php echo esc_html( $smeta ); ?></span>
								<a class="rs-card-arrow" href="<?php echo esc_url( add_query_arg( 'service', rawurlencode( $stitle ), $m3_contact_url ) ); ?>">
									<?php esc_html_e( 'Inquire →', 'mileym3dia-royal-restrained' ); ?>
								</a>
							</div>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<?php get_template_part( 'template-parts/cta-royal' ); ?>
</main>

<?php
get_footer();
