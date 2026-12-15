<?php
/**
 * LLM / AI-search readiness: /llms.txt and robots.txt hints.
 *
 * llms.txt is a proposed, not universally honored, convention. It is cheap, harmless
 * and gives AI agents a clean map of the site.
 *
 * @package Teamtees
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function teamtees_llms_rewrite() {
	add_rewrite_rule( '^llms\.txt$', 'index.php?teamtees_llms=1', 'top' );
}
add_action( 'init', 'teamtees_llms_rewrite' );

function teamtees_llms_query_var( $vars ) {
	$vars[] = 'teamtees_llms';
	return $vars;
}
add_filter( 'query_vars', 'teamtees_llms_query_var' );

function teamtees_llms_flush() {
	teamtees_llms_rewrite();
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'teamtees_llms_flush' );

function teamtees_llms_output() {
	if ( ! get_query_var( 'teamtees_llms' ) ) {
		return;
	}

	$lines   = array();
	$lines[] = '# ' . get_bloginfo( 'name' );
	$tagline = get_bloginfo( 'description' );
	if ( $tagline ) {
		$lines[] = '';
		$lines[] = '> ' . $tagline;
	}
	if ( function_exists( 'teamtees_biz' ) ) {
		$lines[] = '';
		$lines[] = '> ' . teamtees_biz( 'about' );
		$lines[] = '';
		$lines[] = teamtees_biz( 'service' );
		$lines[] = '';
		$lines[] = '- WhatsApp: use the WhatsApp button on the website';
		$lines[] = '- Email: ' . teamtees_biz( 'email' );
		$lines[] = '- Location: ' . teamtees_biz( 'locality' ) . ', ' . teamtees_biz( 'region' ) . ', ' . teamtees_biz( 'country' );
	}

	$pages = get_pages( array( 'sort_column' => 'menu_order,post_title', 'number' => 50 ) );
	if ( $pages ) {
		$lines[] = '';
		$lines[] = '## Pages';
		foreach ( $pages as $p ) {
			$lines[] = '- [' . wp_strip_all_tags( $p->post_title ) . '](' . get_permalink( $p ) . ')';
		}
	}

	$posts = get_posts( array( 'numberposts' => 25, 'post_status' => 'publish' ) );
	if ( $posts ) {
		$lines[] = '';
		$lines[] = '## Recent posts';
		foreach ( $posts as $p ) {
			$summary = wp_html_excerpt( wp_strip_all_tags( get_the_excerpt( $p ) ), 140, '…' );
			$lines[] = '- [' . wp_strip_all_tags( get_the_title( $p ) ) . '](' . get_permalink( $p ) . ')' . ( $summary ? ': ' . $summary : '' );
		}
	}

	$lines = apply_filters( 'teamtees_llms_lines', $lines );

	status_header( 200 );
	header( 'Content-Type: text/plain; charset=utf-8' );
	header( 'X-Robots-Tag: noindex' );
	echo esc_html( implode( "\n", $lines ) ) . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput
	exit;
}
add_action( 'template_redirect', 'teamtees_llms_output', 1 );

/**
 * robots.txt: point crawlers to the sitemap and llms.txt. AI crawlers are allowed by default;
 * site owners can block via the `teamtees_ai_bots_blocked` filter.
 */
function teamtees_robots( $output, $public ) {
	if ( ! $public ) {
		return $output;
	}
	$output .= "\n# AI / LLM discovery\n";
	$output .= 'Sitemap: ' . home_url( '/wp-sitemap.xml' ) . "\n";

	$blocked = apply_filters( 'teamtees_ai_bots_blocked', array() );
	foreach ( (array) $blocked as $bot ) {
		$output .= 'User-agent: ' . sanitize_text_field( $bot ) . "\nDisallow: /\n";
	}
	return $output;
}
add_filter( 'robots_txt', 'teamtees_robots', 20, 2 );
