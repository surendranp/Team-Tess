<?php
/**
 * Performance and cleanliness tweaks.
 *
 * @package Teamtees
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function teamtees_clean_head() {
	remove_action( 'wp_head', 'wp_generator' );
	remove_action( 'wp_head', 'rsd_link' );
	remove_action( 'wp_head', 'wlwmanifest_link' );
	remove_action( 'wp_head', 'wp_shortlink_wp_head' );
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
	remove_action( 'admin_print_styles', 'print_emoji_styles' );
}
add_action( 'init', 'teamtees_clean_head' );

/**
 * Drop the block-library CSS on front-end pages that do not use blocks
 * (Elementor pages render their own markup).
 */
function teamtees_trim_block_css() {
	if ( is_admin() ) {
		return;
	}
	if ( is_singular() && ! has_blocks( get_the_ID() ) ) {
		wp_dequeue_style( 'wp-block-library' );
		wp_dequeue_style( 'wp-block-library-theme' );
		wp_dequeue_style( 'global-styles' );
		wp_dequeue_style( 'classic-theme-styles' );
	}
}
add_action( 'wp_enqueue_scripts', 'teamtees_trim_block_css', 100 );

/**
 * Add loading="lazy" + decoding="async" defaults are core; make sure the
 * featured image on singular pages is eagerly loaded (LCP candidate).
 */
function teamtees_lcp_image_attrs( $attr, $attachment, $size ) {
	if ( is_singular() && get_post_thumbnail_id() === $attachment->ID ) {
		$attr['loading']       = 'eager';
		$attr['fetchpriority'] = 'high';
	}
	return $attr;
}
add_filter( 'wp_get_attachment_image_attributes', 'teamtees_lcp_image_attrs', 10, 3 );

/**
 * Disable the legacy XML-RPC endpoint by default (security + speed).
 */
add_filter( 'xmlrpc_enabled', '__return_false' );
