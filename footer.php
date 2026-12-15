<?php
/**
 * Footer. Elementor Theme Builder "footer" template wins when one matches;
 * otherwise the TeamTees footer (Appearance > Customize > TeamTees > Footer).
 *
 * @package TeamTees
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! teamtees_do_location( 'footer' ) ) {
	teamtees_site_footer();
}
wp_footer();
?>
</body>
</html>
