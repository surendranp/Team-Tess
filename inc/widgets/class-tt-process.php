<?php
/**
 * Process: vertical timeline that lights up as it scrolls into view (HowTo schema).
 *
 * @package TeamTees
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Repeater;

class TeamTees_Process_Widget extends TeamTees_Base_Widget {

	public function get_name() {
		return 'tt_process';
	}

	public function get_title() {
		return esc_html__( 'TT Process Steps', 'teamtees' );
	}

	public function get_icon() {
		return 'eicon-time-line';
	}

	protected function register_controls() {
		$this->open( 'content', esc_html__( 'Content', 'teamtees' ) );
		$this->shd_controls( '06', 'Process', 'Five steps' );
		$this->title_controls( 'How we', 'work.' );
		$this->field( 'lead', esc_html__( 'Intro', 'teamtees' ), 'From the first brief to dispatch, in five steps and through one contact.', 'textarea' );
		$this->field( 'pay_b', esc_html__( 'Note title', 'teamtees' ), 'Payment terms:' );
		$this->field( 'pay', esc_html__( 'Note text', 'teamtees' ), '50% advance on order confirmation, remaining 50% payable before dispatch.', 'textarea' );
		$r = new Repeater();
		$r->add_control( 'title', array( 'label' => esc_html__( 'Step', 'teamtees' ), 'type' => Controls_Manager::TEXT, 'default' => 'Step' ) );
		$r->add_control( 'text', array( 'label' => esc_html__( 'Text', 'teamtees' ), 'type' => Controls_Manager::TEXTAREA, 'default' => '' ) );
		$this->add_control( 'steps', array(
			'label'       => esc_html__( 'Steps', 'teamtees' ),
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $r->get_controls(),
			'title_field' => '{{{ title }}}',
			'default'     => array(
				array( 'title' => 'Understand', 'text' => 'Quantity, usage, colours, sizes, logo and timeline.' ),
				array( 'title' => 'Recommend', 'text' => 'Suitable polo and fabric options.' ),
				array( 'title' => 'Confirm', 'text' => 'Specifications, quotation, artwork and order details.' ),
				array( 'title' => 'Coordinate', 'text' => 'Sourcing, logo customisation and quality checking.' ),
				array( 'title' => 'Dispatch', 'text' => 'Packing and dispatch as agreed for the order.' ),
			),
		) );
		$this->switcher( 'schema', esc_html__( 'Output HowTo schema (SEO)', 'teamtees' ) );
		$this->close();
		$this->style_controls( '#proc', '#proc .h2x', '#proc .sp p' );
		$this->spacing_controls( '#proc' );
	}

	protected function render() {
		$s     = $this->get_settings_for_display();
		$steps = (array) $s['steps'];
		?>
		<section id="proc" class="sec tt" aria-labelledby="pch" data-tt="process">
			<?php $this->shd( $s ); ?>
			<div class="pc">
				<div class="pc-l">
					<h2 id="pch" class="h2x"><?php echo $this->title_html( $s, 'g' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>
					<p class="lead pc-p"><?php echo esc_html( $s['lead'] ); ?></p>
					<?php if ( $s['pay'] ) : ?><p class="pay"><b><?php echo esc_html( $s['pay_b'] ); ?></b> <?php echo esc_html( $s['pay'] ); ?></p><?php endif; ?>
				</div>
				<ol class="steps" id="tl"><li class="tr" aria-hidden="true"><i id="ln"></i></li>
					<?php foreach ( $steps as $i => $st ) : ?>
						<li class="sp"><em><?php echo esc_html( str_pad( (string) ( $i + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></em><div><h3><?php echo esc_html( $st['title'] ); ?></h3><p><?php echo esc_html( $st['text'] ); ?></p></div></li>
					<?php endforeach; ?>
				</ol>
			</div>
		</section>
		<?php
		if ( 'yes' === $s['schema'] && $steps && ! \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
			$list = array();
			foreach ( $steps as $i => $st ) {
				$list[] = array( '@type' => 'HowToStep', 'position' => $i + 1, 'name' => wp_strip_all_tags( $st['title'] ), 'text' => wp_strip_all_tags( $st['text'] ) );
			}
			$data = array(
				'@context' => 'https://schema.org',
				'@type'    => 'HowTo',
				'name'     => wp_strip_all_tags( $s['title'] . ' ' . $s['title_hl'] ),
				'description' => wp_strip_all_tags( $s['lead'] ),
				'step'     => $list,
			);
			echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
	}
}
