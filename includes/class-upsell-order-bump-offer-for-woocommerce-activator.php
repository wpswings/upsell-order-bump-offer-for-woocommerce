<?php
/**
 * Fired during plugin activation.
 *
 * @link       https://wpswings.com/?utm_source=wpswings-official&utm_medium=order-bump-org-backend&utm_campaign=official
 * @since      1.0.0
 *
 * @package    Upsell_Order_Bump_Offer_For_Woocommerce
 * @subpackage Upsell_Order_Bump_Offer_For_Woocommerce/includes
 */

/**
 * Fired during plugin activation.
 *
 * This class defines all code necessary to run during the plugin's activation.
 *
 * @since      1.0.0
 * @package    Upsell_Order_Bump_Offer_For_Woocommerce
 * @subpackage Upsell_Order_Bump_Offer_For_Woocommerce/includes
 * @author     WP Swings <webmaster@wpswings.com>
 */
class Upsell_Order_Bump_Offer_For_Woocommerce_Activator {

	/**
	 * Just set a transient to get tabs operative.
	 *
	 * @since    1.0.0
	 */
	public static function activate() {

		set_transient( 'wps_ubo_lite_default_settings_tab', 'overview', 300 );

		// Offer Heatmaps: create events table, default settings and retention cron.
		require_once plugin_dir_path( __FILE__ ) . 'class-upsell-order-bump-heatmap-db.php';
		Upsell_Order_Bump_Heatmap_Db::install();

		// Smart Offer Recommendations: create model tables and default settings.
		require_once plugin_dir_path( __FILE__ ) . 'class-upsell-order-bump-reco-db.php';
		Upsell_Order_Bump_Reco_Db::install();

		// Native cart recovery: create the saved-carts table and default settings.
		require_once plugin_dir_path( __FILE__ ) . 'class-upsell-order-bump-acr-db.php';
		Upsell_Order_Bump_Acr_Db::install();

		// Opt-in forms: create the leads table.
		require_once plugin_dir_path( __FILE__ ) . 'class-upsell-order-bump-optin.php';
		Upsell_Order_Bump_Optin::install();


		// Setup wizard: queue the one-time redirect on a first install.
		require_once plugin_dir_path( __FILE__ ) . 'class-upsell-order-bump-setup-wizard.php';
		Upsell_Order_Bump_Setup_Wizard::on_activation();
		// Dashboard metrics: daily visitor counters.
		require_once plugin_dir_path( __FILE__ ) . 'class-upsell-order-bump-metrics.php';
		Upsell_Order_Bump_Metrics::install();
		// Customers also viewed: co-view table and daily clean-up.
		require_once plugin_dir_path( __FILE__ ) . 'class-upsell-order-bump-also-viewed.php';
		Upsell_Order_Bump_Also_Viewed::install();


		// Check if the option already exists; if not, add it with an empty array.
		if ( ! get_option( 'wps_ubo_global_options' ) ) {
			add_option( 'wps_ubo_global_options', array() );
		}

		$wps_run_code_once = get_option( 'wps_code_run_once', '' ); // Default to false if not set.
		if ( 'yes' != $wps_run_code_once ) {

			$wps_upsell_global_options = get_option( 'wps_upsell_lite_global_options', array() );
			$wps_bump_upsell_global_options = get_option( 'wps_ubo_global_options', array() );
			$wps_upsell_global_options = is_array( $wps_upsell_global_options ) ? $wps_upsell_global_options : array();
			$wps_bump_upsell_global_options = is_array( $wps_bump_upsell_global_options ) ? $wps_bump_upsell_global_options : array();

			// Take over the upsell settings of an existing store; a new store starts with the plugin defaults.
			if ( ! empty( $wps_upsell_global_options['wps_wocuf_enable_plugin'] ) ) {
				$wps_bump_upsell_global_options['wps_bump_enable_plugin'] = $wps_upsell_global_options['wps_wocuf_enable_plugin'];
			} elseif ( empty( $wps_bump_upsell_global_options['wps_bump_enable_plugin'] ) ) {
				$wps_bump_upsell_global_options['wps_bump_enable_plugin'] = 'on';
			}
			if ( ! empty( $wps_upsell_global_options['skip_similar_offer'] ) ) {
				$wps_bump_upsell_global_options['wps_bump_skip_offer'] = $wps_upsell_global_options['skip_similar_offer'];
			} elseif ( empty( $wps_bump_upsell_global_options['wps_bump_skip_offer'] ) ) {
				$wps_bump_upsell_global_options['wps_bump_skip_offer'] = 'yes';
			}
			if ( ! empty( $wps_upsell_global_options['offer_price_html_type'] ) ) {
				$wps_bump_upsell_global_options['wps_ubo_offer_price_html'] = 'sale' === $wps_upsell_global_options['offer_price_html_type'] ? 'sale_to_offer' : 'regular_to_offer';
			} elseif ( empty( $wps_bump_upsell_global_options['wps_ubo_offer_price_html'] ) ) {
				$wps_bump_upsell_global_options['wps_ubo_offer_price_html'] = 'regular_to_offer';
			}
			update_option( 'wps_ubo_global_options', $wps_bump_upsell_global_options );
			update_option( 'wps_code_run_once', 'yes' );
		}
	}
}
