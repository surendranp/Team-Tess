<?php
/**
 * Closing banner: a rounded video window that opens to full screen as you arrive.
 *
 * @package TeamTees
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;

class TeamTees_Video_Cta_Widget extends TeamTees_Base_Widget {

	public function get_name() {
		return 'tt_video_cta';
	}

	public function get_title() {
		return esc_html__( 'TT Video Banner', 'teamtees' );
	}

	public function get_icon() {
		return 'eicon-video-camera';
	}

	protected function register_controls() {
		$this->open( 'content', esc_html__( 'Content', 'teamtees' ) );
		$this->add_control( 'mode', array(
			'label'   => esc_html__( 'Background', 'teamtees' ),
			'type'    => Controls_Manager::SELECT,
			'default' => 'image',
			'options' => array( 'image' => esc_html__( 'Image', 'teamtees' ), 'video' => esc_html__( 'Video', 'teamtees' ) ),
		) );
		$this->image( 'bg_image', esc_html__( 'Background image', 'teamtees' ), 'cta-team.jpg' );
		$this->add_control( 'bg_pos', array(
			'label'     => esc_html__( 'Image focus point', 'teamtees' ),
			'type'      => Controls_Manager::SELECT,
			'default'   => '50% 40%',
			'options'   => array( '50% 40%' => 'Centre', '30% 40%' => 'Left', '70% 40%' => 'Right', '50% 15%' => 'Top', '50% 80%' => 'Bottom' ),
			'condition' => array( 'mode' => 'image' ),
		) );
		$this->image( 'video', esc_html__( 'Video (MP4)', 'teamtees' ), 'polo-run.mp4', true, array( 'condition' => array( 'mode' => 'video' ) ) );
		$this->image( 'poster', esc_html__( 'Poster image', 'teamtees' ), 'cta-poster.jpg', false, array( 'condition' => array( 'mode' => 'video' ) ) );
		$this->field( 'loop_a', esc_html__( 'Loop from (seconds)', 'teamtees' ), 4.2, 'number', array( 'step' => 0.1, 'condition' => array( 'mode' => 'video' ) ) );
		$this->field( 'loop_b', esc_html__( 'Loop to (seconds, 0 = whole video)', 'teamtees' ), 7.6, 'number', array( 'step' => 0.1, 'condition' => array( 'mode' => 'video' ) ) );
		$this->slider( 'grow', esc_html__( 'Banner grows to (% of screen)', 'teamtees' ), 75, 50, 100, 1, esc_html__( '100 = full screen. Lower keeps a frame around the banner.', 'teamtees' ) );
		$this->field( 'video_alt', esc_html__( 'Image / video description (accessibility)', 'teamtees' ), 'Navy and white company-branded polo and crew-neck T-shirts on hangers and mannequins', 'textarea' );
		$this->field( 'tag', esc_html__( 'Small label', 'teamtees' ), '§ 07 · Ready' );
		$this->field( 'title', esc_html__( 'Heading (Enter = new line)', 'teamtees' ), "Ready when\nyour team is.", 'textarea' );
		$this->field( 'btn', esc_html__( 'Button text', 'teamtees' ), 'Get a quote' );
		$this->field( 'btn_link', esc_html__( 'Button link', 'teamtees' ), '#quote' );
		$this->close();
		$this->style_controls( '#cta', '#cta .vt h2' );
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		?>
		<?php $img = 'video' !== ( $s['mode'] ?? 'image' ); $grow = max( 50, min( 100, self::size( $s, 'grow', 75 ) ) ); $cg = round( ( 100 - $grow ) / 2, 2 ); ?>
		<section id="cta" class="tt<?php echo $img ? ' tt-cta-img' : ''; ?>" data-tt="cta" data-grow="<?php echo esc_attr( $grow ); ?>" style="--cg:<?php echo esc_attr( $cg ); ?>"<?php if ( ! $img ) : ?> data-video="<?php echo esc_url( self::url( $s, 'video' ) ); ?>" data-loop-a="<?php echo esc_attr( (float) $s['loop_a'] ); ?>" data-loop-b="<?php echo esc_attr( (float) $s['loop_b'] ); ?>"<?php endif; ?>><div id="vb"><?php if ( $img ) : ?><img id="hv2" src="<?php echo esc_url( self::url( $s, 'bg_image' ) ); ?>" alt="<?php echo esc_attr( $s['video_alt'] ); ?>" width="2000" height="1333" loading="lazy" decoding="async" style="object-position:<?php echo esc_attr( $s['bg_pos'] ?? '50% 40%' ); ?>"><?php else : ?><video id="hv2" muted playsinline loop preload="metadata" poster="<?php echo esc_url( self::url( $s, 'poster' ) ); ?>" aria-label="<?php echo esc_attr( $s['video_alt'] ); ?>"></video><?php endif; ?>
			<div class="vt"><span class="tag"><?php echo esc_html( $s['tag'] ); ?></span><h2><?php echo self::ml( $s['title'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2><?php if ( $s['btn'] ) : ?><a class="btn y" href="<?php echo esc_url( self::link( $s['btn_link'] ) ); ?>"><?php echo esc_html( $s['btn'] ); ?></a><?php endif; ?></div></div></section>
		<?php
	}
}
