<?php
/**
 * MILEYM3DIA Studio — Native Gutenberg Section Templates & Full Page Templates
 *
 * Zero-bloat WordPress Block Patterns architecture:
 *   - Category 1: "MILEYM3DIA Section Templates" (10 standalone sections to add, remove,
 *     reorder, and click-to-edit on any page in Gutenberg)
 *   - Category 2: "MILEYM3DIA Full Page Templates" (6 full-page layouts — also surfaced
 *     automatically in WordPress's "Choose a Pattern" modal when creating a new Page)
 *
 * @package mileym3dia-hud
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Build reusable Gutenberg Section Pattern markup dictionary.
 *
 * @return array<string, array{title:string, description:string, content:string}>
 */
function m3_hud_get_section_pattern_defs() {
	$img_hero  = esc_url( m3_hud_asset_url( 'images/hero-fullbleed.jpg' ) );
	$img_film  = esc_url( m3_hud_asset_url( 'images/hero-cinema.jpg' ) );
	$img_web   = esc_url( m3_hud_asset_url( 'images/card-web.jpg' ) );
	$img_music = esc_url( m3_hud_asset_url( 'images/card-music.jpg' ) );
	$img_brand = esc_url( m3_hud_asset_url( 'images/card-branding.jpg' ) );

	$url_services  = esc_url( m3_hud_page_url( 'services' ) );
	$url_portfolio = esc_url( m3_hud_page_url( 'portfolio' ) );
	$url_resources = esc_url( m3_hud_page_url( 'resources' ) );
	$url_about     = esc_url( m3_hud_page_url( 'about' ) );
	$url_contact   = esc_url( m3_hud_page_url( 'contact' ) );

	return array(
		'section-hero' => array(
			'title'       => __( 'Section: Cinema Hero Banner', 'mileym3dia-hud' ),
			'description' => __( 'Full-bleed dark studio hero with brush-script accent word and dual CTA buttons.', 'mileym3dia-hud' ),
			'content'     => '<!-- wp:group {"className":"m3-pattern-section m3-section-dark","layout":{"type":"default"}} -->
<div class="wp-block-group m3-pattern-section m3-section-dark"><div class="m3-wrap m3-grid-2">
<!-- wp:group -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"m3-eyebrow"} --><p class="m3-eyebrow">CREATIVE STUDIO</p><!-- /wp:paragraph -->
<!-- wp:heading {"level":1,"className":"m3-h1"} --><h1 class="wp-block-heading m3-h1">WE CREATE<br>VISUALS THAT<br>HIT <span class="m3-accent-brush">DIFFERENT.</span></h1><!-- /wp:heading -->
<!-- wp:paragraph {"className":"m3-hero-lead"} --><p class="m3-hero-lead">Video production, web design, branding, music production, and digital tools for creators, businesses, and independent artists.</p><!-- /wp:paragraph -->
<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button {"className":"m3-btn-block-primary"} --><div class="wp-block-button m3-btn-block-primary"><a class="wp-block-button__link wp-element-button" href="' . $url_services . '">OUR SERVICES ›</a></div><!-- /wp:button -->
<!-- wp:button {"className":"is-style-outline"} --><div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="' . $url_portfolio . '">VIEW WORK ›</a></div><!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
<!-- wp:image {"sizeSlug":"large","className":"m3-pattern-frame"} --><figure class="wp-block-image size-large m3-pattern-frame"><img src="' . $img_hero . '" alt="MILEYM3DIA Studio"/></figure><!-- /wp:image -->
</div></div>
<!-- /wp:group -->',
		),

		'section-partners' => array(
			'title'       => __( 'Section: Partner & Workflow Strip', 'mileym3dia-hud' ),
			'description' => __( 'Slim dark workflow and gear strip.', 'mileym3dia-hud' ),
			'content'     => '<!-- wp:group {"className":"m3-pattern-section m3-partners","layout":{"type":"default"}} -->
<div class="wp-block-group m3-pattern-section m3-partners"><div class="m3-wrap m3-partners-inner">
<!-- wp:paragraph {"className":"m3-partners-label"} --><p class="m3-partners-label">TRUSTED BY CREATORS &amp; BRANDS</p><!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"m3-partners-logos"} --><p class="m3-partners-logos"><span>SONY</span> &nbsp;&bull;&nbsp; <span>ADOBE</span> &nbsp;&bull;&nbsp; <span>DJI</span> &nbsp;&bull;&nbsp; <span>RØDE</span> &nbsp;&bull;&nbsp; <span>GOPRO</span> &nbsp;&bull;&nbsp; <span>SPLICE</span> &nbsp;&bull;&nbsp; <span>ABLETON</span> &nbsp;&bull;&nbsp; <span>YOUTUBE</span></p><!-- /wp:paragraph -->
</div></div>
<!-- /wp:group -->',
		),

		'section-services-grid' => array(
			'title'       => __( 'Section: 4-Column Services Grid (CREATE. CAPTURE. ELEVATE.)', 'mileym3dia-hud' ),
			'description' => __( 'Light-contrast studio services showcase with 4 uniform portrait service cards.', 'mileym3dia-hud' ),
			'content'     => '<!-- wp:group {"className":"m3-pattern-section m3-section-light","layout":{"type":"default"}} -->
<div class="wp-block-group m3-pattern-section m3-section-light"><div class="m3-wrap">
<!-- wp:paragraph {"className":"m3-eyebrow m3-eyebrow-dark"} --><p class="m3-eyebrow m3-eyebrow-dark">WHAT WE DO</p><!-- /wp:paragraph -->
<!-- wp:heading {"className":"m3-h2"} --><h2 class="wp-block-heading m3-h2">CREATE. CAPTURE. <span class="m3-elevate-word">ELEVATE.</span></h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>A full-service creative studio built to help you bring ideas to life — from visuals and websites to sound, branding, and beyond.</p><!-- /wp:paragraph -->
<!-- wp:columns {"className":"m3-pattern-cols-4"} -->
<div class="wp-block-columns m3-pattern-cols-4">
<!-- wp:column --><div class="wp-block-column"><!-- wp:image {"className":"m3-pattern-card-img"} --><figure class="wp-block-image m3-pattern-card-img"><img src="' . $img_film . '" alt="Video Production"/></figure><!-- /wp:image --><!-- wp:heading {"level":3,"className":"m3-h3"} --><h3 class="wp-block-heading m3-h3"><a href="' . $url_services . '">VIDEO PRODUCTION →</a></h3><!-- /wp:heading --></div><!-- /wp:column -->
<!-- wp:column --><div class="wp-block-column"><!-- wp:image {"className":"m3-pattern-card-img"} --><figure class="wp-block-image m3-pattern-card-img"><img src="' . $img_web . '" alt="Web Design"/></figure><!-- /wp:image --><!-- wp:heading {"level":3,"className":"m3-h3"} --><h3 class="wp-block-heading m3-h3"><a href="' . $url_services . '">WEB DESIGN →</a></h3><!-- /wp:heading --></div><!-- /wp:column -->
<!-- wp:column --><div class="wp-block-column"><!-- wp:image {"className":"m3-pattern-card-img"} --><figure class="wp-block-image m3-pattern-card-img"><img src="' . $img_music . '" alt="Music Production"/></figure><!-- /wp:image --><!-- wp:heading {"level":3,"className":"m3-h3"} --><h3 class="wp-block-heading m3-h3"><a href="' . $url_services . '">MUSIC PRODUCTION →</a></h3><!-- /wp:heading --></div><!-- /wp:column -->
<!-- wp:column --><div class="wp-block-column"><!-- wp:image {"className":"m3-pattern-card-img"} --><figure class="wp-block-image m3-pattern-card-img"><img src="' . $img_brand . '" alt="Branding & Content"/></figure><!-- /wp:image --><!-- wp:heading {"level":3,"className":"m3-h3"} --><h3 class="wp-block-heading m3-h3"><a href="' . $url_services . '">BRANDING &amp; CONTENT →</a></h3><!-- /wp:heading --></div><!-- /wp:column -->
</div>
<!-- /wp:columns -->
</div></div>
<!-- /wp:group -->',
		),

		'section-featured-work' => array(
			'title'       => __( 'Section: Featured Showreel Split', 'mileym3dia-hud' ),
			'description' => __( '2-column dark featured portfolio & showreel highlight.', 'mileym3dia-hud' ),
			'content'     => '<!-- wp:group {"className":"m3-pattern-section m3-section-dark","layout":{"type":"default"}} -->
<div class="wp-block-group m3-pattern-section m3-section-dark"><div class="m3-wrap m3-grid-2">
<!-- wp:group -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"m3-eyebrow"} --><p class="m3-eyebrow">FEATURED WORK</p><!-- /wp:paragraph -->
<!-- wp:heading {"className":"m3-h2"} --><h2 class="wp-block-heading m3-h2">REAL PROJECTS. <span class="m3-accent-red">REAL RESULTS.</span></h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>A look at recent projects across commercial video, custom web design, branding, music production, and creator visuals.</p><!-- /wp:paragraph -->
<!-- wp:buttons --><div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} --><div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="' . $url_portfolio . '">VIEW FULL PORTFOLIO →</a></div><!-- /wp:button --></div><!-- /wp:buttons -->
</div>
<!-- /wp:group -->
<!-- wp:image {"sizeSlug":"large","className":"m3-pattern-frame"} --><figure class="wp-block-image size-large m3-pattern-frame"><img src="' . $img_film . '" alt="Featured Showreel"/></figure><!-- /wp:image -->
</div></div>
<!-- /wp:group -->',
		),

		'section-resources-grid' => array(
			'title'       => __( 'Section: 3-Column Creator Tools & Downloads', 'mileym3dia-hud' ),
			'description' => __( '3 equal-height resource & digital download cards.', 'mileym3dia-hud' ),
			'content'     => '<!-- wp:group {"className":"m3-pattern-section m3-section-dark","layout":{"type":"default"}} -->
<div class="wp-block-group m3-pattern-section m3-section-dark"><div class="m3-wrap">
<!-- wp:paragraph {"className":"m3-eyebrow"} --><p class="m3-eyebrow">BUILT FOR CREATORS</p><!-- /wp:paragraph -->
<!-- wp:heading {"className":"m3-h2"} --><h2 class="wp-block-heading m3-h2">TOOLS. RESOURCES. COMMUNITY.</h2><!-- /wp:heading -->
<!-- wp:columns {"className":"m3-pattern-cols-3"} -->
<div class="wp-block-columns m3-pattern-cols-3">
<!-- wp:column {"className":"m3-card-block"} --><div class="wp-block-column m3-card-block"><!-- wp:image {"className":"m3-pattern-card-img"} --><figure class="wp-block-image m3-pattern-card-img"><img src="' . $img_film . '" alt="Cinema Color LUT Pack"/></figure><!-- /wp:image --><!-- wp:heading {"level":3,"className":"m3-h3"} --><h3 class="wp-block-heading m3-h3">Cinema Color LUT Pack</h3><!-- /wp:heading --><!-- wp:paragraph --><p>12 signature 33-point .CUBE LUTs built for Premiere Pro, DaVinci Resolve, and Final Cut.</p><!-- /wp:paragraph --><!-- wp:paragraph --><p><a href="' . $url_resources . '">OPEN ITEM →</a></p><!-- /wp:paragraph --></div><!-- /wp:column -->
<!-- wp:column {"className":"m3-card-block"} --><div class="wp-block-column m3-card-block"><!-- wp:image {"className":"m3-pattern-card-img"} --><figure class="wp-block-image m3-pattern-card-img"><img src="' . $img_web . '" alt="Social Reel & Cover Art Kit"/></figure><!-- /wp:image --><!-- wp:heading {"level":3,"className":"m3-h3"} --><h3 class="wp-block-heading m3-h3">Social Reel &amp; Cover Art Kit</h3><!-- /wp:heading --><!-- wp:paragraph --><p>Layered vertical motion frames, YouTube thumbnail grids, and release cover plates.</p><!-- /wp:paragraph --><!-- wp:paragraph --><p><a href="' . $url_resources . '">OPEN ITEM →</a></p><!-- /wp:paragraph --></div><!-- /wp:column -->
<!-- wp:column {"className":"m3-card-block"} --><div class="wp-block-column m3-card-block"><!-- wp:image {"className":"m3-pattern-card-img"} --><figure class="wp-block-image m3-pattern-card-img"><img src="' . $img_music . '" alt="Vocal Chain & Mix Presets"/></figure><!-- /wp:image --><!-- wp:heading {"level":3,"className":"m3-h3"} --><h3 class="wp-block-heading m3-h3">Vocal Chain &amp; Mix Presets</h3><!-- /wp:heading --><!-- wp:paragraph --><p>Studio vocal tracking chains and punchy master bus presets for modern DAWs.</p><!-- /wp:paragraph --><!-- wp:paragraph --><p><a href="' . $url_resources . '">OPEN ITEM →</a></p><!-- /wp:paragraph --></div><!-- /wp:column -->
</div>
<!-- /wp:columns -->
</div></div>
<!-- /wp:group -->',
		),

		'section-about-split' => array(
			'title'       => __( 'Section: Light-Contrast Studio Story Split', 'mileym3dia-hud' ),
			'description' => __( '2-column light studio story section with image frame and CTA.', 'mileym3dia-hud' ),
			'content'     => '<!-- wp:group {"className":"m3-pattern-section m3-section-light","layout":{"type":"default"}} -->
<div class="wp-block-group m3-pattern-section m3-section-light"><div class="m3-wrap m3-grid-2">
<!-- wp:image {"sizeSlug":"large","className":"m3-pattern-frame"} --><figure class="wp-block-image size-large m3-pattern-frame"><img src="' . $img_brand . '" alt="About MILEYM3DIA"/></figure><!-- /wp:image -->
<!-- wp:group -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"m3-eyebrow m3-eyebrow-dark"} --><p class="m3-eyebrow m3-eyebrow-dark">ABOUT MILEYM3DIA</p><!-- /wp:paragraph -->
<!-- wp:heading {"className":"m3-h2"} --><h2 class="wp-block-heading m3-h2">MORE THAN A STUDIO.<br>IT\'S A MINDSET.</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>MILEYM3DIA is an independent creative studio focused on helping creators, brands, and businesses bring their ideas to life through high-quality visuals, sound, and digital tools.</p><!-- /wp:paragraph -->
<!-- wp:buttons --><div class="wp-block-buttons"><!-- wp:button {"className":"m3-btn-block-primary"} --><div class="wp-block-button m3-btn-block-primary"><a class="wp-block-button__link wp-element-button" href="' . $url_about . '">LEARN MORE ›</a></div><!-- /wp:button --></div><!-- /wp:buttons -->
</div>
<!-- /wp:group -->
</div></div>
<!-- /wp:group -->',
		),

		'section-pillars' => array(
			'title'       => __( 'Section: 4-Pillar Capability Row', 'mileym3dia-hud' ),
			'description' => __( '4 numbered studio capability cards (01–04).', 'mileym3dia-hud' ),
			'content'     => '<!-- wp:group {"className":"m3-pattern-section m3-section-dark","layout":{"type":"default"}} -->
<div class="wp-block-group m3-pattern-section m3-section-dark"><div class="m3-wrap">
<!-- wp:columns {"className":"m3-pattern-cols-4"} -->
<div class="wp-block-columns m3-pattern-cols-4">
<!-- wp:column {"className":"m3-card-block"} --><div class="wp-block-column m3-card-block"><!-- wp:paragraph {"className":"m3-pillar-num"} --><p class="m3-pillar-num">01</p><!-- /wp:paragraph --><!-- wp:heading {"level":3,"className":"m3-h3"} --><h3 class="wp-block-heading m3-h3">Creative Production</h3><!-- /wp:heading --><!-- wp:paragraph --><p>Video, photo &amp; campaign visuals</p><!-- /wp:paragraph --></div><!-- /wp:column -->
<!-- wp:column {"className":"m3-card-block"} --><div class="wp-block-column m3-card-block"><!-- wp:paragraph {"className":"m3-pillar-num"} --><p class="m3-pillar-num">02</p><!-- /wp:paragraph --><!-- wp:heading {"level":3,"className":"m3-h3"} --><h3 class="wp-block-heading m3-h3">Brand Building</h3><!-- /wp:heading --><!-- wp:paragraph --><p>Websites, identity &amp; design systems</p><!-- /wp:paragraph --></div><!-- /wp:column -->
<!-- wp:column {"className":"m3-card-block"} --><div class="wp-block-column m3-card-block"><!-- wp:paragraph {"className":"m3-pillar-num"} --><p class="m3-pillar-num">03</p><!-- /wp:paragraph --><!-- wp:heading {"level":3,"className":"m3-h3"} --><h3 class="wp-block-heading m3-h3">Audio &amp; Music</h3><!-- /wp:heading --><!-- wp:paragraph --><p>Production, mixing &amp; sound design</p><!-- /wp:paragraph --></div><!-- /wp:column -->
<!-- wp:column {"className":"m3-card-block"} --><div class="wp-block-column m3-card-block"><!-- wp:paragraph {"className":"m3-pillar-num"} --><p class="m3-pillar-num">04</p><!-- /wp:paragraph --><!-- wp:heading {"level":3,"className":"m3-h3"} --><h3 class="wp-block-heading m3-h3">Tools &amp; Resources</h3><!-- /wp:heading --><!-- wp:paragraph --><p>LUTs, presets &amp; creator downloads</p><!-- /wp:paragraph --></div><!-- /wp:column -->
</div>
<!-- /wp:columns -->
</div></div>
<!-- /wp:group -->',
		),

		'section-process' => array(
			'title'       => __( 'Section: 3-Step Studio Process', 'mileym3dia-hud' ),
			'description' => __( '3-step numbered workflow band (Scope -> Produce -> Deliver).', 'mileym3dia-hud' ),
			'content'     => '<!-- wp:group {"className":"m3-pattern-section m3-section-light","layout":{"type":"default"}} -->
<div class="wp-block-group m3-pattern-section m3-section-light"><div class="m3-wrap">
<!-- wp:paragraph {"className":"m3-eyebrow m3-eyebrow-dark"} --><p class="m3-eyebrow m3-eyebrow-dark">HOW WE WORK</p><!-- /wp:paragraph -->
<!-- wp:heading {"className":"m3-h2"} --><h2 class="wp-block-heading m3-h2">SIMPLE PROCESS. <span class="m3-elevate-word">ELEVATE</span> EVERY DETAIL.</h2><!-- /wp:heading -->
<!-- wp:columns {"className":"m3-pattern-cols-3"} -->
<div class="wp-block-columns m3-pattern-cols-3">
<!-- wp:column {"className":"m3-card-block-light"} --><div class="wp-block-column m3-card-block-light"><!-- wp:paragraph {"className":"m3-pillar-num"} --><p class="m3-pillar-num">01 · SCOPE &amp; DIRECTION</p><!-- /wp:paragraph --><!-- wp:heading {"level":3,"className":"m3-h3"} --><h3 class="wp-block-heading m3-h3">Lock The Vision</h3><!-- /wp:heading --><!-- wp:paragraph --><p>We review your goals, references, deliverables, and timeline upfront with clear flat-rate pricing.</p><!-- /wp:paragraph --></div><!-- /wp:column -->
<!-- wp:column {"className":"m3-card-block-light"} --><div class="wp-block-column m3-card-block-light"><!-- wp:paragraph {"className":"m3-pillar-num"} --><p class="m3-pillar-num">02 · PRODUCTION &amp; BUILD</p><!-- /wp:paragraph --><!-- wp:heading {"level":3,"className":"m3-h3"} --><h3 class="wp-block-heading m3-h3">Hands-On Craft</h3><!-- /wp:heading --><!-- wp:paragraph --><p>Filming, coding, designing, or mixing in-house with milestone check-ins so you stay in control.</p><!-- /wp:paragraph --></div><!-- /wp:column -->
<!-- wp:column {"className":"m3-card-block-light"} --><div class="wp-block-column m3-card-block-light"><!-- wp:paragraph {"className":"m3-pillar-num"} --><p class="m3-pillar-num">03 · LAUNCH &amp; HANDOFF</p><!-- /wp:paragraph --><!-- wp:heading {"level":3,"className":"m3-h3"} --><h3 class="wp-block-heading m3-h3">Ready To Ship</h3><!-- /wp:heading --><!-- wp:paragraph --><p>Mastered files, live WordPress handoff, and social-ready assets organized for immediate release.</p><!-- /wp:paragraph --></div><!-- /wp:column -->
</div>
<!-- /wp:columns -->
</div></div>
<!-- /wp:group -->',
		),

		'section-minijobs' => array(
			'title'       => __( 'Section: Mini-Jobs & Sub-Services Pricing Grid', 'mileym3dia-hud' ),
			'description' => __( '2x2 uniform grid of editable Mini-Jobs with starting rates and inquiry buttons.', 'mileym3dia-hud' ),
			'content'     => '<!-- wp:group {"className":"m3-pattern-section m3-section-dark","layout":{"type":"default"}} -->
<div class="wp-block-group m3-pattern-section m3-section-dark"><div class="m3-wrap">
<!-- wp:paragraph {"className":"m3-eyebrow"} --><p class="m3-eyebrow">FOCUSED PACKAGES &amp; MINI-JOBS</p><!-- /wp:paragraph -->
<!-- wp:heading {"className":"m3-h2"} --><h2 class="wp-block-heading m3-h2">PICK A SPECIFIC JOB OR REQUEST CUSTOM</h2><!-- /wp:heading -->
<!-- wp:columns -->
<div class="wp-block-columns">
<!-- wp:column {"className":"m3-card-block"} --><div class="wp-block-column m3-card-block"><!-- wp:paragraph {"className":"m3-meta-mono"} --><p class="m3-meta-mono">FROM $250 &bull; FAST TURNAROUND</p><!-- /wp:paragraph --><!-- wp:heading {"level":3,"className":"m3-h3"} --><h3 class="wp-block-heading m3-h3">Starter Shoot or Edit Package</h3><!-- /wp:heading --><!-- wp:paragraph --><p>Focused single-deliverable production or post-production job ready for social and web release.</p><!-- /wp:paragraph --><!-- wp:buttons --><div class="wp-block-buttons"><!-- wp:button {"className":"m3-btn-block-primary"} --><div class="wp-block-button m3-btn-block-primary"><a class="wp-block-button__link wp-element-button" href="' . $url_contact . '">BOOK THIS JOB ›</a></div><!-- /wp:button --></div><!-- /wp:buttons --></div><!-- /wp:column -->
<!-- wp:column {"className":"m3-card-block"} --><div class="wp-block-column m3-card-block"><!-- wp:paragraph {"className":"m3-meta-mono"} --><p class="m3-meta-mono">FROM $450 &bull; FULL CAMPAIGN</p><!-- /wp:paragraph --><!-- wp:heading {"level":3,"className":"m3-h3"} --><h3 class="wp-block-heading m3-h3">Flagship Production &amp; Cutdowns</h3><!-- /wp:heading --><!-- wp:paragraph --><p>Complete creative direction, primary 4K master deliverable, and vertical social cutdowns.</p><!-- /wp:paragraph --><!-- wp:buttons --><div class="wp-block-buttons"><!-- wp:button {"className":"m3-btn-block-primary"} --><div class="wp-block-button m3-btn-block-primary"><a class="wp-block-button__link wp-element-button" href="' . $url_contact . '">BOOK THIS JOB ›</a></div><!-- /wp:button --></div><!-- /wp:buttons --></div><!-- /wp:column -->
</div>
<!-- /wp:columns -->
</div></div>
<!-- /wp:group -->',
		),

		'section-cta' => array(
			'title'       => __( 'Section: Closing Project Call-To-Action', 'mileym3dia-hud' ),
			'description' => __( 'Full-width dark-and-red studio CTA banner.', 'mileym3dia-hud' ),
			'content'     => '<!-- wp:group {"className":"m3-pattern-section m3-cta","layout":{"type":"default"}} -->
<div class="wp-block-group m3-pattern-section m3-cta"><div class="m3-wrap m3-cta-inner">
<!-- wp:group -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"m3-eyebrow"} --><p class="m3-eyebrow">LET\'S WORK TOGETHER</p><!-- /wp:paragraph -->
<!-- wp:heading {"className":"m3-h2"} --><h2 class="wp-block-heading m3-h2">BRING YOUR VISION TO LIFE.</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>From one-off mini-jobs to full flagship builds — CREATE. CAPTURE. <span class="m3-elevate-word">ELEVATE.</span></p><!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:buttons --><div class="wp-block-buttons"><!-- wp:button {"className":"m3-btn-block-primary"} --><div class="wp-block-button m3-btn-block-primary"><a class="wp-block-button__link wp-element-button" href="' . $url_contact . '">GET A QUOTE ›</a></div><!-- /wp:button --></div><!-- /wp:buttons -->
</div></div>
<!-- /wp:group -->',
		),
	);
}

/**
 * Register all MILEYM3DIA Section Templates & Full Page Templates in Gutenberg.
 */
function m3_hud_register_block_patterns() {
	if ( ! function_exists( 'register_block_pattern_category' ) || ! function_exists( 'register_block_pattern' ) ) {
		return;
	}

	register_block_pattern_category(
		'mileym3dia-sections',
		array( 'label' => __( 'MILEYM3DIA Section Templates', 'mileym3dia-hud' ) )
	);

	register_block_pattern_category(
		'mileym3dia-pages',
		array( 'label' => __( 'MILEYM3DIA Full Page Templates', 'mileym3dia-hud' ) )
	);

	$sections = m3_hud_get_section_pattern_defs();

	foreach ( $sections as $slug => $def ) {
		register_block_pattern(
			'mileym3dia/' . $slug,
			array(
				'title'       => $def['title'],
				'description' => $def['description'],
				'categories'  => array( 'mileym3dia-sections' ),
				'content'     => $def['content'],
			)
		);
	}

	// Register 6 Full-Page Gutenberg Starter Layouts (also shown in WP "Add New Page" pattern modal).
	$full_pages = array(
		'page-home-full' => array(
			'title'       => __( 'Full Page: Studio Home Layout', 'mileym3dia-hud' ),
			'description' => __( 'Complete homepage assembled from editable Hero, Partners, Services, Showreel, Resources, About, and CTA sections.', 'mileym3dia-hud' ),
			'parts'       => array( 'section-hero', 'section-partners', 'section-services-grid', 'section-featured-work', 'section-resources-grid', 'section-about-split', 'section-cta' ),
		),
		'page-services-full' => array(
			'title'       => __( 'Full Page: Services & Capabilities Showcase', 'mileym3dia-hud' ),
			'description' => __( 'Services overview page with 4-column services, mini-jobs pricing grid, 3-step process, and CTA.', 'mileym3dia-hud' ),
			'parts'       => array( 'section-services-grid', 'section-minijobs', 'section-process', 'section-cta' ),
		),
		'page-service-detail-full' => array(
			'title'       => __( 'Full Page: Single Service Category + Mini-Jobs', 'mileym3dia-hud' ),
			'description' => __( 'Service category landing page with hero, mini-jobs breakdown, workflow steps, and quote CTA.', 'mileym3dia-hud' ),
			'parts'       => array( 'section-hero', 'section-minijobs', 'section-process', 'section-cta' ),
		),
		'page-about-full' => array(
			'title'       => __( 'Full Page: About MILEYM3DIA Studio', 'mileym3dia-hud' ),
			'description' => __( 'Studio story page with 4-pillar capability row, light-contrast story split, featured work, and CTA.', 'mileym3dia-hud' ),
			'parts'       => array( 'section-pillars', 'section-about-split', 'section-featured-work', 'section-cta' ),
		),
		'page-creator-hub-full' => array(
			'title'       => __( 'Full Page: Creator Hub & Downloads Landing', 'mileym3dia-hud' ),
			'description' => __( 'Creator resources showcase with tools grid, 4 capability pillars, and project CTA.', 'mileym3dia-hud' ),
			'parts'       => array( 'section-resources-grid', 'section-pillars', 'section-cta' ),
		),
		'page-landing-full' => array(
			'title'       => __( 'Full Page: Campaign / Promo Landing Page', 'mileym3dia-hud' ),
			'description' => __( 'High-converting campaign page with hero, partner strip, mini-jobs packages, and CTA.', 'mileym3dia-hud' ),
			'parts'       => array( 'section-hero', 'section-partners', 'section-minijobs', 'section-cta' ),
		),
	);

	foreach ( $full_pages as $p_slug => $p_def ) {
		$combined = array();
		foreach ( $p_def['parts'] as $part_key ) {
			if ( isset( $sections[ $part_key ] ) ) {
				$combined[] = $sections[ $part_key ]['content'];
			}
		}
		register_block_pattern(
			'mileym3dia/' . $p_slug,
			array(
				'title'       => $p_def['title'],
				'description' => $p_def['description'],
				'categories'  => array( 'mileym3dia-pages' ),
				'blockTypes'  => array( 'core/post-content' ),
				'postTypes'   => array( 'page', 'm3_service' ),
				'content'     => implode( "\n\n", $combined ),
			)
		);
	}
}
add_action( 'init', 'm3_hud_register_block_patterns', 25 );
