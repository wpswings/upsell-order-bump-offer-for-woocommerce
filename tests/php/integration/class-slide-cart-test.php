<?php
/**
 * WPS-8842 Native slide cart.
 *
 * @package Upsell_Order_Bump_Offer_For_Woocommerce/Tests
 */

/**
 * Slide cart tests.
 *
 * @covers Upsell_Order_Bump_Slide_Cart
 */
class Slide_Cart_Test extends WPS_UBO_Test_Case {

	/**
	 * Slide cart instance.
	 *
	 * @var Upsell_Order_Bump_Slide_Cart
	 */
	private $sc;

	/**
	 * Set up.
	 */
	public function set_up() {
		parent::set_up();
		$this->sc = new Upsell_Order_Bump_Slide_Cart( '3.2.0' );
		update_option( Upsell_Order_Bump_Slide_Cart::OPTION, array( 'enabled' => 'on' ) );
	}

	/**
	 * Tear down.
	 */
	public function tear_down() {
		delete_option( Upsell_Order_Bump_Slide_Cart::OPTION );
		parent::tear_down();
	}

	/**
	 * Call an endpoint.
	 *
	 * @param string $name Endpoint suffix.
	 * @param array  $post Request.
	 * @return array|null
	 */
	private function call( $name, $post = array() ) {
		$post['nonce'] = isset( $post['nonce'] ) ? $post['nonce'] : wp_create_nonce( Upsell_Order_Bump_Slide_Cart::NONCE_ACTION );
		return $this->ajax_call( array( 'Upsell_Order_Bump_Slide_Cart', 'ajax_' . $name ), $post )['json'];
	}

	/**
	 * Off by default, fragments untouched when off.
	 */
	public function test_off_by_default() {
		delete_option( Upsell_Order_Bump_Slide_Cart::OPTION );
		$this->assertSame( 'off', Upsell_Order_Bump_Slide_Cart::get_settings()['enabled'] );
		$this->assertSame( array( 'x' => 1 ), $this->sc->fragments( array( 'x' => 1 ) ) );
	}

	/**
	 * Fragments carry the drawer body with lines and subtotal, and the count.
	 */
	public function test_fragments() {
		$product = WPS_UBO_Test_Factory::simple_product(
			array(
				'name'          => 'Mug',
				'regular_price' => '10',
			)
		);
		WC()->cart->add_to_cart( $product->get_id(), 2 );
		WC()->cart->calculate_totals();
		$f = $this->sc->fragments( array() );
		$this->assertArrayHasKey( Upsell_Order_Bump_Slide_Cart::BODY, $f );
		$this->assertStringContainsString( 'Mug', $f[ Upsell_Order_Bump_Slide_Cart::BODY ] );
		$this->assertStringContainsString( 'value="2"', $f[ Upsell_Order_Bump_Slide_Cart::BODY ] );
		$this->assertStringContainsString( '20.00', $f[ Upsell_Order_Bump_Slide_Cart::BODY ] );
		$this->assertStringContainsString( '>2<', $f[ Upsell_Order_Bump_Slide_Cart::COUNT ] );
	}

	/**
	 * Empty cart message.
	 */
	public function test_empty() {
		$this->assertStringContainsString( 'Your cart is empty.', Upsell_Order_Bump_Slide_Cart::body_html() );
	}

	/**
	 * Quantity change, then 0 removes the line.
	 */
	public function test_qty_and_remove() {
		$product = WPS_UBO_Test_Factory::simple_product();
		$key     = WC()->cart->add_to_cart( $product->get_id(), 1 );

		$res = $this->call( 'qty', array( 'key' => $key, 'qty' => 3 ) );
		$this->assertTrue( $res['success'] );
		$this->assertSame( 3, WC()->cart->get_cart_item( $key )['quantity'] );
		$this->assertArrayHasKey( Upsell_Order_Bump_Slide_Cart::BODY, $res['data']['fragments'] );

		$res = $this->call( 'qty', array( 'key' => $key, 'qty' => 0 ) );
		$this->assertTrue( $res['success'] );
		$this->assertTrue( WC()->cart->is_empty() );
	}

	/**
	 * Remove endpoint.
	 */
	public function test_remove() {
		$product = WPS_UBO_Test_Factory::simple_product();
		$key     = WC()->cart->add_to_cart( $product->get_id(), 1 );
		$this->assertTrue( $this->call( 'remove', array( 'key' => $key ) )['success'] );
		$this->assertTrue( WC()->cart->is_empty() );
	}

	/**
	 * Quantity is capped by stock.
	 */
	public function test_qty_capped_by_stock() {
		$product = WPS_UBO_Test_Factory::simple_product();
		$product->set_manage_stock( true );
		$product->set_stock_quantity( 4 );
		$product->save();
		$key = WC()->cart->add_to_cart( $product->get_id(), 1 );
		$res = $this->call( 'qty', array( 'key' => $key, 'qty' => 50 ) );
		$this->assertSame( 4, WC()->cart->get_cart_item( $key )['quantity'] );
		$this->assertStringContainsString( 'at most 4', $res['data']['message'] );

		$res = $this->call( 'qty', array( 'key' => $key, 'qty' => 2 ) );
		$this->assertSame( '', $res['data']['message'] );
	}

	/**
	 * Order bump lines show a fixed quantity (as in the cart block); normal lines keep the controls.
	 */
	public function test_bump_line_is_read_only() {
		$public = new Upsell_Order_Bump_Offer_For_Woocommerce_Public( 'upsell-order-bump-offer-for-woocommerce', '3.2.0' );
		add_filter( 'woocommerce_store_api_product_quantity_editable', array( $public, 'wps_ubo_bump_line_quantity_editable' ), 10, 3 );
		$product = WPS_UBO_Test_Factory::simple_product();
		$offer   = WPS_UBO_Test_Factory::simple_product();
		WC()->cart->add_to_cart( $product->get_id(), 1 );
		$this->assertStringContainsString( 'wps-ubo-sc__step', Upsell_Order_Bump_Slide_Cart::body_html() );

		WC()->cart->empty_cart();
		WC()->cart->add_to_cart( $offer->get_id(), 1, 0, array(), array( 'wps_ubo_offer_product' => 'x' ) );
		$html = Upsell_Order_Bump_Slide_Cart::body_html();
		$this->assertStringNotContainsString( 'wps-ubo-sc__step', $html );
		$this->assertStringContainsString( 'wps-ubo-sc__qty-fixed', $html );
		remove_filter( 'woocommerce_store_api_product_quantity_editable', array( $public, 'wps_ubo_bump_line_quantity_editable' ), 10 );
	}

	/**
	 * Cross-sells are offered and can be added; products already in the cart are not offered.
	 */
	public function test_upsells_and_add() {
		$extra = WPS_UBO_Test_Factory::simple_product( array( 'name' => 'Case' ) );
		$main  = WPS_UBO_Test_Factory::simple_product( array( 'name' => 'Phone' ) );
		$main->set_cross_sell_ids( array( $extra->get_id() ) );
		$main->save();
		WC()->cart->add_to_cart( $main->get_id(), 1 );

		$offers = Upsell_Order_Bump_Slide_Cart::upsell_products( 3 );
		$this->assertSame( array( $extra->get_id() ), array_map( static fn( $p ) => $p->get_id(), $offers ) );
		$this->assertStringContainsString( 'data-product="' . $extra->get_id() . '"', Upsell_Order_Bump_Slide_Cart::body_html() );

		$this->assertTrue( $this->call( 'add', array( 'product_id' => $extra->get_id() ) )['success'] );
		$this->assertSame( 2, WC()->cart->get_cart_contents_count() );
		$this->assertSame( array(), Upsell_Order_Bump_Slide_Cart::upsell_products( 3 ) );
	}

	/**
	 * Coupon apply, invalid coupon message, remove.
	 */
	public function test_coupon() {
		$product = WPS_UBO_Test_Factory::simple_product( array( 'regular_price' => '50' ) );
		WC()->cart->add_to_cart( $product->get_id(), 1 );
		$coupon = new WC_Coupon();
		$coupon->set_code( 'sc10' );
		$coupon->set_discount_type( 'percent' );
		$coupon->set_amount( 10 );
		$coupon->save();

		$res = $this->call( 'coupon', array( 'code' => 'SC10' ) );
		$this->assertTrue( $res['success'] );
		$this->assertContains( 'sc10', WC()->cart->get_applied_coupons() );
		$this->assertStringContainsString( 'Coupon: sc10', $res['data']['fragments'][ Upsell_Order_Bump_Slide_Cart::BODY ] );

		$res = $this->call( 'coupon', array( 'code' => 'nope' ) );
		$this->assertStringContainsString( '"nope"', $res['data']['message'] );
		$this->assertStringNotContainsString( '&quot;', $res['data']['message'] );

		$this->call( 'coupon', array( 'code' => 'sc10', 'remove' => 1 ) );
		$this->assertSame( array(), WC()->cart->get_applied_coupons() );
	}

	/**
	 * Cart and checkout pages are excluded from speculative loading.
	 */
	public function test_no_cart_prefetch() {
		$page = self::factory()->post->create( array( 'post_type' => 'page', 'post_name' => 'my-checkout' ) ); // phpcs:ignore WordPress.Arrays.ArrayDeclarationSpacing.AssociativeArrayFound
		$this->set_permalink_structure( '/%postname%/' );
		update_option( 'woocommerce_checkout_page_id', $page );
		$this->assertContains( '/my-checkout/*', Upsell_Order_Bump_Slide_Cart::no_cart_prefetch( array() ) );
	}

	/**
	 * Bad nonce: "expired" so the script refreshes and retries.
	 */
	public function test_bad_nonce() {
		$res = $this->call( 'remove', array( 'nonce' => 'bad', 'key' => 'x' ) );
		$this->assertFalse( $res['success'] );
		$this->assertSame( 'expired', $res['data']['code'] );
	}

	/**
	 * Settings sanitizing (selectors can't carry markup).
	 */
	public function test_sanitize() {
		$out = Upsell_Order_Bump_Slide_Cart::sanitize_settings(
			array(
				'enabled'      => 'on',
				'side'         => 'top',
				'selectors'    => '.cart a, </style><script>x</script>{color:red}',
				'upsell_limit' => 99,
				'color_accent' => 'red',
			)
		);
		$this->assertSame( 'right', $out['side'] );
		$this->assertStringNotContainsString( '<', $out['selectors'] );
		$this->assertStringNotContainsString( '{', $out['selectors'] );
		$this->assertSame( 6, $out['upsell_limit'] );
		$this->assertSame( '#2271b1', $out['color_accent'] );
		$this->assertSame( 'on', $out['show_coupon'] );
	}
}
