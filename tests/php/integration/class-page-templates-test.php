<?php
/**
 * WPS-8865 Sales / landing page templates.
 *
 * @package Upsell_Order_Bump_Offer_For_Woocommerce/Tests
 */

/**
 * Templates parse into valid core blocks, are filled with a product and create draft pages.
 *
 * @covers Upsell_Order_Bump_Page_Templates
 */
class Page_Templates_Test extends WPS_UBO_Test_Case {

	/**
	 * Every block name used in a template.
	 *
	 * @param array $blocks Parsed blocks.
	 * @return string[]
	 */
	private function names( $blocks ) {
		$names = array();
		foreach ( $blocks as $block ) {
			if ( $block['blockName'] ) {
				$names[] = $block['blockName'];
			}
			$names = array_merge( $names, $this->names( $block['innerBlocks'] ) );
		}
		return $names;
	}

	/**
	 * Every template is made of registered core blocks only, with no free-floating HTML.
	 */
	public function test_templates_are_core_blocks() {
		$this->assertGreaterThanOrEqual( 4, count( Upsell_Order_Bump_Page_Templates::templates() ) );
		$registry = WP_Block_Type_Registry::get_instance();
		foreach ( array_keys( Upsell_Order_Bump_Page_Templates::templates() ) as $slug ) {
			$blocks = parse_blocks( Upsell_Order_Bump_Page_Templates::content( $slug ) );
			foreach ( $blocks as $block ) {
				if ( null === $block['blockName'] ) {
					$this->assertSame( '', trim( $block['innerHTML'] ), "{$slug}: top-level content outside a block" );
				}
			}
			foreach ( array_unique( $this->names( $blocks ) ) as $name ) {
				$this->assertTrue( $registry->is_registered( $name ), "{$slug}: {$name} is not a registered block" );
			}
			$this->assertStringNotContainsString( '{', wp_strip_all_tags( do_blocks( Upsell_Order_Bump_Page_Templates::content( $slug ) ) ), "{$slug}: placeholder left" );
		}
	}

	/**
	 * Sales template filled with a product: name, price, image and a buy-now link to checkout.
	 */
	public function test_product_fill() {
		$product = WPS_UBO_Test_Factory::simple_product();
		$product->set_name( 'Trail "Pro" Shoe' );
		$product->set_regular_price( '45' );
		$product->set_short_description( 'Light and grippy.' );
		$product->save();
		$html = Upsell_Order_Bump_Page_Templates::content( 'sales-page', $product );
		$this->assertStringContainsString( 'Trail &quot;Pro&quot; Shoe', $html );
		$this->assertStringContainsString( '45.00', $html );
		$this->assertStringContainsString( 'Light and grippy.', $html );
		$this->assertStringContainsString( 'add-to-cart=' . $product->get_id(), $html );
		$this->assertStringContainsString( wc_get_checkout_url(), $html );
		$this->assertStringNotContainsString( '&amp;#', $html, 'price entities not double encoded' );
	}

	/**
	 * Creating a page: draft with the template; opt-in templates use the form shortcode.
	 */
	public function test_create_page() {
		$product = WPS_UBO_Test_Factory::simple_product();
		$page    = Upsell_Order_Bump_Page_Templates::create_page( 'product-launch', $product->get_id() );
		$this->assertSame( 'draft', get_post_status( $page ) );
		$this->assertSame( $product->get_name(), get_the_title( $page ) );
		$this->assertStringContainsString( 'add-to-cart=' . $product->get_id(), get_post_field( 'post_content', $page ) );

		$lead = Upsell_Order_Bump_Page_Templates::create_page( 'lead-magnet', 0, 'Free guide' );
		$this->assertSame( 'Free guide', get_the_title( $lead ) );
		$this->assertStringContainsString( '[wps_optin_form]', get_post_field( 'post_content', $lead ) );
		$this->assertStringContainsString( '[wps_optin_form id="abc"]', Upsell_Order_Bump_Page_Templates::content( 'webinar', null, 'abc' ) );

		$this->assertSame( 0, Upsell_Order_Bump_Page_Templates::create_page( 'nope' ) );
	}

	/**
	 * After "Buy now" the visitor lands on the plain checkout address; other links are left alone.
	 */
	public function test_buy_now_redirect() {
		$product = WPS_UBO_Test_Factory::simple_product();
		$url     = Upsell_Order_Bump_Page_Templates::placeholders( $product )['{buy_url}'];
		$filter  = array( 'Upsell_Order_Bump_Page_Templates', 'buy_now_redirect' );
		$this->assertNotFalse( has_filter( 'woocommerce_add_to_cart_redirect' ) );

		wp_parse_str( (string) wp_parse_url( $url, PHP_URL_QUERY ), $_GET );
		$this->assertSame( (string) $product->get_id(), $_GET['add-to-cart'] );
		$this->assertSame( wc_get_checkout_url(), apply_filters( 'woocommerce_add_to_cart_redirect', false, $product ) );
		$this->assertSame( 'https://x.test/', call_user_func( $filter, 'https://x.test/' ), 'another redirect wins' );

		$_GET = array( 'add-to-cart' => (string) $product->get_id() );
		$this->assertFalse( call_user_func( $filter, false ) );
		$_GET = array();
	}

	/**
	 * No invented reviews or promises: these texts are placeholders.
	 */
	public function test_no_invented_claims() {
		foreach ( array_keys( Upsell_Order_Bump_Page_Templates::templates() ) as $slug ) {
			$html = Upsell_Order_Bump_Page_Templates::content( $slug );
			$this->assertDoesNotMatchRegularExpression( '/verified buyer|money-back|30.day|happy subscriber|1–2 business/i', $html, $slug );
		}
		$this->assertStringContainsString( '[Add a real customer quote]', do_shortcode( Upsell_Order_Bump_Page_Templates::content( 'sales-page' ) ) );
	}

	/**
	 * The form templates warn until an opt-in form exists.
	 */
	public function test_missing_form_warning() {
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'administrator' ) ) );
		set_current_screen( 'dashboard' );
		$_GET   = array(
			'page' => Upsell_Order_Bump_Page_Templates::PAGE,
			'tab'  => Upsell_Order_Bump_Page_Templates::TAB,
		);
		$render = static function () {
			ob_start();
			( new Upsell_Order_Bump_Page_Templates() )->render_tab_content();
			return ob_get_clean();
		};
		delete_option( 'wps_ubo_optin_forms' );
		$this->assertStringContainsString( 'tab=optin-leads&#038;form=new', $render() );
		update_option( 'wps_ubo_optin_forms', array( 'a' => array( 'title' => 'A' ) ) );
		$this->assertStringNotContainsString( 'form=new', $render() );
		delete_option( 'wps_ubo_optin_forms' );
		$_GET = array();
		set_current_screen( 'front' );
	}

	/**
	 * Templates are registered as block patterns.
	 */
	public function test_patterns_registered() {
		Upsell_Order_Bump_Page_Templates::register_patterns();
		$registry = WP_Block_Patterns_Registry::get_instance();
		foreach ( array_keys( Upsell_Order_Bump_Page_Templates::templates() ) as $slug ) {
			$this->assertTrue( $registry->is_registered( 'wps-upsell-funnel/' . $slug ), $slug );
		}
	}
}
