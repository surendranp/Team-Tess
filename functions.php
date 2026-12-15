<?php
/**
 * TeamTees theme bootstrap.
 *
 * @package Teamtees
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'TEAMTEES_VERSION', '1.6.1' );
define( 'TEAMTEES_DIR', get_template_directory() );
define( 'TEAMTEES_URI', get_template_directory_uri() );

require_once TEAMTEES_DIR . '/inc/setup.php';
require_once TEAMTEES_DIR . '/inc/performance.php';
require_once TEAMTEES_DIR . '/inc/seo.php';
require_once TEAMTEES_DIR . '/inc/llms.php';
require_once TEAMTEES_DIR . '/inc/elementor.php';
require_once TEAMTEES_DIR . '/inc/teamtees-setup.php';
require_once TEAMTEES_DIR . '/inc/options.php';
require_once TEAMTEES_DIR . '/inc/template-parts.php';
require_once TEAMTEES_DIR . '/inc/cf7.php';

if ( class_exists( 'WooCommerce' ) ) {
	require_once TEAMTEES_DIR . '/inc/woocommerce.php';
}
