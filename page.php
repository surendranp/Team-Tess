<?php
/**
 * Pages. Output is intentionally unwrapped so Elementor controls full width.
 * Plain (non-Elementor) pages get a readable container via the .entry-content--plain class.
 *
 * @package Teamtees
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

if ( ! teamtees_do_location( 'single' ) ) :
	while ( have_posts() ) :
		the_post();
		$is_elementor = class_exists( '\Elementor\Plugin' ) && \Elementor\Plugin::$instance->documents->get( get_the_ID() ) && \Elementor\Plugin::$instance->documents->get( get_the_ID() )->is_built_with_elementor();
		?>
		<main id="primary" class="site-main<?php echo $is_elementor ? '' : ' tt-inner'; ?>">
			<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
				<?php if ( ! $is_elementor ) : ?>
					<?php teamtees_page_header( array( 'title' => get_the_title(), 'text' => has_excerpt() ? get_the_excerpt() : '' ) ); ?>
					<section class="tt tt-sec tt-s-white"><div class="tt-prose entry-content entry-content--plain"><?php the_content(); ?></div></section>
				<?php else : ?>
					<?php
					ob_start();
					the_content();
					$teamtees_html = ob_get_clean();
					?>
					<div class="entry-content"><?php echo $teamtees_html; // phpcs:ignore WordPress.Security.EscapeOutput -- core content output. ?></div>
					<?php if ( '' === trim( wp_strip_all_tags( $teamtees_html, true ) ) && false === strpos( $teamtees_html, '<img' ) && false === strpos( $teamtees_html, '<video' ) && current_user_can( 'edit_theme_options' ) ) : ?>
						<div class="container" style="padding:48px 0"><div style="border:2px dashed #2340e8;border-radius:16px;padding:28px;background:#f4efe6;color:#0f1b34">
							<strong><?php esc_html_e( 'Only you (admin) can see this: this page has no content the theme can show.', 'teamtees' ); ?></strong>
							<p><?php esc_html_e( 'It is probably not the TeamTees page, or it was built with widgets from another theme.', 'teamtees' ); ?></p>
							<a class="button" style="display:inline-block;background:#ffc21a;color:#0f1b34;padding:10px 18px;border-radius:999px;font-weight:700;text-decoration:none" href="<?php echo esc_url( admin_url( 'themes.php?page=teamtees-setup' ) ); ?>"><?php esc_html_e( 'Open TeamTees Setup', 'teamtees' ); ?></a>
						</div></div>
					<?php endif; ?>
				<?php endif; ?>
			</article>
			<?php
			if ( comments_open() || get_comments_number() ) {
				echo '<div class="tt-prose">';
				comments_template();
				echo '</div>';
			}
			?>
		</main>
		<?php
	endwhile;
endif;

get_footer();
