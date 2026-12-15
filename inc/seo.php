<?php
/**
 * Lightweight SEO output: meta description, canonical, Open Graph, Twitter, JSON-LD.
 * Automatically disabled when a dedicated SEO plugin is active.
 *
 * @package Teamtees
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * True when Yoast, Rank Math, AIOSEO or SEOPress handles SEO.
 */
function teamtees_seo_plugin_active() {
	return defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) || defined( 'SEOPRESS_VERSION' );
}

function teamtees_meta_description() {
	if ( is_singular() ) {
		$post = get_queried_object();
		if ( $post && has_excerpt( $post ) ) {
			$text = get_the_excerpt( $post );
		} elseif ( $post ) {
			$text = wp_strip_all_tags( strip_shortcodes( $post->post_content ) );
		} else {
			$text = '';
		}
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$text = term_description();
	} else {
		$text = get_bloginfo( 'description' );
	}
	$text = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( (string) $text ) ) );
	return wp_html_excerpt( $text, 158, '…' );
}

function teamtees_current_image() {
	if ( is_singular() && has_post_thumbnail() ) {
		return get_the_post_thumbnail_url( null, 'large' );
	}
	$logo = get_theme_mod( 'custom_logo' );
	return $logo ? wp_get_attachment_image_url( $logo, 'full' ) : '';
}

function teamtees_seo_head() {
	if ( teamtees_seo_plugin_active() || is_admin() || is_feed() ) {
		return;
	}

	$desc  = teamtees_meta_description();
	$title = wp_get_document_title();
	$image = teamtees_current_image();
	$url   = is_singular() ? get_permalink() : ( is_front_page() ? home_url( '/' ) : '' );

	if ( $desc ) {
		echo '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n";
	}
	if ( $url ) {
		echo '<link rel="canonical" href="' . esc_url( $url ) . '">' . "\n";
	}
	if ( is_search() || is_404() ) {
		echo '<meta name="robots" content="noindex,follow">' . "\n";
	} else {
		echo '<meta name="robots" content="index,follow,max-image-preview:large,max-snippet:-1,max-video-preview:-1">' . "\n";
	}

	echo '<meta property="og:locale" content="' . esc_attr( get_locale() ) . '">' . "\n";
	echo '<meta property="og:type" content="' . ( is_singular( 'post' ) ? 'article' : 'website' ) . '">' . "\n";
	echo '<meta property="og:title" content="' . esc_attr( $title ) . '">' . "\n";
	if ( $desc ) {
		echo '<meta property="og:description" content="' . esc_attr( $desc ) . '">' . "\n";
	}
	if ( $url ) {
		echo '<meta property="og:url" content="' . esc_url( $url ) . '">' . "\n";
	}
	echo '<meta property="og:site_name" content="' . esc_attr( get_bloginfo( 'name' ) ) . '">' . "\n";
	if ( $image ) {
		echo '<meta property="og:image" content="' . esc_url( $image ) . '">' . "\n";
	}
	echo '<meta name="twitter:card" content="' . ( $image ? 'summary_large_image' : 'summary' ) . '">' . "\n";
	echo '<meta name="twitter:title" content="' . esc_attr( $title ) . '">' . "\n";
	if ( $desc ) {
		echo '<meta name="twitter:description" content="' . esc_attr( $desc ) . '">' . "\n";
	}
	if ( $image ) {
		echo '<meta name="twitter:image" content="' . esc_url( $image ) . '">' . "\n";
	}
}
add_action( 'wp_head', 'teamtees_seo_head', 1 );

/**
 * JSON-LD graph: Organization, WebSite (+SearchAction), WebPage/Article, BreadcrumbList.
 */
function teamtees_jsonld() {
	if ( teamtees_seo_plugin_active() || is_admin() || is_feed() ) {
		return;
	}

	$home  = home_url( '/' );
	$logo  = get_theme_mod( 'custom_logo' );
	$graph = array();

	$org = array(
		'@type' => 'Organization',
		'@id'   => $home . '#organization',
		'name'  => get_bloginfo( 'name' ),
		'url'   => $home,
	);
	if ( $logo ) {
		$org['logo'] = array( '@type' => 'ImageObject', 'url' => wp_get_attachment_image_url( $logo, 'full' ) );
	}
	$graph[] = $org;

	$graph[] = array(
		'@type'           => 'WebSite',
		'@id'             => $home . '#website',
		'url'             => $home,
		'name'            => get_bloginfo( 'name' ),
		'description'     => get_bloginfo( 'description' ),
		'publisher'       => array( '@id' => $home . '#organization' ),
		'inLanguage'      => get_bloginfo( 'language' ),
		'potentialAction' => array(
			'@type'       => 'SearchAction',
			'target'      => $home . '?s={search_term_string}',
			'query-input' => 'required name=search_term_string',
		),
	);

	if ( is_singular() ) {
		$post = get_queried_object();
		$type = is_singular( 'post' ) ? 'Article' : 'WebPage';
		$node = array(
			'@type'            => $type,
			'@id'              => get_permalink() . '#primary',
			'url'              => get_permalink(),
			'name'             => get_the_title(),
			'description'      => teamtees_meta_description(),
			'isPartOf'         => array( '@id' => $home . '#website' ),
			'inLanguage'       => get_bloginfo( 'language' ),
			'datePublished'    => get_the_date( 'c' ),
			'dateModified'     => get_the_modified_date( 'c' ),
		);
		if ( 'Article' === $type ) {
			$node['headline']  = get_the_title();
			$node['author']    = array( '@type' => 'Person', 'name' => get_the_author_meta( 'display_name', $post->post_author ) );
			$node['publisher'] = array( '@id' => $home . '#organization' );
		}
		$img = teamtees_current_image();
		if ( $img ) {
			$node['image'] = $img;
		}
		$graph[] = $node;
	}

	if ( ! is_front_page() ) {
		$list = array();
		foreach ( teamtees_breadcrumb_items() as $i => $item ) {
			$list[] = array(
				'@type'    => 'ListItem',
				'position' => $i + 1,
				'name'     => $item['name'],
				'item'     => $item['url'],
			);
		}
		$graph[] = array( '@type' => 'BreadcrumbList', 'itemListElement' => $list );
	}

	$graph = apply_filters( 'teamtees_jsonld_graph', $graph );
	echo '<script type="application/ld+json">' . wp_json_encode( array( '@context' => 'https://schema.org', '@graph' => $graph ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
}
add_action( 'wp_head', 'teamtees_jsonld', 5 );
