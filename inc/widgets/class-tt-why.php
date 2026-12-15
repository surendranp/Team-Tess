<?php
/**
 * "Why TeamTees": big statement and counting numbers.
 *
 * @package TeamTees
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Repeater;

class TeamTees_Why_Widget extends TeamTees_Base_Widget {

	public function get_name() {
		return 'tt_why';
	}

	public function get_title() {
		return esc_html__( 'TT Why Us + Numbers', 'teamtees' );
	}

	public function get_icon() {
		return 'eicon-counter';
	}

	protected function register_controls() {
		$this->open( 'content', esc_html__( 'Content', 'teamtees' ) );
		$this->shd_controls( '01', 'Why TeamTees', 'Polo spec 01' );
		$this->title_controls( 'One contact.', 'Start to dispatch.' );
		$this->field( 'text', esc_html__( 'Paragraph', 'teamtees' ), 'Uniforms should be the easiest thing on your list. We source the polos, apply your logo, check the quality and dispatch the order, so your team simply looks right.', 'textarea' );
		$r = new Repeater();
		$r->add_control( 'num', array( 'label' => esc_html__( 'Number', 'teamtees' ), 'type' => Controls_Manager::NUMBER, 'default' => 1 ) );
		$r->add_control( 'suffix', array( 'label' => esc_html__( 'After number', 'teamtees' ), 'type' => Controls_Manager::TEXT, 'default' => '' ) );
		$r->add_control( 'label', array( 'label' => esc_html__( 'Label', 'teamtees' ), 'type' => Controls_Manager::TEXT, 'default' => '' ) );
		$this->add_control( 'stats', array(
			'label'       => esc_html__( 'Numbers', 'teamtees' ),
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $r->get_controls(),
			'title_field' => '{{{ num }}}{{{ suffix }}} {{{ label }}}',
			'default'     => array(
				array( 'num' => 1, 'label' => 'Contact for the whole order' ),
				array( 'num' => 26, 'label' => 'Shades on our colour chart' ),
				array( 'num' => 6, 'label' => 'Sizes, S to XXXL' ),
				array( 'num' => 50, 'suffix' => '+', 'label' => 'Pieces to start an order' ),
			),
		) );
		$this->close();
		$this->style_controls( '#stmt', '#stmt .h2x', '#stmt .st-p' );
		$this->spacing_controls( '#stmt' );
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		?>
		<section id="stmt" class="sec tt" aria-labelledby="stmth" data-tt="stats">
			<?php $this->shd( $s ); ?>
			<div class="st">
				<h2 id="stmth" class="h2x"><?php echo $this->title_html( $s, 'g', true ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>
				<p class="st-p" id="stp"><?php echo esc_html( $s['text'] ); ?></p>
				<dl class="st-n">
					<?php foreach ( (array) $s['stats'] as $st ) : ?>
						<div><dd><span class="num" data-to="<?php echo esc_attr( (int) $st['num'] ); ?>"><?php echo esc_html( (int) $st['num'] ); ?></span><?php if ( $st['suffix'] ) : ?><i><?php echo esc_html( $st['suffix'] ); ?></i><?php endif; ?></dd><dt><?php echo esc_html( $st['label'] ); ?></dt></div>
					<?php endforeach; ?>
				</dl>
			</div>
		</section>
		<?php
	}
}
