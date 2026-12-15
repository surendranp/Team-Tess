<?php
/**
 * 3D polo rail: a three.js film driven by scroll (26 shades on hangers, logo stitching, dispatch box).
 * Falls back to plain stacked text when WebGL is unavailable and inside the editor.
 *
 * @package TeamTees
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Repeater;

class TeamTees_Rail_Widget extends TeamTees_Base_Widget {

	public function get_name() {
		return 'tt_rail';
	}

	public function get_title() {
		return esc_html__( 'TT 3D Polo Rail', 'teamtees' );
	}

	public function get_icon() {
		return 'eicon-cube';
	}

	public function get_script_depends() {
		return array( 'teamtees-three', 'teamtees-sections' );
	}

	protected function register_controls() {
		$this->open( 'content', esc_html__( 'Opening text', 'teamtees' ) );
		$this->field( 'title', esc_html__( 'Heading (Enter = new line)', 'teamtees' ), "Every shade,\none", 'textarea' );
		$this->field( 'title_em', esc_html__( 'Heading (blue word)', 'teamtees' ), 'team.' );
		$this->field( 'text', esc_html__( 'Paragraph', 'teamtees' ), 'TeamTees sources, customises, checks and dispatches corporate polo T-shirts from Tiruppur, through one contact. Scroll to walk the rail.', 'textarea' );
		$this->field( 'b1', esc_html__( 'Button 1 text', 'teamtees' ), 'Get a quote' );
		$this->field( 'b1_link', esc_html__( 'Button 1 link', 'teamtees' ), '#quote' );
		$this->field( 'b2', esc_html__( 'Button 2 text', 'teamtees' ), 'How we work' );
		$this->field( 'b2_link', esc_html__( 'Button 2 link', 'teamtees' ), '#proc' );
		$this->field( 'hint', esc_html__( 'Scroll hint', 'teamtees' ), 'Scroll' );
		$this->image( 'shirt', esc_html__( 'Shirt photo (texture)', 'teamtees' ), 'shirt-texture.jpg' );
		$this->image( 'video', esc_html__( 'Video on the studio wall', 'teamtees' ), 'polo-run.mp4', true );
		$this->close();

		$this->open( 'motion', esc_html__( 'Motion & smoothness', 'teamtees' ) );
		$this->slider( 'smooth', esc_html__( 'Camera smoothness', 'teamtees' ), 66, 0, 100 );
		$this->slider( 'len', esc_html__( 'Scroll length (% of screen height)', 'teamtees' ), 560, 300, 1200, 10 );
		$this->close();

		$this->open( 'chs', esc_html__( 'Chapters', 'teamtees' ) );
		$r = new Repeater();
		$r->add_control( 'no', array( 'label' => esc_html__( 'Label', 'teamtees' ), 'type' => Controls_Manager::TEXT, 'default' => '01 · Chapter' ) );
		$r->add_control( 'h', array( 'label' => esc_html__( 'Heading', 'teamtees' ), 'type' => Controls_Manager::TEXT, 'default' => '' ) );
		$r->add_control( 'em', array( 'label' => esc_html__( 'Heading (blue part)', 'teamtees' ), 'type' => Controls_Manager::TEXT, 'default' => '' ) );
		$r->add_control( 'p', array( 'label' => esc_html__( 'Text', 'teamtees' ), 'type' => Controls_Manager::TEXTAREA, 'default' => '' ) );
		$r->add_control( 'note', array( 'label' => esc_html__( 'Small coloured note', 'teamtees' ), 'type' => Controls_Manager::TEXT, 'default' => '' ) );
		$r->add_control( 'side', array( 'label' => esc_html__( 'Side', 'teamtees' ), 'type' => Controls_Manager::SELECT, 'default' => 'l', 'options' => array( 'l' => 'Left', 'r' => 'Right' ) ) );
		$r->add_control( 'a', array( 'label' => esc_html__( 'Appears at (0–0.62 of the film)', 'teamtees' ), 'type' => Controls_Manager::NUMBER, 'step' => 0.01, 'default' => 0.1 ) );
		$r->add_control( 'b', array( 'label' => esc_html__( 'Leaves at', 'teamtees' ), 'type' => Controls_Manager::NUMBER, 'step' => 0.01, 'default' => 0.2 ) );
		$this->add_control( 'items', array(
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $r->get_controls(),
			'title_field' => '{{{ no }}}',
			'default'     => array(
				array( 'no' => '01 · Sourcing', 'h' => 'Sourced in', 'em' => 'Tiruppur.', 'p' => 'We work with India’s knitwear hub and its garment-sourcing ecosystem to find the right polo for your brief.', 'side' => 'l', 'a' => 0.07, 'b' => 0.24 ),
				array( 'no' => '02 · Fabric', 'h' => 'Cotton Pique or', 'em' => 'Mars Pique.', 'p' => 'Cotton Pique is comfortable and breathable. Mars Pique, a polyester, adds easy care: wrinkle-free.', 'note' => '26 shades on our fabric card', 'side' => 'r', 'a' => 0.27, 'b' => 0.39 ),
				array( 'no' => '03 · Your logo', 'h' => 'Stitched from', 'em' => 'your artwork.', 'p' => 'We coordinate logo application based on the approved artwork and the selected garment.', 'side' => 'l', 'a' => 0.41, 'b' => 0.5 ),
				array( 'no' => '04 · Sizes', 'h' => 'S to', 'em' => 'XXXL.', 'p' => 'Solid polos for employee teams and customer-facing roles, in six sizes.', 'side' => 'r', 'a' => 0.52, 'b' => 0.72 ),
			),
		) );
		$this->close();
	}

	protected function render() {
		$s     = $this->get_settings_for_display();
		$items = (array) $s['items'];
		?>
		<section id="tf" class="tt" aria-label="<?php echo esc_attr( wp_strip_all_tags( str_replace( "\n", ' ', $s['title'] ) . ' ' . $s['title_em'] ) ); ?>" data-tt="rail" data-smooth="<?php echo esc_attr( teamtees_lerp( self::size( $s, 'smooth', 66 ) ) ); ?>" data-shirt="<?php echo esc_url( self::url( $s, 'shirt' ) ); ?>" data-video="<?php echo esc_url( self::url( $s, 'video' ) ); ?>">
			<div id="tffilm" style="--tt-film:<?php echo esc_attr( (int) self::size( $s, 'len', 560 ) ); ?>"><div id="tfstick"><canvas id="tfgl" aria-hidden="true"></canvas><div class="tfvig"></div>
				<div id="tfui">
					<div class="tfprog"><i id="tfpg"></i></div>
					<div class="tfhero" id="tfhero"><h2><?php echo self::ml( $s['title'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?> <em><?php echo esc_html( $s['title_em'] ); ?></em></h2><p><?php echo esc_html( $s['text'] ); ?></p>
						<div class="tfcta"><?php if ( $s['b1'] ) : ?><a class="tfbtn" href="<?php echo esc_url( self::link( $s['b1_link'] ) ); ?>"><?php echo esc_html( $s['b1'] ); ?></a><?php endif; ?><?php if ( $s['b2'] ) : ?><a class="tfbtn g" href="<?php echo esc_url( self::link( $s['b2_link'] ) ); ?>"><?php echo esc_html( $s['b2'] ); ?></a><?php endif; ?></div></div>
					<?php foreach ( $items as $it ) : ?>
						<div class="tfch <?php echo 'r' === $it['side'] ? 'r' : 'l'; ?>" data-a="<?php echo esc_attr( (float) $it['a'] ); ?>" data-b="<?php echo esc_attr( (float) $it['b'] ); ?>"><span class="no tfm"><?php echo esc_html( $it['no'] ); ?></span><h2><?php echo esc_html( $it['h'] ); ?> <em><?php echo esc_html( $it['em'] ); ?></em></h2><p><?php echo esc_html( $it['p'] ); ?></p><?php if ( $it['note'] ) : ?><p class="tfm" style="color:var(--sh)"><?php echo esc_html( $it['note'] ); ?></p><?php endif; ?></div>
					<?php endforeach; ?>
					<div class="tfrail tfm"><?php foreach ( $items as $i => $it ) : ?><span><?php echo esc_html( str_pad( (string) ( $i + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span><?php endforeach; ?></div>
					<div class="tfshade tfm" id="tfshade"><i></i><span id="tfshn">12 Navy</span></div>
					<div class="tfhint tfm" id="tfhint"><i></i><?php echo esc_html( $s['hint'] ); ?></div>
				</div></div></div></section>
		<?php
	}
}
