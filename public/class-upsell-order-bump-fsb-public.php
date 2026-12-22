<?php
/**
 * Free shipping progress bar - front end.
 *
 * @link       https://wpswings.com/?utm_source=wpswings-official&utm_medium=order-bump-org-backend&utm_campaign=official
 * @since      3.2.0
 *
 * @package    Upsell_Order_Bump_Offer_For_Woocommerce
 * @subpackage Upsell_Order_Bump_Offer_For_Woocommerce/public
 * @author     WP Swings <webmaster@wpswings.com>
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Prints the bar on the cart, checkout and mini cart (classic and block) and keeps it in sync.
 *
 * @since 3.2.0
 */
class Upsell_Order_Bump_Fsb_Public {

	/**
	 * Shortcode tag.
	 *
	 * @var string
	 */
	const SHORTCODE = 'wps_free_shipping_bar';

	/**
	 * Key of the bar's data in the Store API cart ("extensions").
	 *
	 * @var string
	 */
	const STORE_API_NAMESPACE = 'wps-ubo-fsb';

	/**
	 * Plugin version.
	 *
	 * @var string
	 */
	private $version;

	/**
	 * Constructor.
	 *
	 * @param string $version Plugin version.
	 */
	public function __construct( $version ) {
		$this->version = $version;
	}

	/**
	 * Action: wp_enqueue_scripts.
	 *
	 * @return void
	 */
	public function enqueue_assets() {
		$settings = Upsell_Order_Bump_Fsb::get_settings();
		if ( 'on' !== $settings['enabled'] ) {
			return;
		}
		$base = plugin_dir_url( __FILE__ );
		wp_enqueue_style( 'wps-ubo-fsb', $base . 'css/wps-ubo-fsb.css', array(), $this->version );
		wp_enqueue_script( 'wps-ubo-fsb', $base . 'js/wps-ubo-fsb.js', array(), $this->version, true );

		$format = get_woocommerce_price_format();
		wp_localize_script(
			'wps-ubo-fsb',
			'wpsUboFsb',
			array(
				'msgProgress'   => $settings['msg_progress'],
				'msgSuccess'    => $settings['msg_success'],
				'hideOnSuccess' => 'on' === $settings['hide_on_success'],
				'currency'      => html_entity_decode( get_woocommerce_currency_symbol(), ENT_QUOTES, get_bloginfo( 'charset' ) ),
				'format'        => $format,
				'decimals'      => wc_get_price_decimals(),
				'decimalSep'    => wc_get_price_decimal_separator(),
				'thousandSep'   => wc_get_price_thousand_separator(),
				'namespace'     => self::STORE_API_NAMESPACE,
			)
		);
	}

	/**
	 * Action: woocommerce_before_cart_table (classic cart, re-rendered on every cart update).
	 *
	 * @return void
	 */
	public function print_cart() {
		echo Upsell_Order_Bump_Fsb::render( 'cart' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in markup().
	}

	/**
	 * Action: woocommerce_checkout_before_order_review (classic checkout). Wrapped so the
	 * update_order_review fragment can replace it.
	 *
	 * @return void
	 */
	public function print_checkout() {
		echo '<div class="wps-ubo-fsb-checkout-slot">' . Upsell_Order_Bump_Fsb::render( 'checkout' ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in markup().
	}

	/**
	 * Action: woocommerce_widget_shopping_cart_before_buttons (mini cart widget, refreshed by cart fragments).
	 *
	 * @return void
	 */
	public function print_mini_cart() {
		echo Upsell_Order_Bump_Fsb::render( 'mini_cart' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in markup().
	}

	/**
	 * Filter: woocommerce_update_order_review_fragments - refresh the bar when the checkout updates.
	 *
	 * @param array $fragments Fragments.
	 * @return array
	 */
	public function checkout_fragment( $fragments ) {
		if ( Upsell_Order_Bump_Fsb::is_enabled_for( 'checkout' ) ) {
			$fragments['.wps-ubo-fsb-checkout-slot'] = '<div class="wps-ubo-fsb-checkout-slot">' . Upsell_Order_Bump_Fsb::render( 'checkout' ) . '</div>';
		}
		return $fragments;
	}

	/**
	 * Filter: render_block_woocommerce/cart and render_block_woocommerce/checkout.
	 * Prints the bar above the block; the script keeps it in sync with the Store API cart.
	 *
	 * @param string $content Block HTML.
	 * @param array  $block   Parsed block.
	 * @return string
	 */
	public function prepend_to_block( $content, $block = array() ) {
		$location = isset( $block['blockName'] ) && 'woocommerce/checkout' === $block['blockName'] ? 'checkout' : 'cart';
		if ( ! Upsell_Order_Bump_Fsb::is_enabled_for( $location ) ) {
			return $content;
		}
		$bar = Upsell_Order_Bump_Fsb::render( $location );
		if ( '' === $bar ) {
			// Cart, coupon or country may change without a reload: print a hidden shell.
			$bar = str_replace( '<div class="wps-ubo-fsb ', '<div hidden class="wps-ubo-fsb ', Upsell_Order_Bump_Fsb::markup( Upsell_Order_Bump_Fsb::progress( 0, Upsell_Order_Bump_Fsb::get_threshold() ), Upsell_Order_Bump_Fsb::get_settings(), $location ) );
		}
		return '<div class="wps-ubo-fsb-block-slot" data-store-api="1">' . $bar . '</div>' . $content;
	}

	/**
	 * Action: init - add the bar's data to the Store API cart, so it follows every cart and
	 * address change on the Cart and Checkout blocks.
	 *
	 * @return void
	 */
	public function register_store_api_data() {
		if ( 'on' !== Upsell_Order_Bump_Fsb::get_settings()['enabled'] || ! function_exists( 'woocommerce_store_api_register_endpoint_data' ) ) {
			return;
		}
		woocommerce_store_api_register_endpoint_data(
			array(
				'endpoint'        => 'cart',
				'namespace'       => self::STORE_API_NAMESPACE,
				'data_callback'   => array( $this, 'store_api_data' ),
				'schema_callback' => array( $this, 'store_api_schema' ),
				'schema_type'     => ARRAY_A,
			)
		);
	}

	/**
	 * Bar data for the Store API cart.
	 *
	 * @return array
	 */
	public function store_api_data() {
		$progress = Upsell_Order_Bump_Fsb::current_progress();
		$show     = null !== $progress;
		$progress = $show ? $progress : Upsell_Order_Bump_Fsb::progress( 0, 0 );
		return array(
			'show'      => $show,
			'threshold' => $progress['threshold'],
			'remaining' => $progress['remaining'],
			'percent'   => $progress['percent'],
			'reached'   => $progress['reached'],
		);
	}

	/**
	 * Schema of the bar data.
	 *
	 * @return array
	 */
	public function store_api_schema() {
		$schema = array();
		foreach ( array(
			'show'      => 'boolean',
			'threshold' => 'number',
			'remaining' => 'number',
			'percent'   => 'integer',
			'reached'   => 'boolean',
		) as $key => $type ) {
			$schema[ $key ] = array(
				'description' => __( 'Free shipping bar data.', 'upsell-order-bump-offer-for-woocommerce' ),
				'type'        => $type,
				'context'     => array( 'view', 'edit' ),
				'readonly'    => true,
			);
		}
		return $schema;
	}

	/**
	 * Shortcode [wps_free_shipping_bar] - shows the bar anywhere while the feature is enabled.
	 *
	 * @return string
	 */
	public function shortcode() {
		return Upsell_Order_Bump_Fsb::render( 'shortcode', true );
	}
}
