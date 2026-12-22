<?php
/**
 * WPS-8849 One-page checkout templates.
 *
 * @package Upsell_Order_Bump_Offer_For_Woocommerce/Tests
 */

/**
 * Templates, the one-page checkout shortcode and its picker endpoint.
 *
 * @covers Upsell_Order_Bump_Checkout_Templates
 */
class Checkout_Templates_Test extends WPS_UBO_Test_Case {

	/**
	 * Instance.
	 *
	 * @var Upsell_Order_Bump_Checkout_Templates
	 */
	private $ct;

	/**
	 * Set up.
	 */
	public function set_up() {
		parent::set_up();
		// Earlier admin tests may leave an admin screen set; templates are front-end only.
		set_current_screen( 'front' );
		$this->ct = new Upsell_Order_Bump_Checkout_Templates( '3.2.0' );
	}

	/**
	 * Tear down.
	 */
	public function tear_down() {
		delete_option( Upsell_Order_Bump_Checkout_Templates::OPTION );
		parent::tear_down();
	}

	/**
	 * Page with content, made current.
	 *
	 * @param string $content Content.
	 * @return int
	 */
	private function visit( $content ) {
		$id = self::factory()->post->create(
			array(
				'post_type'    => 'page',
				'post_content' => $content,
			)
		);
		$this->go_to( get_permalink( $id ) );
		self::reset_page_type_cache();
		return $id;
	}

	/**
	 * WooCommerce caches "is this the checkout page" for the request; tests visit several pages.
	 */
	private static function reset_page_type_cache() {
		$class = 'Automattic\\WooCommerce\\Blocks\\Utils\\CartCheckoutUtils';
		foreach ( array( 'is_checkout_page', 'is_cart_page' ) as $prop ) {
			if ( class_exists( $class ) && property_exists( $class, $prop ) ) {
				$ref = new ReflectionProperty( $class, $prop );
				$ref->setAccessible( true );
				$ref->setValue( null, null );
			}
		}
	}

	/**
	 * Sanitizing.
	 */
	public function test_sanitize() {
		$s = Upsell_Order_Bump_Checkout_Templates::sanitize_settings(
			array(
				'enabled'  => 'on',
				'template' => 'bogus',
				'accent'   => 'red',
				'trust'    => '<b>Safe</b>',
			)
		);
		$this->assertSame( 'two_column', $s['template'] );
		$this->assertSame( '#2271b1', $s['accent'] );
		$this->assertSame( 'Safe', $s['trust'] );
	}

	/**
	 * Template on the classic checkout page only when enabled.
	 */
	public function test_template_on_classic_checkout() {
		$page = $this->visit( '[woocommerce_checkout]' );
		update_option( 'woocommerce_checkout_page_id', $page );
		self::reset_page_type_cache();
		$this->assertSame( '', Upsell_Order_Bump_Checkout_Templates::current_template() );

		update_option( Upsell_Order_Bump_Checkout_Templates::OPTION, array( 'enabled' => 'on', 'template' => 'focused' ) ); // phpcs:ignore WordPress.Arrays.ArrayDeclarationSpacing.AssociativeArrayFound
		$this->assertSame( 'focused', Upsell_Order_Bump_Checkout_Templates::current_template() );
		$this->assertContains( 'wps-ubo-ct--focused', $this->ct->body_class( array() ) );

		$block = $this->visit( '<!-- wp:woocommerce/checkout --><div class="wp-block-woocommerce-checkout"></div><!-- /wp:woocommerce/checkout -->' );
		update_option( 'woocommerce_checkout_page_id', $block );
		self::reset_page_type_cache();
		$this->assertSame( '', Upsell_Order_Bump_Checkout_Templates::current_template(), 'Checkout block keeps its own layout' );
	}

	/**
	 * Shortcode page: is a checkout page, uses its template attribute, prefills the cart.
	 */
	public function test_one_page_checkout_page() {
		$a = WPS_UBO_Test_Factory::simple_product( array( 'regular_price' => '10' ) );
		$b = WPS_UBO_Test_Factory::simple_product( array( 'regular_price' => '20' ) );
		$this->visit( '[wps_one_page_checkout products="' . $a->get_id() . ',' . $b->get_id() . '" template="compact" default="' . $b->get_id() . '"]' );

		$this->assertTrue( is_checkout() );
		$this->assertSame( 'compact', Upsell_Order_Bump_Checkout_Templates::current_template() );

		WC()->cart->empty_cart();
		$this->ct->prefill_cart();
		$ids = wp_list_pluck( WC()->cart->get_cart(), 'product_id' );
		$this->assertSame( array( $b->get_id() ), array_values( $ids ) );

		$html = $this->ct->shortcode(
			array(
				'products' => $a->get_id() . ',' . $b->get_id(),
			)
		);
		$this->assertStringContainsString( 'wps-ubo-opc__list', $html );
		$this->assertStringContainsString( 'data-product="' . $b->get_id() . '"', $html );
		$this->assertMatchesRegularExpression( '/wps-ubo-opc__item is-selected" data-product="' . $b->get_id() . '"/', $html );
	}

	/**
	 * The shopper removed the last product: the default is not put back until a product is added.
	 */
	public function test_no_prefill_after_manual_removal() {
		$p    = WPS_UBO_Test_Factory::simple_product( array( 'regular_price' => '10' ) );
		$page = $this->visit( '[wps_one_page_checkout products="' . $p->get_id() . '"]' );
		WC()->cart->empty_cart();
		$this->ct->prefill_cart();
		$this->assertFalse( WC()->cart->is_empty() );

		$post = array(
			'nonce'      => wp_create_nonce( Upsell_Order_Bump_Checkout_Templates::OPC_NONCE ),
			'product_id' => $p->get_id(),
			'page'       => $page,
		);
		$r    = $this->ajax_call( array( $this->ct, 'ajax_toggle' ), $post );
		$this->assertTrue( $r['json']['data']['empty'] );
		$this->ct->prefill_cart();
		$this->assertTrue( WC()->cart->is_empty(), 'stays empty after a removal' );

		// Another one-page checkout still gets its default product.
		$this->visit( '[wps_one_page_checkout products="' . $p->get_id() . '"]' );
		$this->ct->prefill_cart();
		$this->assertFalse( WC()->cart->is_empty() );
		WC()->cart->empty_cart();

		// Added again and ordered (cart emptied by WooCommerce): prefilled on the next visit.
		$this->ajax_call( array( $this->ct, 'ajax_toggle' ), $post );
		WC()->cart->empty_cart();
		$this->go_to( get_permalink( $page ) );
		$this->ct->prefill_cart();
		$this->assertFalse( WC()->cart->is_empty() );
	}

	/**
	 * Picker endpoint adds and removes; rejects bad nonce and non-simple products.
	 */
	public function test_toggle_endpoint() {
		$p = WPS_UBO_Test_Factory::simple_product( array( 'regular_price' => '10' ) );
		WC()->cart->empty_cart();
		$cb    = array( $this->ct, 'ajax_toggle' );
		$nonce = wp_create_nonce( Upsell_Order_Bump_Checkout_Templates::OPC_NONCE );

		$r = $this->ajax_call( $cb, array( 'nonce' => $nonce, 'product_id' => $p->get_id() ) ); // phpcs:ignore WordPress.Arrays.ArrayDeclarationSpacing.AssociativeArrayFound
		$this->assertTrue( $r['json']['success'] );
		$this->assertTrue( $r['json']['data']['selected'] );
		$this->assertSame( 1, WC()->cart->get_cart_contents_count() );

		$r = $this->ajax_call( $cb, array( 'nonce' => $nonce, 'product_id' => $p->get_id() ) ); // phpcs:ignore WordPress.Arrays.ArrayDeclarationSpacing.AssociativeArrayFound
		$this->assertFalse( $r['json']['data']['selected'] );
		$this->assertTrue( $r['json']['data']['empty'] );

		$r = $this->ajax_call( $cb, array( 'nonce' => 'bad', 'product_id' => $p->get_id() ) ); // phpcs:ignore WordPress.Arrays.ArrayDeclarationSpacing.AssociativeArrayFound
		$this->assertFalse( $r['json']['success'] );

		$v = WPS_UBO_Test_Factory::variable_product();
		$r = $this->ajax_call( $cb, array( 'nonce' => $nonce, 'product_id' => $v->get_id() ) ); // phpcs:ignore WordPress.Arrays.ArrayDeclarationSpacing.AssociativeArrayFound
		$this->assertFalse( $r['json']['success'] );
		$this->assertTrue( WC()->cart->is_empty() );
	}
}
