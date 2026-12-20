<?php
/**
 * WPS-8853 Auto-apply coupons (URL parameter and cart rules).
 *
 * @package Upsell_Order_Bump_Offer_For_Woocommerce/Tests
 */

/**
 * Auto coupon tests.
 *
 * @covers Upsell_Order_Bump_Auto_Coupon
 */
class Auto_Coupon_Test extends WPS_UBO_Test_Case {

	/**
	 * Product priced 30.
	 *
	 * @var WC_Product
	 */
	private $product;

	/**
	 * Other product priced 10.
	 *
	 * @var WC_Product
	 */
	private $other;

	/**
	 * Set up.
	 */
	public function set_up() {
		parent::set_up();
		$this->product = WPS_UBO_Test_Factory::simple_product( array( 'regular_price' => '30' ) );
		$this->other   = WPS_UBO_Test_Factory::simple_product( array( 'regular_price' => '10' ) );
		$this->coupon( 'save10', array() );
		$this->coupon( 'big50', array( 'minimum_amount' => '50' ) );
		WC()->cart->empty_cart();
		WC()->cart->remove_coupons();
		wc_clear_notices();
	}

	/**
	 * Tear down.
	 */
	public function tear_down() {
		delete_option( Upsell_Order_Bump_Auto_Coupon::OPTION );
		unset( $_GET['coupon'], $_GET['promo'] );
		parent::tear_down();
	}

	/**
	 * Create a 10% coupon.
	 *
	 * @param string $code  Code.
	 * @param array  $props Extra props.
	 */
	private function coupon( $code, $props ) {
		$coupon = new WC_Coupon();
		$coupon->set_props(
			array_merge(
				array(
					'code'          => $code,
					'discount_type' => 'percent',
					'amount'        => 10,
				),
				$props
			)
		);
		$coupon->save();
	}

	/**
	 * Save settings.
	 *
	 * @param array $raw Raw settings.
	 */
	private function settings( $raw ) {
		update_option( Upsell_Order_Bump_Auto_Coupon::OPTION, Upsell_Order_Bump_Auto_Coupon::sanitize_settings( $raw ) );
	}

	/**
	 * URL coupon with items in the cart is applied at once.
	 */
	public function test_url_coupon_applied() {
		$this->settings( array( 'url_enabled' => 'on' ) );
		WC()->cart->add_to_cart( $this->product->get_id() );
		$_GET['coupon'] = 'SAVE10';
		Upsell_Order_Bump_Auto_Coupon::capture_url_coupon();
		$this->assertTrue( WC()->cart->has_discount( 'save10' ) );
	}

	/**
	 * Empty cart: kept in the session and applied after add to cart.
	 */
	public function test_url_coupon_waits_for_cart() {
		$this->settings(
			array(
				'url_enabled' => 'on',
				'url_param'   => 'promo',
			)
		);
		$_GET['promo'] = 'save10';
		Upsell_Order_Bump_Auto_Coupon::capture_url_coupon();
		$this->assertSame( 'save10', WC()->session->get( Upsell_Order_Bump_Auto_Coupon::SESSION_PENDING ) );

		WC()->cart->add_to_cart( $this->product->get_id() );
		WC()->cart->calculate_totals();
		$this->assertTrue( WC()->cart->has_discount( 'save10' ) );
		$this->assertNull( WC()->session->get( Upsell_Order_Bump_Auto_Coupon::SESSION_PENDING ) );
	}

	/**
	 * Coupon with a minimum spend waits until it is reached.
	 */
	public function test_url_coupon_waits_for_minimum() {
		$this->settings( array( 'url_enabled' => 'on' ) );
		WC()->cart->add_to_cart( $this->product->get_id() );
		$_GET['coupon'] = 'big50';
		Upsell_Order_Bump_Auto_Coupon::capture_url_coupon();
		$this->assertFalse( WC()->cart->has_discount( 'big50' ) );

		WC()->cart->add_to_cart( $this->product->get_id() );
		WC()->cart->calculate_totals();
		$this->assertTrue( WC()->cart->has_discount( 'big50' ) );
	}

	/**
	 * Unknown code or feature off: nothing stored.
	 */
	public function test_url_ignored() {
		$_GET['coupon'] = 'save10';
		Upsell_Order_Bump_Auto_Coupon::capture_url_coupon();
		$this->assertNull( WC()->session->get( Upsell_Order_Bump_Auto_Coupon::SESSION_PENDING ) );

		$this->settings( array( 'url_enabled' => 'on' ) );
		$_GET['coupon'] = 'nope';
		Upsell_Order_Bump_Auto_Coupon::capture_url_coupon();
		$this->assertNull( WC()->session->get( Upsell_Order_Bump_Auto_Coupon::SESSION_PENDING ) );
	}

	/**
	 * Rule by subtotal: added when reached, removed when no longer met.
	 */
	public function test_rule_min_subtotal() {
		$this->settings(
			array(
				'rules_enabled' => 'on',
				'rules'         => array(
					array(
						'coupon'       => 'save10',
						'min_subtotal' => '50',
						'enabled'      => 'on',
					),
				),
			)
		);
		$key = WC()->cart->add_to_cart( $this->product->get_id() );
		WC()->cart->calculate_totals();
		$this->assertFalse( WC()->cart->has_discount( 'save10' ) );

		WC()->cart->set_quantity( $key, 2 );
		$this->assertTrue( WC()->cart->has_discount( 'save10' ) );

		WC()->cart->set_quantity( $key, 1 );
		$this->assertFalse( WC()->cart->has_discount( 'save10' ) );
	}

	/**
	 * Rule by product.
	 */
	public function test_rule_product() {
		$this->settings(
			array(
				'rules_enabled' => 'on',
				'rules'         => array(
					array(
						'coupon'   => 'save10',
						'products' => array( $this->other->get_id() ),
					),
				),
			)
		);
		WC()->cart->add_to_cart( $this->product->get_id() );
		WC()->cart->calculate_totals();
		$this->assertFalse( WC()->cart->has_discount( 'save10' ) );

		WC()->cart->add_to_cart( $this->other->get_id() );
		WC()->cart->calculate_totals();
		$this->assertTrue( WC()->cart->has_discount( 'save10' ) );
	}

	/**
	 * Removed by the shopper: not re-added in that session.
	 */
	public function test_rule_respects_manual_removal() {
		$this->settings(
			array(
				'rules_enabled' => 'on',
				'rules'         => array( array( 'coupon' => 'save10' ) ),
			)
		);
		WC()->cart->add_to_cart( $this->product->get_id() );
		WC()->cart->calculate_totals();
		$this->assertTrue( WC()->cart->has_discount( 'save10' ) );

		WC()->cart->remove_coupon( 'save10' );
		WC()->cart->calculate_totals();
		$this->assertFalse( WC()->cart->has_discount( 'save10' ) );
	}

	/**
	 * A coupon typed by the shopper is never removed by the rules.
	 */
	public function test_manual_coupon_not_removed() {
		$this->settings(
			array(
				'rules_enabled' => 'on',
				'rules'         => array(
					array(
						'coupon'       => 'save10',
						'min_subtotal' => '500',
					),
				),
			)
		);
		WC()->cart->add_to_cart( $this->product->get_id() );
		WC()->cart->apply_coupon( 'save10' );
		WC()->cart->calculate_totals();
		$this->assertTrue( WC()->cart->has_discount( 'save10' ) );
	}

	/**
	 * Sanitizing.
	 */
	public function test_sanitize() {
		$out = Upsell_Order_Bump_Auto_Coupon::sanitize_settings(
			array(
				'url_param' => 'add-to-cart',
				'rules'     => array(
					array( 'coupon' => '' ),
					array(
						'coupon'       => ' SAVE10 ',
						'min_subtotal' => '-3',
						'products'     => '5, x, 5',
					),
				),
			)
		);
		$this->assertSame( 'coupon', $out['url_param'] );
		$this->assertCount( 1, $out['rules'] );
		$this->assertSame( 'save10', $out['rules'][0]['coupon'] );
		$this->assertSame( '', $out['rules'][0]['min_subtotal'] );
		$this->assertSame( array( 5 ), $out['rules'][0]['products'] );
	}
}
