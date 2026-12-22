<?php
/**
 * TikTok / Pinterest / Snapchat pixel settings.
 *
 * @link       https://wpswings.com/?utm_source=wpswings-official&utm_medium=order-bump-org-backend&utm_campaign=official
 * @since      3.2.0
 *
 * @package    Upsell_Order_Bump_Offer_For_Woocommerce
 * @subpackage Upsell_Order_Bump_Offer_For_Woocommerce/admin/partials/templates
 *
 * @var array  $settings Settings by platform.
 * @var string $notice   Notice key.
 * @var array  $help     Help text by platform.
 * @var array  $events   Purchase event name by platform.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="wps-ubo-extra-pixels">
	<?php if ( 'saved' === $notice ) : ?>
		<div class="notice notice-success inline is-dismissible"><p><?php esc_html_e( 'Settings saved.', 'upsell-order-bump-offer-for-woocommerce' ); ?></p></div>
	<?php endif; ?>
	<p><?php esc_html_e( 'Add the TikTok, Pinterest and Snapchat tags to your store. Purchases include the upsell offers bought after checkout, sent the same way as the Facebook Pixel purchase event.', 'upsell-order-bump-offer-for-woocommerce' ); ?></p>

	<form method="post" action="">
		<?php wp_nonce_field( Upsell_Order_Bump_Extra_Pixels_Admin::NONCE_ACTION ); ?>
		<?php foreach ( Upsell_Order_Bump_Extra_Pixels::platforms() as $wps_slug => $wps_label ) : ?>
			<?php $wps_row = $settings[ $wps_slug ]; ?>
			<h2><?php echo esc_html( $wps_label ); ?></h2>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="wps-ubo-px-<?php echo esc_attr( $wps_slug ); ?>"><?php esc_html_e( 'Pixel / Tag ID', 'upsell-order-bump-offer-for-woocommerce' ); ?></label></th>
					<td>
						<input type="text" class="regular-text code" id="wps-ubo-px-<?php echo esc_attr( $wps_slug ); ?>" name="<?php echo esc_attr( $wps_slug ); ?>[pixel_id]" value="<?php echo esc_attr( $wps_row['pixel_id'] ); ?>">
						<p class="description"><?php echo esc_html( $help[ $wps_slug ] ); ?></p>
					</td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'Base code', 'upsell-order-bump-offer-for-woocommerce' ); ?></th>
					<td><label><input type="checkbox" name="<?php echo esc_attr( $wps_slug ); ?>[base]" value="yes" <?php checked( 'yes', $wps_row['base'] ); ?>> <?php esc_html_e( 'Add the base code and a page view on every page', 'upsell-order-bump-offer-for-woocommerce' ); ?></label>
					<p class="description"><?php esc_html_e( 'Leave off if another plugin or your theme already adds this pixel, so visits are not counted twice.', 'upsell-order-bump-offer-for-woocommerce' ); ?></p></td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'Purchase event', 'upsell-order-bump-offer-for-woocommerce' ); ?></th>
					<td><label><input type="checkbox" name="<?php echo esc_attr( $wps_slug ); ?>[purchase]" value="yes" <?php checked( 'yes', $wps_row['purchase'] ); ?>>
					<?php
					/* translators: %s: event name. */
					printf( esc_html__( 'Send the "%s" event with the order value and products', 'upsell-order-bump-offer-for-woocommerce' ), esc_html( $events[ $wps_slug ] ) );
					?>
					</label>
					<p class="description"><?php esc_html_e( 'Needs the base code above: without it no purchase event is sent.', 'upsell-order-bump-offer-for-woocommerce' ); ?></p>
					<?php if ( 'yes' === $wps_row['purchase'] && 'yes' !== $wps_row['base'] ) : ?>
						<?php // Not a .notice: this screen hides those. ?>
						<p class="wps-ubo-extra-pixels__warn" style="padding:8px 12px;border-left:4px solid #dba617;background:#fcf9e8;"><?php esc_html_e( 'The purchase event is on but the base code is off, so purchases are not tracked.', 'upsell-order-bump-offer-for-woocommerce' ); ?></p>
					<?php endif; ?>
					</td>
				</tr>
			</table>
		<?php endforeach; ?>
		<p class="submit"><button type="submit" name="wps_ubo_extra_pixels_save" value="1" class="button-primary woocommerce-save-button"><?php esc_html_e( 'Save Changes', 'upsell-order-bump-offer-for-woocommerce' ); ?></button></p>
	</form>
</div>
