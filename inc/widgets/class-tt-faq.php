<?php
/**
 * FAQ: question list beside an answer panel; outputs FAQPage schema.
 * Answers are plain HTML in <details> so they stay crawlable without JavaScript.
 *
 * @package TeamTees
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Repeater;

class TeamTees_Faq_Explorer_Widget extends TeamTees_Base_Widget {

	public function get_name() {
		return 'tt_faq';
	}

	public function get_title() {
		return esc_html__( 'TT FAQ (with schema)', 'teamtees' );
	}

	public function get_icon() {
		return 'eicon-help-o';
	}

	protected function register_controls() {
		$this->open( 'content', esc_html__( 'Content', 'teamtees' ) );
		$this->shd_controls( 'FAQ', '· Quick answers', 'About TeamTees' );
		$this->title_controls( 'Questions,', 'answered.' );
		$this->field( 'about', esc_html__( 'Short "about us" paragraph', 'teamtees' ), 'TeamTees is a corporate apparel sourcing and supply partner in Tiruppur, Tamil Nadu, India. It supplies customised polo T-shirts with company logos to businesses, institutions and teams, from 50 to 2,500 pieces per order.', 'textarea' );
		$this->field( 'btn', esc_html__( 'Panel button text', 'teamtees' ), 'Ask on WhatsApp' );
		$this->field( 'btn_url', esc_html__( 'Panel button link', 'teamtees' ), 'https://wa.me/918072539240' );
		$this->switcher( 'schema', esc_html__( 'Output FAQPage schema (SEO)', 'teamtees' ) );
		$this->close();

		$this->open( 'qs', esc_html__( 'Questions', 'teamtees' ) );
		$r = new Repeater();
		$r->add_control( 'q', array( 'label' => esc_html__( 'Question', 'teamtees' ), 'type' => Controls_Manager::TEXT, 'default' => 'Question?', 'label_block' => true ) );
		$r->add_control( 'a', array( 'label' => esc_html__( 'Answer', 'teamtees' ), 'type' => Controls_Manager::WYSIWYG, 'default' => 'Answer.' ) );
		$qa  = array(
			'What does TeamTees supply?' => 'TeamTees supplies customised solid polo T-shirts for businesses, institutions, teams and organisations. It coordinates sourcing, logo customisation, quality checking, packing and dispatch through one contact. TeamTees is based in Tiruppur, Tamil Nadu, India.',
			'What is the minimum and maximum order quantity?' => 'Order quantities range from 50 to 2,500 pieces.',
			'Which fabrics are available for the polo T-shirts?' => 'Two fabrics are offered. Cotton Pique is comfortable and breathable. Mars Pique is a polyester pique that is comfortable, breathable and easy-care (wrinkle-free).',
			'Which sizes do you make?' => 'Sizes run from S, M, L, XL and XXL up to XXXL.',
			'Can you put our company logo on the polo T-shirts?' => 'Yes. TeamTees coordinates company or organisation logo customisation based on your approved artwork and the garment you select.',
			'How many shades can we choose from?' => 'The fabric card has 26 shades. You can shortlist shades on this page and they are added to your quote request.',
			'What are the payment terms?' => '50% advance is payable on order confirmation. The remaining 50% is payable before dispatch.',
			'How do I request a quotation?' => 'Send your company logo, required quantity, size breakdown, preferred fabric, and delivery location and required date. You can send these on WhatsApp or by email to teamtees.custom@gmail.com, or use the order sheet on this page.',
			'Which industries and teams does TeamTees supply?' => 'Automobile manufacturers, dealerships and service centres, manufacturing and industrial companies, corporate offices, banks and financial institutions, hotels and resorts, facility-management providers, schools and colleges, gyms, clubs and organised teams, retail businesses, IT and technology companies, event organisers, and healthcare and hospitals.',
			'Do you support repeat and multi-location orders?' => 'Yes. TeamTees supports branch-wise requirements and repeat or replenishment orders, and can retain product, logo and size specifications to simplify future orders.',
			'Where is TeamTees located?' => 'TeamTees is located in Tiruppur, Tamil Nadu, India, a knitwear and garment-sourcing hub. It supplies businesses and institutions across India.',
		);
		$def = array();
		foreach ( $qa as $q => $a ) {
			$def[] = array( 'q' => $q, 'a' => $a );
		}
		$this->add_control( 'items', array( 'type' => Controls_Manager::REPEATER, 'fields' => $r->get_controls(), 'default' => $def, 'title_field' => '{{{ q }}}' ) );
		$this->close();
		$this->style_controls( '#faq', '#faq .h2x', '#faq .fe-b p' );
		$this->spacing_controls( '#faq' );
	}

	protected function render() {
		$s        = $this->get_settings_for_display();
		$items    = (array) $s['items'];
		$entities = array();
		?>
		<section id="faq" class="sec tt" aria-labelledby="faqh" data-tt="faq" data-btn="<?php echo esc_attr( $s['btn'] ); ?>" data-url="<?php echo esc_url( self::link( $s['btn_url'] ) ); ?>">
			<?php $this->shd( $s ); ?>
			<div class="fq"><div><h2 class="h2x rv" id="faqh"><?php echo $this->title_html( $s, 'o', true ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>
				<?php if ( $s['about'] ) : ?><p class="lead" id="about-tt" style="margin-top:20px"><?php echo esc_html( $s['about'] ); ?></p><?php endif; ?></div>
				<div class="qa">
					<?php foreach ( $items as $i => $it ) : ?>
						<?php
						if ( '' === trim( (string) $it['q'] ) ) {
							continue;
						}
						$ans        = wp_kses_post( wpautop( $it['a'] ) );
						$entities[] = array( '@type' => 'Question', 'name' => wp_strip_all_tags( $it['q'] ), 'acceptedAnswer' => array( '@type' => 'Answer', 'text' => wp_strip_all_tags( $it['a'] ) ) );
						?>
						<details<?php echo 0 === $i ? ' open' : ''; ?>><summary><?php echo esc_html( $it['q'] ); ?></summary><div class="ans"><?php echo $ans; // phpcs:ignore WordPress.Security.EscapeOutput -- kses above. ?></div></details>
					<?php endforeach; ?>
				</div></div>
		</section>
		<?php
		if ( 'yes' === $s['schema'] && $entities && ! \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
			echo '<script type="application/ld+json">' . wp_json_encode( array( '@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $entities ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
	}
}
