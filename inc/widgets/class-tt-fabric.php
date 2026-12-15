<?php
/**
 * "Pick the fabric": two fabric posters and three order cards.
 *
 * @package TeamTees
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Repeater;

class TeamTees_Fabric_Widget extends TeamTees_Base_Widget {

	public function get_name() {
		return 'tt_fabric';
	}

	public function get_title() {
		return esc_html__( 'TT Fabrics + Order Info', 'teamtees' );
	}

	public function get_icon() {
		return 'eicon-gallery-grid';
	}

	protected function register_controls() {
		$this->open( 'content', esc_html__( 'Heading', 'teamtees' ) );
		$this->shd_controls( '03', 'Fabric and order', 'Two fabrics, one standard' );
		$this->title_controls( 'Pick the', 'fabric.' );
		$this->field( 'lead', esc_html__( 'Intro', 'teamtees' ), 'Two pique fabrics, one quality standard. Both are comfortable and breathable; Mars Pique adds easy care.', 'textarea' );
		$this->close();

		$this->open( 'fabrics_s', esc_html__( 'Fabrics', 'teamtees' ) );
		$r = new Repeater();
		$r->add_control( 'img', array( 'label' => esc_html__( 'Image', 'teamtees' ), 'type' => Controls_Manager::MEDIA ) );
		$r->add_control( 'alt', array( 'label' => esc_html__( 'Image description', 'teamtees' ), 'type' => Controls_Manager::TEXT, 'default' => '' ) );
		$r->add_control( 'tag', array( 'label' => esc_html__( 'Tag', 'teamtees' ), 'type' => Controls_Manager::TEXT, 'default' => 'Fabric' ) );
		$r->add_control( 'name', array( 'label' => esc_html__( 'Name', 'teamtees' ), 'type' => Controls_Manager::TEXT, 'default' => '' ) );
		$r->add_control( 'specs', array( 'label' => esc_html__( 'Specs (one per line, "Label: value")', 'teamtees' ), 'type' => Controls_Manager::TEXTAREA, 'rows' => 5, 'default' => '' ) );
		$this->add_control( 'fabrics', array(
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $r->get_controls(),
			'title_field' => '{{{ name }}}',
			'default'     => array(
				array( 'img' => array( 'url' => self::asset( 'cotton-pique.jpg' ) ), 'alt' => 'Folded Cotton Pique polo T-shirts in many colours', 'tag' => 'Fabric A', 'name' => 'Cotton Pique', 'specs' => "Fibre: Cotton\nComfortable: Yes\nBreathable: Yes\nWrinkle-free: —" ),
				array( 'img' => array( 'url' => self::asset( 'mars-pique.jpg' ) ), 'alt' => 'Folded Mars Pique polo T-shirts in different colours', 'tag' => 'Fabric B', 'name' => 'Mars Pique', 'specs' => "Fibre: Polyester\nComfortable: Yes\nBreathable: Yes\nWrinkle-free: Yes, easy-care" ),
			),
		) );
		$this->close();

		$this->open( 'order', esc_html__( 'Order cards', 'teamtees' ) );
		$this->field( 'o1_tag', esc_html__( 'Card 1 tag', 'teamtees' ), 'Order size' );
		$this->field( 'o1_h', esc_html__( 'Card 1 title', 'teamtees' ), '50 – 2,500 pieces' );
		$this->field( 'o1_min', esc_html__( 'Card 1 bar: left', 'teamtees' ), '50' );
		$this->field( 'o1_max', esc_html__( 'Card 1 bar: right', 'teamtees' ), '2,500' );
		$this->field( 'o2_tag', esc_html__( 'Card 2 tag', 'teamtees' ), 'Sizes' );
		$this->field( 'o2_h', esc_html__( 'Card 2 title', 'teamtees' ), 'S to XXXL' );
		$this->field( 'o2_sizes', esc_html__( 'Card 2 sizes (comma separated)', 'teamtees' ), 'S, M, L, XL, XXL, XXXL' );
		$this->field( 'o3_tag', esc_html__( 'Card 3 tag', 'teamtees' ), 'Repeat orders' );
		$this->field( 'o3_h', esc_html__( 'Card 3 title', 'teamtees' ), 'Kept on file.' );
		$this->field( 'o3_p', esc_html__( 'Card 3 text', 'teamtees' ), 'Product, logo and size specifications can be retained to simplify future orders.', 'textarea' );
		$this->close();
		$this->style_controls( '#beyond', '#beyond .h2x', '#beyond .lead' );
		$this->spacing_controls( '#beyond' );
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		?>
		<section id="beyond" class="sec tt" aria-labelledby="beyh" data-tt="fabric">
			<?php $this->shd( $s ); ?>
			<div class="bx">
				<div class="bx-h"><h2 id="beyh" class="h2x"><?php echo $this->title_html( $s, 'g' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2><p class="lead"><?php echo esc_html( $s['lead'] ); ?></p></div>
				<?php foreach ( array_slice( (array) $s['fabrics'], 0, 2 ) as $f ) : ?>
					<article class="fp"><?php if ( ! empty( $f['img']['url'] ) ) : ?><img src="<?php echo esc_url( $f['img']['url'] ); ?>" alt="<?php echo esc_attr( $f['alt'] ); ?>" loading="lazy" decoding="async"><?php endif; ?>
						<div class="fp-t"><span class="tag"><?php echo esc_html( $f['tag'] ); ?></span><h3><?php echo esc_html( $f['name'] ); ?></h3><dl>
							<?php foreach ( self::pairs( $f['specs'] ) as $p ) : ?><div><dt><?php echo esc_html( $p[0] ); ?></dt><dd><?php echo esc_html( $p[1] ); ?></dd></div><?php endforeach; ?>
						</dl></div></article>
				<?php endforeach; ?>
				<div class="ord">
					<div class="o1"><span class="tag"><?php echo esc_html( $s['o1_tag'] ); ?></span><h3><?php echo esc_html( $s['o1_h'] ); ?></h3><div class="qw"><div class="qbar"><i id="qb"></i></div><div class="qlab"><span><?php echo esc_html( $s['o1_min'] ); ?></span><span><?php echo esc_html( $s['o1_max'] ); ?></span></div></div></div>
					<div class="o2"><span class="tag"><?php echo esc_html( $s['o2_tag'] ); ?></span><h3><?php echo esc_html( $s['o2_h'] ); ?></h3><div class="szr"><?php foreach ( self::csv( $s['o2_sizes'] ) as $z ) : ?><span><?php echo esc_html( $z ); ?></span><?php endforeach; ?></div></div>
					<div class="o3"><span class="tag"><?php echo esc_html( $s['o3_tag'] ); ?></span><h3><?php echo esc_html( $s['o3_h'] ); ?></h3><p><?php echo esc_html( $s['o3_p'] ); ?></p></div>
				</div>
			</div>
		</section>
		<?php
	}
}
