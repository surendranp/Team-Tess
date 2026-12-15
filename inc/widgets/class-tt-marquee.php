<?php
/**
 * Ticker strip that speeds up and reverses with the scroll.
 *
 * @package TeamTees
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Repeater;

class TeamTees_Marquee_Widget extends TeamTees_Base_Widget {

	public function get_name() {
		return 'tt_marquee';
	}

	public function get_title() {
		return esc_html__( 'TT Ticker', 'teamtees' );
	}

	public function get_icon() {
		return 'eicon-animation-text';
	}

	protected function register_controls() {
		$this->open( 'items_s', esc_html__( 'Words', 'teamtees' ) );
		$r = new Repeater();
		$r->add_control( 'text', array( 'label' => esc_html__( 'Text', 'teamtees' ), 'type' => Controls_Manager::TEXT, 'default' => 'Word' ) );
		$def = array();
		foreach ( array( 'Sourcing', 'Customisation', 'Quality checks', 'Dispatch', '50 – 2,500 pieces', 'S to XXXL', '26 shades' ) as $w ) {
			$def[] = array( 'text' => $w );
		}
		$this->add_control( 'items', array( 'type' => Controls_Manager::REPEATER, 'fields' => $r->get_controls(), 'default' => $def, 'title_field' => '{{{ text }}}' ) );
		$this->field( 'speed', esc_html__( 'Seconds per loop', 'teamtees' ), 40, 'number' );
		$this->close();

		$this->open( 'tt_style', esc_html__( 'Colours', 'teamtees' ), Controls_Manager::TAB_STYLE );
		$this->add_control( 'bg', array( 'label' => esc_html__( 'Background', 'teamtees' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .mq' => 'background: {{VALUE}};' ) ) );
		$this->add_control( 'fg', array( 'label' => esc_html__( 'Text', 'teamtees' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .mq' => 'color: {{VALUE}};', '{{WRAPPER}} .mq span::after' => 'color: {{VALUE}};' ) ) );
		$this->close();
		$this->spacing_controls( '.mq' );
	}

	protected function render() {
		$s     = $this->get_settings_for_display();
		$words = '';
		foreach ( (array) $s['items'] as $it ) {
			$words .= '<span>' . esc_html( $it['text'] ) . '</span>';
		}
		?>
		<div class="mq tt" aria-hidden="true" data-tt="marquee" data-speed="<?php echo esc_attr( (int) $s['speed'] ); ?>"><div id="mq" class="mq-row"><?php echo $words . $words; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above. ?></div></div>
		<?php
	}
}
