<?php
/**
 * WPS-8878 AI offer copy writer.
 *
 * @package Upsell_Order_Bump_Offer_For_Woocommerce/Tests
 */

/**
 * AI copy tests. The AI call itself is replaced through the wps_ubo_ai_copy_pre_generate filter.
 *
 * @covers Upsell_Order_Bump_Ai_Copy
 */
class Ai_Copy_Test extends WPS_UBO_Test_Case {

	/**
	 * Offer product.
	 *
	 * @var WC_Product
	 */
	private $product;

	/**
	 * Set up.
	 */
	public function set_up() {
		parent::set_up();
		$this->product = WPS_UBO_Test_Factory::simple_product(
			array(
				'name'          => 'Leather Case',
				'regular_price' => '40',
			)
		);
		$this->product->set_short_description( '<p>Hand-stitched <strong>leather</strong> case. [gallery]</p>' );
		$this->product->save();
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'administrator' ) ) );
		delete_transient( 'wps_ubo_ai_copy_rate_' . get_current_user_id() );
	}

	/**
	 * Tear down.
	 */
	public function tear_down() {
		remove_all_filters( 'wps_ubo_ai_copy_pre_generate' );
		parent::tear_down();
	}

	/**
	 * Call the AJAX handler.
	 *
	 * @param array $post Request.
	 * @return array|null Decoded JSON.
	 */
	private function generate( $post ) {
		return $this->ajax_call( array( 'Upsell_Order_Bump_Ai_Copy', 'ajax_generate' ), $post )['json'];
	}

	/**
	 * Payload holds catalog data only, with the computed offer price.
	 */
	public function test_payload() {
		$payload = Upsell_Order_Bump_Ai_Copy::payload( $this->product->get_id(), '25', '%', 'urgent', 'gift <b>idea</b>' );
		$this->assertSame( 'Leather Case', $payload['product'] );
		$this->assertSame( 'Hand-stitched leather case.', $payload['product_summary'] );
		$this->assertEqualsWithDelta( 30.0, $payload['offer_price'], 0.001 );
		$this->assertSame( '25% off', $payload['deal'] );
		$this->assertSame( 'urgent', $payload['tone'] );
		$this->assertSame( 'gift idea', $payload['keywords'] );

		$this->assertSame( 'friendly', Upsell_Order_Bump_Ai_Copy::payload( $this->product->get_id(), '', 'no_disc', 'evil', '' )['tone'] );
		$this->assertWPError( Upsell_Order_Bump_Ai_Copy::payload( 0, '', '', '', '' ) );
	}

	/**
	 * Parsing: fences, extra text, HTML and length limits.
	 */
	public function test_parse() {
		$long  = str_repeat( 'a', 500 );
		$reply = "Sure!\n```json\n" . wp_json_encode(
			array(
				'variants' => array(
					array(
						'headline'            => '<b>"Add the case!"</b>',
						'description'         => $long,
						'product_description' => 'Soft leather.',
					),
					array( 'headline' => '' ),
					'junk',
				),
			)
		) . "\n```";
		$out = Upsell_Order_Bump_Ai_Copy::parse( $reply );
		$this->assertCount( 1, $out );
		$this->assertSame( 'Add the case!', $out[0]['headline'] );
		$this->assertSame( 240, mb_strlen( $out[0]['description'] ) );
		$this->assertWPError( Upsell_Order_Bump_Ai_Copy::parse( 'no json here' ) );
	}

	/**
	 * AJAX returns variants.
	 */
	public function test_ajax_success() {
		add_filter(
			'wps_ubo_ai_copy_pre_generate',
			static function () {
				return array(
					'variants' => array(
						array(
							'headline'            => 'Yes! Protect it',
							'description'         => 'Add the case for 25% off.',
							'product_description' => 'Leather case.',
						),
					),
				);
			}
		);
		$res = $this->generate(
			array(
				'nonce'         => wp_create_nonce( Upsell_Order_Bump_Ai_Copy::NONCE_ACTION ),
				'product_id'    => $this->product->get_id(),
				'discount'      => '25',
				'discount_type' => '%',
				'tone'          => 'friendly',
			)
		);
		$this->assertTrue( $res['success'] );
		$this->assertSame( 'Yes! Protect it', $res['data']['variants'][0]['headline'] );
	}

	/**
	 * No product selected: error message.
	 */
	public function test_ajax_requires_product() {
		add_filter( 'wps_ubo_ai_copy_pre_generate', '__return_empty_array' );
		$res = $this->generate(
			array( 'nonce' => wp_create_nonce( Upsell_Order_Bump_Ai_Copy::NONCE_ACTION ) )
		);
		$this->assertFalse( $res['success'] );
	}

	/**
	 * Shop customers can't use it.
	 */
	public function test_ajax_capability() {
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'customer' ) ) );
		$res = $this->generate(
			array(
				'nonce'      => wp_create_nonce( Upsell_Order_Bump_Ai_Copy::NONCE_ACTION ),
				'product_id' => $this->product->get_id(),
			)
		);
		$this->assertFalse( $res['success'] );
	}

	/**
	 * Rate limit.
	 */
	public function test_rate_limit() {
		set_transient( 'wps_ubo_ai_copy_rate_' . get_current_user_id(), Upsell_Order_Bump_Ai_Copy::RATE_LIMIT, MINUTE_IN_SECONDS );
		$res = $this->generate(
			array(
				'nonce'      => wp_create_nonce( Upsell_Order_Bump_Ai_Copy::NONCE_ACTION ),
				'product_id' => $this->product->get_id(),
			)
		);
		$this->assertFalse( $res['success'] );
		$this->assertStringContainsString( 'Too many', $res['data']['message'] );
	}

	/**
	 * The panel loads on the bump editor the bump list links to, and not on other tabs.
	 */
	public function test_assets_on_bump_editor() {
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'administrator' ) ) );
		$_GET['page'] = 'upsell-order-bump-offer-for-woocommerce-setting';
		foreach ( array( 'creation-setting' => true, 'general-setting' => false ) as $tab => $expected ) {
			wp_dequeue_script( 'wps-ubo-ai-copy' );
			$_GET['tab'] = $tab;
			Upsell_Order_Bump_Ai_Copy::enqueue_assets();
			$this->assertSame( $expected, wp_script_is( 'wps-ubo-ai-copy', 'enqueued' ), $tab );
		}
		wp_dequeue_script( 'wps-ubo-ai-copy' );
		unset( $_GET['page'], $_GET['tab'] );
	}
}
