<?php
/**
 * Industries: tall panels that expand one at a time.
 *
 * @package TeamTees
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Repeater;

class TeamTees_Industries_Widget extends TeamTees_Base_Widget {

	/** Built-in line icons (inner SVG). */
	public static function icons() {
		return array(
			'car'      => '<path d="M3 13l2-5a2 2 0 0 1 2-1h10a2 2 0 0 1 2 1l2 5v5h-3v-2H6v2H3z"/><circle cx="7.5" cy="13.5" r="1"/><circle cx="16.5" cy="13.5" r="1"/>',
			'factory'  => '<path d="M3 20V9l6 4V9l6 4V5h3v15z"/>',
			'office'   => '<path d="M5 21V4h9v17M14 9h5v12M8 8h3M8 12h3M8 16h3M3 21h18"/>',
			'bank'     => '<path d="M3 10l9-6 9 6M5 10v8M9 10v8M15 10v8M19 10v8M3 20h18"/>',
			'hotel'    => '<path d="M3 18V7M3 14h18v4M21 14v-2a3 3 0 0 0-3-3h-7v5"/>',
			'facility' => '<circle cx="12" cy="12" r="3"/><path d="M12 3v3M12 18v3M3 12h3M18 12h3M5.6 5.6l2.1 2.1M16.3 16.3l2.1 2.1M18.4 5.6l-2.1 2.1M7.7 16.3l-2.1 2.1"/>',
			'school'   => '<path d="M2 9l10-5 10 5-10 5zM6 11.5V16c0 1.5 3 3 6 3s6-1.5 6-3v-4.5"/>',
			'gym'      => '<path d="M6 7v10M3 9v6M18 7v10M21 9v6M6 12h12"/>',
			'retail'   => '<path d="M5 8h14l-1 12H6zM9 8a3 3 0 0 1 6 0"/>',
			'it'       => '<rect x="3" y="4" width="18" height="12" rx="2"/><path d="M8 20h8M12 16v4"/>',
			'event'    => '<path d="M12 3l2.6 5.5 6 .8-4.4 4.2 1.1 6-5.3-2.9-5.3 2.9 1.1-6L3.4 9.3l6-.8z"/>',
			'health'   => '<path d="M12 7v10M7 12h10"/><rect x="3" y="3" width="18" height="18" rx="5"/>',
		);
	}

	/** Default photos (Unsplash License, free to use). Saved to the Media Library by TeamTees Setup. */
	public static function photos() {
		$ids = array(
			'car'      => '1761738217531-44a249d1dc87',
			'factory'  => '1742535035779-089b7d31cb4d',
			'office'   => '1758518731296-20e24e58846f',
			'bank'     => '1764983255241-3768b4df0c57',
			'hotel'    => '1758448500688-3ababa93fd67',
			'facility' => '1686178827149-6d55c72d81df',
			'school'   => '1522661067900-ab829854a57f',
			'gym'      => '1751394220229-9a23c9ed6a75',
			'retail'   => '1759630752910-c4f9f628cf88',
			'it'       => '1560264280-88b68371db39',
			'event'    => '1760420940953-3958ad9f6287',
			'health'   => '1778151270757-f3793f65e2de',
		);
		$out = array();
		foreach ( $ids as $k => $id ) {
			$out[ $k ] = 'https://images.unsplash.com/photo-' . $id . '?fm=jpg&fit=crop&w=900&h=1200&q=70';
		}
		return $out;
	}

	public function get_name() {
		return 'tt_industries';
	}

	public function get_title() {
		return esc_html__( 'TT Industries Panels', 'teamtees' );
	}

	public function get_icon() {
		return 'eicon-column';
	}

	protected function register_controls() {
		$this->open( 'content', esc_html__( 'Content', 'teamtees' ) );
		$this->shd_controls( '05', 'Industries', '12 sectors' );
		$this->title_controls( 'Teams we', 'outfit.' );
		$this->field( 'count_text', esc_html__( 'Text beside the count', 'teamtees' ), "sectors we supply,\nacross India", 'textarea' );
		$this->field( 'interval', esc_html__( 'Auto-advance every (ms)', 'teamtees' ), 3200, 'number' );
		$this->switcher( 'photos', esc_html__( 'Show photos in the panels', 'teamtees' ) );
		$this->slider( 'shade', esc_html__( 'Photo darkness (for readable text)', 'teamtees' ), 55, 0, 100 );
		$r = new Repeater();
		$r->add_control( 'name', array( 'label' => esc_html__( 'Industry', 'teamtees' ), 'type' => Controls_Manager::TEXT, 'default' => 'Industry', 'label_block' => true ) );
		$r->add_control( 'img', array( 'label' => esc_html__( 'Photo', 'teamtees' ), 'type' => Controls_Manager::MEDIA ) );
		$r->add_control( 'pos', array(
			'label'   => esc_html__( 'Photo focus', 'teamtees' ),
			'type'    => Controls_Manager::SELECT,
			'default' => 'center',
			'options' => array( 'center' => 'Center', 'top' => 'Top', 'bottom' => 'Bottom', 'left' => 'Left', 'right' => 'Right' ),
		) );
		$r->add_control( 'icon', array( 'label' => esc_html__( 'Icon', 'teamtees' ), 'type' => Controls_Manager::SELECT, 'default' => 'office', 'options' => array_combine( array_keys( self::icons() ), array_map( 'ucfirst', array_keys( self::icons() ) ) ) ) );
		$def = array();
		foreach ( array(
			'car'      => 'Automobile manufacturers, dealerships and service centres',
			'factory'  => 'Manufacturing and industrial companies',
			'office'   => 'Corporate offices and business organisations',
			'bank'     => 'Banks and financial institutions',
			'hotel'    => 'Hotels and resorts',
			'facility' => 'Facility-management providers',
			'school'   => 'Schools and colleges',
			'gym'      => 'Gyms, clubs and organised teams',
			'retail'   => 'Retail businesses',
			'it'       => 'IT and technology companies',
			'event'    => 'Event organisers',
			'health'   => 'Healthcare and hospitals',
		) as $ic => $n ) {
			$ph    = self::photos();
			$def[] = array( 'name' => $n, 'icon' => $ic, 'img' => array( 'url' => $ph[ $ic ], 'id' => '' ) );
		}
		$this->add_control( 'items', array( 'label' => esc_html__( 'Industries', 'teamtees' ), 'type' => Controls_Manager::REPEATER, 'fields' => $r->get_controls(), 'default' => $def, 'title_field' => '{{{ name }}}' ) );
		$this->close();
		$this->style_controls( '#proj', '#proj .h2x' );
		$this->spacing_controls( '#proj' );
	}

	protected function render() {
		$s      = $this->get_settings_for_display();
		$items  = (array) $s['items'];
		$icons  = self::icons();
		$photos = 'yes' === $s['photos'];
		$shade  = max( 0, min( 100, self::size( $s, 'shade', 55 ) ) ) / 100;
		?>
		<section id="proj" class="sec tt" aria-labelledby="prh" data-tt="industries"<?php echo $photos ? ' style="--ir-shade:' . esc_attr( $shade ) . '"' : ''; ?> data-interval="<?php echo esc_attr( (int) $s['interval'] ); ?>">
			<?php $this->shd( $s ); ?>
			<div class="pj-h"><h2 id="prh" class="h2x"><?php echo $this->title_html( $s, 'o' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2><p class="pj-n"><b><?php echo esc_html( count( $items ) ); ?></b><span><?php echo self::ml( $s['count_text'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span></p></div>
			<ul class="ilist" id="ig">
				<?php foreach ( $items as $i => $it ) : ?>
					<?php
					$u = ( $photos && ! empty( $it['img']['url'] ) ) ? $it['img']['url'] : '';
					if ( $u && function_exists( 'teamtees_local_photo' ) ) {
						$u = teamtees_local_photo( $u );
					}
					$pos = in_array( $it['pos'], array( 'center', 'top', 'bottom', 'left', 'right' ), true ) ? $it['pos'] : 'center';
					?>
					<li class="ir<?php echo $u ? ' has-img' : ''; ?>"><?php if ( $u ) : ?><img class="ir-bg" src="<?php echo esc_url( $u ); ?>" alt="" loading="lazy" decoding="async" style="object-position:<?php echo esc_attr( $pos ); ?>"><?php endif; ?><small><?php echo esc_html( str_pad( (string) ( $i + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></small><i class="ic"><svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><?php echo isset( $icons[ $it['icon'] ] ) ? $icons[ $it['icon'] ] : $icons['office']; // phpcs:ignore WordPress.Security.EscapeOutput -- fixed markup. ?></svg></i><span><?php echo esc_html( $it['name'] ); ?></span></li>
				<?php endforeach; ?>
			</ul>
		</section>
		<?php
	}
}
