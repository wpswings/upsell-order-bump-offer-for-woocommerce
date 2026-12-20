<?php
/**
 * WPS-8851 Advanced phone field.
 *
 * @package Upsell_Order_Bump_Offer_For_Woocommerce/Tests
 */

/**
 * Normalising, validation and the classic / block checkout paths.
 *
 * @covers Upsell_Order_Bump_Phone_Field
 */
class Phone_Field_Test extends WPS_UBO_Test_Case {

	/**
	 * Instance.
	 *
	 * @var Upsell_Order_Bump_Phone_Field
	 */
	private $phone;

	/**
	 * Set up.
	 */
	public function set_up() {
		parent::set_up();
		$this->phone = new Upsell_Order_Bump_Phone_Field( '3.2.0' );
		update_option( Upsell_Order_Bump_Phone_Field::OPTION, array( 'enabled' => 'on' ) );
	}

	/**
	 * Tear down.
	 */
	public function tear_down() {
		delete_option( Upsell_Order_Bump_Phone_Field::OPTION );
		$_POST = array();
		parent::tear_down();
	}

	/**
	 * Normalising.
	 */
	public function test_normalize() {
		$this->assertSame( '+447911123456', Upsell_Order_Bump_Phone_Field::normalize( '07911 123456', '+44' ) );
		$this->assertSame( '+447911123456', Upsell_Order_Bump_Phone_Field::normalize( '07911 123456', '', 'GB' ), 'country fallback' );
		$this->assertSame( '+15125550123', Upsell_Order_Bump_Phone_Field::normalize( '(512) 555-0123', '+1' ) );
		$this->assertSame( '+919876543210', Upsell_Order_Bump_Phone_Field::normalize( '+91 98765 43210', '+44' ), 'own + code wins' );
		$this->assertSame( '+919876543210', Upsell_Order_Bump_Phone_Field::normalize( '0091 98765 43210', '+1' ) );
		$this->assertSame( '+447911123456', Upsell_Order_Bump_Phone_Field::normalize( '447911123456', '+44' ), 'code typed without +' );
		$this->assertSame( '', Upsell_Order_Bump_Phone_Field::normalize( 'n/a', '+44' ) );
	}

	/**
	 * Length validation and settings.
	 */
	public function test_valid_and_settings() {
		$this->assertTrue( Upsell_Order_Bump_Phone_Field::is_valid( '+447911123456' ) );
		$this->assertFalse( Upsell_Order_Bump_Phone_Field::is_valid( '+4412' ) );
		$this->assertFalse( Upsell_Order_Bump_Phone_Field::is_valid( '+1234567890123456' ) );
		$s = Upsell_Order_Bump_Phone_Field::sanitize_settings( array( 'min_digits' => 20, 'max_digits' => 2 ) ); // phpcs:ignore WordPress.Arrays.ArrayDeclarationSpacing.AssociativeArrayFound
		$this->assertSame( array( 4, 15 ), array( $s['min_digits'], $s['max_digits'] ) );
	}

	/**
	 * Classic checkout: stored in international format with the chosen code; errors per field.
	 */
	public function test_classic_checkout() {
		$_POST[ Upsell_Order_Bump_Phone_Field::CC_FIELD ] = array( 'billing' => '+44' );
		$data = $this->phone->posted_data(
			array(
				'billing_phone'   => '07911 123456',
				'billing_country' => 'US',
			)
		);
		$this->assertSame( '+447911123456', $data['billing_phone'], 'picked code beats the address country' );

		$errors = new WP_Error();
		$this->phone->validate_classic( $data, $errors );
		$this->assertFalse( $errors->has_errors() );

		$errors = new WP_Error();
		$this->phone->validate_classic(
			array(
				'billing_phone'   => '123',
				'billing_country' => 'US',
			),
			$errors
		);
		$this->assertTrue( $errors->has_errors() );
		$this->assertSame( array( 'id' => 'billing_phone' ), $errors->get_error_data( 'validation' ) );

		update_option( Upsell_Order_Bump_Phone_Field::OPTION, array( 'enabled' => 'on', 'format' => 'as_typed' ) ); // phpcs:ignore WordPress.Arrays.ArrayDeclarationSpacing.AssociativeArrayFound
		$data = $this->phone->posted_data( array( 'billing_phone' => '07911 123456' ) );
		$this->assertSame( '07911 123456', $data['billing_phone'] );
	}

	/**
	 * Required flag.
	 */
	public function test_required_flag() {
		update_option( Upsell_Order_Bump_Phone_Field::OPTION, array( 'enabled' => 'on', 'required' => 'on' ) ); // phpcs:ignore WordPress.Arrays.ArrayDeclarationSpacing.AssociativeArrayFound
		$fields = $this->phone->phone_fields( array( 'billing_phone' => array( 'required' => false ) ) );
		$this->assertTrue( $fields['billing_phone']['required'] );
	}

	/**
	 * Checkout block: normalised on the order, invalid number rejected.
	 */
	public function test_block_checkout() {
		$order = new WC_Order();
		$order->set_billing_country( 'GB' );
		$order->set_billing_phone( '07911 123456' );
		$this->phone->validate_block( $order, new WP_REST_Request( 'POST', '/wc/store/v1/checkout' ) );
		$this->assertSame( '+447911123456', $order->get_billing_phone() );

		$order->set_billing_phone( '12' );
		$this->expectException( \Automattic\WooCommerce\StoreApi\Exceptions\RouteException::class );
		$this->phone->validate_block( $order, new WP_REST_Request( 'POST', '/wc/store/v1/checkout' ) );
	}

	/**
	 * Off: nothing changes.
	 */
	public function test_disabled() {
		delete_option( Upsell_Order_Bump_Phone_Field::OPTION );
		$data = $this->phone->posted_data( array( 'billing_phone' => '07911 123456' ) );
		$this->assertSame( '07911 123456', $data['billing_phone'] );
	}
}
