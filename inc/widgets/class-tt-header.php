<?php
/**
 * Fixed site header: logo, menu links and the quote button.
 *
 * @package TeamTees
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Repeater;

class TeamTees_Header_Widget extends TeamTees_Base_Widget {

	public function get_name() {
		return 'tt_header';
	}

	public function get_title() {
		return esc_html__( 'TT Header', 'teamtees' );
	}

	public function get_icon() {
		return 'eicon-header';
	}

	protected function register_controls() {
		$this->open( 'logo', esc_html__( 'Logo', 'teamtees' ) );
		$this->add_control( 'logo_img', array(
			'label'       => esc_html__( 'Logo image (optional)', 'teamtees' ),
			'description' => esc_html__( 'Remove the image to use the text badge below.', 'teamtees' ),
			'type'        => Controls_Manager::MEDIA,
			'default'     => array( 'url' => self::asset( 'logo.png' ) ),
		) );
		$this->field( 'logo_1', esc_html__( 'Badge line 1', 'teamtees' ), 'Team' );
		$this->field( 'logo_2', esc_html__( 'Badge line 2', 'teamtees' ), 'Tees' );
		$this->close();

		$this->open( 'menu', esc_html__( 'Menu', 'teamtees' ) );
		$this->switcher( 'use_wp_menu', esc_html__( 'Use WordPress menu (Primary)', 'teamtees' ), '' );
		$r = new Repeater();
		$r->add_control( 'label', array( 'label' => esc_html__( 'Label', 'teamtees' ), 'type' => Controls_Manager::TEXT, 'default' => 'Link' ) );
		$r->add_control( 'link', array( 'label' => esc_html__( 'Link', 'teamtees' ), 'type' => Controls_Manager::TEXT, 'default' => '#' ) );
		$items = array();
		foreach ( array( 'Supply' => '#fam', 'Shades' => '#shades', 'Industries' => '#proj', 'Process' => '#proc', 'FAQ' => '#faq' ) as $l => $u ) {
			$items[] = array( 'label' => $l, 'link' => $u );
		}
		$this->add_control( 'items', array(
			'label'       => esc_html__( 'Links', 'teamtees' ),
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $r->get_controls(),
			'default'     => $items,
			'title_field' => '{{{ label }}}',
			'condition'   => array( 'use_wp_menu!' => 'yes' ),
		) );
		$this->field( 'cta', esc_html__( 'Button text', 'teamtees' ), 'Get a quote' );
		$this->field( 'cta_link', esc_html__( 'Button link', 'teamtees' ), '#quote' );
		$this->close();

		$this->open( 'tt_style', esc_html__( 'Colours', 'teamtees' ), Controls_Manager::TAB_STYLE );
		$this->add_control( 'link_color', array(
			'label'     => esc_html__( 'Link colour', 'teamtees' ),
			'type'      => Controls_Manager::COLOR,
			'selectors' => array( '{{WRAPPER}} #hd' => 'color: {{VALUE}};' ),
		) );
		$this->add_control( 'solid_bg', array(
			'label'     => esc_html__( 'Background after scrolling', 'teamtees' ),
			'type'      => Controls_Manager::COLOR,
			'selectors' => array( '{{WRAPPER}} #hd.solid' => 'background: {{VALUE}};' ),
		) );
		$this->close();
	}

	protected function render() {
		$s     = $this->get_settings_for_display();
		$links = array();
		if ( 'yes' === $s['use_wp_menu'] ) {
			$locs = get_nav_menu_locations();
			if ( ! empty( $locs['primary'] ) ) {
				foreach ( (array) wp_get_nav_menu_items( $locs['primary'] ) as $item ) {
					if ( empty( $item->menu_item_parent ) ) {
						$links[] = array( 'label' => $item->title, 'link' => $item->url );
					}
				}
			}
		} else {
			$links = (array) $s['items'];
		}
		$logo = self::url( $s, 'logo_img' );
		?>
		<header id="hd" class="tt" data-tt="header">
			<a class="logo<?php echo $logo ? ' logo-img' : ''; ?>" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) . ' home' ); ?>">
				<?php if ( $logo ) : ?>
					<img src="<?php echo esc_url( $logo ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" width="51" height="48">
				<?php else : ?>
					<?php echo esc_html( $s['logo_1'] ); ?><br><?php echo esc_html( $s['logo_2'] ); ?>
				<?php endif; ?>
			</a>
			<nav aria-label="<?php esc_attr_e( 'Primary', 'teamtees' ); ?>">
				<?php foreach ( $links as $l ) : ?>
					<a href="<?php echo esc_url( self::link( $l['link'] ) ); ?>"><?php echo esc_html( $l['label'] ); ?></a>
				<?php endforeach; ?>
				<?php if ( $s['cta'] ) : ?>
					<a class="btn y" href="<?php echo esc_url( self::link( $s['cta_link'] ) ); ?>"><?php echo esc_html( $s['cta'] ); ?></a>
				<?php endif; ?>
			</nav>
		</header>
		<?php
	}
}
