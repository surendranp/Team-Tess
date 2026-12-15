<?php
/**
 * WooCommerce wrapper template. Content wrapper is added via hooks in inc/woocommerce.php.
 *
 * @package Teamtees
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
woocommerce_content();
get_footer();
