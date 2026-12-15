<?php
/**
 * Cards grid: products, services, values… with optional image, list and link.
 *
 * @package TeamTees
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Repeater;

class TeamTees_Cards_Widget extends TeamTees_Base_Widget {

	public function get_name() {
		return 'tt_cards';
	}

	public function get_title() {
		return esc_html__( 'TT Cards Grid', 'teamtees' );
	}

	public function get_icon() {
		return 'eicon-posts-grid';
	}

	protected function register_controls() {
		$this->open( 'content', esc_html__( 'Heading', 'teamtees' ) );
		$this->shd_controls( '02', 'What we supply', 'Polo range' );
		$this->title_controls( 'The polo', 'range.' );
		$this->field( 'lead', esc_html__( 'Intro', 'teamtees' ), '', 'textarea' );
		$this->add_control( 'cols', array(
			'label'   => esc_html__( 'Columns', 'teamtees' ),
			'type'    => Controls_Manager::SELECT,
			'default' => '3',
			'options' => array( '2' => '2', '3' => '3', '4' => '4' ),
		) );
		$this->switcher( 'numbers', esc_html__( 'Show big numbers', 'teamtees' ) );
		$this->scheme_control( 'sand' );
		$this->close();

		$this->open( 'items_s', esc_html__( 'Cards', 'teamtees' ) );
		$r = new Repeater();
		$r->add_control( 'img', array( 'label' => esc_html__( 'Image (optional)', 'teamtees' ), 'type' => Controls_Manager::MEDIA ) );
		$r->add_control( 'tag', array( 'label' => esc_html__( 'Tag', 'teamtees' ), 'type' => Controls_Manager::TEXT, 'default' => '' ) );
		$r->add_control( 'title', array( 'label' => esc_html__( 'Title', 'teamtees' ), 'type' => Controls_Manager::TEXT, 'default' => 'Card' ) );
		$r->add_control( 'text', array( 'label' => esc_html__( 'Text', 'teamtees' ), 'type' => Controls_Manager::TEXTAREA, 'default' => '' ) );
		$r->add_control( 'list', array( 'label' => esc_html__( 'Points (one per line)', 'teamtees' ), 'type' => Controls_Manager::TEXTAREA, 'default' => '' ) );
		$r->add_control( 'link_text', array( 'label' => esc_html__( 'Link text', 'teamtees' ), 'type' => Controls_Manager::TEXT, 'default' => '' ) );
		$r->add_control( 'link', array( 'label' => esc_html__( 'Link', 'teamtees' ), 'type' => Controls_Manager::TEXT, 'default' => '{quote}' ) );
		$r->add_control( 'hl', array( 'label' => esc_html__( 'Highlight (dark card)', 'teamtees' ), 'type' => Controls_Manager::SWITCHER, 'return_value' => 'yes' ) );
		$this->add_control( 'items', array(
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $r->get_controls(),
			'title_field' => '{{{ title }}}',
			'default'     => array(
				array( 'title' => 'Cotton Pique polo', 'text' => 'Comfortable and breathable.', 'link_text' => 'Enquire' ),
				array( 'title' => 'Mars Pique polo', 'text' => 'Polyester pique, easy-care.', 'link_text' => 'Enquire' ),
				array( 'title' => 'Logo customisation', 'text' => 'Based on your approved artwork.', 'link_text' => 'Enquire' ),
			),
		) );
		$this->close();
		$this->style_controls( '.tt-cards', '.tt-cards .h2x', '.tt-card p' );
		$this->spacing_controls( '.tt-cards' );
	}

	protected function render() {
		$s    = $this->get_settings_for_display();
		$cols = in_array( (string) $s['cols'], array( '2', '3', '4' ), true ) ? $s['cols'] : '3';
		?>
		<section class="tt tt-sec tt-cards <?php echo esc_attr( self::scheme( $s ) ); ?>" style="--cols:<?php echo esc_attr( $cols ); ?>">
			<?php $this->shd( $s ); ?>
			<div class="tt-cards-h"><h2 class="h2x rv"><?php echo $this->title_html( $s, 'g' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2><?php if ( $s['lead'] ) : ?><p class="lead"><?php echo esc_html( $s['lead'] ); ?></p><?php endif; ?></div>
			<div class="tt-cards-g">
				<?php foreach ( (array) $s['items'] as $i => $c ) : ?>
					<article class="tt-card<?php echo 'yes' === $c['hl'] ? ' tt-hl' : ''; ?>">
						<?php if ( ! empty( $c['img']['url'] ) ) : ?><figure><img src="<?php echo esc_url( $c['img']['url'] ); ?>" alt="<?php echo esc_attr( $c['title'] ); ?>" loading="lazy"></figure><?php endif; ?>
						<div class="tt-card-b">
							<?php if ( 'yes' === $s['numbers'] ) : ?><em><?php echo esc_html( str_pad( (string) ( $i + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></em><?php endif; ?>
							<?php if ( $c['tag'] ) : ?><span class="tag"><?php echo esc_html( $c['tag'] ); ?></span><?php endif; ?>
							<h3><?php echo esc_html( $c['title'] ); ?></h3>
							<?php if ( $c['text'] ) : ?><p><?php echo esc_html( $c['text'] ); ?></p><?php endif; ?>
							<?php $pts = array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', (string) $c['list'] ) ) ); if ( $pts ) : ?>
								<ul><?php foreach ( $pts as $pt ) : ?><li><?php echo esc_html( $pt ); ?></li><?php endforeach; ?></ul>
							<?php endif; ?>
							<?php if ( $c['link_text'] ) : ?><a class="lnk" href="<?php echo esc_url( self::link( $c['link'] ) ); ?>"><?php echo esc_html( $c['link_text'] ); ?></a><?php endif; ?>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		</section>
		<?php
	}
}
