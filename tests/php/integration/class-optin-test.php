<?php
/**
 * WPS-8864 Opt-in / lead capture forms and pages.
 *
 * @package Upsell_Order_Bump_Offer_For_Woocommerce/Tests
 */

/**
 * Forms, submissions ( validation, spam, rate limit, dedupe, coupon ), page creation, CSV and privacy.
 *
 * @covers Upsell_Order_Bump_Optin
 * @covers Upsell_Order_Bump_Optin_Admin
 */
class Optin_Test extends WPS_UBO_Test_Case {

	/**
	 * Set up.
	 */
	public function set_up() {
		parent::set_up();
		global $wpdb;
		$wpdb->query( 'TRUNCATE TABLE ' . Upsell_Order_Bump_Optin::table() ); // phpcs:ignore WordPress.DB
		$_SERVER['REMOTE_ADDR'] = '203.0.113.' . wp_rand( 1, 250 );
	}

	/**
	 * Tear down.
	 */
	public function tear_down() {
		delete_option( Upsell_Order_Bump_Optin::FORMS_OPTION );
		parent::tear_down();
	}

	/**
	 * A valid submission for a form.
	 *
	 * @param string $form_id Form.
	 * @param array  $extra   Overrides.
	 * @return array
	 */
	private function post( $form_id, $extra = array() ) {
		return array_merge(
			array(
				'form_id'    => $form_id,
				'email'      => 'Lead@Example.com',
				'first_name' => 'Lea',
				'consent'    => '1',
				'source_url' => 'https://shop.test/join/',
				'wps_ts'     => (string) ( time() - 10 ),
				'wps_hp'     => '',
			),
			$extra
		);
	}

	/**
	 * Forms are saved, sanitized and rendered by the shortcode.
	 */
	public function test_form_and_shortcode() {
		$id   = Upsell_Order_Bump_Optin::save_form(
			array(
				'title'    => 'Footer <b>form</b>',
				'heading'  => 'Join us',
				'button'   => '',
				'ask_name' => 'no',
				'redirect' => 'javascript:alert(1)',
			)
		);
		$form = Upsell_Order_Bump_Optin::form( $id );
		$this->assertSame( 'Footer form', $form['title'] );
		$this->assertSame( '', $form['redirect'] );
		$this->assertNotSame( '', $form['button'], 'empty button label falls back' );

		$html = do_shortcode( '[wps_optin_form id="' . $id . '"]' );
		$this->assertStringContainsString( 'Join us', $html );
		$this->assertStringContainsString( 'name="email"', $html );
		$this->assertStringNotContainsString( 'name="first_name"', $html );
		$this->assertStringContainsString( 'name="consent"', $html );
		$this->assertSame( '', do_shortcode( '[wps_optin_form id="missing"]' ), 'missing form: nothing for visitors' );
	}

	/**
	 * A valid submission stores the lead ( once per email and form ) and fires the action.
	 */
	public function test_submission_stores_lead() {
		$id    = Upsell_Order_Bump_Optin::save_form( array( 'success' => 'Welcome!' ) );
		$fired = 0;
		add_action(
			'wps_ubo_lead_captured',
			function () use ( &$fired ) {
				++$fired;
			}
		);
		$result = Upsell_Order_Bump_Optin::handle( $this->post( $id ) );
		$this->assertIsArray( $result );
		$this->assertSame( 'Welcome!', $result['message'] );
		Upsell_Order_Bump_Optin::handle( $this->post( $id, array( 'first_name' => 'Leah' ) ) );

		$leads = Upsell_Order_Bump_Optin::leads();
		$this->assertSame( 1, $leads['total'], 'same email + form updates' );
		$this->assertSame( 'lead@example.com', $leads['rows'][0]['email'] );
		$this->assertSame( 'Leah', $leads['rows'][0]['first_name'] );
		$this->assertSame( '1', (string) $leads['rows'][0]['consent'] );
		$this->assertSame( 2, $fired );
	}

	/**
	 * Invalid email, missing consent, honeypot, too fast and rate limit are refused.
	 */
	public function test_refusals() {
		$id = Upsell_Order_Bump_Optin::save_form( array() );
		$this->assertSame( 'wps_optin_email', Upsell_Order_Bump_Optin::handle( $this->post( $id, array( 'email' => 'nope' ) ) )->get_error_code() );
		$this->assertSame( 'wps_optin_consent', Upsell_Order_Bump_Optin::handle( $this->post( $id, array( 'consent' => '' ) ) )->get_error_code() );
		$this->assertSame( 'wps_optin_spam', Upsell_Order_Bump_Optin::handle( $this->post( $id, array( 'wps_hp' => 'bot' ) ) )->get_error_code() );
		$this->assertSame( 'wps_optin_spam', Upsell_Order_Bump_Optin::handle( $this->post( $id, array( 'wps_ts' => (string) time() ) ) )->get_error_code() );
		$this->assertSame( 'wps_optin_form', Upsell_Order_Bump_Optin::handle( $this->post( 'gone' ) )->get_error_code() );

		for ( $i = 0; $i < Upsell_Order_Bump_Optin::RATE_LIMIT; $i++ ) {
			$this->assertIsArray( Upsell_Order_Bump_Optin::handle( $this->post( $id, array( 'email' => "p{$i}@example.com" ) ) ) );
		}
		$this->assertSame( 'wps_optin_rate', Upsell_Order_Bump_Optin::handle( $this->post( $id, array( 'email' => 'more@example.com' ) ) )->get_error_code() );
		$this->assertSame( Upsell_Order_Bump_Optin::RATE_LIMIT, Upsell_Order_Bump_Optin::leads()['total'] );
	}

	/**
	 * Reward coupon: returned and emailed only when the coupon exists; redirect passed on.
	 */
	public function test_coupon_and_redirect() {
		$coupon = new WC_Coupon();
		$coupon->set_code( 'welcome10' );
		$coupon->save();
		$id = Upsell_Order_Bump_Optin::save_form(
			array(
				'coupon'   => 'WELCOME10',
				'redirect' => 'https://shop.test/sale/',
			)
		);
		$GLOBALS['wps_ubo_test_mails'] = array();
		$result = Upsell_Order_Bump_Optin::handle( $this->post( $id ) );
		$this->assertSame( 'welcome10', $result['coupon'] );
		$this->assertSame( 'https://shop.test/sale/', $result['redirect'] );
		$mails = $this->sent_mails();
		$this->assertCount( 1, $mails );
		$this->assertSame( 'lead@example.com', $mails[0]['to'] );
		$this->assertStringContainsString( 'welcome10', $mails[0]['message'] );

		$missing = Upsell_Order_Bump_Optin::save_form( array( 'coupon' => 'nothere' ) );
		$this->assertSame( '', Upsell_Order_Bump_Optin::handle( $this->post( $missing, array( 'email' => 'x@example.com' ) ) )['coupon'] );
	}

	/**
	 * Create page, CSV ( formula-safe ) and privacy export / erase.
	 */
	public function test_page_csv_privacy() {
		$id   = Upsell_Order_Bump_Optin::save_form( array( 'heading' => 'Free guide' ) );
		$page = Upsell_Order_Bump_Optin_Admin::create_page( $id );
		$this->assertSame( 'draft', get_post_status( $page ) );
		$this->assertSame( 'Free guide', get_the_title( $page ) );
		$this->assertStringContainsString( '[wps_optin_form id="' . $id . '"]', get_post_field( 'post_content', $page ) );
		$this->assertSame( 0, Upsell_Order_Bump_Optin_Admin::create_page( 'missing' ) );

		Upsell_Order_Bump_Optin::handle( $this->post( $id, array( 'first_name' => '=HYPERLINK("x")' ) ) );
		$csv = Upsell_Order_Bump_Optin_Admin::csv( Upsell_Order_Bump_Optin::leads( array( 'per_page' => 0 ) )['rows'], Upsell_Order_Bump_Optin::forms() );
		$this->assertStringContainsString( '"lead@example.com"', $csv );
		$this->assertStringContainsString( "\"'=HYPERLINK(\"\"x\"\")\"", $csv );

		$export = Upsell_Order_Bump_Optin::export_personal_data( 'lead@example.com' );
		$this->assertCount( 1, $export['data'] );
		$erase = Upsell_Order_Bump_Optin::erase_personal_data( 'LEAD@example.com' );
		$this->assertTrue( $erase['items_removed'] );
		$this->assertSame( 0, Upsell_Order_Bump_Optin::leads()['total'] );
	}
}
