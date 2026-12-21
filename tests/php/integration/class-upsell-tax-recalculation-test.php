<?php
/**
 * WPS-8857 Taxes are recalculated when an upsell offer is accepted.
 *
 * @package Upsell_Order_Bump_Offer_For_Woocommerce/Tests
 */

/**
 * Accept an upsell (and a Smart Offer Upgrade) on a taxed order and check the order taxes.
 *
 * @covers Upsell_Order_Bump_Offer_For_Woocommerce_Public::wps_wocuf_pro_charge_the_offer
 */
class Upsell_Tax_Recalculation_Test extends WPS_UBO_Test_Case {

	/**
	 * Public class.
	 *
	 * @var Upsell_Order_Bump_Offer_For_Woocommerce_Public
	 */
	private $pub;

	/**
	 * Tax rate id.
	 *
	 * @var int
	 */
	private $rate_id;

	/**
	 * Set up: 10% US tax.
	 */
	public function set_up() {
		parent::set_up();
		$this->pub = new Upsell_Order_Bump_Offer_For_Woocommerce_Public( 'upsell-order-bump-offer-for-woocommerce', '3.2.0' );
		update_option( 'woocommerce_calc_taxes', 'yes' );
		update_option( 'woocommerce_prices_include_tax', 'no' );
		update_option( 'woocommerce_tax_based_on', 'billing' );
		$this->rate_id = WC_Tax::_insert_tax_rate(
			array(
				'tax_rate_country'  => 'US',
				'tax_rate'          => '10.0000',
				'tax_rate_name'     => 'Tax',
				'tax_rate_priority' => '1',
				'tax_rate_shipping' => '1',
				'tax_rate_order'    => '1',
				'tax_rate_class'    => '',
			)
		);
	}

	/**
	 * Tear down.
	 */
	public function tear_down() {
		WC_Tax::_delete_tax_rate( $this->rate_id );
		update_option( 'woocommerce_calc_taxes', 'no' );
		delete_option( 'wps_wocuf_funnels_list' );
		parent::tear_down();
	}

	/**
	 * Order of $target with a funnel whose offer 1 is $offer (50% off), next offer 2.
	 *
	 * @param WC_Product $target Target.
	 * @param WC_Product $offer  Offer.
	 * @return array [ order, post ]
	 */
	private function scenario( $target, $offer ) {
		$next = WPS_UBO_Test_Factory::simple_product();
		update_option(
			'wps_wocuf_funnels_list',
			array(
				1 => array(
					'wps_wocuf_funnel_id'              => '1',
					'wps_upsell_funnel_status'         => 'yes',
					'wps_wocuf_target_pro_ids'         => array( (string) $target->get_id() ),
					'wps_wocuf_products_in_offer'      => array(
						1 => (string) $offer->get_id(),
						2 => (string) $next->get_id(),
					),
					'wps_wocuf_offer_discount_price'   => array(
						1 => '50%',
						2 => '50%',
					),
					'wps_wocuf_attached_offers_on_buy' => array(
						1 => '2',
						2 => 'thanks',
					),
					'wps_wocuf_pro_offer_template'     => array( 2 => 'custom' ),
					'wps_wocuf_offer_custom_page_url'  => array( 2 => 'https://shop.test/next-offer/' ),
					'wps_upsell_fsav3'                 => 'true',
				),
			)
		);
		$order = wc_create_order();
		$order->add_product( $target, 1 );
		$order->set_billing_country( 'US' );
		$order->set_billing_state( 'CA' );
		$order->set_billing_postcode( '90210' );
		$order->set_billing_email( 'buyer@example.org' );
		$ship = new WC_Order_Item_Shipping();
		$ship->set_method_title( 'Flat rate' );
		$ship->set_method_id( 'flat_rate' );
		$ship->set_total( '5' );
		$order->add_item( $ship );
		$order->calculate_totals();
		$order->set_status( 'pending' );
		$order->save();
		wps_wocfo_hpos_update_meta_data_funnel_builder( $order->get_id(), 'wps_upsell_order_started', 'true' );
		wps_wocfo_hpos_update_meta_data_funnel_builder( $order->get_id(), 'wps_upsell_funnel_id', '1' );
		$get = array(
			'wps_wocuf_pro_buy' => '1',
			'ocuf_ns'           => wp_create_nonce( 'funnel_offers' ),
			'ocuf_ok'           => $order->get_order_key(),
			'ocuf_ofd'          => '1',
			'ocuf_fid'          => '1',
			'product_id'        => (string) $offer->get_id(),
		);
		return array( $order, $get );
	}

	/**
	 * Accept.
	 *
	 * @param array $get Query.
	 * @return string Redirect.
	 */
	private function accept( $get ) {
		ob_start();
		$location = $this->redirect_of( array( $this->pub, 'wps_wocuf_pro_charge_the_offer' ), $get );
		ob_end_clean();
		return $location;
	}

	/**
	 * Accepted upsell: item tax, shipping tax and order totals include the offer at its offer price.
	 */
	public function test_taxes_recalculated_on_accept() {
		$target = WPS_UBO_Test_Factory::simple_product( array( 'regular_price' => '100' ) );
		$offer  = WPS_UBO_Test_Factory::simple_product( array( 'regular_price' => '40' ) );
		list( $order, $get ) = $this->scenario( $target, $offer );
		$this->assertEqualsWithDelta( 10.5, (float) $order->get_total_tax(), 0.001, 'before: 10% of 100 + 5 shipping' );

		$location = $this->accept( $get );
		$this->assertStringStartsWith( 'https://shop.test/next-offer/', $location );

		$order = wc_get_order( $order->get_id() );
		$this->assertCount( 2, $order->get_items() );
		$upsell = null;
		foreach ( $order->get_items() as $item ) {
			if ( $item->get_product_id() === $offer->get_id() ) {
				$upsell = $item;
			}
		}
		$this->assertNotNull( $upsell );
		$this->assertEqualsWithDelta( 20.0, (float) $upsell->get_total(), 0.001, 'offer at 50% off' );
		$this->assertEqualsWithDelta( 2.0, (float) $upsell->get_total_tax(), 0.001, 'tax on the offer line' );
		$this->assertEqualsWithDelta( 0.5, (float) $order->get_shipping_tax(), 0.001, 'shipping tax kept' );
		$this->assertEqualsWithDelta( 12.5, (float) $order->get_total_tax(), 0.001 );
		$this->assertEqualsWithDelta( 100 + 20 + 5 + 12.5, (float) $order->get_total(), 0.001 );
	}

	/**
	 * Prices entered including tax: the offer line is split into net + tax correctly.
	 */
	public function test_taxes_with_prices_including_tax() {
		update_option( 'woocommerce_prices_include_tax', 'yes' );
		$target = WPS_UBO_Test_Factory::simple_product( array( 'regular_price' => '110' ) );
		$offer  = WPS_UBO_Test_Factory::simple_product( array( 'regular_price' => '44' ) );
		list( $order, $get ) = $this->scenario( $target, $offer );
		$this->accept( $get );
		$order = wc_get_order( $order->get_id() );
		foreach ( $order->get_items() as $item ) {
			if ( $item->get_product_id() === $offer->get_id() ) {
				// 50% of 44 incl. tax = 22 incl. = 20 net + 2 tax.
				$this->assertEqualsWithDelta( 20.0, (float) $item->get_total(), 0.001 );
				$this->assertEqualsWithDelta( 2.0, (float) $item->get_total_tax(), 0.001 );
			}
		}
		update_option( 'woocommerce_prices_include_tax', 'no' );
	}

	/**
	 * Smart Offer Upgrade: the target line is replaced by the offer; taxes follow.
	 */
	public function test_taxes_recalculated_on_smart_offer_upgrade() {
		$target = WPS_UBO_Test_Factory::simple_product( array( 'regular_price' => '100' ) );
		$offer  = WPS_UBO_Test_Factory::simple_product( array( 'regular_price' => '300' ) );
		list( $order, $get ) = $this->scenario( $target, $offer );
		$items = $order->get_items();
		wps_wocfo_hpos_update_meta_data_funnel_builder( $order->get_id(), '__smart_offer_upgrade_target_key', (string) key( $items ) );
		try {
			$this->accept( $get );
		} catch ( Throwable $e ) { // phpcs:ignore Generic.CodeAnalysis.EmptyStatement.DetectedCatch -- The payment step after the upgrade is not part of this test.
		}
		$order = wc_get_order( $order->get_id() );
		$this->assertCount( 1, $order->get_items(), 'target replaced' );
		$item = current( $order->get_items() );
		$this->assertSame( $offer->get_id(), $item->get_product_id() );
		$this->assertEqualsWithDelta( 15.0, (float) $item->get_total_tax(), 0.001, '10% of 150' );
		$this->assertEqualsWithDelta( 15.5, (float) $order->get_total_tax(), 0.001, 'item + shipping tax, target tax gone' );
		$this->assertEqualsWithDelta( 150 + 5 + 15.5, (float) $order->get_total(), 0.001 );
	}
}
