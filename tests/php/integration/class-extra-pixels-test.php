<?php
/**
 * WPS-8868 TikTok, Pinterest and Snapchat pixels.
 *
 * @package Upsell_Order_Bump_Offer_For_Woocommerce/Tests
 */

/**
 * Extra pixels tests.
 *
 * @covers Upsell_Order_Bump_Extra_Pixels
 */
class Extra_Pixels_Test extends WPS_UBO_Test_Case {

	/**
	 * Tear down.
	 */
	public function tear_down() {
		delete_option( Upsell_Order_Bump_Extra_Pixels::OPTION );
		wp_deregister_script( Upsell_Order_Bump_Extra_Pixels::HANDLE );
		parent::tear_down();
	}

	/**
	 * Turn all platforms on.
	 */
	private function enable_all() {
		update_option(
			Upsell_Order_Bump_Extra_Pixels::OPTION,
			Upsell_Order_Bump_Extra_Pixels::sanitize_settings(
				array(
					'tiktok'    => array( 'pixel_id' => 'c4abc123', 'base' => 'yes', 'purchase' => 'yes' ),
					'pinterest' => array( 'pixel_id' => '2612345678901', 'base' => 'yes', 'purchase' => 'yes' ),
					'snapchat'  => array( 'pixel_id' => '1A2B3C4D-1234-5678-9ABC-1234567890AB', 'base' => 'yes', 'purchase' => 'yes' ),
				)
			)
		);
	}

	/**
	 * Queued inline purchase script.
	 *
	 * @return string
	 */
	private function queued_js() {
		$after = wp_scripts()->get_data( Upsell_Order_Bump_Extra_Pixels::HANDLE, 'after' );
		return is_array( $after ) ? implode( '', $after ) : '';
	}

	/**
	 * Ids are cleaned per platform.
	 */
	public function test_sanitize_ids() {
		$this->assertSame( 'C4ABC123ALERT1', Upsell_Order_Bump_Extra_Pixels::sanitize_id( 'tiktok', 'c4abc-123"); alert(1)' ) );
		$this->assertSame( '2612345678901', Upsell_Order_Bump_Extra_Pixels::sanitize_id( 'pinterest', '2612-345678901x' ) );
		$this->assertSame( '1a2b3c4d-1234', Upsell_Order_Bump_Extra_Pixels::sanitize_id( 'snapchat', '1A2B3C4D-1234<' ) );
	}

	/**
	 * Base codes printed only when on and with an id.
	 */
	public function test_base_codes() {
		ob_start();
		Upsell_Order_Bump_Extra_Pixels::print_base_codes();
		$this->assertSame( '', ob_get_clean() );

		$this->enable_all();
		ob_start();
		Upsell_Order_Bump_Extra_Pixels::print_base_codes();
		$html = ob_get_clean();
		$this->assertStringContainsString( 'ttq.load("C4ABC123")', $html );
		$this->assertStringContainsString( 'pintrk("load","2612345678901")', $html );
		$this->assertStringContainsString( 'snaptr("init","1a2b3c4d-1234-5678-9abc-1234567890ab")', $html );
		$this->assertStringContainsString( 'PAGE_VIEW', $html );
	}

	/**
	 * Thank-you page: one purchase event per platform, once per order.
	 */
	public function test_thankyou_purchase_once() {
		$this->enable_all();
		$product = WPS_UBO_Test_Factory::simple_product( array( 'regular_price' => '25' ) );
		$order   = WPS_UBO_Test_Factory::order( array( $product ), 'processing' );

		Upsell_Order_Bump_Extra_Pixels::track_thankyou( $order->get_id() );
		$js = $this->queued_js();
		$this->assertStringContainsString( 'ttq.track("CompletePayment"', $js );
		$this->assertStringContainsString( 'pintrk("track","checkout"', $js );
		$this->assertStringContainsString( 'snaptr("track","PURCHASE"', $js );
		$this->assertStringContainsString( '"content_id":"' . $product->get_id() . '"', $js );

		wp_deregister_script( Upsell_Order_Bump_Extra_Pixels::HANDLE );
		Upsell_Order_Bump_Extra_Pixels::track_thankyou( $order->get_id() );
		$this->assertSame( '', $this->queued_js() );
	}

	/**
	 * Parent order already sent on the offer page: only upsell items and the difference.
	 */
	public function test_thankyou_upsell_only_after_parent() {
		$this->enable_all();
		$main   = WPS_UBO_Test_Factory::simple_product( array( 'regular_price' => '40' ) );
		$upsell = WPS_UBO_Test_Factory::simple_product( array( 'regular_price' => '15' ) );
		$order  = WPS_UBO_Test_Factory::order( array( $main, $upsell ), 'processing' );
		foreach ( $order->get_items() as $item ) {
			if ( $item->get_product_id() === $upsell->get_id() ) {
				$item->update_meta_data( 'is_upsell_purchase', 'true' );
				$item->save();
			}
		}
		$order->update_meta_data( Upsell_Order_Bump_Extra_Pixels::META_PARENT, array( 'order_total' => 40 ) );
		$order->save();

		Upsell_Order_Bump_Extra_Pixels::track_thankyou( $order->get_id() );
		$js = $this->queued_js();
		$this->assertStringContainsString( '"content_id":"' . $upsell->get_id() . '"', $js );
		$this->assertStringNotContainsString( '"content_id":"' . $main->get_id() . '"', $js );
		$this->assertMatchesRegularExpression( '/"value":15(\.0+)?[,}]/', $js );

		// Not the ids already sent for the parent order.
		$number = $order->get_order_number();
		$this->assertStringContainsString( '"event_id":"order_' . $number . '_upsell"', $js );
		$this->assertStringContainsString( '"order_id":"' . $number . '_upsell"', $js );
		$this->assertStringContainsString( '"transaction_id":"' . $number . '_upsell"', $js );
		$this->assertStringNotContainsString( '"order_' . $number . '"', $js );
		$this->assertStringNotContainsString( '"' . $number . '"', $js );
	}

	/**
	 * The settings warn when the purchase event is on without the base code.
	 */
	public function test_purchase_without_base_warning() {
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'administrator' ) ) );
		$_GET['page'] = Upsell_Order_Bump_Extra_Pixels_Admin::PAGE;
		$_GET['tab']  = Upsell_Order_Bump_Extra_Pixels_Admin::TAB;
		foreach ( array( 'no' => 1, 'yes' => 0 ) as $base => $warnings ) {
			update_option( Upsell_Order_Bump_Extra_Pixels::OPTION, array( 'tiktok' => array( 'pixel_id' => 'C4ABC', 'base' => $base, 'purchase' => 'yes' ) ) );
			ob_start();
			( new Upsell_Order_Bump_Extra_Pixels_Admin() )->render_tab_content();
			$this->assertSame( $warnings, substr_count( ob_get_clean(), 'wps-ubo-extra-pixels__warn' ) );
		}
		unset( $_GET['page'], $_GET['tab'] );
	}

	/**
	 * Purchase off: nothing queued.
	 */
	public function test_purchase_off() {
		update_option(
			Upsell_Order_Bump_Extra_Pixels::OPTION,
			array(
				'tiktok' => array(
					'pixel_id' => 'C4ABC',
					'base'     => 'yes',
					'purchase' => 'no',
				),
			)
		);
		$product = WPS_UBO_Test_Factory::simple_product( array( 'regular_price' => '25' ) );
		$order   = WPS_UBO_Test_Factory::order( array( $product ), 'processing' );
		Upsell_Order_Bump_Extra_Pixels::track_thankyou( $order->get_id() );
		$this->assertSame( '', $this->queued_js() );
	}
}
