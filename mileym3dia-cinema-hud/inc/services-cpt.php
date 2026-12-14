<?php
/**
 * MILEYM3DIA Studio — Editable Services CPT (m3_service) & Mini-Jobs Architecture
 *
 * Powers the 3-level Services experience:
 *   1. Homepage Services Grid -> clicks into each Service Category
 *   2. Full Services Page (/services/) -> lists all editable Services & Mini-Job counts
 *   3. Single Service Page (/service/<slug>/) -> full overview + clickable Mini-Jobs under that category
 *
 * Everything (Featured Image, Title, Description, Rate, Deliverable Pills, and Mini-Jobs)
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
			'labels'       => array(
				'name'               => __( 'Services', 'mileym3dia-hud' ),
				'singular_name'      => __( 'Service', 'mileym3dia-hud' ),
				'add_new'            => __( 'Add New Service', 'mileym3dia-hud' ),
				'add_new_item'       => __( 'Add New Service Category', 'mileym3dia-hud' ),
				'edit_item'          => __( 'Edit Service & Mini-Jobs', 'mileym3dia-hud' ),
				'new_item'           => __( 'New Service', 'mileym3dia-hud' ),
				'view_item'          => __( 'View Service Page', 'mileym3dia-hud' ),
				'search_items'       => __( 'Search Services', 'mileym3dia-hud' ),
				'not_found'          => __( 'No services found.', 'mileym3dia-hud' ),
				'menu_name'          => __( 'Services', 'mileym3dia-hud' ),
			),
			'public'       => true,
			'has_archive'  => false,
			'menu_icon'    => 'dashicons-awards',
			'menu_position'=> 21,
			'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt', 'page-attributes', 'custom-fields' ),
			'show_in_rest' => true,
			'rewrite'      => array( 'slug' => 'service' ),
		)
	);
}
add_action( 'init', 'm3_hud_register_services_cpt', 9 );

/**
 * Register WP Admin Meta Box for Service details, deliverables, and Mini-Jobs.
 */
function m3_hud_register_service_meta_boxes() {
	add_meta_box(
		'm3_hud_service_details_box',
		__( 'Service Card Settings, Deliverables & Mini-Jobs', 'mileym3dia-hud' ),
		'm3_hud_render_service_meta_box',
		'm3_service',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'm3_hud_register_service_meta_boxes' );

/**
 * Retrieve structured Mini-Jobs array for a Service post.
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
	$minijobs  = m3_hud_get_service_minijobs( $post->ID );
	$slot_max  = max( 6, count( $minijobs ) + 1 );
	?>
	<style>
		.m3-admin-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px 16px; margin-bottom: 16px; }
		.m3-admin-minijob { background: #f6f7f7; border: 1px solid #dcdcde; border-radius: 6px; padding: 12px 14px; margin-bottom: 10px; }
		.m3-admin-minijob-top { display: grid; grid-template-columns: 2fr 1fr 1.4fr; gap: 10px; margin-bottom: 8px; }
		@media (max-width: 782px) { .m3-admin-grid, .m3-admin-minijob-top { grid-template-columns: 1fr; } }
	</style>

	<p class="description" style="margin-bottom: 12px;">
		<?php esc_html_e( 'Tip: Set the Service photograph using the "Featured Image" panel in the right sidebar. Edit all text, deliverables, and Mini-Jobs below.', 'mileym3dia-hud' ); ?>
	</p>

	<div class="m3-admin-grid">
		<div>
			<label for="m3_service_num"><strong><?php esc_html_e( 'Display Number (e.g. 01)', 'mileym3dia-hud' ); ?></strong></label><br />
			<input type="text" id="m3_service_num" name="m3_service_num" value="<?php echo esc_attr( $num ); ?>" class="regular-text" style="width:100%;" />
		</div>
		<div>
			<label for="m3_service_tag"><strong><?php esc_html_e( 'Category Eyebrow (e.g. FILM & VIDEO)', 'mileym3dia-hud' ); ?></strong></label><br />
			<input type="text" id="m3_service_tag" name="m3_service_tag" value="<?php echo esc_attr( $tag ); ?>" class="regular-text" style="width:100%;" />
		</div>
		<div>
			<label for="m3_service_home_title"><strong><?php esc_html_e( 'Homepage Card Short Title (optional)', 'mileym3dia-hud' ); ?></strong></label><br />
			<input type="text" id="m3_service_home_title" name="m3_service_home_title" value="<?php echo esc_attr( $short_lbl ); ?>" class="regular-text" style="width:100%;" placeholder="<?php esc_attr_e( 'Defaults to Service Title', 'mileym3dia-hud' ); ?>" />
		</div>
		<div>
			<label for="m3_service_rate"><strong><?php esc_html_e( 'Starting Price / Scope Note', 'mileym3dia-hud' ); ?></strong></label><br />
			<input type="text" id="m3_service_rate" name="m3_service_rate" value="<?php echo esc_attr( $rate ); ?>" class="regular-text" style="width:100%;" placeholder="From $250 • Flat-Rate or Package" />
		</div>
	</div>

	<p>
		<label for="m3_service_pills"><strong><?php esc_html_e( 'Included Deliverables / Capability Pills (comma-separated)', 'mileym3dia-hud' ); ?></strong></label><br />
		<input type="text" id="m3_service_pills" name="m3_service_pills" value="<?php echo esc_attr( $pills ); ?>" class="large-text" placeholder="4K Cinema Capture, Directing & Lighting, Color Grading, 9:16 Social Cutdowns" />
	</p>

	<p>
		<label for="m3_service_img_key"><strong><?php esc_html_e( 'Fallback Studio Photo (used only if no Featured Image is uploaded)', 'mileym3dia-hud' ); ?></strong></label><br />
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
	<h3 style="margin: 0 0 6px;"><?php esc_html_e( 'Mini-Jobs & Sub-Services Under This Category', 'mileym3dia-hud' ); ?></h3>
	<p class="description" style="margin-bottom: 12px;">
		<?php esc_html_e( 'When visitors click into this Service, each filled Mini-Job below displays as its own card with a direct "Book This Job" inquiry link. Leave any unused slot title blank.', 'mileym3dia-hud' ); ?>
	</p>

	<?php
	for ( $i = 0; $i < $slot_max; $i++ ) :
		$mj = isset( $minijobs[ $i ] ) ? $minijobs[ $i ] : array( 'title' => '', 'price' => '', 'spec' => '', 'desc' => '' );
		?>
		<div class="m3-admin-minijob">
			<div style="font-weight:700; margin-bottom:6px; color:#1d2327;">
				<?php echo esc_html( sprintf( __( 'Mini-Job #%d', 'mileym3dia-hud' ), $i + 1 ) ); ?>
			</div>
			<div class="m3-admin-minijob-top">
				<div>
					<label><?php esc_html_e( 'Job Title', 'mileym3dia-hud' ); ?></label>
					<input type="text" name="m3_mj_title[]" value="<?php echo esc_attr( $mj['title'] ); ?>" style="width:100%;" placeholder="e.g. Music Video Shoot & Edit" />
				</div>
				<div>
					<label><?php esc_html_e( 'Starting Price / Rate', 'mileym3dia-hud' ); ?></label>
					<input type="text" name="m3_mj_price[]" value="<?php echo esc_attr( $mj['price'] ); ?>" style="width:100%;" placeholder="e.g. From $350" />
				</div>
				<div>
					<label><?php esc_html_e( 'Deliverable / Turnaround Tag', 'mileym3dia-hud' ); ?></label>
					<input type="text" name="m3_mj_spec[]" value="<?php echo esc_attr( $mj['spec'] ); ?>" style="width:100%;" placeholder="e.g. 4K Master + 3 Vertical Reels" />
				</div>
			</div>
			<div>
				<label><?php esc_html_e( 'Short Description', 'mileym3dia-hud' ); ?></label>
				<textarea name="m3_mj_desc[]" rows="2" style="width:100%;" placeholder="What is included in this mini-job..."><?php echo esc_textarea( $mj['desc'] ); ?></textarea>
			</div>
		</div>
	<?php endfor; ?>
	<?php
}

/**
 * Save Service Meta Box fields & Mini-Jobs.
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
 * Default starter Services & Mini-Jobs catalog (used to auto-seed m3_service posts
 * on new & upgraded WordPress installs so everything is editable in WP Admin immediately).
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
			'rate'       => 'From $250 • Flat-Rate or Custom Package',
			'excerpt'    => 'Commercials, music videos, brand films, and social visuals directed, shot, and color graded in-house with clean location sound.',
			'content'    => '<p>MILEYM3DIA handles every stage of video production—from creative treatment, location lighting, and 4K cinema capture to editorial pacing, sound design, and signature color grading.</p><p>Pick a focused mini-job below or request a full custom production package tailored to your release timeline.</p>',
			'pills'      => '4K Cinema Capture, Directing & Lighting, Color Grading, 9:16 Social Cutdowns',
			'minijobs'   => array(
				array(
					'title' => 'Music Video Shoot & Full Edit',
					'price' => 'From $450',
					'spec'  => '4K Master + 3 Vertical Teasers',
					'desc'  => 'Performance and storyline direction, cinema lighting setup, multi-angle 4K capture, rhythm-locked edit, and custom film grade.',
				),
				array(
					'title' => 'Commercial / Brand Promo Spot',
					'price' => 'From $350',
					'spec'  => '30–90 Sec Hero Spot + Social Cut',
					'desc'  => 'High-impact product, storefront, or service promo engineered to convert across your website, YouTube, and paid social.',
				),
				array(
					'title' => 'Event, Show or Studio Session Recap',
					'price' => 'From $250',
					'spec'  => '60 Sec Highlight Reel • 72h Delivery',
					'desc'  => 'Run-and-gun gimbal coverage, live atmosphere capture, crowd energy, and fast-turnaround recap editing.',
				),
				array(
					'title' => 'Video Editing & Cinema Color Grading',
					'price' => 'From $150',
					'spec'  => 'Send Your Footage • Remote Post',
					'desc'  => 'Already shot your footage? Send the raw clips for professional assembly, audio sweetening, titles, and signature color grading.',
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
			'excerpt'    => 'Fast, responsive custom WordPress websites and creator storefronts engineered with intuitive controls and zero plugin bloat.',
			'content'    => '<p>Your website should look like a flagship brand and still be effortless for you to update. MILEYM3DIA designs and builds custom WordPress platforms, digital shops, and landing pages tuned for mobile speed and conversion.</p>',
			'pills'      => 'Custom WordPress Themes, Responsive Mobile UX, Digital Downloads, Speed Optimization',
			'minijobs'   => array(
				array(
					'title' => 'Creator or Artist Landing Page',
					'price' => 'From $300',
					'spec'  => 'Single-Page High-Impact Launch Site',
					'desc'  => 'Custom one-page hub for a release, EPK, booking funnel, or product drop—mobile-first and ready to launch fast.',
				),
				array(
					'title' => 'Multi-Page Custom WordPress Website',
					'price' => 'From $650',
					'spec'  => '5–8 Custom Pages + Full Customizer',
					'desc'  => 'Complete flagship studio or business website with editable services, portfolio, blog, member login, and contact funnel.',
				),
				array(
					'title' => 'Digital Shop & Member Downloads Setup',
					'price' => 'From $275',
					'spec'  => 'Instant File Delivery + Member Gating',
					'desc'  => 'Sell or distribute beats, LUTs, templates, and digital packs directly from your site with clean member login controls.',
				),
				array(
					'title' => 'Website Redesign, Fix-Up & Speed Tune',
					'price' => 'From $150',
					'spec'  => 'Layout Polish + Mobile & Core Web Vitals',
					'desc'  => 'Fix broken mobile layouts, clean up bloated plugins, refresh typography/colors, and make your existing WordPress site fly.',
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
			'rate'       => 'From $125 • Studio-Grade Stems & Masters',
			'excerpt'    => 'Original beat production, commercial scoring, vocal tracking, mixing, mastering, and tactile foley sound design.',
			'content'    => '<p>Great visuals demand great sound. From custom instrumentals and vocal mixing to commercial sound design and streaming-ready masters, MILEYM3DIA crafts audio that hits on every system.</p>',
			'pills'      => 'Original Beats & Score, Vocal Mixing, Foley & SFX Stems, Streaming Masters',
			'minijobs'   => array(
				array(
					'title' => 'Custom Beat / Exclusive Instrumental',
					'price' => 'From $200',
					'spec'  => 'WAV Trackout Stems + Commercial Rights',
					'desc'  => 'Tailor-made instrumental produced around your vocal pocket, reference vibe, and arrangement structure.',
				),
				array(
					'title' => 'Full Song Vocal Mix & Streaming Master',
					'price' => 'From $150',
					'spec'  => '24-Bit Master + Instrumental & Performance Mix',
					'desc'  => 'Pitch polish, vocal chain processing, punchy low-end balance, and LUFS-calibrated mastering for Spotify, Apple Music, and YouTube.',
				),
				array(
					'title' => 'Video Sound Design, Score & Audio Cleanup',
					'price' => 'From $125',
					'spec'  => 'Dialogue Repair + Foley & Risers',
					'desc'  => 'Remove background noise from location dialogue and layer custom foley, impacts, and original underscore onto your video.',
				),
				array(
					'title' => 'Podcast / Creator Intro & Sonic Logo',
					'price' => 'From $125',
					'spec'  => '15–30 Sec Theme + Stinger Cutdowns',
					'desc'  => 'Signature audio intro, outro bumper, and transition stingers that give your channel an unmistakable sonic identity.',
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
			'excerpt'    => 'Complete logo systems, color and typography standards, apparel graphics, cover art, and cohesive campaign direction.',
			'content'    => '<p>Stand out instantly across every screen and physical touchpoint. MILEYM3DIA builds bold, disciplined visual identities—from standalone marks and cover art to complete brand guidelines and social kits.</p>',
			'pills'      => 'Logo & Mark Systems, 60-30-10 Color Systems, Cover & Packaging Art, Brand Guidelines',
			'minijobs'   => array(
				array(
					'title' => 'Logo & Signature Brand Mark Design',
					'price' => 'From $200',
					'spec'  => 'SVG / PNG / Print Vectors + Dark & Light Variants',
					'desc'  => 'Distinctive primary mark, icon badge, and wordmark lockup engineered to read cleanly from a mobile avatar to a billboard.',
				),
				array(
					'title' => 'Single, EP or Album Cover Art Package',
					'price' => 'From $150',
					'spec'  => '3000px Master + Animated Canvas / Banner',
					'desc'  => 'Release-ready cover artwork plus matching YouTube thumbnail, Spotify header, and social announcement plates.',
				),
				array(
					'title' => 'Complete Visual Identity & Style Guide',
					'price' => 'From $400',
					'spec'  => 'Logos + Color Palette + Typography + Social Kit',
					'desc'  => 'A unified brand system locking in your colors, fonts, photo treatment, and reusable templates so every post looks cohesive.',
				),
				array(
					'title' => 'Merch, Streetwear & Packaging Graphics',
					'price' => 'From $175',
					'spec'  => 'Print-Ready Separations + Tech Mockups',
					'desc'  => 'Bold apparel graphics, drop capsules, labels, and physical packaging artwork ready for screen print or DTG.',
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
			'excerpt'    => 'Short-form vertical reels, YouTube production, motion title templates, and ongoing monthly content retainers.',
			'content'    => '<p>Stay consistent without burning out. We turn a single shoot day or long-form recording into a full month of sharp, captioned, high-retention Reels, Shorts, and YouTube episodes.</p>',
			'pills'      => 'Reels & Shorts, YouTube Production, Motion Graphics, Monthly Batches',
			'minijobs'   => array(
				array(
					'title' => '5x Vertical Reels / Shorts / TikTok Edit Pack',
					'price' => 'From $175',
					'spec'  => '9:16 1080x1920 • Dynamic Captions & Hooks',
					'desc'  => 'Five punchy short-form edits cut from your footage or long-form video with kinetic captions, sound effects, and color polish.',
				),
				array(
					'title' => 'YouTube Episode Edit + Click-Ready Thumbnail',
					'price' => 'From $200',
					'spec'  => 'Long-Form 4K Edit + Custom Thumbnail',
					'desc'  => 'Tight storytelling pacing, B-roll callouts, lower thirds, clean audio leveling, and a high-contrast custom thumbnail.',
				),
				array(
					'title' => 'Half-Day Content Batch Shoot',
					'price' => 'From $400',
					'spec'  => 'Half-Day Capture + 8 Ready-To-Post Clips',
					'desc'  => 'Knock out weeks of social video and stills in one organized studio or location session.',
				),
				array(
					'title' => 'Monthly Creator Content Retainer',
					'price' => 'From $600 / mo',
					'spec'  => 'Ongoing Shoots, Edits & Priority Turnaround',
					'desc'  => 'Dedicated monthly creative partner handling recurring video edits, graphics, and campaign rollouts.',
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
			'rate'       => 'From $125 • Built For Your Exact Workflow',
			'excerpt'    => 'Custom-built grading LUTs, vocal chains, social overlay kits, and digital product storefronts built for your workflow.',
			'content'    => '<p>Want your own signature look or sound bottled into a reusable tool—or ready to launch your own digital product pack? MILEYM3DIA builds custom LUTs, presets, and motion templates from scratch.</p>',
			'pills'      => 'Custom Show LUTs, Mix Chains, Brand Templates, Storefront Setup',
			'minijobs'   => array(
				array(
					'title' => 'Custom Camera Show LUT Development',
					'price' => 'From $150',
					'spec'  => '.CUBE 33-Point LUTs Tuned To Your Sensor',
					'desc'  => 'Custom color-science LUT calibrated to your camera profile (S-Log3, C-Log, LogC, Rec.709) for instant signature grades.',
				),
				array(
					'title' => 'Custom DAW Vocal Chain & Mix Template',
					'price' => 'From $125',
					'spec'  => 'Logic / Ableton / FL / Pro Tools',
					'desc'  => 'Personalized recording and mixing template built around your mic, voice, and stock or favorite third-party plugins.',
				),
				array(
					'title' => 'Branded Motion Title & Lower-Third Pack',
					'price' => 'From $175',
					'spec'  => 'Premiere / Resolve / Final Cut Drag & Drop',
					'desc'  => 'Reusable animated intros, lower thirds, and callout overlays locked to your exact brand fonts and colors.',
				),
				array(
					'title' => 'Digital Product Pack Packaging & Launch',
					'price' => 'From $225',
					'spec'  => '3D Box Mockups + Demo Preview + Listing',
					'desc'  => 'Turn your presets, samples, or guides into a polished, sellable digital product with cover mockups and download setup.',
				),
			),
		),
	);
}

/**
 * Ensure editable m3_service posts exist on both fresh and upgraded WordPress installs.
 */
function m3_hud_ensure_services_seeded() {
	if ( get_option( 'm3_hud_services_seeded_v50' ) ) {
		return;
	}

	m3_hud_register_services_cpt();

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
add_action( 'init', 'm3_hud_ensure_services_seeded', 22 );
