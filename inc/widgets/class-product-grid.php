<?php
/**
 * WooCommerce Product Grid widget (loaded only when WooCommerce is active).
 * Product structured data is already emitted by WooCommerce; do not duplicate it here.
 *
 * @package Teamtees
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Widget_Base;

class Teamtees_Product_Grid_Widget extends Widget_Base {

	public function get_name() {
		return 'teamtees_product_grid';
	}

	public function get_title() {
		return esc_html__( 'Product Grid', 'teamtees' );
	}

	public function get_icon() {
		return 'eicon-products';
	}

	public function get_categories() {
		return array( 'teamtees' );
	}

	public function get_keywords() {
		return array( 'woocommerce', 'products', 'shop', 'grid' );
	}

	public function get_style_depends() {
		return array( 'teamtees-widgets' );
	}

	protected function register_controls() {
		$this->start_controls_section( 'query', array(
			'label' => esc_html__( 'Query', 'teamtees' ),
			'tab'   => Controls_Manager::TAB_CONTENT,
		) );
		$this->add_control( 'count', array(
			'label'   => esc_html__( 'Products', 'teamtees' ),
			'type'    => Controls_Manager::NUMBER,
			'min'     => 1,
			'max'     => 24,
			'default' => 8,
		) );
		$this->add_responsive_control( 'columns', array(
			'label'     => esc_html__( 'Columns', 'teamtees' ),
			'type'      => Controls_Manager::SELECT,
			'options'   => array( '1' => '1', '2' => '2', '3' => '3', '4' => '4', '5' => '5', '6' => '6' ),
			'default'   => '4',
			'tablet_default' => '2',
			'mobile_default' => '1',
			'selectors' => array( '{{WRAPPER}} .tw-products' => 'grid-template-columns: repeat({{VALUE}}, minmax(0, 1fr));' ),
		) );
		$this->add_control( 'orderby', array(
			'label'   => esc_html__( 'Order By', 'teamtees' ),
			'type'    => Controls_Manager::SELECT,
			'options' => array(
				'date'       => esc_html__( 'Newest', 'teamtees' ),
				'popularity' => esc_html__( 'Best selling', 'teamtees' ),
				'rating'     => esc_html__( 'Top rated', 'teamtees' ),
				'price'      => esc_html__( 'Price: low to high', 'teamtees' ),
			),
			'default' => 'date',
		) );
		$this->add_control( 'category', array(
			'label'       => esc_html__( 'Category slug (optional)', 'teamtees' ),
			'type'        => Controls_Manager::TEXT,
			'description' => esc_html__( 'Comma-separated product category slugs.', 'teamtees' ),
		) );
		$this->add_control( 'on_sale', array(
			'label'        => esc_html__( 'On sale only', 'teamtees' ),
			'type'         => Controls_Manager::SWITCHER,
			'return_value' => 'yes',
		) );
		$this->end_controls_section();

		$this->start_controls_section( 'style', array(
			'label' => esc_html__( 'Style', 'teamtees' ),
			'tab'   => Controls_Manager::TAB_STYLE,
		) );
		$this->add_responsive_control( 'gap', array(
			'label'      => esc_html__( 'Gap', 'teamtees' ),
			'type'       => Controls_Manager::SLIDER,
			'size_units' => array( 'px', 'rem' ),
			'range'      => array( 'px' => array( 'min' => 0, 'max' => 80 ) ),
			'selectors'  => array( '{{WRAPPER}} .tw-products' => 'gap: {{SIZE}}{{UNIT}};' ),
		) );
		$this->add_control( 'title_color', array(
			'label'     => esc_html__( 'Title Color', 'teamtees' ),
			'type'      => Controls_Manager::COLOR,
			'selectors' => array( '{{WRAPPER}} .tw-product__title' => 'color: {{VALUE}};' ),
		) );
		$this->add_control( 'price_color', array(
			'label'     => esc_html__( 'Price Color', 'teamtees' ),
			'type'      => Controls_Manager::COLOR,
			'selectors' => array( '{{WRAPPER}} .tw-product__price' => 'color: {{VALUE}};' ),
		) );
		$this->end_controls_section();
	}

	protected function render() {
		if ( ! function_exists( 'wc_get_products' ) ) {
			return;
		}
		$s    = $this->get_settings_for_display();
		$args = array(
			'status'  => 'publish',
			'limit'   => max( 1, min( 24, (int) $s['count'] ) ),
			'orderby' => in_array( $s['orderby'], array( 'date', 'popularity', 'rating', 'price' ), true ) ? $s['orderby'] : 'date',
			'order'   => 'price' === $s['orderby'] ? 'ASC' : 'DESC',
		);
		if ( ! empty( $s['category'] ) ) {
			$args['category'] = array_map( 'sanitize_title', array_map( 'trim', explode( ',', $s['category'] ) ) );
		}
		if ( 'yes' === $s['on_sale'] ) {
			$args['include'] = wc_get_product_ids_on_sale();
			if ( empty( $args['include'] ) ) {
				return;
			}
		}

		$products = wc_get_products( $args );
		if ( ! $products ) {
			return;
		}
		?>
		<ul class="tw-products">
			<?php foreach ( $products as $product ) : ?>
				<?php $GLOBALS['product'] = $product; // Woo loop helpers read the global. ?>
				<li class="tw-product">
					<a class="tw-product__link" href="<?php echo esc_url( $product->get_permalink() ); ?>">
						<?php echo wp_kses_post( $product->get_image( 'teamtees-card', array( 'loading' => 'lazy', 'class' => 'tw-product__img' ) ) ); ?>
						<h3 class="tw-product__title"><?php echo esc_html( $product->get_name() ); ?></h3>
					</a>
					<span class="tw-product__price"><?php echo wp_kses_post( $product->get_price_html() ); ?></span>
					<?php woocommerce_template_loop_add_to_cart( array( 'product' => $product ) ); ?>
				</li>
			<?php endforeach; ?>
		</ul>
		<?php
	}
}
