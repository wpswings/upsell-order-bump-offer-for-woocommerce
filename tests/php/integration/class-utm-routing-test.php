<?php
/**
 * WPS-8861 Smart funnel routing on UTM source / medium / campaign.
 *
 * @package Upsell_Order_Bump_Offer_For_Woocommerce/Tests
 */

/**
 * UTM capture and the UTM visibility conditions used by bumps and funnels.
 *
 * @covers Upsell_Order_Bump_Utm
 */
class Utm_Routing_Test extends WPS_UBO_Test_Case {

	/**
	 * Tear down.
	 */
	public function tear_down() {
		Upsell_Order_Bump_Utm::reset();
		unset( $_COOKIE[ Upsell_Order_Bump_Utm::COOKIE ] );
		$_GET = array();
		delete_option( 'wc_dynamic_discount_rules' );
		parent::tear_down();
	}

	/**
	 * Landing with UTM parameters remembers them (cleaned, lowercase).
	 */
	public function test_capture() {
		$_GET = array(
			'utm_source'   => 'Facebook',
			'utm_campaign' => 'Black Friday<script>x</script>!',
			'utm_term'     => 'ignored',
		);
		( new Upsell_Order_Bump_Utm() )->capture();
		$this->assertSame( 'facebook', Upsell_Order_Bump_Utm::get( 'source' ) );
		$this->assertSame( 'black friday', Upsell_Order_Bump_Utm::get( 'campaign' ) );
		$this->assertSame( '', Upsell_Order_Bump_Utm::get( 'medium' ) );
	}

	/**
	 * Later requests read the cookie.
	 */
	public function test_cookie() {
		$_COOKIE[ Upsell_Order_Bump_Utm::COOKIE ] = wp_json_encode(
			array(
				'source' => 'newsletter',
				'medium' => 'email',
			)
		);
		$this->assertSame( 'newsletter', Upsell_Order_Bump_Utm::get( 'source' ) );
		$this->assertSame( 'email', Upsell_Order_Bump_Utm::get( 'medium' ) );
	}

	/**
	 * Conditions: is / is not with a comma separated list.
	 */
	public function test_rule_evaluation() {
		$_GET = array( 'utm_source' => 'instagram' );
		( new Upsell_Order_Bump_Utm() )->capture();
		$cart = WC()->cart;
		$this->assertTrue(
			wc_evaluate_rule_condition(
				array(
					'field'    => 'utm_source',
					'operator' => 'is',
					'value'    => array( 'facebook, Instagram' ),
				),
				$cart
			)
		);
		$this->assertFalse(
			wc_evaluate_rule_condition(
				array(
					'field'    => 'utm_source',
					'operator' => 'is_not',
					'value'    => array( 'instagram' ),
				),
				$cart
			)
		);
		$this->assertFalse(
			wc_evaluate_rule_condition(
				array(
					'field'    => 'utm_campaign',
					'operator' => 'is',
					'value'    => array( 'sale' ),
				),
				$cart
			),
			'no campaign remembered'
		);
		$this->assertTrue(
			wc_evaluate_rule_condition_block(
				array(
					'field'    => 'utm_source',
					'operator' => 'is',
					'value'    => array( 'instagram' ),
				),
				array()
			)
		);
	}

	/**
	 * Funnel routing: a funnel limited to "UTM Source is facebook" only passes for that source.
	 */
	public function test_funnel_conditions() {
		WC()->cart->add_to_cart( WPS_UBO_Test_Factory::simple_product()->get_id() );
		update_option(
			'wc_dynamic_discount_rules',
			array(
				'wps_funnel_one' => array(
					'5' => array(
						array(
							'field'    => 'utm_source',
							'operator' => 'is',
							'value'    => array( 'facebook' ),
						),
					),
				),
			)
		);
		$_GET = array( 'utm_source' => 'google' );
		( new Upsell_Order_Bump_Utm() )->capture();
		$this->assertFalse( wc_dynamic_discount_conditions_pass( 'wps_funnel_one', '5' ) );

		$_GET = array( 'utm_source' => 'facebook' );
		( new Upsell_Order_Bump_Utm() )->capture();
		$this->assertTrue( wc_dynamic_discount_conditions_pass( 'wps_funnel_one', '5' ) );
	}

	/**
	 * Builder input and order meta.
	 */
	public function test_input_and_order_meta() {
		$html = wc_render_value_input( 'utm_medium', 2, array( 'cpc', 'email' ), array() );
		$this->assertStringContainsString( 'type="text"', $html );
		$this->assertStringContainsString( 'name="rules[2][value][]"', $html );
		$this->assertStringContainsString( 'value="cpc, email"', $html );

		$_GET = array(
			'utm_source' => 'tiktok',
			'utm_medium' => 'video',
		);
		( new Upsell_Order_Bump_Utm() )->capture();
		$order = wc_create_order();
		( new Upsell_Order_Bump_Utm() )->save_to_order( $order );
		$this->assertSame( 'tiktok', $order->get_meta( '_wps_ubo_utm_source' ) );
		$this->assertSame( 'video', $order->get_meta( '_wps_ubo_utm_medium' ) );
	}
}
