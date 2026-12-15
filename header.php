<?php
/**
 * Header. Elementor Theme Builder "header" template wins when one matches;
 * otherwise the TeamTees header (Appearance > Customize > TeamTees > Header).
 *
 * @package TeamTees
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<span id="top"></span>
<?php
if ( ! teamtees_do_location( 'header' ) ) {
	teamtees_site_header();
}
