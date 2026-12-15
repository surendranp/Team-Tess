<?php
/**
 * Elementor integration: Theme Builder locations, widget category, TeamTees widgets and their assets.
 *
 * @package TeamTees
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register Theme Builder locations so Elementor Pro templates can override ours.
 *
 * @param object $manager Elementor locations manager.
 */
function teamtees_register_locations( $manager ) {
	$manager->register_all_core_location();
}
add_action( 'elementor/theme/register_locations', 'teamtees_register_locations' );

/**
 * "TeamTees" category at the top of the Elementor panel.
 *
 * @param object $elements_manager Elements manager.
 */
function teamtees_widget_category( $elements_manager ) {
	$elements_manager->add_category( 'teamtees', array(
		'title' => esc_html__( 'TeamTees sections', 'teamtees' ),
		'icon'  => 'eicon-apps',
	) );
}
add_action( 'elementor/elements/categories_registered', 'teamtees_widget_category' );

/**
 * Widget classes, in page order.
 */
function teamtees_widget_map() {
	return array(
		'header'     => 'TeamTees_Header_Widget',
		'hero'       => 'TeamTees_Hero_Widget',
		'marquee'    => 'TeamTees_Marquee_Widget',
		'why'        => 'TeamTees_Why_Widget',
		'supply'     => 'TeamTees_Supply_Widget',
		'fabric'     => 'TeamTees_Fabric_Widget',
		'shades'     => 'TeamTees_Shades_Widget',
		'industries' => 'TeamTees_Industries_Widget',
		'process'    => 'TeamTees_Process_Widget',
		'faq'        => 'TeamTees_Faq_Explorer_Widget',
		'video-cta'  => 'TeamTees_Video_Cta_Widget',
		'quote'      => 'TeamTees_Quote_Widget',
		'rail'       => 'TeamTees_Rail_Widget',
		'footer'     => 'TeamTees_Footer_Widget',
		'page-hero'  => 'TeamTees_Page_Hero_Widget',
		'split'      => 'TeamTees_Split_Widget',
		'cards'      => 'TeamTees_Cards_Widget',
		'contact'    => 'TeamTees_Contact_Widget',
	);
}

/**
 * Register the widgets.
 *
 * @param object $widgets_manager Elementor widgets manager.
 */
function teamtees_register_widgets( $widgets_manager ) {
	require_once TEAMTEES_DIR . '/inc/widgets/class-tt-base.php';
	foreach ( teamtees_widget_map() as $file => $class ) {
		require_once TEAMTEES_DIR . '/inc/widgets/class-tt-' . $file . '.php';
		$widgets_manager->register( new $class() );
	}

	if ( class_exists( 'WooCommerce' ) ) {
		require_once TEAMTEES_DIR . '/inc/widgets/class-product-grid.php';
		$widgets_manager->register( new \TeamTees_Product_Grid_Widget() );
	}
}
add_action( 'elementor/widgets/register', 'teamtees_register_widgets' );

/**
 * Assets: registered everywhere, loaded by each widget only when it is on the page.
 * Motion libraries are bundled in the theme (no third-party CDN).
 */
function teamtees_register_widget_assets() {
	$v   = TEAMTEES_VERSION;
	$uri = TEAMTEES_URI . '/assets';
	// File-time versions: any change to the theme files gives a new URL, so page/minify caches cannot serve old copies.
	$vc  = $v . '.' . (int) @filemtime( TEAMTEES_DIR . '/assets/css/teamtees.css' );
	$vj  = $v . '.' . (int) @filemtime( TEAMTEES_DIR . '/assets/js/teamtees.js' );
	wp_register_style( 'teamtees-widgets', $uri . '/css/widgets.css', array(), $v );
	wp_register_style( 'teamtees-fonts', 'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&family=Inter:wght@400;500;600;700&display=swap', array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
	wp_register_style( 'teamtees-sections', $uri . '/css/teamtees.css', array(), $vc );
	wp_register_script( 'teamtees-gsap', $uri . '/vendor/gsap.min.js', array(), '3.12.5', true );
	wp_register_script( 'teamtees-scrolltrigger', $uri . '/vendor/ScrollTrigger.min.js', array( 'teamtees-gsap' ), '3.12.5', true );
	wp_register_script( 'teamtees-lenis', $uri . '/vendor/lenis.min.js', array(), '1.1.13', true );
	wp_register_script( 'teamtees-three', $uri . '/vendor/three.min.js', array(), 'r128', true );
	wp_register_script( 'teamtees-sections', $uri . '/js/teamtees.js', array( 'teamtees-gsap', 'teamtees-scrolltrigger', 'teamtees-lenis' ), $vj, true );
}
add_action( 'wp_enqueue_scripts', 'teamtees_register_widget_assets', 5 );
add_action( 'elementor/frontend/after_register_scripts', 'teamtees_register_widget_assets' );
add_action( 'elementor/frontend/after_register_styles', 'teamtees_register_widget_assets' );
add_action( 'elementor/editor/after_enqueue_styles', 'teamtees_register_widget_assets' );

/**
 * Preconnect for the web fonts.
 */
function teamtees_font_hints( $urls, $relation ) {
	if ( 'preconnect' === $relation && wp_style_is( 'teamtees-fonts', 'registered' ) ) {
		$urls[] = 'https://fonts.googleapis.com';
		$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' );
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'teamtees_font_hints', 10, 2 );

/**
 * Helper: render a Theme Builder location, returns true if Elementor handled it.
 *
 * @param string $location header|footer|single|archive.
 */
function teamtees_do_location( $location ) {
	return function_exists( 'elementor_theme_do_location' ) && elementor_theme_do_location( $location );
}

/**
 * Brand defaults used by main.css (plain WordPress pages).
 */
function teamtees_root_vars() {
	$css = ':root{--teamtees-primary:var(--e-global-color-ttblue,#2340e8);--teamtees-secondary:var(--e-global-color-ttnavy,#0f1b34);--teamtees-text:#0f1b34;--teamtees-accent:var(--e-global-color-ttyellow,#ffc21a)}';
	wp_add_inline_style( 'teamtees-main', $css );
}
add_action( 'wp_enqueue_scripts', 'teamtees_root_vars', 20 );

/**
 * Body class used by the section stylesheet.
 */
function teamtees_body_class( $classes ) {
	$classes[] = 'tt-body';
	return $classes;
}
add_filter( 'body_class', 'teamtees_body_class' );
