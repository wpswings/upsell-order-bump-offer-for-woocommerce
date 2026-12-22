<?php
/**
 * WPS-8866 Lightbox opt-in forms.
 *
 * @package Upsell_Order_Bump_Offer_For_Woocommerce/Tests
 */

/**
 * Popup settings, where popups show, the button shortcode and the popup markup.
 *
 * @covers Upsell_Order_Bump_Optin_Popup
 * @covers Upsell_Order_Bump_Optin
 */
class Optin_Popup_Test extends WPS_UBO_Test_Case {

	/**
	 * Tear down.
	 */
	public function tear_down() {
		delete_option( Upsell_Order_Bump_Optin::FORMS_OPTION );
		delete_option( 'wps_ubo_popup_type' );
		$_COOKIE = array();
		wp_set_current_user( 0 );
		parent::tear_down();
	}

	/**
	 * Popup settings default to the bump popup type and are sanitized.
	 */
	public function test_settings() {
		update_option( 'wps_ubo_popup_type', 'zoomout' );
		$form = Upsell_Order_Bump_Optin::form( Upsell_Order_Bump_Optin::save_form( array() ) );
		$this->assertSame( 'no', $form['popup'] );
		$this->assertSame( 'zoomout', $form['popup_type'], 'defaults to the order bump popup type' );

		$form = Upsell_Order_Bump_Optin::sanitize_form(
			array(
				'popup'            => 'yes',
				'popup_type'       => 'evil',
				'popup_trigger'    => 'nope',
				'popup_delay'      => '9999',
				'popup_scroll'     => '0',
				'popup_pages'      => array( '3', 'x', '3' ),
				'popup_again_days' => '-4',
			)
		);
		$this->assertSame( 'yes', $form['popup'] );
		$this->assertArrayHasKey( $form['popup_type'], Upsell_Order_Bump_Optin::popup_types() );
		$this->assertSame( 'delay', $form['popup_trigger'] );
		$this->assertSame( 600, $form['popup_delay'] );
		$this->assertSame( 1, $form['popup_scroll'] );
		$this->assertSame( array( 3 ), $form['popup_pages'] );
		$this->assertSame( 4, $form['popup_again_days'] );
	}

	/**
	 * Where the automatic popup shows: pages, never on checkout, logged-in setting, after sign-up.
	 */
	public function test_applies() {
		$page  = self::factory()->post->create( array( 'post_type' => 'page' ) );
		$other = self::factory()->post->create( array( 'post_type' => 'page' ) );
		$id    = Upsell_Order_Bump_Optin::save_form(
			array(
				'popup'           => 'yes',
				'popup_pages'     => array( $page ),
				'popup_logged_in' => 'no',
			)
		);
		$form = Upsell_Order_Bump_Optin::form( $id );

		$this->go_to( get_permalink( $page ) );
		$this->assertTrue( Upsell_Order_Bump_Optin_Popup::applies( $form ) );
		$this->go_to( get_permalink( $other ) );
		$this->assertFalse( Upsell_Order_Bump_Optin_Popup::applies( $form ), 'not on other pages' );

		$this->go_to( get_permalink( $page ) );
		$_COOKIE[ Upsell_Order_Bump_Optin_Popup::done_cookie( $id ) ] = '1';
		$this->assertFalse( Upsell_Order_Bump_Optin_Popup::applies( $form ), 'signed up already' );
		$_COOKIE = array();

		wp_set_current_user( self::factory()->user->create() );
		$this->assertFalse( Upsell_Order_Bump_Optin_Popup::applies( $form ), 'logged in' );
		wp_set_current_user( 0 );

		$all = Upsell_Order_Bump_Optin::form( Upsell_Order_Bump_Optin::save_form( array( 'popup' => 'yes' ) ) );
		$this->go_to( get_permalink( $other ) );
		add_filter( 'woocommerce_is_checkout', '__return_true' );
		$this->assertFalse( Upsell_Order_Bump_Optin_Popup::applies( $all ), 'never on checkout' );
		remove_filter( 'woocommerce_is_checkout', '__return_true' );
		$this->go_to( get_permalink( $other ) );
		$this->assertTrue( Upsell_Order_Bump_Optin_Popup::applies( $all ), 'no page list: everywhere' );
	}

	/**
	 * Footer markup: popup type class, trigger data and the form inside; click-only popups do not
	 * open by themselves.
	 */
	public function test_footer_markup() {
		$page = self::factory()->post->create( array( 'post_type' => 'page' ) );
		$auto = Upsell_Order_Bump_Optin::save_form(
			array(
				'popup'         => 'yes',
				'popup_type'    => 'slideleft',
				'popup_trigger' => 'scroll',
				'popup_scroll'  => '40',
			)
		);
		$click = Upsell_Order_Bump_Optin::save_form(
			array(
				'popup'         => 'yes',
				'popup_trigger' => 'click',
			)
		);
		Upsell_Order_Bump_Optin::save_form( array( 'popup' => 'no' ) );
		$this->go_to( get_permalink( $page ) );
		ob_start();
		Upsell_Order_Bump_Optin_Popup::render_footer();
		$html = ob_get_clean();
		$this->assertSame( 2, substr_count( $html, 'class="wps-optin-popup ' ) );
		$this->assertStringContainsString( 'id="wps-optin-popup-' . $auto . '"', $html );
		$this->assertStringContainsString( 'wps-optin-popup--slideleft', $html );
		$this->assertStringContainsString( 'data-trigger="scroll"', $html );
		$this->assertStringContainsString( 'data-scroll="40"', $html );
		$this->assertMatchesRegularExpression( '/id="wps-optin-popup-' . $click . '"[^>]*data-auto="0"/', $html );
		$this->assertStringContainsString( 'name="email"', $html );
		$this->assertTrue( wp_script_is( 'wps-ubo-optin-popup', 'enqueued' ) );
	}

	/**
	 * After signing up the popup no longer opens by itself, but links can still open it.
	 */
	public function test_links_work_after_sign_up() {
		$page = self::factory()->post->create( array( 'post_type' => 'page' ) );
		$id   = Upsell_Order_Bump_Optin::save_form( array( 'popup' => 'yes' ) );
		$this->go_to( get_permalink( $page ) );
		$this->assertTrue( Upsell_Order_Bump_Optin_Popup::popups()[ $id ]['auto'] );

		$_COOKIE[ Upsell_Order_Bump_Optin_Popup::done_cookie( $id ) ] = '1';
		$popups = Upsell_Order_Bump_Optin_Popup::popups();
		$this->assertArrayHasKey( $id, $popups );
		$this->assertFalse( $popups[ $id ]['auto'] );
	}

	/**
	 * The page picker leaves out cart, checkout and account, unless one was picked before.
	 */
	public function test_page_picker() {
		$pages = array();
		foreach ( array( 'cart', 'checkout', 'myaccount', 'shop' ) as $name ) {
			$pages[ $name ] = self::factory()->post->create( array( 'post_type' => 'page' ) );
			update_option( 'woocommerce_' . $name . '_page_id', $pages[ $name ] );
		}
		$render = static function ( $form ) {
			$method = new ReflectionMethod( 'Upsell_Order_Bump_Optin_Admin', 'render_popup_fields' );
			$method->setAccessible( true );
			ob_start();
			$method->invoke( new Upsell_Order_Bump_Optin_Admin(), $form );
			return ob_get_clean();
		};
		$html   = $render( Upsell_Order_Bump_Optin::defaults() );
		$this->assertStringContainsString( '<option value="' . $pages['shop'] . '"', $html );
		foreach ( array( 'cart', 'checkout', 'myaccount' ) as $name ) {
			$this->assertStringNotContainsString( '<option value="' . $pages[ $name ] . '"', $html, $name );
		}
		$html = $render( array_merge( Upsell_Order_Bump_Optin::defaults(), array( 'popup_pages' => array( $pages['cart'] ) ) ) );
		$this->assertStringContainsString( '<option value="' . $pages['cart'] . '"', $html );
	}

	/**
	 * Button shortcode: renders an opener and queues its form even with the automatic popup off.
	 */
	public function test_button_shortcode() {
		$page = self::factory()->post->create( array( 'post_type' => 'page' ) );
		$id   = Upsell_Order_Bump_Optin::save_form( array( 'popup' => 'no' ) );
		$this->go_to( get_permalink( $page ) );
		$button = do_shortcode( '[wps_optin_button id="' . $id . '" label="Join <b>now</b>"]' );
		$this->assertStringContainsString( 'data-wps-optin="' . $id . '"', $button );
		$this->assertStringContainsString( 'Join &lt;b&gt;now&lt;/b&gt;', $button );
		$popups = Upsell_Order_Bump_Optin_Popup::popups();
		$this->assertArrayHasKey( $id, $popups );
		$this->assertFalse( $popups[ $id ]['auto'] );
		$this->assertSame( '', do_shortcode( '[wps_optin_button id="missing"]' ) );
	}
}
