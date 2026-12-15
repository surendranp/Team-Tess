<?php
/**
 * Theme options (Appearance > Customize > TeamTees): header, footer, spacing and motion.
 *
 * @package TeamTees
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function teamtees_opt_defaults() {
	return array(
		// Header.
		'hd_text_logo'   => 0,
		'hd_badge1'      => 'Team',
		'hd_badge2'      => 'Tees',
		'hd_cta'         => 'Get a quote',
		'hd_cta_link'    => '',
		'hd_phone'       => '',
		// Footer.
		'ft_wm_a'        => 'Team',
		'ft_wm_b'        => 'Tees',
		'ft_about'       => 'Corporate apparel sourcing and supply partner in Tiruppur. Customised polo T-shirts for businesses, institutions and teams, through one contact.',
		'ft_cta_title'   => 'Need polos for your team?',
		'ft_cta_text'    => 'Send your logo, quantity and sizes. We reply with a customised quotation.',
		'ft_cta_btn'     => 'Get a quote',
		'ft_copy'        => '© {year} TeamTees. All rights reserved.',
		'ft_note'        => 'Photos shown are concept mockups with sample logos.',
		'ft_float_wa'    => 1,
		'so_instagram'   => '',
		'so_facebook'    => '',
		'so_linkedin'    => '',
		'so_youtube'     => '',
		'so_x'           => '',
		// Contact (shared).
		'wa'             => '918072539240',
		'address'        => 'Tiruppur, Tamil Nadu, India',
		'hours'          => '',
		// Layout & motion.
		'gap_d'          => 96,
		'gap_m'          => 56,
		'fullscreen'     => 0,
		'smooth_scroll'  => 1,
		'smooth_amount'  => 65,
	);
}

function teamtees_opt( $key ) {
	$d = teamtees_opt_defaults();
	return get_theme_mod( 'tt_' . $key, isset( $d[ $key ] ) ? $d[ $key ] : '' );
}

/** 0–100 smoothness -> per-frame easing factor (higher smoothness = slower easing). */
function teamtees_lerp( $amount ) {
	$a = max( 0, min( 100, (float) $amount ) );
	return round( 0.02 + 0.23 * ( 1 - $a / 100 ), 4 );
}

/** Where "Get a quote" goes: Customizer link, else the Contact page, else the home quote section. */
function teamtees_quote_url() {
	$l = trim( (string) teamtees_opt( 'hd_cta_link' ) );
	if ( $l ) {
		return $l;
	}
	$pages = (array) get_option( 'teamtees_pages', array() );
	if ( ! empty( $pages['contact'] ) && 'publish' === get_post_status( $pages['contact'] ) ) {
		return get_permalink( $pages['contact'] ) . '#quote';
	}
	return home_url( '/#quote' );
}

function teamtees_customize_options( $wp_customize ) {
	$wp_customize->add_panel( 'teamtees', array(
		'title'    => esc_html__( 'TeamTees', 'teamtees' ),
		'priority' => 25,
	) );
	$sections = array(
		'tt_header' => esc_html__( 'Header', 'teamtees' ),
		'tt_footer' => esc_html__( 'Footer & social links', 'teamtees' ),
		'tt_layout' => esc_html__( 'Section spacing & motion', 'teamtees' ),
	);
	foreach ( $sections as $id => $title ) {
		$wp_customize->add_section( $id, array( 'title' => $title, 'panel' => 'teamtees' ) );
	}
	$fields = array(
		array( 'hd_text_logo', 'tt_header', 'checkbox', esc_html__( 'Use the text badge instead of the TeamTees logo image (a Site Logo set in Site Identity always wins)', 'teamtees' ) ),
		array( 'hd_badge1', 'tt_header', 'text', esc_html__( 'Text badge line 1', 'teamtees' ) ),
		array( 'hd_badge2', 'tt_header', 'text', esc_html__( 'Logo badge line 2', 'teamtees' ) ),
		array( 'hd_cta', 'tt_header', 'text', esc_html__( 'Button text (empty = no button)', 'teamtees' ) ),
		array( 'hd_cta_link', 'tt_header', 'url', esc_html__( 'Button link (empty = Contact page quote form)', 'teamtees' ) ),

		array( 'ft_wm_a', 'tt_footer', 'text', esc_html__( 'Big wordmark part 1', 'teamtees' ) ),
		array( 'ft_wm_b', 'tt_footer', 'text', esc_html__( 'Big wordmark part 2 (yellow)', 'teamtees' ) ),
		array( 'ft_about', 'tt_footer', 'textarea', esc_html__( 'Short about text', 'teamtees' ) ),
		array( 'ft_cta_title', 'tt_footer', 'text', esc_html__( 'Call-to-action title', 'teamtees' ) ),
		array( 'ft_cta_text', 'tt_footer', 'textarea', esc_html__( 'Call-to-action text', 'teamtees' ) ),
		array( 'ft_cta_btn', 'tt_footer', 'text', esc_html__( 'Call-to-action button', 'teamtees' ) ),
		array( 'wa', 'tt_footer', 'text', esc_html__( 'WhatsApp number with country code, digits only (used only inside WhatsApp links, never shown)', 'teamtees' ) ),
		array( 'address', 'tt_footer', 'text', esc_html__( 'Address', 'teamtees' ) ),
		array( 'hours', 'tt_footer', 'text', esc_html__( 'Working hours (optional)', 'teamtees' ) ),
		array( 'so_instagram', 'tt_footer', 'url', 'Instagram URL' ),
		array( 'so_facebook', 'tt_footer', 'url', 'Facebook URL' ),
		array( 'so_linkedin', 'tt_footer', 'url', 'LinkedIn URL' ),
		array( 'so_youtube', 'tt_footer', 'url', 'YouTube URL' ),
		array( 'so_x', 'tt_footer', 'url', 'X (Twitter) URL' ),
		array( 'ft_copy', 'tt_footer', 'text', esc_html__( 'Copyright line ({year} = current year)', 'teamtees' ) ),
		array( 'ft_note', 'tt_footer', 'text', esc_html__( 'Small print', 'teamtees' ) ),
		array( 'ft_float_wa', 'tt_footer', 'checkbox', esc_html__( 'Floating WhatsApp button', 'teamtees' ) ),

		array( 'gap_d', 'tt_layout', 'range', esc_html__( 'Space above and below every section, desktop (px)', 'teamtees' ), array( 'min' => 24, 'max' => 200, 'step' => 4 ) ),
		array( 'gap_m', 'tt_layout', 'range', esc_html__( 'Space above and below every section, mobile (px)', 'teamtees' ), array( 'min' => 16, 'max' => 140, 'step' => 4 ) ),
		array( 'fullscreen', 'tt_layout', 'checkbox', esc_html__( 'Make every section exactly one screen tall (original look). Off = the equal spacing above.', 'teamtees' ) ),
		array( 'smooth_scroll', 'tt_layout', 'checkbox', esc_html__( 'Smooth (inertia) scrolling with mouse wheel', 'teamtees' ) ),
		array( 'smooth_amount', 'tt_layout', 'range', esc_html__( 'Smooth scrolling amount (0 = crisp, 100 = very floaty)', 'teamtees' ), array( 'min' => 0, 'max' => 100, 'step' => 5 ) ),
	);
	$d = teamtees_opt_defaults();
	foreach ( $fields as $f ) {
		$type = $f[2];
		$san  = 'sanitize_text_field';
		if ( 'url' === $type ) {
			$san = 'esc_url_raw';
		} elseif ( 'textarea' === $type ) {
			$san = 'sanitize_textarea_field';
		} elseif ( 'checkbox' === $type ) {
			$san = 'absint';
		} elseif ( 'range' === $type ) {
			$san = 'absint';
		}
		$wp_customize->add_setting( 'tt_' . $f[0], array(
			'default'           => $d[ $f[0] ],
			'sanitize_callback' => $san,
			'transport'         => in_array( $f[0], array( 'gap_d', 'gap_m' ), true ) ? 'postMessage' : 'refresh',
		) );
		$args = array( 'label' => $f[3], 'section' => $f[1], 'type' => $type );
		if ( isset( $f[4] ) ) {
			$args['input_attrs'] = $f[4];
			$args['description'] = esc_html__( 'Current value is applied live in the preview.', 'teamtees' );
		}
		$wp_customize->add_control( 'tt_' . $f[0], $args );
	}
	// Business details section joins the TeamTees panel.
	$sec = $wp_customize->get_section( 'teamtees_biz' );
	if ( $sec ) {
		$sec->panel = 'teamtees';
	}
}
add_action( 'customize_register', 'teamtees_customize_options', 20 );

/** Live preview for the spacing sliders. */
function teamtees_customize_preview_js() {
	wp_add_inline_script( 'customize-preview', "(function(api){['gap_d','gap_m'].forEach(function(k){api('tt_'+k,function(v){v.bind(function(n){document.documentElement.style.setProperty(k==='gap_d'?'--tt-gap':'--tt-gap-m',n+'px')})})})})(wp.customize);" );
}
add_action( 'customize_preview_init', 'teamtees_customize_preview_js' );

/** CSS variables + motion config. */
function teamtees_options_output() {
	$css = sprintf( ':root{--tt-gap:%dpx;--tt-gap-m:%dpx}', (int) teamtees_opt( 'gap_d' ), (int) teamtees_opt( 'gap_m' ) );
	wp_add_inline_style( 'teamtees-sections', $css );
	$cfg = array(
		'lenis'     => (int) teamtees_opt( 'smooth_scroll' ),
		'lenisLerp' => teamtees_lerp( teamtees_opt( 'smooth_amount' ) ),
		'wa'        => preg_replace( '/\D/', '', (string) teamtees_opt( 'wa' ) ),
		'quote'     => teamtees_quote_url(),
	);
	wp_add_inline_script( 'teamtees-sections', 'window.TT_CFG=' . wp_json_encode( $cfg ) . ';', 'before' );
}
add_action( 'wp_enqueue_scripts', 'teamtees_options_output', 30 );

function teamtees_options_body_class( $classes ) {
	if ( teamtees_opt( 'fullscreen' ) ) {
		$classes[] = 'tt-fullscreen';
	}
	return $classes;
}
add_filter( 'body_class', 'teamtees_options_body_class' );

/** Logo image URL: Site Identity logo, else the bundled TeamTees logo ('' when the text badge is chosen). */
function teamtees_logo_url() {
	$id = get_theme_mod( 'custom_logo' );
	if ( $id ) {
		$u = wp_get_attachment_image_url( $id, 'medium' );
		if ( $u ) {
			return $u;
		}
	}
	return teamtees_opt( 'hd_text_logo' ) ? '' : TEAMTEES_URI . '/assets/media/logo.png';
}

/** Favicon from the TeamTees logo when no Site Icon is set. */
function teamtees_favicon() {
	if ( function_exists( 'has_site_icon' ) && has_site_icon() ) {
		return;
	}
	$b = TEAMTEES_URI . '/assets/media/icons/';
	echo '<link rel="icon" href="' . esc_url( $b . 'icon-32.png' ) . '" sizes="32x32">' . "\n";
	echo '<link rel="icon" href="' . esc_url( $b . 'icon-192.png' ) . '" sizes="192x192">' . "\n";
	echo '<link rel="apple-touch-icon" href="' . esc_url( $b . 'icon-180.png' ) . '">' . "\n";
}
add_action( 'wp_head', 'teamtees_favicon', 2 );
add_action( 'admin_head', 'teamtees_favicon', 2 );
