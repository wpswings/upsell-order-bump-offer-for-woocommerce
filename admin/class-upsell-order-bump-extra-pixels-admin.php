<?php
/**
 * TikTok / Pinterest / Snapchat pixels - tab on the Reports & Tracking page.
 *
 * @link       https://wpswings.com/?utm_source=wpswings-official&utm_medium=order-bump-org-backend&utm_campaign=official
 * @since      3.2.0
 *
 * @package    Upsell_Order_Bump_Offer_For_Woocommerce
 * @subpackage Upsell_Order_Bump_Offer_For_Woocommerce/admin
 * @author     WP Swings <webmaster@wpswings.com>
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Admin tab "More Pixels" next to "Google Analytics" and "FB Pixel".
 *
 * @since 3.2.0
 */
class Upsell_Order_Bump_Extra_Pixels_Admin {

	/**
	 * Tab slug, page slug, nonce, capability.
	 *
	 * @var string
	 */
	const TAB          = 'more-pixels';
	const PAGE         = 'upsell-order-bump-offer-for-woocommerce-post-reporting';
	const NONCE_ACTION = 'wps_ubo_extra_pixels';
	const CAPABILITY   = 'manage_woocommerce';

	/**
	 * Current screen is this tab.
	 *
	 * @return bool
	 */
	private function is_tab() {
		// phpcs:disable WordPress.Security.NonceVerification.Recommended -- Read-only routing.
		$page = isset( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : '';
		$tab  = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : '';
		// phpcs:enable
		return self::PAGE === $page && self::TAB === $tab;
	}

	/**
	 * Tab URL.
	 *
	 * @param array $args Query args.
	 * @return string
	 */
	public static function url( $args = array() ) {
		return add_query_arg(
			array_merge(
				array(
					'page' => self::PAGE,
					'tab'  => self::TAB,
				),
				$args
			),
			admin_url( 'admin.php' )
		);
	}

	/**
	 * Action: wps_wocuf_pro_setting_tab - nav link.
	 *
	 * @return void
	 */
	public function render_tab_link() {
		if ( ! current_user_can( self::CAPABILITY ) ) {
			return;
		}
		printf(
			'<a class="nav-tab %1$s" href="%2$s">%3$s</a>',
			$this->is_tab() ? 'nav-tab-active' : '',
			esc_url( self::url() ),
			esc_html__( 'TikTok / Pinterest / Snapchat', 'upsell-order-bump-offer-for-woocommerce' )
		);
	}

	/**
	 * Action: admin_init - save.
	 *
	 * @return void
	 */
	public function handle_post() {
		if ( ! isset( $_POST['wps_ubo_extra_pixels_save'] ) ) {
			return;
		}
		if ( ! current_user_can( self::CAPABILITY ) ) {
			wp_die( esc_html__( 'You do not have permission to do this.', 'upsell-order-bump-offer-for-woocommerce' ) );
		}
		check_admin_referer( self::NONCE_ACTION );

		$raw = array();
		foreach ( array_keys( Upsell_Order_Bump_Extra_Pixels::platforms() ) as $slug ) {
			$raw[ $slug ] = array(
				'pixel_id' => isset( $_POST[ $slug ]['pixel_id'] ) ? sanitize_text_field( wp_unslash( $_POST[ $slug ]['pixel_id'] ) ) : '',
				'base'     => ! empty( $_POST[ $slug ]['base'] ) ? 'yes' : 'no',
				'purchase' => ! empty( $_POST[ $slug ]['purchase'] ) ? 'yes' : 'no',
			);
		}
		update_option( Upsell_Order_Bump_Extra_Pixels::OPTION, Upsell_Order_Bump_Extra_Pixels::sanitize_settings( $raw ) );
		wp_safe_redirect( self::url( array( 'wps_notice' => 'saved' ) ) );
		exit;
	}

	/**
	 * Action: wps_wocuf_pro_setting_tab_html - tab content.
	 *
	 * @return void
	 */
	public function render_tab_content() {
		if ( ! $this->is_tab() || ! current_user_can( self::CAPABILITY ) ) {
			return;
		}
		$settings = Upsell_Order_Bump_Extra_Pixels::get_settings();
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Display only.
		$notice = isset( $_GET['wps_notice'] ) ? sanitize_key( wp_unslash( $_GET['wps_notice'] ) ) : '';
		$help   = array(
			'tiktok'    => __( 'TikTok Ads Manager > Assets > Events > Web Events > your pixel. The Pixel ID looks like C4ABCDEFGHIJ1234567.', 'upsell-order-bump-offer-for-woocommerce' ),
			'pinterest' => __( 'Pinterest Ads > Conversions > Tag manager. The Tag ID is a number, e.g. 2612345678901.', 'upsell-order-bump-offer-for-woocommerce' ),
			'snapchat'  => __( 'Snapchat Ads Manager > Events Manager > your Pixel. The Pixel ID looks like 1a2b3c4d-1234-5678-9abc-1234567890ab.', 'upsell-order-bump-offer-for-woocommerce' ),
		);
		$events = array(
			'tiktok'    => 'CompletePayment',
			'pinterest' => 'checkout',
			'snapchat'  => 'PURCHASE',
		);
		include plugin_dir_path( __FILE__ ) . 'partials/templates/wps-ubo-extra-pixels-display.php';
	}
}
