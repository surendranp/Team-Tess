<?php
/**
 * WooCommerce support (loaded only when WooCommerce is active).
 *
 * @package Teamtees
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function teamtees_woocommerce_setup() {
	add_theme_support( 'woocommerce', array(
		'thumbnail_image_width'         => 480,
		'single_image_width'            => 900,
		'gallery_thumbnail_image_width' => 120,
	) );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );
}
add_action( 'after_setup_theme', 'teamtees_woocommerce_setup' );

/**
 * Wrap Woo content so it sits inside the theme container.
 */
function teamtees_woo_wrapper_start() {
	echo '<main id="primary" class="site-main site-main--shop"><div class="container">';
}
function teamtees_woo_wrapper_end() {
	echo '</div></main>';
}
remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
add_action( 'woocommerce_before_main_content', 'teamtees_woo_wrapper_start', 10 );
add_action( 'woocommerce_after_main_content', 'teamtees_woo_wrapper_end', 10 );

/**
 * Load Woo layout CSS only where it is needed; keep the theme's own tiny shop.css.
 */
function teamtees_woo_assets() {
	if ( function_exists( 'is_woocommerce' ) && ! ( is_woocommerce() || is_cart() || is_checkout() || is_account_page() ) ) {
		wp_dequeue_style( 'woocommerce-general' );
		wp_dequeue_style( 'woocommerce-layout' );
		wp_dequeue_style( 'woocommerce-smallscreen' );
		wp_dequeue_style( 'wc-blocks-style' );
	}
}
add_action( 'wp_enqueue_scripts', 'teamtees_woo_assets', 99 );

/**
 * Header mini-cart count, refreshed by Woo's cart fragments.
 */
function teamtees_cart_link() {
	if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
		return;
	}
	$count = WC()->cart->get_cart_contents_count();
	printf(
		'<a class="cart-link" href="%1$s" aria-label="%2$s"><span class="cart-link__label">%3$s</span> <span class="cart-link__count">%4$d</span></a>',
		esc_url( wc_get_cart_url() ),
		esc_attr__( 'View your shopping cart', 'teamtees' ),
		esc_html__( 'Cart', 'teamtees' ),
		(int) $count
	);
}

function teamtees_cart_fragment( $fragments ) {
	ob_start();
	teamtees_cart_link();
	$fragments['a.cart-link'] = ob_get_clean();
	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'teamtees_cart_fragment' );

add_filter( 'loop_shop_columns', function () {
	return 4;
} );
