<?php
/**
 * Split section: text with an image beside it.
 *
 * @package TeamTees
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;

class TeamTees_Split_Widget extends TeamTees_Base_Widget {

	public function get_name() {
		return 'tt_split';
	}

	public function get_title() {
		return esc_html__( 'TT Text + Image', 'teamtees' );
	}

	public function get_icon() {
		return 'eicon-image-box';
	}

	protected function register_controls() {
		$this->open( 'content', esc_html__( 'Content', 'teamtees' ) );
		$this->shd_controls( '01', 'Our story', 'Tiruppur, Tamil Nadu' );
		$this->title_controls( 'One contact,', 'start to dispatch.' );
		$this->field( 'text', esc_html__( 'Text', 'teamtees' ), '<p>TeamTees is a corporate apparel sourcing and supply partner in Tiruppur, Tamil Nadu, India.</p>', 'wysiwyg' );
		$this->field( 'chips', esc_html__( 'Check chips (comma separated)', 'teamtees' ), '' );
		$this->buttons_controls( '', '', '', '' );
		$this->image( 'image', esc_html__( 'Image', 'teamtees' ), 'team.jpg' );
		$this->field( 'alt', esc_html__( 'Image description', 'teamtees' ), '' );
		$this->switcher( 'rev', esc_html__( 'Image on the left', 'teamtees' ), '' );
		$this->scheme_control( 'white' );
		$this->close();
		$this->style_controls( '.tt-split', '.tt-split .h2x', '.tt-split .tt-rich' );
		$this->spacing_controls( '.tt-split' );
	}

	protected function render() {
		$s   = $this->get_settings_for_display();
		$img = self::url( $s, 'image' );
		?>
		<section class="tt tt-sec tt-split <?php echo esc_attr( self::scheme( $s ) ); ?><?php echo 'yes' === $s['rev'] ? ' rev' : ''; ?>">
			<div class="tt-split-in">
				<div class="tt-split-t">
					<?php $this->shd( $s ); ?>
					<h2 class="h2x rv"><?php echo $this->title_html( $s, 'g', true ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>
					<div class="tt-rich"><?php echo wp_kses_post( wpautop( $s['text'] ) ); ?></div>
					<?php $chips = self::csv( $s['chips'] ); if ( $chips ) : ?>
						<ul class="tt-chips"><?php foreach ( $chips as $c ) : ?><li><?php echo esc_html( $c ); ?></li><?php endforeach; ?></ul>
					<?php endif; ?>
					<?php $this->buttons( $s ); ?>
				</div>
				<?php if ( $img ) : ?><figure class="tt-split-m"><img src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( $s['alt'] ); ?>" loading="lazy"></figure><?php endif; ?>
			</div>
		</section>
		<?php
	}
}
