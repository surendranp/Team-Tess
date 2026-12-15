<?php
/**
 * 404.
 *
 * @package TeamTees
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

if ( ! teamtees_do_location( 'single' ) ) :
	?>
	<main id="primary" class="site-main tt-inner">
		<?php teamtees_page_header( array( 'label' => '404', 'title' => __( 'Page not found', 'teamtees' ), 'text' => __( 'The page you are looking for does not exist.', 'teamtees' ) ) ); ?>
		<section class="tt tt-sec tt-s-sand"><div class="tt-empty">
			<?php get_search_form(); ?>
			<p><a class="btn y" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to the homepage', 'teamtees' ); ?></a></p>
		</div></section>
	</main>
	<?php
endif;

get_footer();
