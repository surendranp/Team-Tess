<?php
/**
 * One-click setup: brand colours in Elementor Site Settings and a ready-made Home page
 * built from the TeamTees widgets. Also business details for schema and llms.txt.
 *
 * @package TeamTees
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Excerpts on pages (used as the meta description). */
add_action( 'init', function () {
	add_post_type_support( 'page', 'excerpt' );
} );

/**
 * Widget order of the ready-made Home page (the theme header/footer wrap it).
 */
function teamtees_home_widgets() {
	return array( 'tt_hero', 'tt_marquee', 'tt_why', 'tt_supply', 'tt_fabric', 'tt_shades', 'tt_industries', 'tt_process', 'tt_faq', 'tt_video_cta', 'tt_quote', 'tt_rail' );
}

function teamtees_el_id() {
	return substr( md5( wp_generate_uuid4() ), 0, 7 );
}

/** One widget element; repeater rows get the _id Elementor expects. */
function teamtees_w( $type, $settings = array() ) {
	foreach ( $settings as $k => $v ) {
		if ( is_array( $v ) && isset( $v[0] ) && is_array( $v[0] ) ) {
			foreach ( $v as $i => $row ) {
				$settings[ $k ][ $i ]['_id'] = teamtees_el_id();
			}
		}
	}
	return array(
		'id'         => teamtees_el_id(),
		'elType'     => 'widget',
		'widgetType' => $type,
		'settings'   => $settings ? $settings : new stdClass(),
		'elements'   => array(),
	);
}

/**
 * Wrap widgets in one full-width, zero-gap Container (or Section/Column on older Elementor).
 *
 * @param array $widgets    Widget elements (or widget type strings).
 * @param bool  $containers Flexbox Containers available.
 */
function teamtees_wrap( $widgets, $containers = true ) {
	$widgets = array_map( function ( $w ) {
		return is_string( $w ) ? teamtees_w( $w ) : $w;
	}, $widgets );
	$zero    = array( 'unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '0', 'left' => '0', 'isLinked' => true );
	if ( $containers ) {
		return array(
			array(
				'id'       => teamtees_el_id(),
				'elType'   => 'container',
				'isInner'  => false,
				'settings' => array(
					'content_width'  => 'full',
					'flex_direction' => 'column',
					'flex_gap'       => array( 'unit' => 'px', 'size' => 0, 'column' => '0', 'row' => '0', 'isLinked' => true ),
					'padding'        => $zero,
					'margin'         => $zero,
				),
				'elements' => $widgets,
			),
		);
	}
	return array(
		array(
			'id'       => teamtees_el_id(),
			'elType'   => 'section',
			'isInner'  => false,
			'settings' => array( 'layout' => 'full_width', 'gap' => 'no', 'padding' => $zero ),
			'elements' => array(
				array(
					'id'       => teamtees_el_id(),
					'elType'   => 'column',
					'isInner'  => false,
					'settings' => array( '_column_size' => 100, 'padding' => $zero ),
					'elements' => $widgets,
				),
			),
		),
	);
}

/** Back-compat: the Home page tree. */
function teamtees_home_elements( $containers = true ) {
	return teamtees_wrap( teamtees_home_widgets(), $containers );
}

/**
 * Add TT Blue / TT Yellow / TT Navy / TT Cream to Elementor's Global Colors (once).
 * The section stylesheet reads them as --e-global-color-tt*, so editing them in
 * Site Settings recolours every TeamTees section.
 */
function teamtees_setup_kit() {
	if ( ! did_action( 'elementor/loaded' ) || ! class_exists( '\Elementor\Plugin' ) ) {
		return false;
	}
	$plugin = \Elementor\Plugin::$instance;
	if ( empty( $plugin->kits_manager ) ) {
		return false;
	}
	$kit_id = $plugin->kits_manager->get_active_id();
	$kit    = $kit_id ? $plugin->documents->get( $kit_id ) : null;
	if ( ! $kit ) {
		return false;
	}
	$settings = (array) $kit->get_meta( '_elementor_page_settings' );
	$custom   = isset( $settings['custom_colors'] ) ? (array) $settings['custom_colors'] : array();
	$have     = wp_list_pluck( $custom, '_id' );
	$changed  = false;
	foreach ( array(
		array( 'ttblue', 'TT Blue', '#2340E8' ),
		array( 'ttyellow', 'TT Yellow', '#FFC21A' ),
		array( 'ttnavy', 'TT Navy', '#0F1B34' ),
		array( 'ttcream', 'TT Cream', '#F4EFE6' ),
	) as $c ) {
		if ( ! in_array( $c[0], $have, true ) ) {
			$custom[] = array( '_id' => $c[0], 'title' => $c[1], 'color' => $c[2] );
			$changed  = true;
		}
	}
	if ( $changed ) {
		$settings['custom_colors'] = $custom;
		$kit->save( array( 'settings' => $settings ) );
		if ( isset( $plugin->files_manager ) ) {
			$plugin->files_manager->clear_cache();
		}
	}
	update_option( 'teamtees_kit_done', 1 );
	return true;
}
add_action( 'elementor/init', function () {
	if ( ! get_option( 'teamtees_kit_done' ) && is_admin() ) {
		add_action( 'admin_init', 'teamtees_setup_kit' );
	}
} );

/** Copy a theme image into the Media Library once; returns attachment ID. */
function teamtees_import_image( $file ) {
	$map = (array) get_option( 'teamtees_media', array() );
	if ( ! empty( $map[ $file ] ) && get_post( $map[ $file ] ) ) {
		return (int) $map[ $file ];
	}
	$src = TEAMTEES_DIR . '/assets/media/' . $file;
	$up  = wp_upload_dir();
	if ( ! file_exists( $src ) || ! empty( $up['error'] ) ) {
		return 0;
	}
	$dest = trailingslashit( $up['path'] ) . wp_unique_filename( $up['path'], 'teamtees-' . $file );
	if ( ! copy( $src, $dest ) ) {
		return 0;
	}
	$type = wp_check_filetype( $dest );
	$id   = wp_insert_attachment( array( 'post_mime_type' => $type['type'], 'post_title' => 'TeamTees ' . $file, 'post_status' => 'inherit' ), $dest );
	if ( $id && ! is_wp_error( $id ) ) {
		require_once ABSPATH . 'wp-admin/includes/image.php';
		wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $dest ) );
		$map[ $file ] = $id;
		update_option( 'teamtees_media', $map );
		return $id;
	}
	return 0;
}

function teamtees_img( $file ) {
	return array( 'url' => TEAMTEES_URI . '/assets/media/' . $file, 'id' => '' );
}

/** Content of the ready-made pages. */
function teamtees_page_specs() {
	$wa    = 'https://wa.me/918072539240';
	$email = 'mailto:teamtees.custom@gmail.com';
	return array(
		'home'     => array(
			'title'   => 'Home',
			'slug'    => 'home',
			'excerpt' => 'TeamTees supplies customised corporate polo T-shirts with your logo from Tiruppur, India. Cotton Pique or Mars Pique, sizes S to XXXL, 50 to 2,500 pieces per order.',
			'widgets' => teamtees_home_widgets(),
		),
		'about'    => array(
			'title'   => 'About',
			'slug'    => 'about',
			'excerpt' => 'TeamTees is a corporate apparel sourcing and supply partner in Tiruppur, Tamil Nadu, supplying customised polo T-shirts to businesses, institutions and teams across India.',
			'widgets' => array(
				teamtees_w( 'tt_page_hero', array( 'label' => 'About TeamTees', 'title' => 'Your uniforms,', 'title_hl' => 'one contact.', 'text' => 'TeamTees is a corporate apparel sourcing and supply partner in Tiruppur, Tamil Nadu. We supply customised polo T-shirts to businesses, institutions and teams across India.', 'b1' => 'Get a quote', 'b1_link' => '{quote}', 'b2' => 'See our products', 'b2_link' => '{products}', 'image' => teamtees_img( 'team.jpg' ), 'alt' => 'A team in matching navy polo T-shirts', 'caption' => 'Tiruppur, Tamil Nadu', 'scheme' => 'cream' ) ),
				teamtees_w( 'tt_split', array( 'shd_num' => '01', 'shd_label' => 'Who we are', 'shd_right' => 'Tiruppur', 'title' => 'Sourced in', 'title_hl' => 'India’s knitwear hub.', 'text' => "<p>Tiruppur is India’s knitwear and garment-sourcing hub. TeamTees works with this ecosystem to find the right polo for each brief, then coordinates sourcing, logo customisation, quality checking, packing and dispatch.</p><p>You deal with one contact from the first brief to the final dispatch, so uniforms stay the easiest thing on your list.</p>", 'chips' => 'Sourcing, Logo customisation, Quality checks, Packing, Dispatch', 'image' => teamtees_img( 'embroidery.jpg' ), 'alt' => 'Polo T-shirts with a logo, thread spools and labels', 'scheme' => 'white' ) ),
				'tt_why',
				teamtees_w( 'tt_split', array( 'shd_num' => '02', 'shd_label' => 'How we help', 'shd_right' => 'Repeat and multi-location orders', 'title' => 'Built for', 'title_hl' => 'repeat orders.', 'text' => '<p>Branch-wise requirements and repeat or replenishment orders are supported. Product, logo and size specifications can be kept on file to simplify future orders.</p>', 'chips' => 'Branch-wise orders, Specs kept on file, 50 – 2,500 pieces', 'image' => teamtees_img( 'sizes.jpg' ), 'alt' => 'Polo T-shirts folded and sorted by size', 'rev' => 'yes', 'scheme' => 'sand', 'b1' => 'Talk to us', 'b1_link' => '{contact}' ) ),
				'tt_process',
				'tt_industries',
				teamtees_w( 'tt_video_cta', array( 'btn_link' => '{quote}' ) ),
			),
		),
		'products' => array(
			'title'   => 'Products',
			'slug'    => 'products',
			'excerpt' => 'Customised corporate polo T-shirts in Cotton Pique or Mars Pique, 26 shades, sizes S to XXXL, 50 to 2,500 pieces per order.',
			'widgets' => array(
				teamtees_w( 'tt_page_hero', array( 'label' => 'Products', 'title' => 'Corporate polos,', 'title_hl' => 'made to order.', 'text' => 'Solid polo T-shirts in Cotton Pique or Mars Pique, customised with your logo. Sizes S to XXXL, 50 to 2,500 pieces per order.', 'b1' => 'Get a quote', 'b1_link' => '#quote', 'b2' => 'See 26 shades', 'b2_link' => '#shades', 'image' => teamtees_img( 'mars-pique.jpg' ), 'alt' => 'Folded polo T-shirts in different colours', 'caption' => '26 shades', 'scheme' => 'cream' ) ),
				teamtees_w( 'tt_cards', array( 'shd_num' => '01', 'shd_label' => 'Polo range', 'shd_right' => 'Two fabrics, one standard', 'title' => 'Pick your', 'title_hl' => 'polo.', 'lead' => 'Both fabrics are comfortable and breathable. Mars Pique adds easy care.', 'cols' => '3', 'numbers' => 'yes', 'scheme' => 'sand', 'items' => array(
					array( 'img' => teamtees_img( 'cotton-pique.jpg' ), 'tag' => 'Fabric A', 'title' => 'Cotton Pique polo', 'text' => 'Comfortable and breathable cotton pique.', 'list' => "Sizes S to XXXL\n26 shades on the fabric card\nYour logo from approved artwork", 'link_text' => 'Get a quote', 'link' => '#quote' ),
					array( 'img' => teamtees_img( 'mars-pique.jpg' ), 'tag' => 'Fabric B · easy-care', 'title' => 'Mars Pique polo', 'text' => 'Polyester pique: comfortable, breathable and wrinkle-free.', 'list' => "Sizes S to XXXL\n26 shades on the fabric card\nYour logo from approved artwork", 'link_text' => 'Get a quote', 'link' => '#quote' ),
					array( 'img' => teamtees_img( 'embroidery.jpg' ), 'tag' => 'Your brand', 'title' => 'Logo customisation', 'text' => 'We coordinate logo application based on your approved artwork and the selected garment.', 'list' => "Matched to the chosen polo\nChecked before packing\nSpecs kept for repeat orders", 'link_text' => 'Send your logo', 'link' => '#quote', 'hl' => 'yes' ),
				) ) ),
				'tt_fabric',
				'tt_shades',
				teamtees_w( 'tt_cards', array( 'shd_num' => '05', 'shd_label' => 'Who orders', 'shd_right' => 'Teams across India', 'title' => 'Made for', 'title_hl' => 'every team.', 'lead' => '', 'cols' => '4', 'numbers' => '', 'scheme' => 'white', 'items' => array(
					array( 'img' => teamtees_img( 'team.jpg' ), 'tag' => 'Corporate and staff', 'title' => 'Staff', 'text' => 'Polo T-shirts for employee teams, departments and customer-facing staff.' ),
					array( 'img' => teamtees_img( 'event.jpg' ), 'tag' => 'Events and groups', 'title' => 'Events', 'text' => 'Polo T-shirt supply for events, clubs, associations and organised teams.' ),
					array( 'img' => teamtees_img( 'sizes.jpg' ), 'tag' => 'Multi-location', 'title' => 'Branches', 'text' => 'Branch-wise requirements and repeat or replenishment orders.' ),
					array( 'img' => teamtees_img( 'packing.jpg' ), 'tag' => 'Order coordination', 'title' => 'One contact', 'text' => 'Sourcing, customisation, quality checking, packing and dispatch through one contact.' ),
				) ) ),
				'tt_quote',
			),
		),
		'blog'     => array(
			'title'   => 'Blog',
			'slug'    => 'blog',
			'excerpt' => 'Guides and updates on corporate polo T-shirts: fabrics, sizing, shades and logo customisation.',
			'widgets' => null,
		),
		'contact'  => array(
			'title'   => 'Contact',
			'slug'    => 'contact',
			'excerpt' => 'Contact TeamTees in Tiruppur for a customised corporate polo T-shirt quotation on WhatsApp or by email at teamtees.custom@gmail.com.',
			'widgets' => array(
				teamtees_w( 'tt_page_hero', array( 'label' => 'Contact', 'title' => 'Let’s outfit', 'title_hl' => 'your team.', 'text' => 'Tell us the quantity, sizes, fabric and delivery date. Send your logo on WhatsApp or email and we reply with a quotation.', 'b1' => 'WhatsApp us', 'b1_link' => $wa, 'b2' => 'Email us', 'b2_link' => $email, 'scheme' => 'dark' ) ),
				'tt_contact',
				'tt_quote',
				'tt_faq',
			),
		),
	);
}

/** Find a page we may safely fill: ours, or an empty page with the same slug. */
function teamtees_reusable_page( $key, $slug ) {
	$pages = (array) get_option( 'teamtees_pages', array() );
	if ( ! empty( $pages[ $key ] ) && in_array( get_post_status( $pages[ $key ] ), array( 'publish', 'draft' ), true ) ) {
		return array( (int) $pages[ $key ], true );
	}
	$p = get_page_by_path( $slug );
	if ( $p && '' === trim( (string) $p->post_content ) && '' === trim( (string) get_post_meta( $p->ID, '_elementor_data', true ), " []\n" ) ) {
		return array( (int) $p->ID, false );
	}
	return array( 0, false );
}

/**
 * Create (or complete) Home, About, Products, Blog and Contact, a sample post and the main menu.
 * Pages already made by TeamTees are left as they are, so your edits are kept.
 *
 * @return array Report lines.
 */
function teamtees_create_site() {
	$report     = array();
	$containers = true;
	if ( class_exists( '\Elementor\Plugin' ) && isset( \Elementor\Plugin::$instance->experiments ) ) {
		$containers = (bool) \Elementor\Plugin::$instance->experiments->is_feature_active( 'container' );
	}
	$pages = (array) get_option( 'teamtees_pages', array() );
	foreach ( teamtees_page_specs() as $key => $spec ) {
		list( $id, $ours ) = teamtees_reusable_page( $key, $spec['slug'] );
		if ( $id && $ours ) {
			$pages[ $key ] = $id;
			$report[]      = sprintf( '%s: kept (already created)', $spec['title'] );
			continue;
		}
		$args = array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_title'   => $spec['title'],
			'post_name'    => $spec['slug'],
			'post_excerpt' => $spec['excerpt'],
			'post_content' => '',
		);
		if ( $id ) {
			$args['ID'] = $id;
			$id         = wp_update_post( $args, true );
		} else {
			$id = wp_insert_post( $args, true );
		}
		if ( is_wp_error( $id ) ) {
			$report[] = $spec['title'] . ': ' . $id->get_error_message();
			continue;
		}
		if ( $spec['widgets'] ) {
			update_post_meta( $id, '_wp_page_template', 'default' );
			update_post_meta( $id, '_elementor_edit_mode', 'builder' );
			update_post_meta( $id, '_elementor_template_type', 'wp-page' );
			if ( defined( 'ELEMENTOR_VERSION' ) ) {
				update_post_meta( $id, '_elementor_version', ELEMENTOR_VERSION );
			}
			update_post_meta( $id, '_elementor_data', wp_slash( wp_json_encode( teamtees_wrap( $spec['widgets'], $containers ) ) ) );
		}
		$pages[ $key ] = $id;
		$report[]      = sprintf( '%s: created', $spec['title'] );
	}
	update_option( 'teamtees_pages', $pages );
	update_option( 'teamtees_home_id', $pages['home'] );
	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $pages['home'] );
	update_option( 'page_for_posts', $pages['blog'] );

	// Sample post (once).
	if ( ! get_option( 'teamtees_sample_post' ) ) {
		$cat = term_exists( 'Guides', 'category' );
		$cat = $cat ? $cat : wp_insert_term( 'Guides', 'category' );
		$pid = wp_insert_post( array(
			'post_type'     => 'post',
			'post_status'   => 'publish',
			'post_title'    => 'Cotton Pique or Mars Pique: which polo suits your team?',
			'post_excerpt'  => 'Both fabrics are comfortable and breathable. Here is how to choose between them for your team uniforms.',
			'post_category' => is_array( $cat ) && isset( $cat['term_id'] ) ? array( (int) $cat['term_id'] ) : array(),
			'post_content'  => "<!-- wp:paragraph --><p>TeamTees offers corporate polo T-shirts in two pique fabrics. Both are comfortable and breathable, and both are available in 26 shades and sizes S to XXXL.</p><!-- /wp:paragraph --><!-- wp:heading --><h2>Cotton Pique</h2><!-- /wp:heading --><!-- wp:paragraph --><p>Cotton Pique is a cotton fabric that is comfortable and breathable. It suits teams that want the feel of cotton.</p><!-- /wp:paragraph --><!-- wp:heading --><h2>Mars Pique</h2><!-- /wp:heading --><!-- wp:paragraph --><p>Mars Pique is a polyester pique. It is comfortable and breathable, and adds easy care: it is wrinkle-free.</p><!-- /wp:paragraph --><!-- wp:heading --><h2>Getting a quotation</h2><!-- /wp:heading --><!-- wp:paragraph --><p>Send your company logo, required quantity (50 to 2,500 pieces), size breakdown, preferred fabric, delivery location and required date on WhatsApp or by email to teamtees.custom@gmail.com.</p><!-- /wp:paragraph -->",
		) );
		if ( $pid && ! is_wp_error( $pid ) ) {
			$img = teamtees_import_image( 'cotton-pique.jpg' );
			if ( $img ) {
				set_post_thumbnail( $pid, $img );
			}
			update_option( 'teamtees_sample_post', $pid );
			$report[] = 'Sample blog post: created';
		}
	}

	// Main menu.
	$menu_name = 'TeamTees Main';
	$menu      = wp_get_nav_menu_object( $menu_name );
	if ( ! $menu ) {
		$menu_id = wp_create_nav_menu( $menu_name );
		if ( ! is_wp_error( $menu_id ) ) {
			wp_update_nav_menu_item( $menu_id, 0, array( 'menu-item-title' => 'Home', 'menu-item-url' => home_url( '/' ), 'menu-item-status' => 'publish', 'menu-item-type' => 'custom' ) );
			foreach ( array( 'about', 'products', 'blog', 'contact' ) as $k ) {
				if ( ! empty( $pages[ $k ] ) ) {
					wp_update_nav_menu_item( $menu_id, 0, array( 'menu-item-object-id' => $pages[ $k ], 'menu-item-object' => 'page', 'menu-item-type' => 'post_type', 'menu-item-status' => 'publish' ) );
				}
			}
			$menu     = wp_get_nav_menu_object( $menu_id );
			$report[] = 'Menu "TeamTees Main": created';
		}
	}
	if ( $menu ) {
		$locs            = (array) get_theme_mod( 'nav_menu_locations', array() );
		$locs['primary'] = $menu->term_id;
		$locs['footer']  = $menu->term_id;
		set_theme_mod( 'nav_menu_locations', $locs );
	}
	if ( function_exists( 'teamtees_cf7_create_form' ) && teamtees_cf7_active() ) {
		$report[] = teamtees_cf7_create_form() ? 'Contact Form 7 "TeamTees Enquiry": ready' : 'Contact Form 7 form: could not be created';
	}
	list( $ph_ok, $ph_bad ) = teamtees_import_industry_photos();
	$report[]               = sprintf( 'Industry photos: %d saved%s', $ph_ok, $ph_bad ? ', ' . $ph_bad . ' failed (they still show from Unsplash)' : '' );
	if ( class_exists( '\Elementor\Plugin' ) && isset( \Elementor\Plugin::$instance->files_manager ) ) {
		\Elementor\Plugin::$instance->files_manager->clear_cache();
	}
	flush_rewrite_rules( false );
	return $report;
}

/** Back-compat for the old single-page button. */
function teamtees_create_home( $force = false ) {
	teamtees_create_site();
	$p = (array) get_option( 'teamtees_pages', array() );
	return isset( $p['home'] ) ? (int) $p['home'] : 0;
}

/** admin-post handler for the setup button. */
function teamtees_handle_setup() {
	if ( ! current_user_can( 'edit_theme_options' ) || ! check_admin_referer( 'teamtees_setup' ) ) {
		wp_die( esc_html__( 'Not allowed.', 'teamtees' ) );
	}
	teamtees_setup_kit();
	set_transient( 'teamtees_report', teamtees_create_site(), 300 );
	wp_safe_redirect( admin_url( 'themes.php?page=teamtees-setup&done=1' ) );
	exit;
}
add_action( 'admin_post_teamtees_setup', 'teamtees_handle_setup' );

/** Notice: install Elementor, or one-click create the Home page. */
function teamtees_admin_notice() {
	if ( ! current_user_can( 'edit_theme_options' ) || teamtees_front_ok() ) {
		return;
	}
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( $screen && 'appearance_page_teamtees-setup' === $screen->id ) {
		return;
	}
	echo '<div class="notice notice-info"><p><strong>TeamTees:</strong> ';
	if ( ! did_action( 'elementor/loaded' ) ) {
		$url = admin_url( 'plugin-install.php?s=elementor&tab=search&type=term' );
		printf(
			/* translators: %s: link */
			esc_html__( 'Install and activate the free Elementor plugin to use the drag-and-drop TeamTees sections. %s', 'teamtees' ),
			'<a class="button button-primary" href="' . esc_url( $url ) . '">' . esc_html__( 'Install Elementor', 'teamtees' ) . '</a>'
		);
	} else {
		echo esc_html__( 'Your front page does not use the TeamTees sections yet, so it shows empty.', 'teamtees' ) . ' ';
		echo '<a class="button button-primary" href="' . esc_url( admin_url( 'themes.php?page=teamtees-setup' ) ) . '">' . esc_html__( 'Open TeamTees Setup', 'teamtees' ) . '</a>';
	}
	echo '</p></div>';
}
add_action( 'admin_notices', 'teamtees_admin_notice' );

/* ------------------------------------------------------------------ */
/* Business details (Customizer) for schema and llms.txt               */
/* ------------------------------------------------------------------ */

function teamtees_biz_defaults() {
	return array(
		'phone'    => '',
		'email'    => 'teamtees.custom@gmail.com',
		'locality' => 'Tiruppur',
		'region'   => 'Tamil Nadu',
		'country'  => 'IN',
		'about'    => 'Corporate apparel sourcing and supply partner in Tiruppur, Tamil Nadu, India, supplying customised polo T-shirts to businesses, institutions and teams.',
		'service'  => 'Customised solid polo T-shirts with company logo, in Cotton Pique or Mars Pique polyester, sizes S to XXXL, 50 to 2,500 pieces per order. Sourcing, customisation, quality checks, packing and dispatch through one contact.',
	);
}

function teamtees_biz( $key ) {
	$d = teamtees_biz_defaults();
	return get_theme_mod( 'teamtees_biz_' . $key, isset( $d[ $key ] ) ? $d[ $key ] : '' );
}

function teamtees_customize( $wp_customize ) {
	$wp_customize->add_section( 'teamtees_biz', array(
		'title'    => esc_html__( 'TeamTees business details', 'teamtees' ),
		'priority' => 30,
	) );
	$labels = array(
		'email'    => esc_html__( 'Email', 'teamtees' ),
		'locality' => esc_html__( 'City', 'teamtees' ),
		'region'   => esc_html__( 'State', 'teamtees' ),
		'country'  => esc_html__( 'Country code', 'teamtees' ),
		'about'    => esc_html__( 'About (for search engines and AI assistants)', 'teamtees' ),
		'service'  => esc_html__( 'Service description', 'teamtees' ),
	);
	foreach ( teamtees_biz_defaults() as $k => $v ) {
		$wp_customize->add_setting( 'teamtees_biz_' . $k, array(
			'default'           => $v,
			'sanitize_callback' => 'email' === $k ? 'sanitize_email' : 'sanitize_text_field',
		) );
		$wp_customize->add_control( 'teamtees_biz_' . $k, array(
			'label'   => $labels[ $k ],
			'section' => 'teamtees_biz',
			'type'    => in_array( $k, array( 'about', 'service' ), true ) ? 'textarea' : 'text',
		) );
	}
}
add_action( 'customize_register', 'teamtees_customize' );

/**
 * Enrich the theme's Organization node and add a Service node on the front page.
 */
function teamtees_schema_graph( $graph ) {
	$home = home_url( '/' );
	foreach ( $graph as $i => $node ) {
		if ( isset( $node['@type'] ) && 'Organization' === $node['@type'] ) {
			if ( empty( $node['logo'] ) && function_exists( 'teamtees_logo_url' ) && teamtees_logo_url() ) {
				$node['logo'] = array( '@type' => 'ImageObject', 'url' => teamtees_logo_url() );
			}
			$graph[ $i ] = array_merge( $node, array(
				'description'  => teamtees_biz( 'about' ),
				'email'        => teamtees_biz( 'email' ),
				'address'      => array(
					'@type'           => 'PostalAddress',
					'addressLocality' => teamtees_biz( 'locality' ),
					'addressRegion'   => teamtees_biz( 'region' ),
					'addressCountry'  => teamtees_biz( 'country' ),
				),
				'areaServed'   => array( '@type' => 'Country', 'name' => 'India' ),
				'contactPoint' => array( array( '@type' => 'ContactPoint', 'contactType' => 'sales', 'email' => teamtees_biz( 'email' ), 'areaServed' => 'IN' ) ),
			) );
		}
	}
	if ( is_front_page() ) {
		$graph[] = array(
			'@type'       => 'Service',
			'@id'         => $home . '#service',
			'name'        => 'Customised corporate polo T-shirt sourcing and supply',
			'serviceType' => 'Corporate apparel sourcing and supply',
			'provider'    => array( '@id' => $home . '#organization' ),
			'areaServed'  => array( '@type' => 'Country', 'name' => 'India' ),
			'audience'    => array( '@type' => 'BusinessAudience', 'audienceType' => 'Businesses, institutions and teams' ),
			'description' => teamtees_biz( 'service' ),
		);
	}
	return $graph;
}
add_filter( 'teamtees_jsonld_graph', 'teamtees_schema_graph' );

/* ------------------------------------------------------------------ */
/* Setup screen: Appearance > TeamTees Setup                           */
/* ------------------------------------------------------------------ */

/** Does this page's Elementor data contain TeamTees widgets? */
function teamtees_page_has_tt( $id ) {
	$data = (string) get_post_meta( $id, '_elementor_data', true );
	return false !== strpos( $data, '"widgetType":"tt_' );
}

/** Front page is a published page that holds TeamTees widgets. */
function teamtees_front_ok() {
	$front = (int) get_option( 'page_on_front' );
	return 'page' === get_option( 'show_on_front' ) && $front && 'publish' === get_post_status( $front ) && teamtees_page_has_tt( $front );
}

function teamtees_setup_menu() {
	add_theme_page( esc_html__( 'TeamTees Setup', 'teamtees' ), esc_html__( 'TeamTees Setup', 'teamtees' ), 'edit_theme_options', 'teamtees-setup', 'teamtees_setup_screen' );
}
add_action( 'admin_menu', 'teamtees_setup_menu' );

function teamtees_setup_screen() {
	$el     = did_action( 'elementor/loaded' ) && class_exists( '\Elementor\Plugin' );
	$front  = 'page' === get_option( 'show_on_front' ) ? (int) get_option( 'page_on_front' ) : 0;
	$tt_reg = false;
	if ( $el && isset( \Elementor\Plugin::$instance->widgets_manager ) ) {
		$tt_reg = (bool) \Elementor\Plugin::$instance->widgets_manager->get_widget_types( 'tt_hero' );
	}
	$rows = array();
	$ok   = '<span style="color:#008a20">&#10004;</span> ';
	$bad  = '<span style="color:#d63638">&#10008;</span> ';
	$rows[] = ( $el ? $ok : $bad ) . esc_html__( 'Elementor plugin active', 'teamtees' );
	$rows[] = ( $tt_reg ? $ok : $bad ) . esc_html__( 'TeamTees widgets loaded in Elementor', 'teamtees' );
	if ( ! $front ) {
		$rows[] = $bad . esc_html__( 'Settings > Reading: the homepage is set to "Your latest posts", not a page', 'teamtees' );
	} else {
		$tpl    = get_post_meta( $front, '_wp_page_template', true );
		$rows[] = $ok . sprintf( esc_html__( 'Front page: "%s"', 'teamtees' ), esc_html( get_the_title( $front ) ) ) . ' — <a href="' . esc_url( get_edit_post_link( $front ) ) . '">' . esc_html__( 'edit', 'teamtees' ) . '</a>';
		$rows[] = ( teamtees_page_has_tt( $front ) ? $ok : $bad ) . esc_html__( 'Front page contains TeamTees sections', 'teamtees' );
		$rows[] = ( 'elementor_canvas' !== $tpl ? $ok : '&#9888; ' ) . esc_html__( 'Front page uses the TeamTees header & footer (template "Default")', 'teamtees' ) . ' <code>' . esc_html( $tpl ? $tpl : 'default' ) . '</code>';
	}
	$create = wp_nonce_url( admin_url( 'admin-post.php?action=teamtees_setup' ), 'teamtees_setup' );
	$report = get_transient( 'teamtees_report' );
	$mine   = (array) get_option( 'teamtees_pages', array() );
	$canvas = wp_nonce_url( admin_url( 'admin-post.php?action=teamtees_canvas' ), 'teamtees_canvas' );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'TeamTees Setup', 'teamtees' ); ?></h1>
		<?php if ( $report ) : delete_transient( 'teamtees_report' ); ?>
			<div class="notice notice-success"><p><strong><?php esc_html_e( 'Done:', 'teamtees' ); ?></strong> <?php echo esc_html( implode( ' · ', (array) $report ) ); ?></p></div>
		<?php endif; ?>
		<?php if ( $mine ) : ?>
			<h2><?php esc_html_e( 'Your TeamTees pages', 'teamtees' ); ?></h2>
			<table class="widefat striped" style="max-width:760px"><tbody>
			<?php foreach ( $mine as $k => $pid ) : if ( ! get_post( $pid ) ) { continue; } ?>
				<tr><td><strong><?php echo esc_html( get_the_title( $pid ) ); ?></strong></td><td><a href="<?php echo esc_url( get_permalink( $pid ) ); ?>" target="_blank"><?php esc_html_e( 'View', 'teamtees' ); ?></a></td>
				<td><?php if ( 'blog' !== $k ) : ?><a href="<?php echo esc_url( add_query_arg( array( 'post' => $pid, 'action' => 'elementor' ), admin_url( 'post.php' ) ) ); ?>"><?php esc_html_e( 'Edit with Elementor', 'teamtees' ); ?></a><?php else : ?><a href="<?php echo esc_url( admin_url( 'edit.php' ) ); ?>"><?php esc_html_e( 'Write posts', 'teamtees' ); ?></a><?php endif; ?></td></tr>
			<?php endforeach; ?>
			</tbody></table>
		<?php endif; ?>
		<h2><?php esc_html_e( 'Status', 'teamtees' ); ?></h2>
		<ul style="font-size:14px;line-height:2"><?php foreach ( $rows as $r ) { echo '<li>' . wp_kses_post( $r ) . '</li>'; } ?></ul>
		<?php if ( $el ) : ?>
			<h2><?php esc_html_e( 'Fix', 'teamtees' ); ?></h2>
			<p><a class="button button-primary button-hero" href="<?php echo esc_url( $create ); ?>"><?php esc_html_e( 'Create TeamTees pages: Home, About, Products, Blog, Contact + menu', 'teamtees' ); ?></a></p>
			<p class="description"><?php esc_html_e( 'Creates any missing TeamTees page, sets Home as the homepage and Blog as the posts page, adds a sample blog post and a "TeamTees Main" menu. Pages already made by TeamTees are kept with your edits. Other pages are never deleted; an empty page with the same address (for example /about) is reused.', 'teamtees' ); ?></p>
			<?php if ( $front && 'elementor_canvas' === get_post_meta( $front, '_wp_page_template', true ) ) : ?>
				<p><a class="button" href="<?php echo esc_url( $canvas ); ?>"><?php esc_html_e( 'Switch the front page to the TeamTees header & footer (Default template)', 'teamtees' ); ?></a></p>
			<?php endif; ?>
			<?php $n_saved = count( array_filter( (array) get_option( 'teamtees_remote_media', array() ) ) ); ?>
			<h2><?php esc_html_e( 'Enquiry form (Contact Form 7)', 'teamtees' ); ?></h2>
			<?php if ( function_exists( 'teamtees_cf7_active' ) && teamtees_cf7_active() ) : $cfid = (int) get_option( 'teamtees_cf7_id' ); ?>
				<p><?php echo $cfid ? '&#10004; ' : ''; ?><?php echo $cfid ? esc_html__( 'The "TeamTees Enquiry" form is used by every Quote section. Enquiries are emailed to the business email (Customize > TeamTees > Business details); the uploaded logo is attached.', 'teamtees' ) : esc_html__( 'The enquiry form has not been created yet.', 'teamtees' ); ?>
				<?php if ( $cfid ) : ?><a class="button" href="<?php echo esc_url( admin_url( 'admin.php?page=wpcf7&post=' . $cfid . '&action=edit' ) ); ?>"><?php esc_html_e( 'Edit form & email', 'teamtees' ); ?></a><?php endif; ?>
				<a class="button" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=teamtees_cf7' ), 'teamtees_cf7' ) ); ?>"><?php echo $cfid ? esc_html__( 'Recreate form', 'teamtees' ) : esc_html__( 'Create form', 'teamtees' ); ?></a></p>
				<p class="description"><?php esc_html_e( 'Tip: free hosting often cannot send email. Install "WP Mail SMTP" to send through Gmail, and "Flamingo" to keep every enquiry in your dashboard.', 'teamtees' ); ?></p>
			<?php else : ?>
				<p>&#10008; <?php esc_html_e( 'Contact Form 7 is not active. Until it is, the Quote section uses the WhatsApp / email order sheet.', 'teamtees' ); ?>
				<a class="button button-primary" href="<?php echo esc_url( admin_url( 'plugin-install.php?s=contact%20form%207&tab=search&type=term' ) ); ?>"><?php esc_html_e( 'Install Contact Form 7', 'teamtees' ); ?></a></p>
			<?php endif; ?>
			<h2><?php esc_html_e( 'Industry photos', 'teamtees' ); ?></h2>
			<p><?php echo esc_html( sprintf( __( '%d of 12 photos saved in your Media Library. Photos not saved yet load from Unsplash (free licence).', 'teamtees' ), min( 12, $n_saved ) ) ); ?>
			<a class="button" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=teamtees_photos' ), 'teamtees_photos' ) ); ?>"><?php esc_html_e( 'Save industry photos to Media Library', 'teamtees' ); ?></a></p>
			<h2><?php esc_html_e( 'Build it yourself', 'teamtees' ); ?></h2>
			<p><?php esc_html_e( 'Edit any page with Elementor, keep Page Layout on "Default" (the TeamTees header and footer are added for you), then drag widgets from the "TeamTees sections" group. Header and footer text, menu, social links, section spacing and smooth scrolling are in Appearance > Customize > TeamTees.', 'teamtees' ); ?></p>
		<?php else : ?>
			<p><a class="button button-primary" href="<?php echo esc_url( admin_url( 'plugin-install.php?s=elementor&tab=search&type=term' ) ); ?>"><?php esc_html_e( 'Install Elementor', 'teamtees' ); ?></a></p>
		<?php endif; ?>
	</div>
	<?php
}

function teamtees_handle_canvas() {
	if ( ! current_user_can( 'edit_theme_options' ) || ! check_admin_referer( 'teamtees_canvas' ) ) {
		wp_die( esc_html__( 'Not allowed.', 'teamtees' ) );
	}
	$front = (int) get_option( 'page_on_front' );
	if ( $front ) {
		update_post_meta( $front, '_wp_page_template', 'default' );
	}
	wp_safe_redirect( admin_url( 'themes.php?page=teamtees-setup' ) );
	exit;
}
add_action( 'admin_post_teamtees_canvas', 'teamtees_handle_canvas' );

/* ------------------------------------------------------------------ */
/* Industry photos: hotlinked from Unsplash until saved locally        */
/* ------------------------------------------------------------------ */

/** Local Media Library copy of a remote default photo, if it has been saved. */
function teamtees_local_photo( $url ) {
	$map = (array) get_option( 'teamtees_remote_media', array() );
	$key = md5( (string) $url );
	if ( ! empty( $map[ $key ] ) ) {
		$local = wp_get_attachment_image_url( (int) $map[ $key ], 'large' );
		if ( $local ) {
			return $local;
		}
	}
	return $url;
}

/**
 * Download the default industry photos into the Media Library (once each).
 *
 * @return array [saved, failed]
 */
function teamtees_import_industry_photos() {
	if ( ! class_exists( 'TeamTees_Industries_Widget' ) ) {
		require_once TEAMTEES_DIR . '/inc/widgets/class-tt-base.php';
		require_once TEAMTEES_DIR . '/inc/widgets/class-tt-industries.php';
	}
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';
	$map   = (array) get_option( 'teamtees_remote_media', array() );
	$saved = 0;
	$fail  = 0;
	foreach ( TeamTees_Industries_Widget::photos() as $name => $url ) {
		$key = md5( $url );
		if ( ! empty( $map[ $key ] ) && get_post( $map[ $key ] ) ) {
			continue;
		}
		$tmp = download_url( $url, 30 );
		if ( is_wp_error( $tmp ) ) {
			$fail++;
			continue;
		}
		$id = media_handle_sideload( array( 'name' => 'teamtees-industry-' . $name . '.jpg', 'tmp_name' => $tmp ), 0, 'TeamTees industry: ' . $name );
		if ( is_wp_error( $id ) ) {
			wp_delete_file( $tmp );
			$fail++;
			continue;
		}
		update_post_meta( $id, '_wp_attachment_image_alt', ucfirst( $name ) );
		$map[ $key ] = $id;
		$saved++;
	}
	update_option( 'teamtees_remote_media', $map );
	return array( $saved, $fail );
}

function teamtees_handle_photos() {
	if ( ! current_user_can( 'upload_files' ) || ! check_admin_referer( 'teamtees_photos' ) ) {
		wp_die( esc_html__( 'Not allowed.', 'teamtees' ) );
	}
	list( $ok, $bad ) = teamtees_import_industry_photos();
	set_transient( 'teamtees_report', array( sprintf( 'Industry photos saved to Media Library: %d new, %d failed', $ok, $bad ) ), 300 );
	wp_safe_redirect( admin_url( 'themes.php?page=teamtees-setup' ) );
	exit;
}
add_action( 'admin_post_teamtees_photos', 'teamtees_handle_photos' );

/* ------------------------------------------------------------------ */
/* One-time update: client phone / WhatsApp changed to 80725 39240     */
/* ------------------------------------------------------------------ */
function teamtees_migrate_phone() {
	if ( get_option( 'teamtees_phone_v' ) === '8072539240' ) {
		return;
	}
	$map = array(
		'916385782035' => '918072539240',
		'+91 63857 82035' => '+91 80725 39240',
		'63857 82035'  => '80725 39240',
		'6385782035'   => '8072539240',
	);
	$swap = function ( $v ) use ( $map ) {
		return is_string( $v ) ? strtr( $v, $map ) : $v;
	};
	// Elementor data and content of every page/post that mentions the old number.
	global $wpdb;
	$ids = $wpdb->get_col( "SELECT DISTINCT post_id FROM {$wpdb->postmeta} WHERE meta_key = '_elementor_data' AND ( meta_value LIKE '%6385782035%' OR meta_value LIKE '%63857 82035%' )" ); // phpcs:ignore WordPress.DB
	foreach ( (array) $ids as $id ) {
		$raw = get_post_meta( $id, '_elementor_data', true );
		if ( is_string( $raw ) && '' !== $raw ) {
			update_post_meta( $id, '_elementor_data', wp_slash( $swap( $raw ) ) );
			delete_post_meta( $id, '_elementor_css' );
		}
	}
	$posts = $wpdb->get_results( "SELECT ID, post_content, post_excerpt FROM {$wpdb->posts} WHERE post_status <> 'trash' AND post_type IN ('page','post') AND (post_content LIKE '%63857 82035%' OR post_content LIKE '%6385782035%' OR post_excerpt LIKE '%63857 82035%')" ); // phpcs:ignore WordPress.DB
	foreach ( (array) $posts as $p ) {
		wp_update_post( array( 'ID' => $p->ID, 'post_content' => $swap( $p->post_content ), 'post_excerpt' => $swap( $p->post_excerpt ) ) );
	}
	// Customizer values saved with the old number.
	foreach ( array( 'tt_wa', 'tt_hd_phone', 'teamtees_biz_phone' ) as $mod ) {
		$v = get_theme_mod( $mod, null );
		if ( is_string( $v ) ) {
			set_theme_mod( $mod, $swap( $v ) );
		}
	}
	if ( class_exists( '\Elementor\Plugin' ) && isset( \Elementor\Plugin::$instance->files_manager ) ) {
		\Elementor\Plugin::$instance->files_manager->clear_cache();
	}
	update_option( 'teamtees_phone_v', '8072539240' );
}
add_action( 'admin_init', 'teamtees_migrate_phone' );

function teamtees_handle_cf7() {
	if ( ! current_user_can( 'edit_theme_options' ) || ! check_admin_referer( 'teamtees_cf7' ) ) {
		wp_die( esc_html__( 'Not allowed.', 'teamtees' ) );
	}
	$id = function_exists( 'teamtees_cf7_create_form' ) ? teamtees_cf7_create_form( true ) : 0;
	set_transient( 'teamtees_report', array( $id ? 'Contact Form 7 "TeamTees Enquiry" form created (ID ' . $id . ')' : 'Contact Form 7 is not active' ), 300 );
	wp_safe_redirect( admin_url( 'themes.php?page=teamtees-setup' ) );
	exit;
}
add_action( 'admin_post_teamtees_cf7', 'teamtees_handle_cf7' );

/* ------------------------------------------------------------------ */
/* One-time update (v1.5): no phone numbers shown anywhere, WhatsApp only */
/* ------------------------------------------------------------------ */
function teamtees_migrate_nophone() {
	if ( get_option( 'teamtees_nophone' ) === '1' ) {
		return;
	}
	$map  = array(
		'on WhatsApp at +91 80725 39240 or by email' => 'on WhatsApp or by email',
		'on WhatsApp at 80725 39240 or by email'     => 'on WhatsApp or by email',
		'on WhatsApp 80725 39240 or teamtees'        => 'on WhatsApp or by email at teamtees',
		'WhatsApp us on +91 80725 39240.'            => 'tap the WhatsApp button on our website.',
		'WhatsApp 80725 39240'                       => 'WhatsApp',
		'+91 80725 39240'                            => '',
		'80725 39240'                                => '',
	);
	$swap = function ( $v ) use ( $map ) {
		return is_string( $v ) ? strtr( $v, $map ) : $v;
	};
	global $wpdb;
	$ids = $wpdb->get_col( "SELECT DISTINCT post_id FROM {$wpdb->postmeta} WHERE meta_key = '_elementor_data' AND meta_value LIKE '%80725 39240%'" ); // phpcs:ignore WordPress.DB
	foreach ( (array) $ids as $id ) {
		$raw = get_post_meta( $id, '_elementor_data', true );
		if ( is_string( $raw ) && '' !== $raw ) {
			update_post_meta( $id, '_elementor_data', wp_slash( $swap( $raw ) ) );
			delete_post_meta( $id, '_elementor_css' );
		}
	}
	$posts = $wpdb->get_results( "SELECT ID, post_content, post_excerpt FROM {$wpdb->posts} WHERE post_status <> 'trash' AND post_type IN ('page','post') AND (post_content LIKE '%80725 39240%' OR post_excerpt LIKE '%80725 39240%')" ); // phpcs:ignore WordPress.DB
	foreach ( (array) $posts as $p ) {
		wp_update_post( array( 'ID' => $p->ID, 'post_content' => $swap( $p->post_content ), 'post_excerpt' => $swap( $p->post_excerpt ) ) );
	}
	remove_theme_mod( 'tt_hd_phone' );
	set_theme_mod( 'teamtees_biz_phone', '' );
	// Contact Form 7 auto-reply text.
	if ( function_exists( 'wpcf7_contact_form' ) && get_option( 'teamtees_cf7_id' ) ) {
		$cf = wpcf7_contact_form( (int) get_option( 'teamtees_cf7_id' ) );
		if ( $cf ) {
			$m2 = (array) $cf->prop( 'mail_2' );
			if ( isset( $m2['body'] ) && false !== strpos( $m2['body'], '39240' ) ) {
				$m2['body'] = preg_replace( '/For anything urgent,[^\n]*/', 'For anything urgent, tap the WhatsApp button on our website.', $m2['body'] );
				$cf->set_properties( array( 'mail_2' => $m2 ) );
				$cf->save();
			}
		}
	}
	if ( class_exists( '\Elementor\Plugin' ) && isset( \Elementor\Plugin::$instance->files_manager ) ) {
		\Elementor\Plugin::$instance->files_manager->clear_cache();
	}
	update_option( 'teamtees_nophone', '1' );
}
add_action( 'admin_init', 'teamtees_migrate_nophone', 20 );

/* v1.5: "24 shades" became "26 shades" (new colour chart). */
function teamtees_migrate_26() {
	if ( get_option( 'teamtees_shades26' ) === '1' ) {
		return;
	}
	global $wpdb;
	$map = array( '24 shades' => '26 shades', '24 Shades' => '26 Shades', 'numbered as on our fabric card' => 'numbered as on our colour chart' );
	$ids = $wpdb->get_col( "SELECT DISTINCT post_id FROM {$wpdb->postmeta} WHERE meta_key = '_elementor_data' AND meta_value LIKE '%24 shades%'" ); // phpcs:ignore WordPress.DB
	foreach ( (array) $ids as $id ) {
		$raw = get_post_meta( $id, '_elementor_data', true );
		if ( is_string( $raw ) ) {
			update_post_meta( $id, '_elementor_data', wp_slash( strtr( $raw, $map ) ) );
			delete_post_meta( $id, '_elementor_css' );
		}
	}
	$posts = $wpdb->get_results( "SELECT ID, post_content, post_excerpt FROM {$wpdb->posts} WHERE post_status <> 'trash' AND post_type IN ('page','post') AND (post_content LIKE '%24 shades%' OR post_excerpt LIKE '%24 shades%')" ); // phpcs:ignore WordPress.DB
	foreach ( (array) $posts as $p ) {
		wp_update_post( array( 'ID' => $p->ID, 'post_content' => strtr( $p->post_content, $map ), 'post_excerpt' => strtr( $p->post_excerpt, $map ) ) );
	}
	update_option( 'teamtees_shades26', '1' );
}
add_action( 'admin_init', 'teamtees_migrate_26', 25 );

/**
 * v1.5.1: closing banner now uses a photo; refresh the old video description saved in pages.
 */
function teamtees_migrate_cta_img() {
	if ( get_option( 'teamtees_cta_img' ) === '1' ) {
		return;
	}
	global $wpdb;
	$old = 'A man walking in a black polo T-shirt with a company logo on the chest';
	$ids = $wpdb->get_col( $wpdb->prepare( "SELECT DISTINCT post_id FROM {$wpdb->postmeta} WHERE meta_key = '_elementor_data' AND meta_value LIKE %s", '%' . $wpdb->esc_like( $old ) . '%' ) ); // phpcs:ignore WordPress.DB
	foreach ( (array) $ids as $id ) {
		$raw = get_post_meta( $id, '_elementor_data', true );
		if ( is_string( $raw ) ) {
			update_post_meta( $id, '_elementor_data', wp_slash( str_replace( $old, 'Navy and white company-branded polo and crew-neck T-shirts on hangers and mannequins', $raw ) ) );
			delete_post_meta( $id, '_elementor_css' );
		}
	}
	update_option( 'teamtees_cta_img', '1' );
}
add_action( 'admin_init', 'teamtees_migrate_cta_img', 30 );
