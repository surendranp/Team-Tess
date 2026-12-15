<?php
/**
 * Footer: giant wordmark, contact line and floating WhatsApp button.
 *
 * @package TeamTees
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;

class TeamTees_Footer_Widget extends TeamTees_Base_Widget {

	public function get_name() {
		return 'tt_footer';
	}

	public function get_title() {
		return esc_html__( 'TT Footer', 'teamtees' );
	}

	public function get_icon() {
		return 'eicon-footer';
	}

	protected function register_controls() {
		$this->open( 'content', esc_html__( 'Content', 'teamtees' ) );
		$this->field( 'wm_a', esc_html__( 'Wordmark part 1', 'teamtees' ), 'Team' );
		$this->field( 'wm_b', esc_html__( 'Wordmark part 2 (yellow)', 'teamtees' ), 'Tees' );
		$this->field( 'line', esc_html__( 'Address line', 'teamtees' ), 'Corporate apparel sourcing and supply partner · Tiruppur, Tamil Nadu, India ·' );
		$this->field( 'wa', esc_html__( 'WhatsApp number with country code', 'teamtees' ), '918072539240' );
		$this->field( 'email', esc_html__( 'Email', 'teamtees' ), 'teamtees.custom@gmail.com' );
		$this->field( 'top', esc_html__( 'Back-to-top text', 'teamtees' ), 'Back to top ↑' );
		$this->field( 'note', esc_html__( 'Small print', 'teamtees' ), 'Photos shown are concept mockups with sample logos.' );
		$this->switcher( 'float', esc_html__( 'Floating WhatsApp button', 'teamtees' ) );
		$this->close();
		$this->open( 'tt_style', esc_html__( 'Colours', 'teamtees' ), Controls_Manager::TAB_STYLE );
		$this->add_control( 'bg', array( 'label' => esc_html__( 'Background', 'teamtees' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .tt-ft' => 'background: {{VALUE}};' ) ) );
		$this->add_control( 'fg', array( 'label' => esc_html__( 'Text', 'teamtees' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .tt-ft' => 'color: {{VALUE}};' ) ) );
		$this->close();
		$this->spacing_controls( '.tt-ft' );
	}

	protected function render() {
		$s  = $this->get_settings_for_display();
		$wa = preg_replace( '/\D/', '', (string) $s['wa'] );
		?>
		<footer class="tt tt-ft" data-tt="footer"><div class="wm" id="wm"><?php echo esc_html( $s['wm_a'] ); ?><span><?php echo esc_html( $s['wm_b'] ); ?></span></div>
			<div class="fr"><address style="font-style:normal"><?php echo esc_html( $s['line'] ); ?></address>
				<span><?php if ( $wa ) : ?><a href="<?php echo esc_url( 'https://wa.me/' . $wa ); ?>">WhatsApp</a> · <?php endif; ?><?php if ( $s['email'] ) : ?><a href="<?php echo esc_url( 'mailto:' . sanitize_email( $s['email'] ) ); ?>"><?php esc_html_e( 'Email', 'teamtees' ); ?></a> · <?php endif; ?><a href="#top"><?php echo esc_html( $s['top'] ); ?></a></span></div>
			<?php if ( $s['note'] ) : ?><p style="margin:18px 0 0;font-size:13px;color:#7f8fab;max-width:none"><?php echo esc_html( $s['note'] ); ?></p><?php endif; ?>
			<?php if ( 'yes' === $s['float'] && $wa ) : ?>
				<a class="wa" href="<?php echo esc_url( 'https://wa.me/' . $wa ); ?>" target="_blank" rel="noopener" aria-label="<?php esc_attr_e( 'Chat on WhatsApp', 'teamtees' ); ?>"><svg width="28" height="28" viewBox="0 0 24 24" fill="#fff" aria-hidden="true"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm0 18.2a8.200 8.200 0 0 1-4.200-1.200l-.3-.2-2.900.8.8-2.800-.2-.3A8.200 8.200 0 1 1 12 20.200zm4.500-6.100c-.2-.1-1.500-.7-1.700-.8s-.4-.1-.6.100l-.8 1c-.1.200-.3.200-.5.100a6.700 6.700 0 0 1-3.300-2.900c-.2-.4.200-.4.700-1.300.1-.2 0-.3 0-.5l-.8-1.800c-.2-.5-.4-.4-.6-.4h-.5c-.2 0-.5.100-.7.300-.2.300-1 1-1 2.400s1 2.800 1.200 3c.1.200 2 3.100 4.900 4.300 1.800.8 2.600.9 3.500.7.600-.1 1.600-.7 1.800-1.300.2-.6.200-1.200.2-1.300-.1-.2-.3-.2-.6-.4z"/></svg></a>
			<?php endif; ?>
		</footer>
		<?php
	}
}
