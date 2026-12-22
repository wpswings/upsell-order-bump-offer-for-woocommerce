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
	 * National formats per country.
	 *
	 * @dataProvider national_numbers
	 * @param string $typed    Typed number.
	 * @param string $dial     Chosen dial code.
	 * @param string $expected Stored number.
	 */
	public function test_normalize_national_formats( $typed, $dial, $expected ) {
		$this->assertSame( $expected, Upsell_Order_Bump_Phone_Field::normalize( $typed, $dial ) );
		$this->assertSame( $expected, Upsell_Order_Bump_Phone_Field::normalize( $expected, $dial ), 'stable when saved again' );
	}

	/**
	 * Numbers as shoppers type them.
	 *
	 * @return array[]
	 */
	public function national_numbers() {
		return array(
			'Italy landline keeps its 0'       => array( '06 1234 5678', '+39', '+390612345678' ),
			'Italy mobile'                     => array( '347 123 4567', '+39', '+393471234567' ),
			'Ivory Coast keeps its 0'          => array( '07 07 12 34 56', '+225', '+2250707123456' ),
			'Benin keeps its 0'                => array( '01 97 12 34 56', '+229', '+2290197123456' ),
			'Brazil area code 55'              => array( '55 99123-4567', '+55', '+5555991234567' ),
			'Brazil landline, area code 55'    => array( '55 3221-1234', '+55', '+555532211234' ),
			'Brazil typed with country code'   => array( '55 11 99123-4567', '+55', '+5511991234567' ),
			'Russia trunk 8'                   => array( '8 (912) 345-67-89', '+7', '+79123456789' ),
			'Russia area code starting with 8' => array( '800 555-35-35', '+7', '+78005553535' ),
			'Hungary trunk 06'                 => array( '06 20 123 4567', '+36', '+36201234567' ),
			'Hungary Budapest'                 => array( '06 1 234 5678', '+36', '+3612345678' ),
			'Belarus trunk 80'                 => array( '8 029 123-45-67', '+375', '+375291234567' ),
			'Norway typed with country code'   => array( '47 912 34 567', '+47', '+4791234567' ),
			'Norway number starting with 47'   => array( '47 12 34 56', '+47', '+4747123456' ),
			'US typed with 1'                  => array( '1 415 555 2671', '+1', '+14155552671' ),
			'US extension left out'            => array( '415 555 2671 ext 12', '+1', '+14155552671' ),
			'US short extension left out'      => array( '(415) 555-2671x12', '+1', '+14155552671' ),
			'Jamaica with area code'           => array( '876 555 1234', '+1876', '+18765551234' ),
			'Jamaica local number'             => array( '555 1234', '+1876', '+18765551234' ),
			'Guernsey mobile'                  => array( '07781 123456', '+441481', '+447781123456' ),
			'France'                           => array( '06 12 34 56 78', '+33', '+33612345678' ),
			'India mobile starting with 91'    => array( '91234 56789', '+91', '+919123456789' ),
		);
	}

	/**
	 * One bad billing phone gives one error for the billing field; a separate shipping phone is
	 * reported on its own field.
	 */
	public function test_classic_errors_per_field() {
		$data   = array(
			'billing_phone'             => '12',
			'billing_country'           => 'US',
			'shipping_phone'            => '12',
			'shipping_country'          => 'US',
			'ship_to_different_address' => false,
		);
		$errors = new WP_Error();
		$this->phone->validate_classic( $data, $errors );
		$this->assertCount( 1, $errors->get_error_messages() );
		$this->assertSame( array( 'id' => 'billing_phone' ), $errors->get_error_data() );

		$data['ship_to_different_address'] = true;
		$errors                            = new WP_Error();
		$this->phone->validate_classic( $data, $errors );
		$ids = array();
		foreach ( $errors->get_error_codes() as $code ) {
			$ids[] = $errors->get_error_data( $code )['id'];
		}
		$this->assertSame( array( 'billing_phone', 'shipping_phone' ), $ids );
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
		$this->assertSame( array( 'id' => 'billing_phone' ), $errors->get_error_data( 'billing_phone_validation' ) );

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
