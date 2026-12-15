<?php
/**
 * Quote: contact list + order sheet that sends the request by WhatsApp or email.
 *
 * @package TeamTees
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;

class TeamTees_Quote_Widget extends TeamTees_Base_Widget {

	public function get_name() {
		return 'tt_quote';
	}

	public function get_title() {
		return esc_html__( 'TT Quote / Order Sheet', 'teamtees' );
	}

	public function get_icon() {
		return 'eicon-form-horizontal';
	}

	protected function register_controls() {
		$this->open( 'content', esc_html__( 'Left side', 'teamtees' ) );
		$this->shd_controls( '08', '· Quote', 'Reply on WhatsApp or email' );
		$this->title_controls( 'Let’s outfit', 'your team.' );
		$this->field( 'lead', esc_html__( 'Intro', 'teamtees' ), 'Share your requirement and receive a customised quotation. Send your company logo along with the message on WhatsApp or email.', 'textarea' );
		$this->field( 'wa_text', esc_html__( 'WhatsApp box text', 'teamtees' ), 'Chat with us' );
		$this->field( 'wa', esc_html__( 'WhatsApp number with country code', 'teamtees' ), '918072539240' );
		$this->field( 'email', esc_html__( 'Email', 'teamtees' ), 'teamtees.custom@gmail.com' );
		$this->field( 'web', esc_html__( 'Website (shown)', 'teamtees' ), 'www.teamtees.in' );
		$this->field( 'based', esc_html__( 'Based in', 'teamtees' ), 'Tiruppur, Tamil Nadu, India' );
		$this->field( 'terms_b', esc_html__( 'Note title', 'teamtees' ), 'Payment terms.' );
		$this->field( 'terms', esc_html__( 'Note text', 'teamtees' ), '50% advance on order confirmation. Remaining 50% payable before dispatch.', 'textarea' );
		$this->close();

		$this->open( 'form', esc_html__( 'Order sheet', 'teamtees' ) );
		$this->add_control( 'source', array(
			'label'       => esc_html__( 'Form', 'teamtees' ),
			'type'        => Controls_Manager::SELECT,
			'default'     => 'auto',
			'options'     => array(
				'auto'    => esc_html__( 'Contact Form 7 when installed, else WhatsApp sheet', 'teamtees' ),
				'cf7'     => esc_html__( 'Contact Form 7', 'teamtees' ),
				'builtin' => esc_html__( 'WhatsApp / email order sheet', 'teamtees' ),
			),
			'description' => esc_html__( 'Contact Form 7 emails each enquiry (with the logo file attached) and can store it with the Flamingo plugin.', 'teamtees' ),
		) );
		$this->add_control( 'cf7_form', array(
			'label'     => esc_html__( 'Contact Form 7 form', 'teamtees' ),
			'type'      => Controls_Manager::SELECT,
			'default'   => '',
			'options'   => function_exists( 'teamtees_cf7_forms' ) ? teamtees_cf7_forms() : array( '' => 'TeamTees Enquiry' ),
			'condition' => array( 'source!' => 'builtin' ),
		) );
		$this->field( 'alt', esc_html__( 'Line under the form', 'teamtees' ), 'Prefer WhatsApp?', 'text', array( 'condition' => array( 'source!' => 'builtin' ) ) );
		$this->field( 'alt_btn', esc_html__( 'Link text', 'teamtees' ), 'Chat with us', 'text', array( 'condition' => array( 'source!' => 'builtin' ) ) );
		$this->field( 'sheet_l', esc_html__( 'Sheet title', 'teamtees' ), 'Order sheet' );
		$this->field( 'sheet_r', esc_html__( 'Sheet note', 'teamtees' ), 'TeamTees · Tiruppur' );
		$this->field( 'qty_label', esc_html__( 'Quantity label', 'teamtees' ), 'Quantity (50 – 2,500)' );
		$this->field( 'qty_min', esc_html__( 'Minimum quantity', 'teamtees' ), 50, 'number' );
		$this->field( 'qty_max', esc_html__( 'Maximum quantity', 'teamtees' ), 2500, 'number' );
		$this->field( 'fabrics', esc_html__( 'Fabric choices (one per line)', 'teamtees' ), "Cotton Pique\nMars Pique (polyester)\nNot sure, please advise", 'textarea' );
		$this->field( 'sizes', esc_html__( 'Sizes (comma separated)', 'teamtees' ), 'S,M,L,XL,XXL,XXXL' );
		$this->field( 'greet', esc_html__( 'First line of the message', 'teamtees' ), 'Hello TeamTees, I’d like a quotation.' );
		$this->field( 'b_wa', esc_html__( 'WhatsApp button', 'teamtees' ), 'Send on WhatsApp' );
		$this->field( 'b_em', esc_html__( 'Email button', 'teamtees' ), 'Send by email' );
		$this->close();
		$this->style_controls( '#quote', '#quote .h2x', '#quote .lead' );
		$this->spacing_controls( '#quote' );
	}

	protected function render() {
		$s  = $this->get_settings_for_display();
		$wa = preg_replace( '/\D/', '', (string) $s['wa'] );
		?>
		<section id="quote" class="tt" aria-labelledby="qh" data-tt="quote" data-form="<?php echo 'builtin' === $s['source'] ? 'sheet' : 'auto'; ?>" data-wa="<?php echo esc_attr( $wa ); ?>" data-email="<?php echo esc_attr( sanitize_email( $s['email'] ) ); ?>" data-sizes="<?php echo esc_attr( $s['sizes'] ); ?>" data-greet="<?php echo esc_attr( $s['greet'] ); ?>">
			<?php $this->shd( $s ); ?>
			<div class="q">
				<div><h2 class="h2x rv" id="qh"><?php echo $this->title_html( $s, 'o', true ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2><p class="lead" style="margin-top:24px"><?php echo esc_html( $s['lead'] ); ?></p>
					<address class="ct">
						<?php if ( $wa ) : ?><a class="tt-wa-box" href="<?php echo esc_url( 'https://wa.me/' . $wa ); ?>" target="_blank" rel="noopener"><div><small><?php esc_html_e( 'WhatsApp', 'teamtees' ); ?></small><br><?php echo teamtees_wa_icon( 22 ); // phpcs:ignore WordPress.Security.EscapeOutput ?> <?php echo esc_html( $s['wa_text'] ); ?></div></a><?php endif; ?>
						<?php if ( $s['email'] ) : ?><a href="<?php echo esc_url( 'mailto:' . sanitize_email( $s['email'] ) ); ?>"><div><small><?php esc_html_e( 'Email', 'teamtees' ); ?></small><br><?php echo esc_html( $s['email'] ); ?></div></a><?php endif; ?>
						<?php if ( $s['web'] ) : ?><span><div><small><?php esc_html_e( 'Web', 'teamtees' ); ?></small><br><?php echo esc_html( $s['web'] ); ?></div></span><?php endif; ?>
						<?php if ( $s['based'] ) : ?><span><div><small><?php esc_html_e( 'Based in', 'teamtees' ); ?></small><br><?php echo esc_html( $s['based'] ); ?></div></span><?php endif; ?>
					</address>
					<?php if ( $s['terms'] ) : ?><div class="terms"><b style="color:#fff"><?php echo esc_html( $s['terms_b'] ); ?></b> <?php echo esc_html( $s['terms'] ); ?></div><?php endif; ?></div>
				<div class="sheet"><div class="hd tag"><span><b><?php echo esc_html( $s['sheet_l'] ); ?></b></span><span><?php echo esc_html( $s['sheet_r'] ); ?></span></div>
					<?php
					$cf7 = '';
					if ( 'builtin' !== $s['source'] && function_exists( 'teamtees_cf7_render' ) ) {
						$cf7 = teamtees_cf7_render( $s['cf7_form'] );
					}
					if ( $cf7 ) :
						echo $cf7; // phpcs:ignore WordPress.Security.EscapeOutput -- Contact Form 7 output.
						if ( $s['alt'] && $wa ) :
							?>
							<p class="tt-cf7-alt"><?php echo esc_html( $s['alt'] ); ?> <a href="<?php echo esc_url( 'https://wa.me/' . $wa ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $s['alt_btn'] ); ?> &rarr;</a></p>
							<?php
						endif;
					else :
						if ( 'cf7' === $s['source'] && \Elementor\Plugin::$instance->editor->is_edit_mode() ) :
							?>
							<p class="tt-cf7-alt"><?php esc_html_e( 'Install and activate the Contact Form 7 plugin to show the enquiry form here. The WhatsApp sheet is shown meanwhile.', 'teamtees' ); ?></p>
							<?php
						endif;
						?>
					<form id="qf" onsubmit="return false">
						<div class="two"><label><?php esc_html_e( 'Your name', 'teamtees' ); ?><input id="fn" autocomplete="name"></label><label><?php esc_html_e( 'Phone', 'teamtees' ); ?><input id="fp" type="tel" autocomplete="tel"></label></div>
						<div class="two"><label><?php esc_html_e( 'Company', 'teamtees' ); ?><input id="co" autocomplete="organization"></label><label><?php echo esc_html( $s['qty_label'] ); ?><input id="qty" type="number" min="<?php echo esc_attr( (int) $s['qty_min'] ); ?>" max="<?php echo esc_attr( (int) $s['qty_max'] ); ?>" inputmode="numeric"></label></div>
						<div class="two"><label><?php esc_html_e( 'Preferred fabric', 'teamtees' ); ?><select id="fab"><?php foreach ( preg_split( '/\r\n|\r|\n/', (string) $s['fabrics'] ) as $o ) : if ( '' === trim( $o ) ) { continue; } ?><option><?php echo esc_html( trim( $o ) ); ?></option><?php endforeach; ?></select></label><label><?php esc_html_e( 'Shortlisted shades', 'teamtees' ); ?><input id="shd" readonly placeholder="<?php esc_attr_e( 'Choose in the shades section', 'teamtees' ); ?>"></label></div>
						<div class="szb"><b><?php esc_html_e( 'Size breakdown', 'teamtees' ); ?></b><div class="sz" id="sz"></div><div id="tot"></div></div>
						<div class="two"><label><?php esc_html_e( 'Delivery location', 'teamtees' ); ?><input id="loc"></label><label><?php esc_html_e( 'Required date', 'teamtees' ); ?><input id="dt" type="date"></label></div>
						<div class="acts"><button class="btn y" id="wa2" type="button"><?php echo esc_html( $s['b_wa'] ); ?></button><?php if ( $s['b_em'] && $s['email'] ) : ?><button class="btn ghost" id="em" type="button"><?php echo esc_html( $s['b_em'] ); ?></button><?php endif; ?></div>
					</form><?php endif; ?></div></div></section>
		<?php
	}
}
