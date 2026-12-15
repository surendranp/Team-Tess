<?php
/**
 * Contact Form 7 integration: a ready-made "TeamTees Enquiry" form used by the Quote section.
 *
 * @package TeamTees
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function teamtees_cf7_active() {
	return class_exists( 'WPCF7_ContactForm' );
}

/** The form markup (Contact Form 7 tags) laid out like the TeamTees order sheet. */
function teamtees_cf7_form_template() {
	$sizes = '';
	foreach ( array( 'S', 'M', 'L', 'XL', 'XXL', 'XXXL' ) as $z ) {
		$sizes .= '<label>' . $z . ' [number size-' . strtolower( $z ) . ' min:0 max:2500 placeholder "0"]</label>';
	}
	return '<div class="tt-cf7">
<div class="two"><label>Your name [text* your-name autocomplete:name]</label><label>Phone / WhatsApp [tel* your-phone autocomplete:tel]</label></div>
<div class="two"><label>Email [email* your-email autocomplete:email]</label><label>Company [text your-company autocomplete:organization]</label></div>
<div class="two"><label>Quantity (50 – 2,500) [number* quantity min:50 max:2500]</label><label>Preferred fabric [select fabric "Cotton Pique" "Mars Pique (polyester)" "Not sure, please advise"]</label></div>
<label>Shortlisted shades [text shades placeholder "Pick shades in the shade card, or type them"]</label>
<div class="szb"><b>Size breakdown</b><div class="sz">' . $sizes . '</div><div class="tt-tot"></div></div>
<div class="two"><label>Delivery location [text location]</label><label>Required date [date need-by]</label></div>
<label>Your logo (optional) [file logo limit:10mb filetypes:jpg|jpeg|png|webp|pdf|ai|eps|svg|cdr]</label>
<label>Message (optional) [textarea message x3]</label>
<div class="acts">[submit class:btn class:y "Send enquiry"]</div>
</div>';
}

function teamtees_cf7_mail_body() {
	return "New polo T-shirt enquiry from [_site_title]\n\n"
		. "Name: [your-name]\nPhone / WhatsApp: [your-phone]\nEmail: [your-email]\nCompany: [your-company]\n\n"
		. "Quantity: [quantity]\nFabric: [fabric]\nShades: [shades]\n"
		. "Sizes: S [size-s] · M [size-m] · L [size-l] · XL [size-xl] · XXL [size-xxl] · XXXL [size-xxxl]\n\n"
		. "Delivery location: [location]\nRequired date: [need-by]\n\nMessage:\n[message]\n\n"
		. "Logo: attached if uploaded.\n--\nSent from [_url]";
}

/**
 * Create the "TeamTees Enquiry" form once and return its ID.
 *
 * @param bool $force Create a new one even if it exists.
 */
function teamtees_cf7_create_form( $force = false ) {
	if ( ! teamtees_cf7_active() ) {
		return 0;
	}
	$id = (int) get_option( 'teamtees_cf7_id' );
	if ( ! $force && $id && 'wpcf7_contact_form' === get_post_type( $id ) && 'trash' !== get_post_status( $id ) ) {
		return $id;
	}
	$cf = WPCF7_ContactForm::get_template( array( 'title' => 'TeamTees Enquiry' ) );
	if ( ! $cf ) {
		return 0;
	}
	$to   = function_exists( 'teamtees_biz' ) ? teamtees_biz( 'email' ) : get_option( 'admin_email' );
	$mail = (array) $cf->prop( 'mail' );
	$mail = array_merge( $mail, array(
		'active'             => true,
		'recipient'          => $to,
		'subject'            => 'Polo enquiry: [quantity] pcs – [your-name] [your-company]',
		'body'               => teamtees_cf7_mail_body(),
		'additional_headers' => 'Reply-To: [your-email]',
		'attachments'        => '[logo]',
		'use_html'           => false,
		'exclude_blank'      => true,
	) );
	$mail2 = (array) $cf->prop( 'mail_2' );
	$mail2 = array_merge( $mail2, array(
		'active'             => true,
		'recipient'          => '[your-email]',
		'subject'            => 'We received your TeamTees enquiry',
		'body'               => "Hello [your-name],\n\nThank you for your enquiry. We will reply with a customised quotation shortly.\n\nQuantity: [quantity]\nFabric: [fabric]\nShades: [shades]\n\nFor anything urgent, tap the WhatsApp button on our website.\n\nTeamTees, Tiruppur",
		'additional_headers' => 'Reply-To: ' . $to,
		'exclude_blank'      => true,
	) );
	$messages = (array) $cf->prop( 'messages' );
	$messages['mail_sent_ok'] = 'Thank you! Your enquiry was sent. We will reply with a quotation soon.';
	$cf->set_properties( array(
		'form'     => teamtees_cf7_form_template(),
		'mail'     => $mail,
		'mail_2'   => $mail2,
		'messages' => $messages,
	) );
	$new = $cf->save();
	if ( $new ) {
		update_option( 'teamtees_cf7_id', (int) $new );
		return (int) $new;
	}
	return 0;
}

/** Create the form automatically the first time an admin page loads with CF7 active. */
add_action( 'admin_init', function () {
	if ( teamtees_cf7_active() && ! get_option( 'teamtees_cf7_id' ) && current_user_can( 'edit_theme_options' ) ) {
		teamtees_cf7_create_form();
	}
} );

/** Keep our layout tidy: no automatic <p>/<br> inside CF7 forms. */
add_filter( 'wpcf7_autop_or_not', '__return_false' );

/** List of CF7 forms for the widget select. */
function teamtees_cf7_forms() {
	$out = array( '' => __( 'TeamTees Enquiry (made by the theme)', 'teamtees' ) );
	if ( ! teamtees_cf7_active() ) {
		return $out;
	}
	foreach ( get_posts( array( 'post_type' => 'wpcf7_contact_form', 'numberposts' => 50, 'post_status' => 'publish' ) ) as $p ) {
		$out[ (string) $p->ID ] = $p->post_title;
	}
	return $out;
}

/** Shortcode output for a form ID ('' = ours). */
function teamtees_cf7_render( $id = '' ) {
	if ( ! teamtees_cf7_active() ) {
		return '';
	}
	$id = $id ? (int) $id : teamtees_cf7_create_form();
	if ( ! $id ) {
		return '';
	}
	return do_shortcode( '[contact-form-7 id="' . $id . '" html_class="tt-cf7-form"]' );
}

/** CF7 loads its assets everywhere by default; that is fine, but keep its CSS before ours. */
add_action( 'wp_enqueue_scripts', function () {
	if ( wp_style_is( 'contact-form-7', 'registered' ) && wp_style_is( 'teamtees-sections', 'registered' ) ) {
		global $wp_styles;
		if ( isset( $wp_styles->registered['teamtees-sections'] ) && ! in_array( 'contact-form-7', (array) $wp_styles->registered['teamtees-sections']->deps, true ) ) {
			$wp_styles->registered['teamtees-sections']->deps[] = 'contact-form-7';
		}
	}
}, 40 );

/**
 * v1.4.1 fix: the Reply-To header and the auto-reply need a guaranteed email address,
 * so the Email field becomes required in an already-created "TeamTees Enquiry" form.
 */
add_action( 'admin_init', function () {
	if ( ! teamtees_cf7_active() || get_option( 'teamtees_cf7_fix' ) === '141' || ! function_exists( 'wpcf7_contact_form' ) ) {
		return;
	}
	$id = (int) get_option( 'teamtees_cf7_id' );
	$cf = $id ? wpcf7_contact_form( $id ) : null;
	if ( $cf ) {
		$form = (string) $cf->prop( 'form' );
		if ( false !== strpos( $form, '[email your-email' ) ) {
			$cf->set_properties( array( 'form' => str_replace( '[email your-email', '[email* your-email', $form ) ) );
			$cf->save();
		}
	}
	update_option( 'teamtees_cf7_fix', '141' );
} );
