<?php
/**
 * WPS-8854 Checkout optimizations.
 *
 * @package Upsell_Order_Bump_Offer_For_Woocommerce/Tests
 */

/**
 * Settings, email suggestions, badges, coupon body class.
 *
 * @covers Upsell_Order_Bump_Checkout_Optimizations
 */
class Checkout_Optimizations_Test extends WPS_UBO_Test_Case {

	/**
	 * Tear down.
	 */
	public function tear_down() {
		delete_option( Upsell_Order_Bump_Checkout_Optimizations::OPTION );
		parent::tear_down();
	}

	/**
	 * Sanitizing: unknown badges dropped.
	 */
	public function test_sanitize() {
		$s = Upsell_Order_Bump_Checkout_Optimizations::sanitize_settings(
			array(
				'coupon' => 'on',
				'items'  => array( 'secure', 'bogus', 'returns' ),
				'note'   => '<b>Hi</b>',
			)
		);
		$this->assertSame( 'on', $s['coupon'] );
		$this->assertSame( 'off', $s['validation'] );
		$this->assertSame( array( 'secure', 'returns' ), $s['items'] );
		$this->assertSame( 'Hi', $s['note'] );
	}

	/**
	 * Email typo suggestions.
	 */
	public function test_suggest_email() {
		$this->assertSame( 'ana@gmail.com', Upsell_Order_Bump_Checkout_Optimizations::suggest_email( 'ana@gmial.com' ) );
		$this->assertSame( 'ana@hotmail.com', Upsell_Order_Bump_Checkout_Optimizations::suggest_email( 'Ana@hotmal.com' ) );
		$this->assertSame( '', Upsell_Order_Bump_Checkout_Optimizations::suggest_email( 'ana@gmail.com' ), 'already right' );
		$this->assertSame( '', Upsell_Order_Bump_Checkout_Optimizations::suggest_email( 'ana@mycompany.io' ), 'unknown domain left alone' );
		$this->assertSame( '', Upsell_Order_Bump_Checkout_Optimizations::suggest_email( 'not-an-email' ) );
	}

	/**
	 * Real addresses that look like a known domain get no suggestion.
	 */
	public function test_no_suggestion_for_real_domains() {
		foreach ( array( 'yahoo.ca', 'yahoo.co.id', 'yahoo.fr', 'yahoo.com.br', 'yahoo.co.nz', 'hotmail.ca', 'hotmail.fr', 'live.ca', 'outlook.de', 'gmx.de', 'gmx.net', 'mail.ru', 'yandex.ru', 'ymail.com', 'email.com', 'qq.com', 'mac.com', 'hp.com', 'ge.com', 'bol.com' ) as $domain ) {
			$this->assertSame( '', Upsell_Order_Bump_Checkout_Optimizations::suggest_email( 'ana@' . $domain ), $domain );
		}
	}

	/**
	 * Real typos still get one.
	 */
	public function test_suggestion_for_typos() {
		$typos = array(
			'gmail.co'       => 'gmail.com',
			'gmail.con'      => 'gmail.com',
			'gamil.com'      => 'gmail.com',
			'yahoo.co'       => 'yahoo.com',
			'yahoo.cm'       => 'yahoo.com',
			'yaho.com'       => 'yahoo.com',
			'hotmial.com'    => 'hotmail.com',
			'hotmail.co.ukk' => 'hotmail.co.uk',
			'outlok.com'     => 'outlook.com',
			'msn.con'        => 'msn.com',
		);
		foreach ( $typos as $typed => $expected ) {
			$this->assertSame( 'ana@' . $expected, Upsell_Order_Bump_Checkout_Optimizations::suggest_email( 'ana@' . $typed ), $typed );
		}
	}

	/**
	 * Badges: only when on; chosen badges, note, SVG kept by the allowed markup.
	 */
	public function test_badges() {
		$this->assertSame( '', Upsell_Order_Bump_Checkout_Optimizations::badges_html() );
		update_option(
			Upsell_Order_Bump_Checkout_Optimizations::OPTION,
			array(
				'badges' => 'on',
				'items'  => array( 'secure', 'guarantee' ),
				'note'   => '30-day returns.',
			)
		);
		$html = wp_kses( Upsell_Order_Bump_Checkout_Optimizations::badges_html(), Upsell_Order_Bump_Checkout_Optimizations::allowed_html() );
		$this->assertStringContainsString( 'Secure checkout', $html );
		$this->assertStringContainsString( 'Money-back guarantee', $html );
		$this->assertStringNotContainsString( 'Free returns', $html );
		$this->assertStringContainsString( '30-day returns.', $html );
		$this->assertStringContainsString( '<path', $html );

		$block = ( new Upsell_Order_Bump_Checkout_Optimizations( '3.2.0' ) )->render_block( '<div>actions</div>', array( 'blockName' => 'woocommerce/checkout-actions-block' ) );
		$this->assertStringContainsString( 'wps-ubo-co-badges', $block );
		$other = ( new Upsell_Order_Bump_Checkout_Optimizations( '3.2.0' ) )->render_block( '<p>x</p>', array( 'blockName' => 'core/paragraph' ) );
		$this->assertSame( '<p>x</p>', $other );
	}

	/**
	 * Coupon body class only on the classic checkout with the option on.
	 */
	public function test_coupon_body_class() {
		$page = self::factory()->post->create(
			array(
				'post_type'    => 'page',
				'post_content' => '[woocommerce_checkout]',
			)
		);
		update_option( 'woocommerce_checkout_page_id', $page );
		$this->go_to( get_permalink( $page ) );
		$class = 'Automattic\\WooCommerce\\Blocks\\Utils\\CartCheckoutUtils';
		if ( property_exists( $class, 'is_checkout_page' ) ) {
			$ref = new ReflectionProperty( $class, 'is_checkout_page' );
			$ref->setAccessible( true );
			$ref->setValue( null, null );
		}
		update_option( 'woocommerce_enable_coupons', 'yes' );
		$opt = new Upsell_Order_Bump_Checkout_Optimizations( '3.2.0' );
		$this->assertNotContains( 'wps-ubo-co-coupon', $opt->body_class( array() ) );
		update_option( Upsell_Order_Bump_Checkout_Optimizations::OPTION, array( 'coupon' => 'on' ) );
		$this->assertContains( 'wps-ubo-co-coupon', $opt->body_class( array() ) );
	}
}
