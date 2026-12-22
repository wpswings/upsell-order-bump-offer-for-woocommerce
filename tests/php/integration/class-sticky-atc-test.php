<?php
/**
 * WPS-8885 Sticky add-to-cart bar.
 *
 * @package Upsell_Order_Bump_Offer_For_Woocommerce/Tests
 */

/**
 * Sticky add-to-cart tests.
 *
 * @covers Upsell_Order_Bump_Sticky_Atc
 */
class Sticky_Atc_Test extends WPS_UBO_Test_Case {

	/**
	 * Tear down.
	 */
	public function tear_down() {
		delete_option( Upsell_Order_Bump_Sticky_Atc::OPTION );
		parent::tear_down();
	}

	/**
	 * Enable.
	 *
	 * @param array $extra Extra settings.
	 */
	private function enable( $extra = array() ) {
		update_option( Upsell_Order_Bump_Sticky_Atc::OPTION, Upsell_Order_Bump_Sticky_Atc::sanitize_settings( array_merge( array( 'enabled' => 'on' ), $extra ) ) );
	}

	/**
	 * Off by default.
	 */
	public function test_off_by_default() {
		$product = WPS_UBO_Test_Factory::simple_product();
		$this->assertFalse( Upsell_Order_Bump_Sticky_Atc::shows_for( $product ) );
	}

	/**
	 * Shown for purchasable products; not for out of stock, grouped, excluded or no devices.
	 */
	public function test_shows_for() {
		$product = WPS_UBO_Test_Factory::simple_product();
		$oos     = WPS_UBO_Test_Factory::simple_product( array( 'stock_status' => 'outofstock' ) );
		$this->enable();
		$this->assertTrue( Upsell_Order_Bump_Sticky_Atc::shows_for( $product ) );
		$this->assertFalse( Upsell_Order_Bump_Sticky_Atc::shows_for( $oos ) );
		$this->assertTrue( Upsell_Order_Bump_Sticky_Atc::shows_for( WPS_UBO_Test_Factory::variable_product() ) );

		$grouped = new WC_Product_Grouped();
		$grouped->set_name( 'Group' );
		$grouped->save();
		$this->assertFalse( Upsell_Order_Bump_Sticky_Atc::shows_for( $grouped ) );

		$this->enable( array( 'exclude' => array( $product->get_id() ) ) );
		$this->assertFalse( Upsell_Order_Bump_Sticky_Atc::shows_for( $product ) );

		$this->enable( array( 'devices' => array() ) );
		$this->assertFalse( Upsell_Order_Bump_Sticky_Atc::shows_for( $oos ) );
	}

	/**
	 * Markup: product name, price, quantity, button text and device classes.
	 */
	public function test_markup() {
		$product  = WPS_UBO_Test_Factory::simple_product(
			array(
				'name'          => 'Blue <b>Mug</b>',
				'regular_price' => '12',
			)
		);
		$settings = Upsell_Order_Bump_Sticky_Atc::sanitize_settings(
			array(
				'enabled'     => 'on',
				'position'    => 'top',
				'devices'     => array( 'mobile' ),
				'button_text' => 'Buy now',
			)
		);
		$html     = Upsell_Order_Bump_Sticky_Atc::markup( $product, $settings );
		$this->assertStringContainsString( 'wps-ubo-satc--top', $html );
		$this->assertStringContainsString( 'wps-ubo-satc--hide-desktop', $html );
		$this->assertStringNotContainsString( 'wps-ubo-satc--hide-mobile', $html );
		$this->assertStringContainsString( 'Blue &lt;b&gt;Mug&lt;/b&gt;', $html );
		$this->assertStringContainsString( '>Buy now<', $html );
		$this->assertStringContainsString( 'wps-ubo-satc__qty', $html );
		$this->assertStringContainsString( '12.00', $html );
	}

	/**
	 * Variable products start with "Select options".
	 */
	public function test_markup_variable() {
		$settings = Upsell_Order_Bump_Sticky_Atc::sanitize_settings( array( 'enabled' => 'on' ) );
		$html     = Upsell_Order_Bump_Sticky_Atc::markup( WPS_UBO_Test_Factory::variable_product(), $settings );
		$this->assertStringContainsString( '>Select options<', $html );
		$this->assertStringContainsString( 'data-choose=', $html );
	}

	/**
	 * Sanitizing.
	 */
	public function test_sanitize() {
		$out = Upsell_Order_Bump_Sticky_Atc::sanitize_settings(
			array(
				'enabled'     => 'yes',
				'position'    => 'left',
				'devices'     => array( 'tv', 'mobile' ),
				'color_bg'    => 'javascript:',
				'button_text' => str_repeat( 'x', 80 ),
				'show_qty'    => 'off',
			)
		);
		$this->assertSame( 'off', $out['enabled'] );
		$this->assertSame( 'bottom', $out['position'] );
		$this->assertSame( array( 'mobile' ), $out['devices'] );
		$this->assertSame( '#ffffff', $out['color_bg'] );
		$this->assertSame( 40, mb_strlen( $out['button_text'] ) );
		$this->assertSame( 'off', $out['show_qty'] );
		$this->assertSame( 'on', $out['show_image'] );
	}
}
