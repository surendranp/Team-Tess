<?php
/**
 * Single post.
 *
 * @package TeamTees
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

if ( ! teamtees_do_location( 'single' ) ) :
	while ( have_posts() ) :
		the_post();
		$cats = get_the_category();
		$meta = ( $cats ? $cats[0]->name . ' · ' : '' ) . get_the_date() . ' · ' . sprintf( /* translators: %d: minutes */ __( '%d min read', 'teamtees' ), max( 1, (int) round( str_word_count( wp_strip_all_tags( get_the_content() ) ) / 200 ) ) );
		?>
		<main id="primary" class="site-main tt-inner">
			<?php teamtees_page_header( array( 'title' => get_the_title(), 'text' => has_excerpt() ? get_the_excerpt() : '', 'meta' => $meta ) ); ?>
			<section class="tt tt-sec tt-s-white">
				<article id="post-<?php the_ID(); ?>" <?php post_class( 'tt-prose' ); ?>>
					<?php if ( has_post_thumbnail() ) : ?>
						<figure class="tt-prose-img"><?php the_post_thumbnail( 'large', array( 'loading' => 'eager', 'fetchpriority' => 'high' ) ); ?></figure>
					<?php endif; ?>
					<div class="entry-content"><?php the_content(); ?></div>
					<?php wp_link_pages(); ?>
				</article>
				<nav class="tt-postnav">
					<?php
					$prev = get_previous_post();
					$next = get_next_post();
					if ( $prev ) {
						echo '<a href="' . esc_url( get_permalink( $prev ) ) . '"><small class="tag">' . esc_html__( 'Previous', 'teamtees' ) . '</small>' . esc_html( get_the_title( $prev ) ) . '</a>';
					}
					if ( $next ) {
						echo '<a class="nx" href="' . esc_url( get_permalink( $next ) ) . '"><small class="tag">' . esc_html__( 'Next', 'teamtees' ) . '</small>' . esc_html( get_the_title( $next ) ) . '</a>';
					}
					?>
				</nav>
				<?php
				if ( comments_open() || get_comments_number() ) {
					echo '<div class="tt-prose">';
					comments_template();
					echo '</div>';
				}
				?>
			</section>
		</main>
		<?php
	endwhile;
endif;

get_footer();
