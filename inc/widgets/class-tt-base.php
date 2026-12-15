<?php
/**
 * Shared base for the TeamTees section widgets: category, assets and control helpers.
 *
 * @package TeamTees
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Widget_Base;

abstract class TeamTees_Base_Widget extends Widget_Base {

	public function get_categories() {
		return array( 'teamtees' );
	}

	public function get_style_depends() {
		return array( 'teamtees-fonts', 'teamtees-sections' );
	}

	public function get_script_depends() {
		return array( 'teamtees-sections' );
	}

	public function get_keywords() {
		return array( 'teamtees', 'section', 'polo' );
	}

	/** Media URL inside the theme. */
	public static function asset( $file ) {
		return TEAMTEES_URI . '/assets/media/' . $file;
	}

	protected function open( $id, $label, $tab = Controls_Manager::TAB_CONTENT ) {
		$this->start_controls_section( $id, array( 'label' => $label, 'tab' => $tab ) );
	}

	protected function close() {
		$this->end_controls_section();
	}

	/**
	 * Text-like control. $type: text | textarea | wysiwyg | number.
	 */
	protected function field( $id, $label, $default = '', $type = 'text', $extra = array() ) {
		$map = array(
			'text'     => Controls_Manager::TEXT,
			'textarea' => Controls_Manager::TEXTAREA,
			'wysiwyg'  => Controls_Manager::WYSIWYG,
			'number'   => Controls_Manager::NUMBER,
		);
		$args = array(
			'label'       => $label,
			'type'        => $map[ $type ],
			'default'     => $default,
			'label_block' => 'number' !== $type,
		);
		if ( 'number' !== $type ) {
			$args['dynamic'] = array( 'active' => true );
		}
		$this->add_control( $id, array_merge( $args, $extra ) );
	}

	protected function image( $id, $label, $file, $video = false, $extra = array() ) {
		$this->add_control( $id, array_merge( array(
			'label'       => $label,
			'type'        => Controls_Manager::MEDIA,
			'media_types' => $video ? array( 'video' ) : array( 'image' ),
			'default'     => array( 'url' => self::asset( $file ) ),
		), $extra ) );
	}

	protected function slider( $id, $label, $default, $min, $max, $step = 1, $desc = '' ) {
		$this->add_control( $id, array(
			'label'       => $label,
			'type'        => Controls_Manager::SLIDER,
			'range'       => array( 'px' => array( 'min' => $min, 'max' => $max, 'step' => $step ) ),
			'default'     => array( 'size' => $default, 'unit' => 'px' ),
			'description' => $desc,
		) );
	}

	public static function size( $s, $key, $default ) {
		return ( isset( $s[ $key ]['size'] ) && '' !== $s[ $key ]['size'] ) ? (float) $s[ $key ]['size'] : (float) $default;
	}

	protected function switcher( $id, $label, $default = 'yes', $extra = array() ) {
		$this->add_control( $id, array_merge( array(
			'label'        => $label,
			'type'         => Controls_Manager::SWITCHER,
			'default'      => $default,
			'return_value' => 'yes',
		), $extra ) );
	}

	/** The small section header: "[01] Label ............ right note". */
	protected function shd_controls( $num, $label, $right ) {
		$this->field( 'shd_num', esc_html__( 'Section number', 'teamtees' ), $num );
		$this->field( 'shd_label', esc_html__( 'Section label', 'teamtees' ), $label );
		$this->field( 'shd_right', esc_html__( 'Right-hand note', 'teamtees' ), $right );
	}

	protected function shd( $s ) {
		printf(
			'<div class="shd tag"><span><b>%s</b> %s</span><span>%s</span></div>',
			esc_html( $s['shd_num'] ),
			esc_html( $s['shd_label'] ),
			esc_html( $s['shd_right'] )
		);
	}

	/** Two-part heading controls: plain words + highlighted words. */
	protected function title_controls( $a, $b ) {
		$this->field( 'title', esc_html__( 'Heading', 'teamtees' ), $a );
		$this->field( 'title_hl', esc_html__( 'Heading (highlighted part)', 'teamtees' ), $b );
	}

	protected function title_html( $s, $class = 'g', $br = false, $space = false ) {
		$out = esc_html( $s['title'] );
		if ( '' !== trim( (string) $s['title_hl'] ) ) {
			$out .= $br ? ( $space ? '<br> ' : '<br>' ) : ' ';
			$out .= '<span class="' . esc_attr( $class ) . '">' . esc_html( $s['title_hl'] ) . '</span>';
		}
		return $out;
	}

	/** Colour scheme select for the general sections. */
	protected function scheme_control( $default = 'cream' ) {
		$this->add_control( 'scheme', array(
			'label'   => esc_html__( 'Colour scheme', 'teamtees' ),
			'type'    => Controls_Manager::SELECT,
			'default' => $default,
			'options' => array(
				'cream'  => esc_html__( 'Cream', 'teamtees' ),
				'sand'   => esc_html__( 'Sand', 'teamtees' ),
				'white'  => esc_html__( 'Off-white', 'teamtees' ),
				'dark'   => esc_html__( 'Navy (dark)', 'teamtees' ),
				'blue'   => esc_html__( 'Blue', 'teamtees' ),
				'yellow' => esc_html__( 'Yellow', 'teamtees' ),
			),
		) );
	}

	public static function scheme( $s ) {
		$ok = array( 'cream', 'sand', 'white', 'dark', 'blue', 'yellow' );
		return 'tt-s-' . ( in_array( $s['scheme'], $ok, true ) ? $s['scheme'] : 'cream' );
	}

	/** Buttons pair. */
	protected function buttons_controls( $b1 = '', $l1 = '', $b2 = '', $l2 = '' ) {
		$this->field( 'b1', esc_html__( 'Button 1 text', 'teamtees' ), $b1 );
		$this->field( 'b1_link', esc_html__( 'Button 1 link', 'teamtees' ), $l1 );
		$this->field( 'b2', esc_html__( 'Button 2 text', 'teamtees' ), $b2 );
		$this->field( 'b2_link', esc_html__( 'Button 2 link', 'teamtees' ), $l2 );
	}

	protected function buttons( $s ) {
		if ( ! $s['b1'] && ! $s['b2'] ) {
			return;
		}
		echo '<div class="cta">';
		if ( $s['b1'] ) {
			echo '<a class="btn y" href="' . esc_url( self::link( $s['b1_link'] ) ) . '">' . esc_html( $s['b1'] ) . '</a>';
		}
		if ( $s['b2'] ) {
			echo '<a class="btn ghost" href="' . esc_url( self::link( $s['b2_link'] ) ) . '">' . esc_html( $s['b2'] ) . '</a>';
		}
		echo '</div>';
	}

	/** "{quote}" = the site's quote form, "{contact}" etc = TeamTees page URLs. */
	public static function link( $l ) {
		$l = (string) $l;
		if ( '{quote}' === $l && function_exists( 'teamtees_quote_url' ) ) {
			return teamtees_quote_url();
		}
		if ( preg_match( '/^\{(\w+)\}(.*)$/', $l, $m ) ) {
			$pages = (array) get_option( 'teamtees_pages', array() );
			if ( ! empty( $pages[ $m[1] ] ) ) {
				return get_permalink( $pages[ $m[1] ] ) . $m[2];
			}
			return home_url( '/' . $m[2] );
		}
		return $l;
	}

	/** Multi-line text: escaped, line breaks kept. */
	public static function ml( $text ) {
		return nl2br( esc_html( (string) $text ), false );
	}

	public static function url( $s, $key ) {
		return ! empty( $s[ $key ]['url'] ) ? $s[ $key ]['url'] : '';
	}

	/**
	 * Style tab: background, heading and body colours + typography.
	 *
	 * @param string $root    Selector of the section root (inside {{WRAPPER}}).
	 * @param string $heading Selector of the main heading.
	 * @param string $text    Selector of body copy.
	 */
	protected function style_controls( $root, $heading, $text = '' ) {
		$this->open( 'tt_style', esc_html__( 'Colours & type', 'teamtees' ), Controls_Manager::TAB_STYLE );
		$this->add_control( 'tt_bg', array(
			'label'     => esc_html__( 'Section background', 'teamtees' ),
			'type'      => Controls_Manager::COLOR,
			'selectors' => array( '{{WRAPPER}} ' . $root => 'background-color: {{VALUE}};' ),
		) );
		$this->add_control( 'tt_h_color', array(
			'label'     => esc_html__( 'Heading colour', 'teamtees' ),
			'type'      => Controls_Manager::COLOR,
			'selectors' => array( '{{WRAPPER}} ' . $heading => 'color: {{VALUE}};' ),
		) );
		$this->add_group_control( Group_Control_Typography::get_type(), array(
			'name'     => 'tt_h_type',
			'label'    => esc_html__( 'Heading typography', 'teamtees' ),
			'selector' => '{{WRAPPER}} ' . $heading,
		) );
		if ( $text ) {
			$this->add_control( 'tt_t_color', array(
				'label'     => esc_html__( 'Text colour', 'teamtees' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} ' . $text => 'color: {{VALUE}};' ),
			) );
			$this->add_group_control( Group_Control_Typography::get_type(), array(
				'name'     => 'tt_t_type',
				'label'    => esc_html__( 'Text typography', 'teamtees' ),
				'selector' => '{{WRAPPER}} ' . $text,
			) );
		}
		$this->close();
	}

	/**
	 * Style tab > "Section spacing": top and bottom padding, per device (desktop / tablet / mobile).
	 * Empty = the site-wide spacing from Appearance > Customize > TeamTees.
	 *
	 * @param string $root Selector of the section inside {{WRAPPER}}.
	 */
	protected function spacing_controls( $root ) {
		$this->open( 'tt_spacing', esc_html__( 'Section spacing', 'teamtees' ), Controls_Manager::TAB_STYLE );
		$this->add_control( 'tt_spacing_note', array(
			'type'            => Controls_Manager::RAW_HTML,
			'raw'             => esc_html__( 'Leave empty to use the site-wide spacing (Appearance > Customize > TeamTees > Section spacing). Use the device icons to set desktop, tablet and mobile separately.', 'teamtees' ),
			'content_classes' => 'elementor-descriptor',
		) );
		$range = array(
			'px' => array( 'min' => 0, 'max' => 300, 'step' => 2 ),
			'vh' => array( 'min' => 0, 'max' => 40, 'step' => 1 ),
			'em' => array( 'min' => 0, 'max' => 20, 'step' => .25 ),
		);
		foreach ( array( 'top' => esc_html__( 'Space at the top', 'teamtees' ), 'bottom' => esc_html__( 'Space at the bottom', 'teamtees' ) ) as $side => $label ) {
			$this->add_responsive_control( 'tt_pad_' . $side, array(
				'label'      => $label,
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'vh', 'em' ),
				'range'      => $range,
				'selectors'  => array( '{{WRAPPER}} ' . $root => 'padding-' . $side . ': {{SIZE}}{{UNIT}} !important;' ),
			) );
		}
		$this->close();
	}

	/** Lines "Label: value" -> array of [label, value]. */
	public static function pairs( $text ) {
		$out = array();
		foreach ( preg_split( '/\r\n|\r|\n/', (string) $text ) as $line ) {
			$line = trim( $line );
			if ( '' === $line ) {
				continue;
			}
			$p     = array_map( 'trim', explode( ':', $line, 2 ) );
			$out[] = array( $p[0], isset( $p[1] ) ? $p[1] : '' );
		}
		return $out;
	}

	public static function csv( $text ) {
		// Commas inside numbers (2,500) do not split.
		return array_values( array_filter( array_map( 'trim', preg_split( '/,(?!\d{3}\b)/', (string) $text ) ), 'strlen' ) );
	}
}
