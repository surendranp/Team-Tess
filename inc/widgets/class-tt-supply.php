<?php
/**
 * "What we supply": poster cards that slide sideways while the section is pinned.
 *
 * @package TeamTees
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Repeater;

class TeamTees_Supply_Widget extends TeamTees_Base_Widget {

	public function get_name() {
		return 'tt_supply';
	}

	public function get_title() {
		return esc_html__( 'TT Sideways Cards', 'teamtees' );
	}

	public function get_icon() {
		return 'eicon-slider-push';
	}

	protected function register_controls() {
		$this->open( 'content', esc_html__( 'Content', 'teamtees' ) );
		$this->shd_controls( '02', '· What we supply', 'Scroll sideways' );
		$this->title_controls( 'Built around', 'your team.' );
		$r = new Repeater();
		$r->add_control( 'img', array( 'label' => esc_html__( 'Image', 'teamtees' ), 'type' => Controls_Manager::MEDIA ) );
		$r->add_control( 'alt', array( 'label' => esc_html__( 'Image description', 'teamtees' ), 'type' => Controls_Manager::TEXT, 'default' => '' ) );
		$r->add_control( 'tag', array( 'label' => esc_html__( 'Tag', 'teamtees' ), 'type' => Controls_Manager::TEXT, 'default' => '' ) );
		$r->add_control( 'title', array( 'label' => esc_html__( 'Title', 'teamtees' ), 'type' => Controls_Manager::TEXT, 'default' => '' ) );
		$r->add_control( 'text', array( 'label' => esc_html__( 'Text', 'teamtees' ), 'type' => Controls_Manager::TEXTAREA, 'default' => '' ) );
		$r->add_control( 'link_text', array( 'label' => esc_html__( 'Link text', 'teamtees' ), 'type' => Controls_Manager::TEXT, 'default' => 'Enquire' ) );
		$r->add_control( 'link', array( 'label' => esc_html__( 'Link', 'teamtees' ), 'type' => Controls_Manager::TEXT, 'default' => '#quote' ) );
		$cards = array(
			array( 'team.jpg', 'A team in matching navy polo T-shirts', 'Corporate and staff', 'Staff', 'Customised polo T-shirts for employee teams, departments and customer-facing staff.' ),
			array( 'embroidery.jpg', 'Polo T-shirts with a logo, thread spools and labels', 'Customisation', 'Logo', 'We coordinate logo application based on the approved artwork and the selected garment.' ),
			array( 'event.jpg', 'Promotional team in coloured polo T-shirts at an event', 'Events and groups', 'Events', 'Polo T-shirt supply for events, clubs, associations and organised teams.' ),
			array( 'sizes.jpg', 'Polo T-shirts folded and sorted by size', 'Multi-location', 'Branches', 'Coordination support for branch-wise requirements and repeat or replenishment orders.' ),
			array( 'packing.jpg', 'Folded embroidered polo T-shirts being packed in a box', 'Order coordination', 'One contact', 'Sourcing, customisation, quality checking, packing and dispatch coordinated through one contact.' ),
		);
		$def = array();
		foreach ( $cards as $c ) {
			$def[] = array( 'img' => array( 'url' => self::asset( $c[0] ) ), 'alt' => $c[1], 'tag' => $c[2], 'title' => $c[3], 'text' => $c[4], 'link_text' => 'Enquire', 'link' => '#quote' );
		}
		$this->add_control( 'cards', array( 'label' => esc_html__( 'Cards', 'teamtees' ), 'type' => Controls_Manager::REPEATER, 'fields' => $r->get_controls(), 'default' => $def, 'title_field' => '{{{ title }}}' ) );
		$this->close();
		$this->open( 'motion', esc_html__( 'Motion & smoothness', 'teamtees' ) );
		$this->slider( 'smooth', esc_html__( 'Sideways scroll smoothness', 'teamtees' ), 40, 0, 100, 1, esc_html__( 'Desktop only. 0 = cards move exactly with the wheel, 100 = they glide behind it.', 'teamtees' ) );
		$this->close();
		$this->style_controls( '#fam', '#fam .h2x', '#fam .card p' );
		$this->spacing_controls( '#fam' );
	}

	protected function render() {
		$s     = $this->get_settings_for_display();
		$cards = (array) $s['cards'];
		?>
		<section id="fam" class="tt" aria-labelledby="famh" data-tt="supply" data-scrub="<?php echo esc_attr( round( self::size( $s, 'smooth', 40 ) / 50, 2 ) ); ?>">
			<div class="in"><?php $this->shd( $s ); ?>
				<div class="fhead"><h2 class="h2x rv" id="famh"><?php echo $this->title_html( $s, 'o', true, true ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2><div class="fct"><b id="fcn">01</b> / <?php echo esc_html( str_pad( (string) count( $cards ), 2, '0', STR_PAD_LEFT ) ); ?></div></div>
			</div>
			<div class="trk" id="trk">
				<?php foreach ( $cards as $i => $c ) : ?>
					<article class="card<?php echo ( count( $cards ) - 1 === $i ) ? ' dk' : ''; ?>"><figure><?php if ( ! empty( $c['img']['url'] ) ) : ?><img src="<?php echo esc_url( $c['img']['url'] ); ?>" alt="<?php echo esc_attr( $c['alt'] ); ?>"><?php endif; ?><?php if ( $c['tag'] ) : ?><span class="tag"><?php echo esc_html( $c['tag'] ); ?></span><?php endif; ?></figure>
						<div class="tx"><em><?php echo esc_html( str_pad( (string) ( $i + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></em><h3><?php echo esc_html( $c['title'] ); ?></h3><p><?php echo esc_html( $c['text'] ); ?></p><?php if ( $c['link_text'] ) : ?><a class="lnk" href="<?php echo esc_url( self::link( $c['link'] ) ); ?>"><?php echo esc_html( $c['link_text'] ); ?></a><?php endif; ?></div></article>
				<?php endforeach; ?>
			</div>
			<div class="fbar"><i id="fbar"></i></div>
			<div class="fnav"><button type="button" id="fprev" aria-label="<?php esc_attr_e( 'Previous card', 'teamtees' ); ?>">&#8592;</button><button type="button" id="fnext" aria-label="<?php esc_attr_e( 'Next card', 'teamtees' ); ?>">&#8594;</button></div>
		</section>
		<?php
	}
}
