<?php
/**
 * Page hero: big title band for inner pages (About, Products, Contact…).
 *
 * @package TeamTees
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;

class TeamTees_Page_Hero_Widget extends TeamTees_Base_Widget {

	public function get_name() {
		return 'tt_page_hero';
	}

	public function get_title() {
		return esc_html__( 'TT Page Hero', 'teamtees' );
	}

	public function get_icon() {
		return 'eicon-banner';
	}

	protected function register_controls() {
		$this->open( 'content', esc_html__( 'Content', 'teamtees' ) );
		$this->field( 'label', esc_html__( 'Small label', 'teamtees' ), 'About TeamTees' );
		$this->title_controls( 'Polos for teams,', 'made simple.' );
		$this->field( 'text', esc_html__( 'Intro', 'teamtees' ), 'Corporate apparel sourcing and supply from Tiruppur, through one contact.', 'textarea' );
		$this->buttons_controls( 'Get a quote', '{quote}', '', '' );
		$this->add_control( 'image', array( 'label' => esc_html__( 'Image (optional)', 'teamtees' ), 'type' => Controls_Manager::MEDIA ) );
		$this->field( 'alt', esc_html__( 'Image description', 'teamtees' ), '' );
		$this->field( 'caption', esc_html__( 'Image tag', 'teamtees' ), '' );
		$this->switcher( 'crumbs', esc_html__( 'Show breadcrumbs', 'teamtees' ) );
		$this->scheme_control( 'cream' );
		$this->close();
		$this->style_controls( '.tt-phero', '.tt-phero h1', '.tt-phero .lead' );
		$this->spacing_controls( '.tt-phero' );
	}

	protected function render() {
		$s   = $this->get_settings_for_display();
		$img = self::url( $s, 'image' );
		?>
		<section class="tt tt-sec tt-phero <?php echo esc_attr( self::scheme( $s ) ); ?>">
			<div class="gl" aria-hidden="true"></div>
			<div class="tt-phero-in<?php echo $img ? ' has-img' : ''; ?>">
				<div class="tt-phero-t">
					<?php if ( 'yes' === $s['crumbs'] && function_exists( 'teamtees_breadcrumbs' ) ) { teamtees_breadcrumbs(); } ?>
					<?php if ( $s['label'] ) : ?><div class="shd tag"><span><b><?php echo esc_html( $s['label'] ); ?></b></span></div><?php endif; ?>
					<h1><?php echo $this->title_html( $s, 'g', true ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h1>
					<?php if ( $s['text'] ) : ?><p class="lead"><?php echo esc_html( $s['text'] ); ?></p><?php endif; ?>
					<?php $this->buttons( $s ); ?>
				</div>
				<?php if ( $img ) : ?>
					<figure><img src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( $s['alt'] ); ?>" fetchpriority="high"><?php if ( $s['caption'] ) : ?><figcaption class="tag"><?php echo esc_html( $s['caption'] ); ?></figcaption><?php endif; ?></figure>
				<?php endif; ?>
			</div>
		</section>
		<?php
	}
}
