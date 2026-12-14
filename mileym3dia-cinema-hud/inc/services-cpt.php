<?php
/**
 * MILEYM3DIA Studio — Editable Services CPT (m3_service) & Service Options Architecture
 *
 * Powers the clean Services experience:
 *   1. Homepage Services Grid -> clean cards clicking straight into each Service's 2-column detail page
 *   2. Full Services Page (/services/) -> lists all editable Services & deliverables
 *   3. Single Service Page (/service/<slug>/) -> 2-column detail page with overview, project options & sticky inquiry sidebar
 *
 * Everything (Featured Image, Title, Full Description, Rate, Deliverables, and Project Options)
 * is 100% editable inside WP Admin -> Services.
 *
 * @package mileym3dia-hud
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the Services (m3_service) Custom Post Type.
 */
function m3_hud_register_services_cpt() {
	register_post_type(
		'm3_service',
		array(
			'labels'        => array(
				'name'          => __( 'Services', 'mileym3dia-hud' ),
				'singular_name' => __( 'Service', 'mileym3dia-hud' ),
				'add_new'       => __( 'Add New Service', 'mileym3dia-hud' ),
				'add_new_item'  => __( 'Add New Service', 'mileym3dia-hud' ),
				'edit_item'     => __( 'Edit Service', 'mileym3dia-hud' ),
				'new_item'      => __( 'New Service', 'mileym3dia-hud' ),
				'view_item'     => __( 'View Service Page', 'mileym3dia-hud' ),
				'search_items'  => __( 'Search Services', 'mileym3dia-hud' ),
				'not_found'     => __( 'No services found.', 'mileym3dia-hud' ),
				'menu_name'     => __( 'Services', 'mileym3dia-hud' ),
			),
			'public'        => true,
			'has_archive'   => false,
			'menu_icon'     => 'dashicons-awards',
			'menu_position' => 21,
			'supports'      => array( 'title', 'editor', 'thumbnail', 'excerpt', 'page-attributes', 'custom-fields' ),
			'show_in_rest'  => true,
			'rewrite'       => array( 'slug' => 'service' ),
		)
	);
}
add_action( 'init', 'm3_hud_register_services_cpt', 9 );

/**
 * Register WP Admin Meta Box for Service details, deliverables, and project options.
 */
function m3_hud_register_service_meta_boxes() {
	add_meta_box(
		'm3_hud_service_details_box',
		__( 'Service Settings, Deliverables & Project Options', 'mileym3dia-hud' ),
		'm3_hud_render_service_meta_box',
		'm3_service',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'm3_hud_register_service_meta_boxes' );

/**
 * Retrieve structured Service Options array for a Service post.
 *
 * @param int $post_id Service post ID.
 * @return array<int, array{title:string, price:string, spec:string, desc:string}>
 */
function m3_hud_get_service_minijobs( $post_id ) {
	$raw = get_post_meta( $post_id, '_m3_service_minijobs', true );
	if ( is_string( $raw ) && '' !== trim( $raw ) ) {
		$decoded = json_decode( $raw, true );
		if ( is_array( $decoded ) ) {
			$raw = $decoded;
		}
	}
	if ( ! is_array( $raw ) ) {
		return array();
	}

	$clean = array();
	foreach ( $raw as $row ) {
		if ( ! is_array( $row ) || empty( $row['title'] ) ) {
			continue;
		}
		$clean[] = array(
			'title' => (string) $row['title'],
			'price' => isset( $row['price'] ) ? (string) $row['price'] : '',
			'spec'  => isset( $row['spec'] ) ? (string) $row['spec'] : '',
			'desc'  => isset( $row['desc'] ) ? (string) $row['desc'] : '',
		);
	}
	return $clean;
}

/**
 * Retrieve deliverable pills array for a Service post.
 *
 * @param int $post_id Service post ID.
 * @return string[]
 */
function m3_hud_get_service_pills( $post_id ) {
	$raw = (string) get_post_meta( $post_id, '_m3_service_pills', true );
	if ( '' === trim( $raw ) ) {
		return array();
	}
	$parts = array_map( 'trim', explode( ',', $raw ) );
	return array_values( array_filter( $parts ) );
}

/**
 * Render the Service Meta Box in WP Admin.
 *
 * @param WP_Post $post Current service post.
 */
function m3_hud_render_service_meta_box( $post ) {
	wp_nonce_field( 'm3_hud_save_service_meta', 'm3_hud_service_nonce' );

	$num       = get_post_meta( $post->ID, '_m3_service_num', true );
	$tag       = get_post_meta( $post->ID, '_m3_service_tag', true );
	$short_lbl = get_post_meta( $post->ID, '_m3_service_home_title', true );
	$rate      = get_post_meta( $post->ID, '_m3_service_rate', true );
	$pills     = get_post_meta( $post->ID, '_m3_service_pills', true );
	$img_key   = get_post_meta( $post->ID, '_m3_card_img_key', true );
	$options   = m3_hud_get_service_minijobs( $post->ID );
	$slot_max  = max( 6, count( $options ) + 1 );
	?>
	<style>
		.m3-admin-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px 16px; margin-bottom: 16px; }
		.m3-admin-minijob { background: #f6f7f7; border: 1px solid #dcdcde; border-radius: 6px; padding: 12px 14px; margin-bottom: 10px; }
		.m3-admin-minijob-top { display: grid; grid-template-columns: 2fr 1fr 1.4fr; gap: 10px; margin-bottom: 8px; }
		@media (max-width: 782px) { .m3-admin-grid, .m3-admin-minijob-top { grid-template-columns: 1fr; } }
	</style>

	<p class="description" style="margin-bottom: 12px;">
		<?php esc_html_e( 'Tip: Set the Service photograph in the "Featured Image" sidebar panel, write your full service breakdown in the main editor above, and customize deliverables or specific project options below.', 'mileym3dia-hud' ); ?>
	</p>

	<div class="m3-admin-grid">
		<div>
			<label for="m3_service_num"><strong><?php esc_html_e( 'Display Number (e.g. 01)', 'mileym3dia-hud' ); ?></strong></label><br />
			<input type="text" id="m3_service_num" name="m3_service_num" value="<?php echo esc_attr( $num ); ?>" class="regular-text" style="width:100%;" />
		</div>
		<div>
			<label for="m3_service_tag"><strong><?php esc_html_e( 'Category Label (e.g. FILM & VIDEO)', 'mileym3dia-hud' ); ?></strong></label><br />
			<input type="text" id="m3_service_tag" name="m3_service_tag" value="<?php echo esc_attr( $tag ); ?>" class="regular-text" style="width:100%;" />
		</div>
		<div>
			<label for="m3_service_home_title"><strong><?php esc_html_e( 'Homepage Card Short Title (optional)', 'mileym3dia-hud' ); ?></strong></label><br />
			<input type="text" id="m3_service_home_title" name="m3_service_home_title" value="<?php echo esc_attr( $short_lbl ); ?>" class="regular-text" style="width:100%;" placeholder="<?php esc_attr_e( 'Defaults to Service Title', 'mileym3dia-hud' ); ?>" />
		</div>
		<div>
			<label for="m3_service_rate"><strong><?php esc_html_e( 'Starting Price / Scope Note', 'mileym3dia-hud' ); ?></strong></label><br />
			<input type="text" id="m3_service_rate" name="m3_service_rate" value="<?php echo esc_attr( $rate ); ?>" class="regular-text" style="width:100%;" placeholder="From $250 • Flat-Rate or Custom Scope" />
		</div>
	</div>

	<p>
		<label for="m3_service_pills"><strong><?php esc_html_e( 'Included Deliverables Checklist (comma-separated)', 'mileym3dia-hud' ); ?></strong></label><br />
		<input type="text" id="m3_service_pills" name="m3_service_pills" value="<?php echo esc_attr( $pills ); ?>" class="large-text" placeholder="4K Cinema Capture, Directing & Lighting, Color Grading, 9:16 Social Cutdowns" />
	</p>

	<p>
		<label for="m3_service_img_key"><strong><?php esc_html_e( 'Fallback Studio Photo (used if no Featured Image is uploaded)', 'mileym3dia-hud' ); ?></strong></label><br />
		<select id="m3_service_img_key" name="m3_card_img_key">
			<?php
			$img_choices = array(
				'cinema'   => __( 'Cinema Camera Rig', 'mileym3dia-hud' ),
				'web'      => __( 'Web Design Workstation', 'mileym3dia-hud' ),
				'music'    => __( 'Music & Vocal Studio', 'mileym3dia-hud' ),
				'branding' => __( 'Branding & Visual Kit', 'mileym3dia-hud' ),
			);
			foreach ( $img_choices as $k => $lbl ) :
				?>
				<option value="<?php echo esc_attr( $k ); ?>" <?php selected( $img_key, $k ); ?>><?php echo esc_html( $lbl ); ?></option>
			<?php endforeach; ?>
		</select>
	</p>

	<hr style="margin: 18px 0 14px;" />
	<h3 style="margin: 0 0 6px;"><?php esc_html_e( 'Common Projects & Options Under This Service', 'mileym3dia-hud' ); ?></h3>
	<p class="description" style="margin-bottom: 12px;">
		<?php esc_html_e( 'Optional specific offerings listed inside this service page (each includes a direct Inquiry link). Leave unused rows blank.', 'mileym3dia-hud' ); ?>
	</p>

	<?php
	for ( $i = 0; $i < $slot_max; $i++ ) :
		$mj = isset( $options[ $i ] ) ? $options[ $i ] : array( 'title' => '', 'price' => '', 'spec' => '', 'desc' => '' );
		?>
		<div class="m3-admin-minijob">
			<div style="font-weight:700; margin-bottom:6px; color:#1d2327;">
				<?php echo esc_html( sprintf( __( 'Option #%d', 'mileym3dia-hud' ), $i + 1 ) ); ?>
			</div>
			<div class="m3-admin-minijob-top">
				<div>
					<label><?php esc_html_e( 'Option Title', 'mileym3dia-hud' ); ?></label>
					<input type="text" name="m3_mj_title[]" value="<?php echo esc_attr( $mj['title'] ); ?>" style="width:100%;" placeholder="e.g. Music Video Production" />
				</div>
				<div>
					<label><?php esc_html_e( 'Starting Price (optional)', 'mileym3dia-hud' ); ?></label>
					<input type="text" name="m3_mj_price[]" value="<?php echo esc_attr( $mj['price'] ); ?>" style="width:100%;" placeholder="e.g. From $450" />
				</div>
				<div>
					<label><?php esc_html_e( 'Deliverables / Turnaround', 'mileym3dia-hud' ); ?></label>
					<input type="text" name="m3_mj_spec[]" value="<?php echo esc_attr( $mj['spec'] ); ?>" style="width:100%;" placeholder="e.g. 4K Master + 3 Vertical Reels" />
				</div>
			</div>
			<div>
				<label><?php esc_html_e( 'Short Description', 'mileym3dia-hud' ); ?></label>
				<textarea name="m3_mj_desc[]" rows="2" style="width:100%;" placeholder="What is included..."><?php echo esc_textarea( $mj['desc'] ); ?></textarea>
			</div>
		</div>
	<?php endfor; ?>
	<?php
}

/**
 * Save Service Meta Box fields & Options.
 *
 * @param int $post_id Post ID.
 */
function m3_hud_save_service_meta( $post_id ) {
	if ( ! isset( $_POST['m3_hud_service_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['m3_hud_service_nonce'] ) ), 'm3_hud_save_service_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$text_fields = array(
		'm3_service_num'        => '_m3_service_num',
		'm3_service_tag'        => '_m3_service_tag',
		'm3_service_home_title' => '_m3_service_home_title',
		'm3_service_rate'       => '_m3_service_rate',
		'm3_service_pills'      => '_m3_service_pills',
		'm3_card_img_key'       => '_m3_card_img_key',
	);

	foreach ( $text_fields as $field => $meta_key ) {
		if ( isset( $_POST[ $field ] ) ) {
			update_post_meta( $post_id, $meta_key, sanitize_text_field( wp_unslash( $_POST[ $field ] ) ) );
		}
	}

	if ( isset( $_POST['m3_mj_title'] ) && is_array( $_POST['m3_mj_title'] ) ) {
		$titles = array_map( 'sanitize_text_field', wp_unslash( $_POST['m3_mj_title'] ) );
		$prices = isset( $_POST['m3_mj_price'] ) && is_array( $_POST['m3_mj_price'] ) ? array_map( 'sanitize_text_field', wp_unslash( $_POST['m3_mj_price'] ) ) : array();
		$specs  = isset( $_POST['m3_mj_spec'] ) && is_array( $_POST['m3_mj_spec'] ) ? array_map( 'sanitize_text_field', wp_unslash( $_POST['m3_mj_spec'] ) ) : array();
		$descs  = isset( $_POST['m3_mj_desc'] ) && is_array( $_POST['m3_mj_desc'] ) ? array_map( 'sanitize_textarea_field', wp_unslash( $_POST['m3_mj_desc'] ) ) : array();

		$rows = array();
		foreach ( $titles as $idx => $t ) {
			$t = trim( $t );
			if ( '' === $t ) {
				continue;
			}
			$rows[] = array(
				'title' => $t,
				'price' => isset( $prices[ $idx ] ) ? trim( $prices[ $idx ] ) : '',
				'spec'  => isset( $specs[ $idx ] ) ? trim( $specs[ $idx ] ) : '',
				'desc'  => isset( $descs[ $idx ] ) ? trim( $descs[ $idx ] ) : '',
			);
		}
		update_post_meta( $post_id, '_m3_service_minijobs', wp_slash( wp_json_encode( $rows, JSON_UNESCAPED_UNICODE ) ) );
	}
}
add_action( 'save_post_m3_service', 'm3_hud_save_service_meta' );

/**
 * Default starter Services catalog for fresh & upgraded WordPress installs.
 *
 * @return array<int, array<string, mixed>>
 */
function m3_hud_default_service_catalog() {
	return array(
		array(
			'slug'       => 'video-production',
			'num'        => '01',
			'tag'        => 'FILM & VIDEO',
			'title'      => 'Video Production',
			'home_title' => 'VIDEO PRODUCTION',
			'img'        => 'cinema',
			'rate'       => 'From $250 • Flat-Rate or Custom Scope',
			'excerpt'    => 'Commercials, music videos, brand films, and social visuals directed, shot, and color graded in-house with clean location sound.',
			'content'    => '<h2>Full-Service Directing, Shooting &amp; Post</h2><p>MILEYM3DIA handles every stage of video production—from treatment planning, lighting setup, and 4K cinema capture to editing, audio sweetening, and color grading.</p><p>Every shoot is planned around how you actually publish: widescreen masters for YouTube and web alongside vertical 9:16 cutdowns ready for Reels, Shorts, and TikTok.</p>',
			'pills'      => '4K Cinema Capture, Directing & Lighting, Color Grading, Clean Location Audio, 9:16 Social Cutdowns',
			'minijobs'   => array(
				array(
					'title' => 'Music Video Shoot & Full Edit',
					'price' => 'From $450',
					'spec'  => '4K Master + 3 Vertical Teasers',
					'desc'  => 'Performance and storyline direction, lighting setup, multi-angle 4K capture, rhythm-locked edit, and custom film grade.',
				),
				array(
					'title' => 'Commercial & Brand Promo',
					'price' => 'From $350',
					'spec'  => '30–90 Sec Spot + Social Cut',
					'desc'  => 'Focused product, storefront, or service video built for your website homepage, YouTube channel, and social ads.',
				),
				array(
					'title' => 'Event, Show or Studio Session Recap',
					'price' => 'From $250',
					'spec'  => '60 Sec Highlight • 72h Turnaround',
					'desc'  => 'On-site gimbal coverage, live atmosphere capture, and fast-turnaround highlight editing.',
				),
				array(
					'title' => 'Editing & Color Grading Only',
					'price' => 'From $150',
					'spec'  => 'Send Your Raw Footage • Remote Post',
					'desc'  => 'Already filmed your footage? Send the raw clips for clean assembly, sound polish, titles, and color grading.',
				),
			),
		),
		array(
			'slug'       => 'web-design-wordpress',
			'num'        => '02',
			'tag'        => 'WEB & DIGITAL',
			'title'      => 'Web Design & WordPress',
			'home_title' => 'WEB DESIGN',
			'img'        => 'web',
			'rate'       => 'From $300 • Full Ownership & Easy Editing',
			'excerpt'    => 'Fast, responsive custom WordPress websites and creator storefronts built with clean controls and zero plugin bloat.',
			'content'    => '<h2>Built to Look Sharp &amp; Load Fast</h2><p>Your website should represent your brand at the highest level while remaining simple for you to update yourself. MILEYM3DIA designs and builds custom WordPress sites, landing pages, and digital download hubs tuned for mobile speed and clarity.</p><p>No bloated page builders or confusing plugins—just clean structure, responsive layouts, and full ownership of your site.</p>',
			'pills'      => 'Custom WordPress Themes, Mobile-First Layout, Digital Downloads Setup, Speed & SEO Foundation, Easy Admin Controls',
			'minijobs'   => array(
				array(
					'title' => 'Creator or Release Landing Page',
					'price' => 'From $300',
					'spec'  => 'Single-Page Launch Site',
					'desc'  => 'Focused one-page site for an artist EPK, booking funnel, service offer, or product drop.',
				),
				array(
					'title' => 'Multi-Page Custom WordPress Website',
					'price' => 'From $650',
					'spec'  => '5–8 Custom Pages + Full Customizer',
					'desc'  => 'Complete studio or business website with editable services, portfolio, blog, downloads, and contact form.',
				),
				array(
					'title' => 'Digital Downloads & Member Hub Setup',
					'price' => 'From $275',
					'spec'  => 'File Delivery + Member Access',
					'desc'  => 'Distribute or sell beats, LUTs, templates, and digital packs directly from your own website.',
				),
				array(
					'title' => 'Website Refresh, Cleanup & Speed Tune',
					'price' => 'From $150',
					'spec'  => 'Mobile Fixes + Performance',
					'desc'  => 'Fix broken mobile layouts, remove heavy plugins, and sharpen typography and colors on an existing WordPress site.',
				),
			),
		),
		array(
			'slug'       => 'music-audio-production',
			'num'        => '03',
			'tag'        => 'AUDIO & SCORE',
			'title'      => 'Music & Audio Production',
			'home_title' => 'MUSIC PRODUCTION',
			'img'        => 'music',
			'rate'       => 'From $125 • Studio Stems & Streaming Masters',
			'excerpt'    => 'Original beat production, commercial scoring, vocal mixing, mastering, and custom sound design.',
			'content'    => '<h2>Sound That Translates Everywhere</h2><p>Strong visuals need equally strong sound. From custom instrumentals and vocal mixing to video sound design and streaming-ready masters, MILEYM3DIA delivers clean, punchy audio ready for release.</p><p>Every project includes organized WAV masters and stems ready for streaming platforms, live performance, or video edits.</p>',
			'pills'      => 'Custom Beats & Scoring, Vocal Mixing, Streaming-Ready Mastering, Video Sound Design & Cleanup, Trackout WAV Stems',
			'minijobs'   => array(
				array(
					'title' => 'Custom Beat / Exclusive Instrumental',
					'price' => 'From $200',
					'spec'  => 'WAV Trackout Stems Included',
					'desc'  => 'Original instrumental produced around your vocal style, tempo, and arrangement direction.',
				),
				array(
					'title' => 'Vocal Mix & Streaming Master',
					'price' => 'From $150',
					'spec'  => '24-Bit Master + Instrumental & Show Mix',
					'desc'  => 'Vocal tuning and polish, balanced low end, and loudness-calibrated mastering for Spotify, Apple Music, and YouTube.',
				),
				array(
					'title' => 'Video Sound Design & Dialogue Cleanup',
					'price' => 'From $125',
					'spec'  => 'Noise Removal + Foley & Score',
					'desc'  => 'Clean up noisy location dialogue and layer subtle foley, transitions, and custom music onto your video.',
				),
				array(
					'title' => 'Podcast / Channel Intro & Audio Tag',
					'price' => 'From $125',
					'spec'  => '15–30 Sec Theme + Cutdowns',
					'desc'  => 'Original intro theme, outro music, and short transition bumpers for your show or channel.',
				),
			),
		),
		array(
			'slug'       => 'branding-visual-design',
			'num'        => '04',
			'tag'        => 'VISUAL IDENTITY',
			'title'      => 'Branding & Content Design',
			'home_title' => 'BRANDING & CONTENT',
			'img'        => 'branding',
			'rate'       => 'From $150 • Vector Masters & Style Kits',
			'excerpt'    => 'Logo systems, color and type direction, apparel graphics, release cover art, and cohesive social templates.',
			'content'    => '<h2>Cohesive Visual Identity Across Every Screen</h2><p>MILEYM3DIA builds clear, memorable visual identities—from standalone logos and single/album artwork to complete brand guidelines, merch graphics, and social media templates.</p><p>You receive organized vector source files, dark and light variations, and practical assets you can put to work right away.</p>',
			'pills'      => 'Logo & Mark Systems, Color & Type Direction, Release Cover Artwork, Merch & Packaging Graphics, Social Template Kits',
			'minijobs'   => array(
				array(
					'title' => 'Logo & Brand Mark Design',
					'price' => 'From $200',
					'spec'  => 'SVG / PNG / Vector Masters',
					'desc'  => 'Primary mark, icon badge, and dark/light lockups built to read cleanly from a phone icon to print.',
				),
				array(
					'title' => 'Single, EP or Album Cover Art',
					'price' => 'From $150',
					'spec'  => '3000px Master + Social Banners',
					'desc'  => 'Release-ready cover artwork paired with matching YouTube thumbnail and social announcement graphics.',
				),
				array(
					'title' => 'Complete Brand Identity & Style Kit',
					'price' => 'From $400',
					'spec'  => 'Logos + Palette + Fonts + Templates',
					'desc'  => 'Unified visual system locking in your logos, colors, typography, and reusable post templates.',
				),
				array(
					'title' => 'Merch & Apparel Graphics',
					'price' => 'From $175',
					'spec'  => 'Print-Ready Files + Mockups',
					'desc'  => 'Custom streetwear, merch, and packaging graphics prepared for screen printing or DTG.',
				),
			),
		),
		array(
			'slug'       => 'social-content-packages',
			'num'        => '05',
			'tag'        => 'CONTENT SYSTEMS',
			'title'      => 'Social Content Packages',
			'home_title' => 'SOCIAL CONTENT',
			'img'        => 'cinema',
			'rate'       => 'From $175 • Batch Shoots & Short-Form Edits',
			'excerpt'    => 'Short-form vertical reels, YouTube episode editing, thumbnails, and recurring monthly content production.',
			'content'    => '<h2>Consistent Content Without the Burnout</h2><p>Turn one shoot day or long-form recording into weeks of sharp, ready-to-post Reels, Shorts, and YouTube videos. We handle pacing, captions, color, audio leveling, and thumbnails so you stay consistent.</p>',
			'pills'      => 'Vertical Reels & Shorts, YouTube Long-Form Editing, Custom Thumbnails, Batch Shoot Days, Monthly Retainers',
			'minijobs'   => array(
				array(
					'title' => '5-Pack Vertical Reels / Shorts Edits',
					'price' => 'From $175',
					'spec'  => '9:16 1080x1920 • Captions & Color',
					'desc'  => 'Five tight short-form edits cut from your footage with clean captions, sound polish, and color grading.',
				),
				array(
					'title' => 'YouTube Episode Edit + Thumbnail',
					'price' => 'From $200',
					'spec'  => '4K Edit + Custom Thumbnail',
					'desc'  => 'Full long-form edit with B-roll, graphics, audio leveling, and a high-contrast thumbnail.',
				),
				array(
					'title' => 'Half-Day Content Batch Shoot',
					'price' => 'From $400',
					'spec'  => 'Shoot + 8 Finished Clips',
					'desc'  => 'Capture weeks of social video and photos in one organized studio or on-location session.',
				),
				array(
					'title' => 'Monthly Content Retainer',
					'price' => 'From $600 / mo',
					'spec'  => 'Recurring Edits & Priority Turnaround',
					'desc'  => 'Ongoing monthly production support for regular video releases, graphics, and campaigns.',
				),
			),
		),
		array(
			'slug'       => 'custom-luts-presets-templates',
			'num'        => '06',
			'tag'        => 'CREATOR TOOLS',
			'title'      => 'Custom LUTs, Presets & Templates',
			'home_title' => 'CREATOR TOOLS',
			'img'        => 'web',
			'rate'       => 'From $125 • Built For Your Workflow',
			'excerpt'    => 'Custom camera grading LUTs, DAW vocal chains, motion title packs, and digital product packaging.',
			'content'    => '<h2>Tools Built Around Your Exact Setup</h2><p>Whether you want a signature color LUT matched to your camera, a vocal recording template built around your mic and DAW, or a reusable motion title pack locked to your brand fonts, MILEYM3DIA builds custom workflow tools from scratch.</p>',
			'pills'      => 'Custom .CUBE Show LUTs, DAW Vocal & Mix Templates, Branded Motion Titles, Digital Product Packaging',
			'minijobs'   => array(
				array(
					'title' => 'Custom Camera Show LUT',
					'price' => 'From $150',
					'spec'  => '33-Point .CUBE LUTs',
					'desc'  => 'Calibrated to your camera profile (S-Log3, C-Log, LogC, Rec.709) for consistent color across shoots.',
				),
				array(
					'title' => 'Custom DAW Vocal & Mix Template',
					'price' => 'From $125',
					'spec'  => 'Logic / Ableton / FL / Pro Tools',
					'desc'  => 'Recording and mixing session template tailored to your voice, mic, and preferred plugins.',
				),
				array(
					'title' => 'Branded Motion Title & Lower-Third Pack',
					'price' => 'From $175',
					'spec'  => 'Premiere / Resolve / Final Cut',
					'desc'  => 'Drag-and-drop animated titles, lower thirds, and overlays built with your exact brand colors and fonts.',
				),
				array(
					'title' => 'Digital Product Packaging & Launch Assets',
					'price' => 'From $225',
					'spec'  => 'Cover Mockups + Preview + Setup',
					'desc'  => 'Package your own presets, samples, or guides into a clean, ready-to-sell digital download.',
				),
			),
		),
	);
}

/**
 * Ensure editable m3_service posts exist on fresh and upgraded WordPress installs,
 * and upgrade legacy v5.0 "mini-job" body copy to clean 2-column detail prose once.
 */
function m3_hud_ensure_services_seeded() {
	m3_hud_register_services_cpt();

	if ( ! get_option( 'm3_hud_services_seeded_v50' ) ) {
		$existing = get_posts(
			array(
				'post_type'      => 'm3_service',
				'post_status'    => array( 'publish', 'draft', 'private' ),
				'posts_per_page' => 1,
				'fields'         => 'ids',
			)
		);

		if ( empty( $existing ) ) {
			$order = 1;
			foreach ( m3_hud_default_service_catalog() as $svc ) {
				$sid = (int) wp_insert_post(
					array(
						'post_title'   => $svc['title'],
						'post_name'    => $svc['slug'],
						'post_excerpt' => $svc['excerpt'],
						'post_content' => $svc['content'],
						'post_status'  => 'publish',
						'post_type'    => 'm3_service',
						'menu_order'   => $order++,
					)
				);
				if ( $sid > 0 ) {
					update_post_meta( $sid, '_m3_service_num', $svc['num'] );
					update_post_meta( $sid, '_m3_service_tag', $svc['tag'] );
					update_post_meta( $sid, '_m3_service_home_title', $svc['home_title'] );
					update_post_meta( $sid, '_m3_service_rate', $svc['rate'] );
					update_post_meta( $sid, '_m3_service_pills', $svc['pills'] );
					update_post_meta( $sid, '_m3_card_img_key', $svc['img'] );
					update_post_meta( $sid, '_m3_service_minijobs', wp_slash( wp_json_encode( $svc['minijobs'], JSON_UNESCAPED_UNICODE ) ) );
				}
			}
			flush_rewrite_rules();
		}
		update_option( 'm3_hud_services_seeded_v50', 1 );
	}

	if ( ! get_option( 'm3_hud_services_upgraded_v51' ) ) {
		foreach ( m3_hud_default_service_catalog() as $svc ) {
			$post_obj = get_page_by_path( $svc['slug'], OBJECT, 'm3_service' );
			if ( $post_obj instanceof WP_Post ) {
				if ( false !== stripos( $post_obj->post_content, 'mini-job' ) || strlen( wp_strip_all_tags( $post_obj->post_content ) ) < 260 ) {
					wp_update_post(
						array(
							'ID'           => $post_obj->ID,
							'post_content' => $svc['content'],
						)
					);
				}
			}
		}
		update_option( 'm3_hud_services_upgraded_v51', 1 );
	}
}
add_action( 'init', 'm3_hud_ensure_services_seeded', 22 );
