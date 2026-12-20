<?php
/**
 * WPS-8890 Free / Pro version alignment.
 *
 * @package Upsell_Order_Bump_Offer_For_Woocommerce/Tests
 */

/**
 * Version alignment tests.
 *
 * @covers Upsell_Order_Bump_Version
 */
class Version_Alignment_Test extends WPS_UBO_Test_Case {

	/**
	 * Release is major.minor.
	 */
	public function test_release() {
		$this->assertSame( '3.2', Upsell_Order_Bump_Version::release( '3.2.0' ) );
		$this->assertSame( '3.2', Upsell_Order_Bump_Version::release( '3.2.11' ) );
		$this->assertSame( '4.0', Upsell_Order_Bump_Version::release( '4' ) );
	}

	/**
	 * Pro behind only when its release is older than free's (and free is 3.2.0+).
	 */
	public function test_pro_is_behind() {
		$this->assertTrue( Upsell_Order_Bump_Version::pro_is_behind( '3.2.0', '3.1.2' ) );
		$this->assertTrue( Upsell_Order_Bump_Version::pro_is_behind( '3.3.0', '3.2.5' ) );
		$this->assertFalse( Upsell_Order_Bump_Version::pro_is_behind( '3.2.1', '3.2.0' ), 'patch difference is fine' );
		$this->assertFalse( Upsell_Order_Bump_Version::pro_is_behind( '3.2.0', '3.2.0' ) );
		$this->assertFalse( Upsell_Order_Bump_Version::pro_is_behind( '3.2.0', '3.3.0' ), 'Pro newer: Pro shows its own notice' );
		$this->assertFalse( Upsell_Order_Bump_Version::pro_is_behind( '3.2.0', '' ), 'no Pro' );
		$this->assertFalse( Upsell_Order_Bump_Version::pro_is_behind( '3.1.8', '3.0.9' ), 'before aligned numbering' );
	}

	/**
	 * Free and plugin header agree.
	 */
	public function test_header_matches_constant() {
		$data = get_file_data( dirname( __DIR__, 3 ) . '/upsell-order-bump-offer-for-woocommerce.php', array( 'Version' => 'Version' ) );
		$this->assertSame( UPSELL_ORDER_BUMP_OFFER_FOR_WOOCOMMERCE_VERSION, $data['Version'] );
	}

	/**
	 * No notice without Pro.
	 */
	public function test_no_notice_without_pro() {
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'administrator' ) ) );
		ob_start();
		Upsell_Order_Bump_Version::render_notice();
		$html = ob_get_clean();
		if ( defined( 'UPSELL_ORDER_BUMP_OFFER_FOR_WOOCOMMERCE_PRO_VERSION' ) ) {
			$this->markTestSkipped( 'Pro is loaded in this run.' );
		}
		$this->assertSame( '', trim( $html ) );
	}
}
