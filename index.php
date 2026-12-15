<?php
/**
 * Blog, archives and search: post cards in the TeamTees style.
 *
 * @package TeamTees
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

if ( ! teamtees_do_location( 'archive' ) ) :
	if ( is_home() ) {
		$pid   = (int) get_option( 'page_for_posts' );
		$title = $pid ? get_the_title( $pid ) : __( 'Blog', 'teamtees' );
		$text  = $pid && has_excerpt( $pid ) ? get_the_excerpt( $pid ) : __( 'Guides and updates on corporate polo T-shirts, fabrics, sizing and logo customisation.', 'teamtees' );
		$label = __( 'Journal', 'teamtees' );
	} elseif ( is_search() ) {
		/* translators: %s: search query. */
		$title = sprintf( __( 'Results for “%s”', 'teamtees' ), get_search_query() );
		$text  = '';
		$label = __( 'Search', 'teamtees' );
	} else {
		$title = wp_strip_all_tags( get_the_archive_title() );
		$text  = wp_strip_all_tags( get_the_archive_description() );
		$label = __( 'Archive', 'teamtees' );
	}
	?>
	<main id="primary" class="site-main tt-inner">
		<?php teamtees_page_header( array( 'label' => $label, 'title' => $title, 'text' => $text ) ); ?>
		<section class="tt tt-sec tt-s-sand tt-posts-wrap">
			<?php if ( have_posts() ) : ?>
				<div class="tt-posts">
					<?php while ( have_posts() ) : the_post(); ?>
						<article id="post-<?php the_ID(); ?>" <?php post_class( 'tt-post' ); ?>>
							<a class="tt-post-img" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
								<?php if ( has_post_thumbnail() ) : ?>
									<?php the_post_thumbnail( 'teamtees-card', array( 'loading' => 'lazy' ) ); ?>
								<?php else : ?>
									<span class="tt-post-ph"><?php echo esc_html( mb_substr( get_the_title(), 0, 1 ) ); ?></span>
								<?php endif; ?>
							</a>
							<div class="tt-post-b">
								<p class="tag"><?php $c = get_the_category(); echo $c ? esc_html( $c[0]->name ) . ' · ' : ''; ?><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time></p>
								<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
								<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 26 ) ); ?></p>
								<a class="lnk" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Read more', 'teamtees' ); ?></a>
							</div>
						</article>
					<?php endwhile; ?>
				</div>
				<div class="tt-pager"><?php the_posts_pagination( array( 'mid_size' => 1 ) ); ?></div>
			<?php else : ?>
				<div class="tt-empty">
					<h2><?php esc_html_e( 'Nothing here yet', 'teamtees' ); ?></h2>
					<p><?php esc_html_e( 'Try another search, or go back to the homepage.', 'teamtees' ); ?></p>
					<?php get_search_form(); ?>
				</div>
			<?php endif; ?>
		</section>
	</main>
	<?php
endif;

get_footer();
