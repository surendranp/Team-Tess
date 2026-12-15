<?php
/**
 * Contact details cards + Google map (no API key needed).
 *
 * @package TeamTees
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;

class TeamTees_Contact_Widget extends TeamTees_Base_Widget {

	public function get_name() {
		return 'tt_contact';
	}

	public function get_title() {
		return esc_html__( 'TT Contact Details + Map', 'teamtees' );
	}

	public function get_icon() {
		return 'eicon-map-pin';
	}

	protected function register_controls() {
		$this->open( 'content', esc_html__( 'Content', 'teamtees' ) );
		$this->shd_controls( '01', 'Reach us', 'We reply on WhatsApp and email' );
		$this->title_controls( 'Talk to', 'TeamTees.' );
		$this->field( 'lead', esc_html__( 'Intro', 'teamtees' ), 'Share your requirement and receive a customised quotation. Send your company logo along with the message.', 'textarea' );
		$this->field( 'wa_text', esc_html__( 'WhatsApp card text', 'teamtees' ), 'Chat with us' );
		$this->field( 'wa', esc_html__( 'WhatsApp number with country code', 'teamtees' ), '918072539240' );
		$this->field( 'email', esc_html__( 'Email', 'teamtees' ), 'teamtees.custom@gmail.com' );
		$this->field( 'address', esc_html__( 'Address', 'teamtees' ), 'Tiruppur, Tamil Nadu, India' );
		$this->field( 'hours', esc_html__( 'Working hours (optional)', 'teamtees' ), '' );
		$this->field( 'map', esc_html__( 'Map search text (empty = no map)', 'teamtees' ), 'Tiruppur, Tamil Nadu, India' );
		$this->scheme_control( 'cream' );
		$this->close();
		$this->style_controls( '.tt-contact', '.tt-contact .h2x', '.tt-contact .lead' );
		$this->spacing_controls( '.tt-contact' );
	}

	protected function render() {
		$s  = $this->get_settings_for_display();
		$wa = preg_replace( '/\D/', '', (string) $s['wa'] );
		$ic = array(
			'wa'   => '<path d="M4 20l1.3-4A8 8 0 1 1 8 18.7z"/>',
			'tel'  => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"/>',
			'mail' => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/>',
			'pin'  => '<path d="M12 21s-7-6.2-7-11a7 7 0 0 1 14 0c0 4.8-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/>',
			'time' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
		);
		$svg = function ( $k ) use ( $ic ) {
			return '<i><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $ic[ $k ] . '</svg></i>';
		};
		?>
		<section class="tt tt-sec tt-contact <?php echo esc_attr( self::scheme( $s ) ); ?>">
			<?php $this->shd( $s ); ?>
			<div class="tt-cards-h"><h2 class="h2x rv"><?php echo $this->title_html( $s, 'g' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2><?php if ( $s['lead'] ) : ?><p class="lead"><?php echo esc_html( $s['lead'] ); ?></p><?php endif; ?></div>
			<div class="tt-contact-in"<?php echo $s['map'] ? '' : ' style="grid-template-columns:1fr"'; ?>>
				<div class="tt-contact-l">
					<?php if ( $wa ) : ?><a class="tt-ci tt-ci-wa" href="<?php echo esc_url( 'https://wa.me/' . $wa ); ?>" target="_blank" rel="noopener"><i class="wa-i"><?php echo teamtees_wa_icon( 44 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></i><small>WhatsApp</small><b><?php echo esc_html( $s['wa_text'] ); ?></b></a><?php endif; ?>
					<?php if ( $s['email'] ) : ?><a class="tt-ci" href="<?php echo esc_url( 'mailto:' . sanitize_email( $s['email'] ) ); ?>"><?php echo $svg( 'mail' ); // phpcs:ignore ?><small><?php esc_html_e( 'Email', 'teamtees' ); ?></small><b><?php echo esc_html( $s['email'] ); ?></b></a><?php endif; ?>
					<?php if ( $s['address'] ) : ?><div class="tt-ci<?php echo $s['hours'] ? '' : ' wide'; ?>"><?php echo $svg( 'pin' ); // phpcs:ignore ?><small><?php esc_html_e( 'Based in', 'teamtees' ); ?></small><b><?php echo esc_html( $s['address'] ); ?></b></div><?php endif; ?>
					<?php if ( $s['hours'] ) : ?><div class="tt-ci"><?php echo $svg( 'time' ); // phpcs:ignore ?><small><?php esc_html_e( 'Hours', 'teamtees' ); ?></small><b><?php echo esc_html( $s['hours'] ); ?></b></div><?php endif; ?>
				</div>
				<?php if ( $s['map'] ) : ?>
					<div class="tt-map"><iframe title="<?php echo esc_attr( $s['map'] ); ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" src="<?php echo esc_url( 'https://www.google.com/maps?q=' . rawurlencode( $s['map'] ) . '&output=embed' ); ?>"></iframe></div>
				<?php endif; ?>
			</div>
		</section>
		<?php
	}
}
