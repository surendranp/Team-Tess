<?php
/**
 * Shade card: hover tries a colour on the polo, tap shortlists it into the quote form.
 *
 * @package TeamTees
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Repeater;

class TeamTees_Shades_Widget extends TeamTees_Base_Widget {

	const SW    = array( '#1237b5', '#181818', '#014157', '#77a81d', '#f7c311', '#c6afd6', '#074431', '#90c6dd', '#073e2d', '#039dd4', '#efefef', '#f4b8c6', '#3d3c3d', '#cd111a', '#601622', '#15233e', '#5d3582', '#047b8c', '#b8b8b8', '#b59c7a', '#53becb', '#e8dc59', '#f16420', '#ee6b99', '#4c2f1d', '#d7c4ac' );
	const NAMES = array( 'Electric Blue', 'Black', 'Dark Teal', 'Parrot Green', 'Golden Yellow', 'Lilac', 'Emerald Green', 'Light Blue', 'Bottle Green', 'Bright Blue', 'White', 'Dusty Pink', 'Dark Grey', 'Red', 'Maroon', 'Navy Blue', 'Purple', 'Teal', 'Light Grey', 'Khaki Tan', 'Aqua', 'Lemon Yellow', 'Orange', 'Bright Pink', 'Brown', 'Sandal' );

	public function get_name() {
		return 'tt_shades';
	}

	public function get_title() {
		return esc_html__( 'TT Shade Card', 'teamtees' );
	}

	public function get_icon() {
		return 'eicon-paint-brush';
	}

	protected function register_controls() {
		$this->open( 'content', esc_html__( 'Content', 'teamtees' ) );
		$this->shd_controls( '04', '· Shade card', '26 shades, numbered as on our colour chart' );
		$this->title_controls( '26 shades.', 'Pick yours.' );
		$this->field( 'lead', esc_html__( 'Intro', 'teamtees' ), 'Tap the polos you like to shortlist them. Your picks go straight into the quote form.', 'textarea' );
		$this->field( 'empty', esc_html__( 'Text before anything is picked', 'teamtees' ), 'Tap shades to shortlist' );
		$this->add_control( 'cols', array(
			'label'   => esc_html__( 'Polos per row (desktop)', 'teamtees' ),
			'type'    => Controls_Manager::SELECT,
			'default' => '5',
			'options' => array( '4' => '4', '5' => '5', '6' => '6', '7' => '7' ),
		) );
		$this->field( 'btn', esc_html__( 'Button text', 'teamtees' ), 'Add to quote' );
		$this->field( 'btn_link', esc_html__( 'Button link', 'teamtees' ), '#quote' );
		$this->close();

		$this->open( 'shades_s', esc_html__( 'Shades', 'teamtees' ) );
		$r = new Repeater();
		$r->add_control( 'color', array( 'label' => esc_html__( 'Colour', 'teamtees' ), 'type' => Controls_Manager::COLOR, 'default' => '#3a3848' ) );
		$r->add_control( 'image', array( 'label' => esc_html__( 'Polo photo (optional)', 'teamtees' ), 'type' => Controls_Manager::MEDIA, 'description' => esc_html__( 'Leave empty to use the built-in photo for this colour name, or a drawn polo in the colour above.', 'teamtees' ) ) );
		$r->add_control( 'name', array( 'label' => esc_html__( 'Name', 'teamtees' ), 'type' => Controls_Manager::TEXT, 'default' => 'Shade' ) );
		$def = array();
		foreach ( self::SW as $i => $c ) {
			$def[] = array( 'color' => $c, 'name' => self::NAMES[ $i ], 'image' => array( 'url' => self::polo( $i ) ) );
		}
		$this->add_control( 'shades', array( 'type' => Controls_Manager::REPEATER, 'fields' => $r->get_controls(), 'default' => $def, 'title_field' => '<span style="display:inline-block;width:12px;height:12px;border-radius:50%;background:{{ color }};vertical-align:middle"></span> {{{ name }}}' ) );
		$this->close();
		$this->style_controls( '#shades', '#shades .h2x', '#shades .lead' );
		$this->spacing_controls( '#shades' );
	}

	/** Bundled photo for chart colour index $i (0-based). */
	public static function polo( $i ) {
		return self::asset( 'polos/polo-' . str_pad( (string) ( $i + 1 ), 2, '0', STR_PAD_LEFT ) . '.webp' );
	}

	protected function render() {
		$s     = $this->get_settings_for_display();
		$items = array();
		foreach ( (array) $s['shades'] as $it ) {
			$c = sanitize_hex_color( $it['color'] );
			if ( $c ) {
				$nm  = wp_strip_all_tags( $it['name'] );
				$img = ! empty( $it['image']['url'] ) ? $it['image']['url'] : '';
				if ( ! $img ) {
					$k = array_search( strtolower( trim( $nm ) ), array_map( 'strtolower', self::NAMES ), true );
					$img = false !== $k ? self::polo( $k ) : '';
				}
				$items[] = array( $c, $nm, $img );
			}
		}
		if ( ! $items ) {
			foreach ( self::SW as $k => $c ) {
				$items[] = array( $c, self::NAMES[ $k ], self::polo( $k ) );
			}
		}
		$cols = in_array( (string) $s['cols'], array( '4', '5', '6', '7' ), true ) ? $s['cols'] : '5';
		?>
		<section id="shades" class="sec tt tt-chart" aria-labelledby="shh" data-tt="shades" style="--sc-cols:<?php echo esc_attr( $cols ); ?>">
			<svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false"><defs>
				<linearGradient id="sc-sh" x1="0" x2="1"><stop offset="0" stop-color="#000" stop-opacity=".28"/><stop offset=".28" stop-color="#000" stop-opacity="0"/><stop offset=".62" stop-color="#fff" stop-opacity=".07"/><stop offset="1" stop-color="#000" stop-opacity=".26"/></linearGradient>
				<linearGradient id="sc-v" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#fff" stop-opacity=".1"/><stop offset=".5" stop-color="#fff" stop-opacity="0"/><stop offset="1" stop-color="#000" stop-opacity=".18"/></linearGradient>
				<symbol id="sc-polo" viewBox="0 0 300 300">
					<path d="M104 38 L62 54 L18 98 L46 140 L76 122 L76 272 Q150 284 224 272 L224 122 L254 140 L282 98 L238 54 L196 38 Q150 62 104 38 Z" fill="currentColor"/>
					<path d="M104 38 L62 54 L18 98 L46 140 L76 122 L76 272 Q150 284 224 272 L224 122 L254 140 L282 98 L238 54 L196 38 Q150 62 104 38 Z" fill="url(#sc-sh)"/>
					<path d="M104 38 L62 54 L18 98 L46 140 L76 122 L76 272 Q150 284 224 272 L224 122 L254 140 L282 98 L238 54 L196 38 Q150 62 104 38 Z" fill="url(#sc-v)" stroke="#000" stroke-opacity=".16" stroke-width="1.5"/>
					<path d="M18 98 L46 140 L53 135 L25 93 Z M282 98 L254 140 L247 135 L275 93 Z" fill="#000" fill-opacity=".2"/>
					<path d="M110 32 Q150 48 190 32 L186 24 Q150 38 114 24 Z" fill="currentColor"/><path d="M110 32 Q150 48 190 32 L186 24 Q150 38 114 24 Z" fill="#000" fill-opacity=".22"/>
					<path d="M110 32 L150 64 L128 86 L97 44 Z M190 32 L150 64 L172 86 L203 44 Z" fill="currentColor" stroke="#000" stroke-opacity=".22" stroke-width="1.5"/>
					<path d="M110 32 L150 64 L128 86 L97 44 Z" fill="#000" fill-opacity=".1"/><path d="M190 32 L150 64 L172 86 L203 44 Z" fill="#000" fill-opacity=".04"/>
					<rect x="142" y="62" width="16" height="60" rx="2" fill="#000" fill-opacity=".1" stroke="#000" stroke-opacity=".14"/>
					<circle cx="150" cy="80" r="3.2" fill="#fff" fill-opacity=".75" stroke="#000" stroke-opacity=".2"/><circle cx="150" cy="102" r="3.2" fill="#fff" fill-opacity=".75" stroke="#000" stroke-opacity=".2"/>
					<rect x="140" y="30" width="20" height="9" rx="1.5" fill="#1d1d1d" fill-opacity=".8"/>
				</symbol>
			</defs></svg>
			<?php $this->shd( $s ); ?>
			<div class="sc-head">
				<h2 class="h2x rv" id="shh"><?php echo $this->title_html( $s, 'o', true ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>
				<p class="lead"><?php echo esc_html( $s['lead'] ); ?></p>
			</div>
			<ul class="sc-grid" role="list">
				<?php foreach ( $items as $k => $it ) : $n = str_pad( (string) ( $k + 1 ), 2, '0', STR_PAD_LEFT ); ?>
					<li><button type="button" class="sc-card" aria-pressed="false" data-n="<?php echo esc_attr( $n ); ?>" data-name="<?php echo esc_attr( $it[1] ); ?>" style="--c:<?php echo esc_attr( $it[0] ); ?>">
						<span class="sc-top"><b><?php echo esc_html( $n ); ?></b><span><?php echo esc_html( $it[1] ); ?></span></span>
						<?php if ( $it[2] ) : ?><img class="sc-polo sc-img" src="<?php echo esc_url( $it[2] ); ?>" alt="<?php echo esc_attr( $it[1] . ' polo T-shirt' ); ?>" width="360" height="360" loading="lazy" decoding="async"><?php else : ?><svg class="sc-polo" viewBox="0 0 300 300" aria-hidden="true"><use href="#sc-polo"/></svg><?php endif; ?>
						<i class="sc-tick" aria-hidden="true"></i>
						<span class="screen-reader-text"><?php esc_html_e( 'Shortlist', 'teamtees' ); ?></span>
					</button></li>
				<?php endforeach; ?>
			</ul>
			<div class="sc-bar" aria-live="polite">
				<span class="tag" id="pkl" data-empty="<?php echo esc_attr( $s['empty'] ); ?>"><?php echo esc_html( $s['empty'] ); ?></span>
				<div id="pk"></div>
				<?php if ( $s['btn'] ) : ?><a class="btn y" href="<?php echo esc_url( self::link( $s['btn_link'] ) ); ?>" id="pkb"><?php echo esc_html( $s['btn'] ); ?></a><?php endif; ?>
			</div>
		</section>
		<?php
	}
}
