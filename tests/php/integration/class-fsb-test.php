<?php
/**
 * WPS-8843 Free shipping progress bar.
 *
 * @package Upsell_Order_Bump_Offer_For_Woocommerce/Tests
 */

/**
 * Free shipping bar tests.
 *
 * @covers Upsell_Order_Bump_Fsb
 * @covers Upsell_Order_Bump_Fsb_Public
 */
class Fsb_Test extends WPS_UBO_Test_Case {

	/**
	 * Product priced 40.
	 *
	 * @var WC_Product
	 */
	private $product;

	/**
	 * Zone with a free shipping method (min 100).
	 *
	 * @var WC_Shipping_Zone
	 */
	private $zone;

	/**
	 * Set up the test fixture.
	 */
	public function set_up() {
		parent::set_up();
		update_option( 'woocommerce_default_country', 'US:CA' );
		update_option( 'woocommerce_ship_to_countries', '' );
		update_option( 'woocommerce_calc_taxes', 'no' );

		$this->zone = new WC_Shipping_Zone();
		$this->zone->set_zone_name( 'US' );
		$this->zone->add_location( 'US', 'country' );
		$this->zone->save();
		$instance_id = $this->zone->add_shipping_method( 'free_shipping' );
		update_option(
			'woocommerce_free_shipping_' . $instance_id . '_settings',
			array(
				'title'            => 'Free shipping',
				'requires'         => 'min_amount',
				'min_amount'       => '100',
				'ignore_discounts' => 'no',
			)
		);
		WC_Cache_Helper::get_transient_version( 'shipping', true );

		$this->product = WPS_UBO_Test_Factory::simple_product( array( 'regular_price' => '40' ) );
		WC()->customer->set_shipping_country( 'US' );
		WC()->cart->empty_cart();
		delete_option( Upsell_Order_Bump_Fsb::OPTION );
	}

	/**
	 * Change the requirement of the zone's free shipping method and apply a free shipping coupon.
	 *
	 * @param string $requires Requirement.
	 */
	private function set_requirement( $requires ) {
		$method = current( $this->zone->get_shipping_methods() );
		$key    = 'woocommerce_free_shipping_' . $method->instance_id . '_settings';
		update_option( $key, array_merge( get_option( $key ), array( 'requires' => $requires ) ) );
		WC_Cache_Helper::get_transient_version( 'shipping', true );
	}

	/**
	 * Create a free shipping coupon and apply it.
	 */
	private function apply_free_shipping_coupon() {
		$coupon = new WC_Coupon();
		$coupon->set_code( 'shipfree' );
		$coupon->set_free_shipping( true );
		$coupon->save();
		WC()->cart->apply_coupon( 'shipfree' );
		WC()->cart->calculate_totals();
	}

	/**
	 * "Minimum amount AND coupon": never "unlocked" without the coupon.
	 */
	public function test_requires_amount_and_coupon() {
		$this->enable();
		$this->set_requirement( 'both' );
		WC()->cart->add_to_cart( $this->product->get_id(), 3 );
		WC()->cart->calculate_totals();
		$this->assertSame( '', Upsell_Order_Bump_Fsb::render( 'cart' ) );

		$this->apply_free_shipping_coupon();
		$this->assertStringContainsString( 'is-reached', Upsell_Order_Bump_Fsb::render( 'cart' ) );
	}

	/**
	 * "Minimum amount OR coupon": a free shipping coupon unlocks it at any amount.
	 */
	public function test_requires_amount_or_coupon() {
		$this->enable();
		$this->set_requirement( 'either' );
		WC()->cart->add_to_cart( $this->product->get_id(), 1 );
		WC()->cart->calculate_totals();
		$this->assertStringNotContainsString( 'is-reached', Upsell_Order_Bump_Fsb::render( 'cart' ) );

		$this->apply_free_shipping_coupon();
		$html = Upsell_Order_Bump_Fsb::render( 'cart' );
		$this->assertStringContainsString( 'is-reached', $html );
		$this->assertStringContainsString( 'aria-valuenow="100"', $html );
	}

	/**
	 * Block cart data follows the customer's country.
	 */
	public function test_store_api_data_follows_country() {
		$this->enable();
		WC()->cart->add_to_cart( $this->product->get_id(), 1 );
		WC()->cart->calculate_totals();
		$public = new Upsell_Order_Bump_Fsb_Public( '3.2.0' );
		$data   = $public->store_api_data();
		$this->assertTrue( $data['show'] );
		$this->assertSame( 100.0, $data['threshold'] );
		$this->assertSame( 60.0, $data['remaining'] );
		$this->assertSame( array_keys( $data ), array_keys( $public->store_api_schema() ) );

		WC()->customer->set_shipping_country( 'FR' );
		$this->assertFalse( $public->store_api_data()['show'] );
	}

	/**
	 * Tear down.
	 */
	public function tear_down() {
		WC()->cart->empty_cart();
		$this->zone->delete();
		delete_option( Upsell_Order_Bump_Fsb::OPTION );
		parent::tear_down();
	}

	/**
	 * Turn the bar on.
	 *
	 * @param array $extra Extra settings.
	 */
	private function enable( $extra = array() ) {
		update_option( Upsell_Order_Bump_Fsb::OPTION, Upsell_Order_Bump_Fsb::sanitize_settings( array_merge( array( 'enabled' => 'on' ), $extra ) ) );
	}

	/**
	 * Off by default: nothing printed.
	 */
	public function test_disabled_by_default() {
		WC()->cart->add_to_cart( $this->product->get_id() );
		$this->assertSame( 'off', Upsell_Order_Bump_Fsb::get_settings()['enabled'] );
		$this->assertSame( '', Upsell_Order_Bump_Fsb::render( 'cart' ) );
	}

	/**
	 * Threshold comes from the zone's free shipping method.
	 */
	public function test_auto_threshold_from_zone() {
		$this->enable();
		$this->assertEqualsWithDelta( 100.0, Upsell_Order_Bump_Fsb::get_threshold(), 0.001 );
	}

	/**
	 * Custom amount overrides the method.
	 */
	public function test_custom_threshold() {
		$this->enable(
			array(
				'threshold_mode' => 'custom',
				'custom_amount'  => '75',
			)
		);
		$this->assertEqualsWithDelta( 75.0, Upsell_Order_Bump_Fsb::get_threshold(), 0.001 );
	}

	/**
	 * Remaining amount and percentage in the rendered bar.
	 */
	public function test_render_progress() {
		$this->enable();
		WC()->cart->add_to_cart( $this->product->get_id() );
		WC()->cart->calculate_totals();

		$html = Upsell_Order_Bump_Fsb::render( 'cart' );
		$this->assertStringContainsString( 'wps-ubo-fsb--cart', $html );
		$this->assertStringContainsString( 'width:40%', $html );
		$this->assertStringContainsString( '60.00', $html );
		$this->assertStringNotContainsString( 'is-reached', $html );
	}

	/**
	 * Success message once the threshold is met; can be hidden.
	 */
	public function test_reached() {
		$this->enable( array( 'hide_on_success' => 'on' ) );
		WC()->cart->add_to_cart( $this->product->get_id(), 3 );
		WC()->cart->calculate_totals();

		$html = Upsell_Order_Bump_Fsb::render( 'cart' );
		$this->assertStringContainsString( 'is-reached', $html );
		$this->assertStringContainsString( 'unlocked FREE shipping', $html );
		$this->assertMatchesRegularExpression( '/<div[^>]+hidden/', $html );
	}

	/**
	 * Location switched off: not printed there, but the shortcode still works.
	 */
	public function test_locations_and_shortcode() {
		$this->enable( array( 'locations' => array( 'checkout' ) ) );
		WC()->cart->add_to_cart( $this->product->get_id() );
		WC()->cart->calculate_totals();

		$this->assertSame( '', Upsell_Order_Bump_Fsb::render( 'cart' ) );
		$this->assertNotSame( '', Upsell_Order_Bump_Fsb::render( 'checkout' ) );
		$pub = new Upsell_Order_Bump_Fsb_Public( '3.2.0' );
		$this->assertStringContainsString( 'wps-ubo-fsb--shortcode', $pub->shortcode() );
	}

	/**
	 * Classic checkout fragment and block cart output.
	 */
	public function test_checkout_fragment_and_block() {
		$this->enable();
		WC()->cart->add_to_cart( $this->product->get_id() );
		WC()->cart->calculate_totals();
		$pub = new Upsell_Order_Bump_Fsb_Public( '3.2.0' );

		$fragments = $pub->checkout_fragment( array() );
		$this->assertArrayHasKey( '.wps-ubo-fsb-checkout-slot', $fragments );

		$block = $pub->prepend_to_block( '<div class="wp-block-woocommerce-cart"></div>', array( 'blockName' => 'woocommerce/cart' ) );
		$this->assertStringStartsWith( '<div class="wps-ubo-fsb-block-slot"', $block );
		$this->assertStringContainsString( 'data-threshold="100"', $block );
	}

	/**
	 * Bad input is cleaned.
	 */
	public function test_sanitize() {
		$out = Upsell_Order_Bump_Fsb::sanitize_settings(
			array(
				'enabled'        => 'yes',
				'threshold_mode' => 'evil',
				'custom_amount'  => '-5',
				'locations'      => array( 'cart', 'nope' ),
				'msg_progress'   => '<script>x</script>',
				'color_bar'      => 'red',
			)
		);
		$this->assertSame( 'off', $out['enabled'] );
		$this->assertSame( 'auto', $out['threshold_mode'] );
		$this->assertSame( '', $out['custom_amount'] );
		$this->assertSame( array( 'cart' ), $out['locations'] );
		$this->assertStringNotContainsString( '<script>', $out['msg_progress'] );
		$this->assertSame( '#2f9e44', $out['color_bar'] );
	}
}
