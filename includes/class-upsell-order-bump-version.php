<?php
/**
 * Free / Pro version alignment.
 *
 * @link       https://wpswings.com/?utm_source=wpswings-official&utm_medium=order-bump-org-backend&utm_campaign=official
 * @since      3.2.0
 *
 * @package    Upsell_Order_Bump_Offer_For_Woocommerce
 * @subpackage Upsell_Order_Bump_Offer_For_Woocommerce/includes
 * @author     WP Swings <webmaster@wpswings.com>
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Since 3.2.0 the free and Pro plugins share version numbers. A release is identified by
 * major.minor (3.2); patch versions (3.2.1) may differ between the two plugins.
 *
 * @since 3.2.0
 */
class Upsell_Order_Bump_Version {

	/**
	 * First release with aligned version numbers.
	 *
	 * @var string
	 */
	const ALIGNED_SINCE = '3.2.0';

	/**
	 * Release (major.minor) of a version.
	 *
	 * @param string $version Version, e.g. 3.2.1.
	 * @return string e.g. 3.2
	 */
	public static function release( $version ) {
		$parts = array_map( 'intval', explode( '.', (string) $version ) );
		return ( isset( $parts[0] ) ? $parts[0] : 0 ) . '.' . ( isset( $parts[1] ) ? $parts[1] : 0 );
	}

	/**
	 * Active Pro version, or '' when Pro is not active.
	 *
	 * @return string
	 */
	public static function pro_version() {
		return defined( 'UPSELL_ORDER_BUMP_OFFER_FOR_WOOCOMMERCE_PRO_VERSION' ) ? (string) UPSELL_ORDER_BUMP_OFFER_FOR_WOOCOMMERCE_PRO_VERSION : '';
	}

	/**
	 * Whether the active Pro is from an older release than this free plugin.
	 * Pro shows its own notice when the free plugin is the older one.
	 *
	 * @param string $free Free version.
	 * @param string $pro  Pro version ('' = not active).
	 * @return bool
	 */
	public static function pro_is_behind( $free, $pro ) {
		if ( '' === $pro || version_compare( $free, self::ALIGNED_SINCE, '<' ) ) {
			return false;
		}
		return version_compare( self::release( $pro ), self::release( $free ), '<' );
	}

	/**
	 * Action: wps_ubo_migration_notice - notice on the plugin's admin pages.
	 *
	 * @return void
	 */
	public static function render_notice() {
		$free = UPSELL_ORDER_BUMP_OFFER_FOR_WOOCOMMERCE_VERSION;
		$pro  = self::pro_version();
		if ( ! current_user_can( 'update_plugins' ) && ! current_user_can( 'manage_woocommerce' ) ) {
			return;
		}
		if ( ! self::pro_is_behind( $free, $pro ) ) {
			return;
		}
		?>
		<div class="notice notice-warning inline wps-ubo-version-notice">
			<p>
				<?php
				printf(
					/* translators: 1: free version, 2: Pro version, 3: release (major.minor). */
					esc_html__( 'Upsell Funnel Builder %1$s is active with Upsell Funnel Builder Pro %2$s. Free and Pro now share version numbers: please update Pro to %3$s.x so both plugins are from the same release and every feature works.', 'upsell-order-bump-offer-for-woocommerce' ),
					esc_html( $free ),
					esc_html( $pro ),
					esc_html( self::release( $free ) )
				);
				?>
				<a href="<?php echo esc_url( admin_url( 'plugins.php' ) ); ?>"><?php esc_html_e( 'Go to Plugins', 'upsell-order-bump-offer-for-woocommerce' ); ?></a>
			</p>
		</div>
		<?php
	}
}
