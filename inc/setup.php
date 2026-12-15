<?php
/**
 * Theme setup, menus, assets.
 *
 * @package Teamtees
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function teamtees_setup() {
	load_theme_textdomain( 'teamtees', TEAMTEES_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_theme_support( 'custom-logo', array(
		'height'      => 80,
		'width'       => 240,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'customize-selective-refresh-widgets' );

	register_nav_menus( array(
		'primary' => esc_html__( 'Primary Menu', 'teamtees' ),
		'footer'  => esc_html__( 'Footer Menu', 'teamtees' ),
	) );

	add_image_size( 'teamtees-card', 720, 480, true );
}
add_action( 'after_setup_theme', 'teamtees_setup' );

function teamtees_content_width() {
	$GLOBALS['content_width'] = 1140;
}
add_action( 'after_setup_theme', 'teamtees_content_width', 0 );

function teamtees_widgets_init() {
	register_sidebar( array(
		'name'          => esc_html__( 'Sidebar', 'teamtees' ),
		'id'            => 'sidebar-1',
		'before_widget' => '<section id="%1$s" class="widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h2 class="widget-title">',
		'after_title'   => '</h2>',
	) );
}
add_action( 'widgets_init', 'teamtees_widgets_init' );

/**
 * Enqueue a single small stylesheet and a deferred, dependency-free script.
 */
function teamtees_assets() {
	wp_enqueue_style( 'teamtees-main', TEAMTEES_URI . '/assets/css/main.css', array(), TEAMTEES_VERSION );
	// TeamTees header, footer and page styles + runtime are used on every page.
	wp_enqueue_style( 'teamtees-fonts' );
	wp_enqueue_style( 'teamtees-sections' );
	wp_enqueue_script( 'teamtees-sections' );
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'teamtees_assets' );

/**
 * Fallback menu (shown only if no menu is assigned).
 */
function teamtees_fallback_menu() {
	echo '<ul class="menu"><li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'teamtees' ) . '</a></li></ul>';
}

/**
 * Breadcrumb trail data used by the template and JSON-LD.
 *
 * @return array<int,array{name:string,url:string}>
 */
function teamtees_breadcrumb_items() {
	$items = array( array( 'name' => get_bloginfo( 'name' ), 'url' => home_url( '/' ) ) );
	if ( is_singular() && ! is_front_page() ) {
		$post = get_queried_object();
		if ( $post && 'page' === $post->post_type ) {
			foreach ( array_reverse( get_post_ancestors( $post ) ) as $anc ) {
				$items[] = array( 'name' => get_the_title( $anc ), 'url' => get_permalink( $anc ) );
			}
		} elseif ( $post && 'post' === $post->post_type ) {
			$cats = get_the_category( $post->ID );
			if ( $cats ) {
				$items[] = array( 'name' => $cats[0]->name, 'url' => get_category_link( $cats[0] ) );
			}
		}
		$items[] = array( 'name' => get_the_title( $post ), 'url' => get_permalink( $post ) );
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$items[] = array( 'name' => single_term_title( '', false ), 'url' => get_term_link( get_queried_object() ) );
	}
	return $items;
}
