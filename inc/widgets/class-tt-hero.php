<?php
/**
 * Hero: pinned full-screen video that plays as the visitor scrolls, with chapter cards.
 *
 * @package TeamTees
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Repeater;

class TeamTees_Hero_Widget extends TeamTees_Base_Widget {

	public function get_name() {
		return 'tt_hero';
	}

	public function get_title() {
		return esc_html__( 'TT Hero', 'teamtees' );
	}

	public function get_icon() {
		return 'eicon-youtube';
	}

	protected function register_controls() {
		$this->open( 'layout', esc_html__( 'Layout', 'teamtees' ) );
		$this->add_control( 'mode', array(
			'label'   => esc_html__( 'Hero style', 'teamtees' ),
			'type'    => Controls_Manager::SELECT,
			'default' => 'static',
			'options' => array(
				'static' => esc_html__( 'Static: photo + text, step cards below', 'teamtees' ),
				'scroll' => esc_html__( 'Scroll video (animated)', 'teamtees' ),
			),
		) );
		$this->image( 'hero_img', esc_html__( 'Hero photo', 'teamtees' ), 'hero-team.jpg', false, array( 'condition' => array( 'mode' => 'static' ) ) );
		$this->field( 'hero_img_alt', esc_html__( 'Photo description (accessibility)', 'teamtees' ), 'A smiling team wearing company-branded navy, teal and light blue polo T-shirts', 'text', array( 'condition' => array( 'mode' => 'static' ) ) );
		$this->add_control( 'img_side', array(
			'label'     => esc_html__( 'Photo side', 'teamtees' ),
			'type'      => Controls_Manager::SELECT,
			'default'   => 'right',
			'options'   => array( 'right' => esc_html__( 'Right', 'teamtees' ), 'left' => esc_html__( 'Left', 'teamtees' ) ),
			'condition' => array( 'mode' => 'static' ),
		) );
		$this->switcher( 'show_steps', esc_html__( 'Show the step cards below', 'teamtees' ), 'yes', array( 'condition' => array( 'mode' => 'static' ) ) );
		$this->close();

		$this->open( 'media', esc_html__( 'Video (scroll style only)', 'teamtees' ) );
		$this->image( 'video', esc_html__( 'Scroll video (MP4)', 'teamtees' ), 'polo-run.mp4', true );
		$this->add_control( 'video_note', array(
			'type'            => Controls_Manager::RAW_HTML,
			'raw'             => esc_html__( 'Tip: for smooth scrubbing, export the MP4 with a keyframe on every frame (all-intra).', 'teamtees' ),
			'content_classes' => 'elementor-descriptor',
		) );
		$this->switcher( 'seq', esc_html__( 'Smooth mode: play from image frames', 'teamtees' ) );
		$this->add_control( 'seq_note', array(
			'type'            => Controls_Manager::RAW_HTML,
			'raw'             => esc_html__( 'Smooth mode draws pre-cut WebP frames instead of seeking the MP4, so scrolling is smooth on phones and desktops. The theme ships frames for the TeamTees video. If you change the video, export its frames as 001.webp, 002.webp … into a folder "d" (1600px wide) and optionally "m" (1024px), upload them and paste the folder URL below, or switch smooth mode off.', 'teamtees' ),
			'content_classes' => 'elementor-descriptor',
			'condition'       => array( 'seq' => 'yes' ),
		) );
		$this->field( 'seq_url', esc_html__( 'Frames folder URL', 'teamtees' ), TEAMTEES_URI . '/assets/media/hero-frames', 'text', array( 'condition' => array( 'seq' => 'yes' ) ) );
		$this->field( 'seq_count', esc_html__( 'Number of frames', 'teamtees' ), 190, 'number', array( 'condition' => array( 'seq' => 'yes' ) ) );
		$this->field( 'seq_fps', esc_html__( 'Frames per second of the source video', 'teamtees' ), 24, 'number', array( 'condition' => array( 'seq' => 'yes' ) ) );
		$this->switcher( 'seq_small', esc_html__( 'Folder "m" has small frames for small screens', 'teamtees' ) );
		$this->image( 'poster', esc_html__( 'Poster (first frame)', 'teamtees' ), 'hero-poster.jpg' );
		$this->image( 'end_poster', esc_html__( 'Still image when motion is off', 'teamtees' ), 'cta-poster.jpg' );
		$this->field( 'video_alt', esc_html__( 'Video description (accessibility)', 'teamtees' ), 'A man walks in a white T-shirt while black polo panels fly in and stitch together on him, finishing with a logo on the chest', 'textarea' );
		$this->close();

		$this->open( 'intro', esc_html__( 'Intro text', 'teamtees' ) );
		$this->field( 'meta_l', esc_html__( 'Top-left label', 'teamtees' ), 'TeamTees ·' );
		$this->field( 'meta_lb', esc_html__( 'Top-left label (bold)', 'teamtees' ), 'Polo spec 01' );
		$this->field( 'meta_r', esc_html__( 'Top-right label', 'teamtees' ), 'Tiruppur, Tamil Nadu' );
		$this->field( 'h1_a', esc_html__( 'Headline line 1', 'teamtees' ), 'Your team.' );
		$this->field( 'h1_b', esc_html__( 'Headline line 2 (blue)', 'teamtees' ), 'Our priority.' );
		$this->field( 'text', esc_html__( 'Paragraph', 'teamtees' ), 'Customised polo T-shirts for businesses, institutions and teams. Sourced in Tiruppur, with one contact from the first brief to the final dispatch.', 'textarea' );
		$this->field( 'b1', esc_html__( 'Button 1 text', 'teamtees' ), 'Get a quote' );
		$this->field( 'b1_link', esc_html__( 'Button 1 link', 'teamtees' ), '#quote' );
		$this->field( 'b2', esc_html__( 'Button 2 text', 'teamtees' ), 'See what we supply' );
		$this->field( 'b2_link', esc_html__( 'Button 2 link', 'teamtees' ), '#fam' );
		$this->field( 'scroll', esc_html__( 'Scroll hint', 'teamtees' ), 'Scroll to build a polo' );
		$this->field( 'build', esc_html__( 'Progress label', 'teamtees' ), 'Build' );
		$this->close();

		$this->open( 'chapters', esc_html__( 'Step cards (01–04)', 'teamtees' ) );
		$r = new Repeater();
		$r->add_control( 't', array( 'label' => esc_html__( 'Starts at (seconds of video)', 'teamtees' ), 'type' => Controls_Manager::NUMBER, 'step' => 0.05, 'default' => 0 ) );
		$r->add_control( 'k', array( 'label' => esc_html__( 'Short label', 'teamtees' ), 'type' => Controls_Manager::TEXT, 'default' => 'Brief' ) );
		$r->add_control( 'h', array( 'label' => esc_html__( 'Title (Enter = new line)', 'teamtees' ), 'type' => Controls_Manager::TEXTAREA, 'rows' => 2, 'default' => '' ) );
		$r->add_control( 'd', array( 'label' => esc_html__( 'Text', 'teamtees' ), 'type' => Controls_Manager::TEXTAREA, 'default' => '' ) );
		$r->add_control( 'l', array( 'label' => esc_html__( 'Check chips (comma separated)', 'teamtees' ), 'type' => Controls_Manager::TEXT, 'default' => '' ) );
		$r->add_control( 'b', array( 'label' => esc_html__( 'Show quote button', 'teamtees' ), 'type' => Controls_Manager::SWITCHER, 'return_value' => 'yes' ) );
		$this->add_control( 'ch', array(
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $r->get_controls(),
			'title_field' => '{{{ k }}} · {{{ t }}}s',
			'default'     => array(
				array( 't' => 0, 'k' => 'Brief', 'h' => "It starts\nwith a brief.", 'd' => 'Quantity, sizes, colours, logo and timeline. Tell us once, and we take it from there.' ),
				array( 't' => 1.25, 'k' => 'Source', 'h' => "The right\nfabric, cut.", 'd' => 'Cotton Pique or Mars Pique, sourced in Tiruppur and matched to how your team will wear it.' ),
				array( 't' => 2.6, 'k' => 'Stitch', 'h' => "Stitched,\nthen checked.", 'd' => 'Every order is quality-checked before it is packed.', 'l' => 'Seams, Sizing, Shade' ),
				array( 't' => 4.6, 'k' => 'Brand', 'h' => "Your logo.\nEvery polo.", 'd' => 'Applied to your approved artwork, from 50 pieces to 2,500.', 'b' => 'yes' ),
			),
		) );
		$this->field( 'ch_btn', esc_html__( 'Chapter button text', 'teamtees' ), 'Get a quote' );
		$this->field( 'ch_link', esc_html__( 'Chapter button link', 'teamtees' ), '#quote' );
		$this->close();

		$this->open( 'callouts', esc_html__( 'Callouts pinned to the video', 'teamtees' ) );
		$c = new Repeater();
		$c->add_control( 'title', array( 'label' => esc_html__( 'Title', 'teamtees' ), 'type' => Controls_Manager::TEXT, 'default' => 'Your logo' ) );
		$c->add_control( 'sub', array( 'label' => esc_html__( 'Small text', 'teamtees' ), 'type' => Controls_Manager::TEXT, 'default' => '' ) );
		$c->add_control( 'x', array( 'label' => esc_html__( 'X position in frame (0–1)', 'teamtees' ), 'type' => Controls_Manager::NUMBER, 'step' => 0.005, 'min' => 0, 'max' => 1, 'default' => 0.5 ) );
		$c->add_control( 'y', array( 'label' => esc_html__( 'Y position in frame (0–1)', 'teamtees' ), 'type' => Controls_Manager::NUMBER, 'step' => 0.005, 'min' => 0, 'max' => 1, 'default' => 0.5 ) );
		$c->add_control( 'a', array( 'label' => esc_html__( 'Show from (seconds)', 'teamtees' ), 'type' => Controls_Manager::NUMBER, 'step' => 0.1, 'default' => 0 ) );
		$c->add_control( 'z', array( 'label' => esc_html__( 'Hide at (seconds)', 'teamtees' ), 'type' => Controls_Manager::NUMBER, 'step' => 0.1, 'default' => 99 ) );
		$c->add_control( 'left', array( 'label' => esc_html__( 'Label on the left', 'teamtees' ), 'type' => Controls_Manager::SWITCHER, 'return_value' => 'yes' ) );
		$this->add_control( 'co', array(
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $c->get_controls(),
			'title_field' => '{{{ title }}}',
			'default'     => array(
				array( 'title' => 'Your logo', 'sub' => 'From your approved artwork', 'x' => 0.555, 'y' => 0.39, 'a' => 4.8, 'z' => 99 ),
			),
		) );
		$this->close();

		$this->open( 'motion', esc_html__( 'Motion & smoothness', 'teamtees' ) );
		$this->slider( 'smooth', esc_html__( 'Smoothness', 'teamtees' ), 60, 0, 100, 1, esc_html__( '0 = follows the scroll instantly, 100 = very soft and floaty.', 'teamtees' ) );
		$this->slider( 'start', esc_html__( 'Video starts from (% of the video)', 'teamtees' ), 0, 0, 90, 1, esc_html__( 'Skip the beginning of the video. 0 = from the first frame.', 'teamtees' ) );
		$this->slider( 'stop', esc_html__( 'Video ends at (% of the video)', 'teamtees' ), 75, 10, 100, 1, esc_html__( 'The banner ends here: the video, chapters and scroll all finish at this point. 100 = whole video.', 'teamtees' ) );
		$this->slider( 'len', esc_html__( 'Scroll length (% of screen height)', 'teamtees' ), 360, 150, 900, 10, esc_html__( 'Longer = the video plays slower while scrolling.', 'teamtees' ) );
		$this->switcher( 'blend', esc_html__( 'Blend between frames (smooth mode)', 'teamtees' ) );
		$this->close();

		$this->style_controls( '#hero', '#hero .hl h1', '#hero .hb p' );
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		if ( 'scroll' !== ( $s['mode'] ?? 'static' ) ) {
			$this->render_static( $s );
			return;
		}
		$ch = array();
		foreach ( (array) $s['ch'] as $i => $c ) {
			$ch[] = array(
				't' => (float) $c['t'],
				'n' => self::pad( $i + 1 ),
				'k' => wp_strip_all_tags( $c['k'] ),
				'h' => self::ml( $c['h'] ),
				'd' => wp_strip_all_tags( $c['d'] ),
				'l' => self::csv( wp_strip_all_tags( $c['l'] ) ),
				'b' => 'yes' === $c['b'] ? 1 : 0,
			);
		}
		?>
		<section id="hero" class="tt" data-tt="hero" data-smooth="<?php echo esc_attr( teamtees_lerp( self::size( $s, 'smooth', 60 ) ) ); ?>" data-len="<?php echo esc_attr( (int) self::size( $s, 'len', 360 ) ); ?>" data-start="<?php echo esc_attr( (int) self::size( $s, 'start', 0 ) ); ?>" data-stop="<?php echo esc_attr( (int) self::size( $s, 'stop', 75 ) ); ?>" data-blend="<?php echo 'yes' === $s['blend'] ? '1' : '0'; ?>" data-video="<?php echo esc_url( self::url( $s, 'video' ) ); ?>" data-end-poster="<?php echo esc_url( self::url( $s, 'end_poster' ) ); ?>" data-ch="<?php echo esc_attr( wp_json_encode( $ch ) ); ?>"<?php if ( 'yes' === $s['seq'] && $s['seq_url'] ) : ?> data-seq="<?php echo esc_url( self::link( $s['seq_url'] ) ); ?>" data-seq-count="<?php echo esc_attr( max( 2, (int) $s['seq_count'] ) ); ?>" data-seq-fps="<?php echo esc_attr( max( 1, (float) $s['seq_fps'] ) ); ?>"<?php echo 'yes' === $s['seq_small'] ? ' data-seq-small="m"' : ''; ?><?php endif; ?>>
			<div id="vwrap"><video id="hv" muted playsinline preload="auto" poster="<?php echo esc_url( self::url( $s, 'poster' ) ); ?>" aria-label="<?php echo esc_attr( $s['video_alt'] ); ?>"></video><div class="gl" id="gl"></div></div>
			<i class="cm a"></i><i class="cm b"></i><i class="cm c"></i><i class="cm d"></i>
			<div class="meta tag" id="meta"><span><?php echo esc_html( $s['meta_l'] ); ?> <b><?php echo esc_html( $s['meta_lb'] ); ?></b></span><span><?php echo esc_html( $s['meta_r'] ); ?></span></div>
			<div class="hl" id="hl"><h1 id="h1"><span class="l"><span><?php echo esc_html( $s['h1_a'] ); ?></span></span><span class="l"><span><?php echo esc_html( $s['h1_b'] ); ?></span></span></h1></div>
			<div class="hb" id="hb"><p><?php echo esc_html( $s['text'] ); ?></p>
				<div class="cta">
					<?php if ( $s['b1'] ) : ?><a class="btn y" href="<?php echo esc_url( self::link( $s['b1_link'] ) ); ?>"><?php echo esc_html( $s['b1'] ); ?></a><?php endif; ?>
					<?php if ( $s['b2'] ) : ?><a class="btn ghost" href="<?php echo esc_url( self::link( $s['b2_link'] ) ); ?>"><?php echo esc_html( $s['b2'] ); ?></a><?php endif; ?>
				</div>
			</div>
			<?php if ( $s['scroll'] ) : ?><div class="scrl tag" id="scrl"><i></i><?php echo esc_html( $s['scroll'] ); ?></div><?php endif; ?>
			<?php foreach ( (array) $s['co'] as $c ) : ?>
				<div class="co<?php echo 'yes' === $c['left'] ? ' l' : ''; ?>" data-x="<?php echo esc_attr( (float) $c['x'] ); ?>" data-y="<?php echo esc_attr( (float) $c['y'] ); ?>" data-a="<?php echo esc_attr( (float) $c['a'] ); ?>" data-z="<?php echo esc_attr( (float) $c['z'] ); ?>"><i class="d"></i><i class="k"></i><span class="t"><?php echo esc_html( $c['title'] ); ?><?php if ( $c['sub'] ) : ?><small><?php echo esc_html( $c['sub'] ); ?></small><?php endif; ?></span></div>
			<?php endforeach; ?>
			<div class="chap" id="chap" aria-live="polite"><div class="top"><em id="cn">01</em><span class="tag" id="ck"></span></div><h2 id="ct"></h2><p id="cd"></p><ul id="cl"></ul><a class="btn y" id="cb" href="<?php echo esc_url( self::link( $s['ch_link'] ) ); ?>" hidden><?php echo esc_html( $s['ch_btn'] ); ?></a></div>
			<div class="pct" id="pct"><span class="tag"><?php echo esc_html( $s['build'] ); ?></span><b id="pv">0%</b></div>
			<div class="rail tag" id="rail" style="grid-template-columns:repeat(<?php echo max( 1, count( $ch ) ); ?>,1fr)">
				<?php foreach ( $ch as $c ) : ?><div><span><?php echo esc_html( $c['n'] . ' ' . $c['k'] ); ?></span><i><b></b></i></div><?php endforeach; ?>
			</div>
		</section>
		<?php
	}

	/** Static hero: text + photo, then the step cards in a row. No motion. */
	protected function render_static( $s ) {
		$img  = self::url( $s, 'hero_img' );
		$left = 'left' === ( $s['img_side'] ?? 'right' );
		?>
		<section id="hero-static" class="tt tt-hs sec<?php echo $left ? ' img-l' : ''; ?>">
			<div class="hs-grid">
				<div class="hs-txt">
					<?php if ( $s['meta_l'] || $s['meta_lb'] || $s['meta_r'] ) : ?><p class="tag hs-meta"><?php echo esc_html( $s['meta_l'] ); ?> <b><?php echo esc_html( $s['meta_lb'] ); ?></b><?php if ( $s['meta_r'] ) : ?><span> · <?php echo esc_html( $s['meta_r'] ); ?></span><?php endif; ?></p><?php endif; ?>
					<h1><?php echo esc_html( $s['h1_a'] ); ?> <span><?php echo esc_html( $s['h1_b'] ); ?></span></h1>
					<?php if ( $s['text'] ) : ?><p class="hs-p"><?php echo esc_html( $s['text'] ); ?></p><?php endif; ?>
					<div class="hs-cta">
						<?php if ( $s['b1'] ) : ?><a class="btn y" href="<?php echo esc_url( self::link( $s['b1_link'] ) ); ?>"><?php echo esc_html( $s['b1'] ); ?></a><?php endif; ?>
						<?php if ( $s['b2'] ) : ?><a class="btn ghost" href="<?php echo esc_url( self::link( $s['b2_link'] ) ); ?>"><?php echo esc_html( $s['b2'] ); ?></a><?php endif; ?>
					</div>
				</div>
				<?php if ( $img ) : ?><figure class="hs-img"><img src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( $s['hero_img_alt'] ?? '' ); ?>" width="1200" height="848" fetchpriority="high" decoding="async"></figure><?php endif; ?>
			</div>
			<?php if ( 'yes' === ( $s['show_steps'] ?? 'yes' ) && ! empty( $s['ch'] ) ) : ?>
				<ol class="hs-steps" style="--n:<?php echo esc_attr( count( (array) $s['ch'] ) ); ?>">
					<?php foreach ( (array) $s['ch'] as $i => $c ) : ?>
						<li class="hs-card">
							<div class="top"><em><?php echo esc_html( self::pad( $i + 1 ) ); ?></em><span class="tag"><?php echo esc_html( $c['k'] ); ?></span></div>
							<h2><?php echo self::ml( $c['h'] ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in ml(). ?></h2>
							<?php if ( $c['d'] ) : ?><p><?php echo esc_html( $c['d'] ); ?></p><?php endif; ?>
							<?php $l = self::csv( wp_strip_all_tags( $c['l'] ?? '' ) ); if ( $l ) : ?><ul><?php foreach ( $l as $x ) : ?><li><?php echo esc_html( $x ); ?></li><?php endforeach; ?></ul><?php endif; ?>
							<?php if ( 'yes' === ( $c['b'] ?? '' ) && $s['ch_btn'] ) : ?><a class="btn y" href="<?php echo esc_url( self::link( $s['ch_link'] ) ); ?>"><?php echo esc_html( $s['ch_btn'] ); ?></a><?php endif; ?>
						</li>
					<?php endforeach; ?>
				</ol>
			<?php endif; ?>
		</section>
		<?php
	}

	public static function pad( $n ) {
		return str_pad( (string) $n, 2, '0', STR_PAD_LEFT );
	}
}
