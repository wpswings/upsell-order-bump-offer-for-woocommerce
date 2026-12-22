<?php
/**
 * "Free Shipping Bar" admin tab.
 *
 * @link       https://wpswings.com/?utm_source=wpswings-official&utm_medium=order-bump-org-backend&utm_campaign=official
 * @since      3.2.0
 *
 * @package    Upsell_Order_Bump_Offer_For_Woocommerce
 * @subpackage Upsell_Order_Bump_Offer_For_Woocommerce/admin/partials/templates
 *
 * @var array                          $settings Settings.
 * @var WC_Shipping_Free_Shipping|null $method   Free shipping method found for the store's base zone.
 * @var float                          $auto_min Its minimum amount.
 * @var string                         $notice   Notice key.
 * @var string                         $preview  Preview HTML.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$wps_locations = array(
	'cart'      => __( 'Cart page', 'upsell-order-bump-offer-for-woocommerce' ),
	'checkout'  => __( 'Checkout page', 'upsell-order-bump-offer-for-woocommerce' ),
	'mini_cart' => __( 'Mini cart widget', 'upsell-order-bump-offer-for-woocommerce' ),
);
?>
<div class="wps-ubo-fsb-admin wrap">
	<h2><?php esc_html_e( 'Free Shipping Bar', 'upsell-order-bump-offer-for-woocommerce' ); ?></h2>
	<p><?php esc_html_e( 'Show shoppers how much more they need to spend to get free shipping. The bar updates as the cart changes.', 'upsell-order-bump-offer-for-woocommerce' ); ?></p>

	<?php if ( 'saved' === $notice ) : ?>
		<div class="notice notice-success inline is-dismissible"><p><?php esc_html_e( 'Settings saved.', 'upsell-order-bump-offer-for-woocommerce' ); ?></p></div>
	<?php endif; ?>

	<form method="post" action="">
		<?php wp_nonce_field( Upsell_Order_Bump_Fsb_Admin::NONCE_ACTION ); ?>
		<table class="form-table" role="presentation">
			<tr>
				<th scope="row"><?php esc_html_e( 'Enable', 'upsell-order-bump-offer-for-woocommerce' ); ?></th>
				<td><label><input type="checkbox" name="enabled" value="on" <?php checked( 'on', $settings['enabled'] ); ?>> <?php esc_html_e( 'Show the free shipping progress bar', 'upsell-order-bump-offer-for-woocommerce' ); ?></label></td>
			</tr>
			<tr>
				<th scope="row"><?php esc_html_e( 'Threshold', 'upsell-order-bump-offer-for-woocommerce' ); ?></th>
				<td>
					<fieldset>
						<label><input type="radio" name="threshold_mode" value="auto" <?php checked( 'auto', $settings['threshold_mode'] ); ?>> <?php esc_html_e( 'Use the minimum amount of the "Free shipping" method in the customer\'s shipping zone', 'upsell-order-bump-offer-for-woocommerce' ); ?></label>
						<p class="description">
							<?php
							if ( $auto_min > 0 ) {
								/* translators: %s: minimum order amount. */
								printf( esc_html__( 'Found for your store location: %s', 'upsell-order-bump-offer-for-woocommerce' ), wp_kses_post( wc_price( $auto_min ) ) );
								if ( $method && 'both' === $method->get_option( 'requires', '' ) ) {
									echo ' ' . esc_html__( 'This method also requires a free shipping coupon, so the bar is shown once such a coupon is applied.', 'upsell-order-bump-offer-for-woocommerce' );
								}
							} else {
								esc_html_e( 'No Free shipping method with a minimum order amount was found for your store location. Add one in WooCommerce > Settings > Shipping, or use a custom amount.', 'upsell-order-bump-offer-for-woocommerce' );
							}
							?>
						</p>
						<label><input type="radio" name="threshold_mode" value="custom" <?php checked( 'custom', $settings['threshold_mode'] ); ?>> <?php esc_html_e( 'Custom amount', 'upsell-order-bump-offer-for-woocommerce' ); ?></label>
					</fieldset>
				</td>
			</tr>
			<tr class="wps-ubo-fsb-custom-row">
				<th scope="row"><label for="wps-ubo-fsb-amount"><?php esc_html_e( 'Custom amount', 'upsell-order-bump-offer-for-woocommerce' ); ?></label></th>
				<td>
					<span class="wps-ubo-price-field wps-ubo-price-field--<?php echo esc_attr( false !== strpos( (string) get_option( 'woocommerce_currency_pos', 'left' ), 'right' ) ? 'right' : 'left' ); ?>"><span class="wps-ubo-price-field__symbol" aria-hidden="true"><?php echo esc_html( get_woocommerce_currency_symbol() ); ?></span><input type="text" id="wps-ubo-fsb-amount" class="small-text wc_input_price" name="custom_amount" value="<?php echo esc_attr( wc_format_localized_price( $settings['custom_amount'] ) ); ?>"></span>
					<p class="description"><?php esc_html_e( 'Only changes the message and bar. Free shipping itself is still given by your shipping methods.', 'upsell-order-bump-offer-for-woocommerce' ); ?></p>
				</td>
			</tr>
			<tr>
				<th scope="row"><?php esc_html_e( 'Show on', 'upsell-order-bump-offer-for-woocommerce' ); ?></th>
				<td>
					<fieldset>
						<?php foreach ( $wps_locations as $wps_slug => $wps_label ) : ?>
							<label><input type="checkbox" name="locations[]" value="<?php echo esc_attr( $wps_slug ); ?>" <?php checked( in_array( $wps_slug, $settings['locations'], true ) ); ?>> <?php echo esc_html( $wps_label ); ?></label><br>
						<?php endforeach; ?>
						<p class="description">
							<?php
							/* translators: %s: shortcode. */
							printf( esc_html__( 'Works with classic and block cart / checkout. Use the shortcode %s to show it anywhere else.', 'upsell-order-bump-offer-for-woocommerce' ), '<code>[' . esc_html( Upsell_Order_Bump_Fsb_Public::SHORTCODE ) . ']</code>' );
							?>
						</p>
					</fieldset>
				</td>
			</tr>
			<tr>
				<th scope="row"><label for="wps-ubo-fsb-msg-progress"><?php esc_html_e( 'Progress message', 'upsell-order-bump-offer-for-woocommerce' ); ?></label></th>
				<td>
					<input type="text" id="wps-ubo-fsb-msg-progress" class="large-text" name="msg_progress" value="<?php echo esc_attr( $settings['msg_progress'] ); ?>">
					<p class="description"><?php esc_html_e( 'Placeholders: {remaining} amount still needed, {threshold} free shipping amount.', 'upsell-order-bump-offer-for-woocommerce' ); ?></p>
				</td>
			</tr>
			<tr>
				<th scope="row"><label for="wps-ubo-fsb-msg-success"><?php esc_html_e( 'Success message', 'upsell-order-bump-offer-for-woocommerce' ); ?></label></th>
				<td>
					<input type="text" id="wps-ubo-fsb-msg-success" class="large-text" name="msg_success" value="<?php echo esc_attr( $settings['msg_success'] ); ?>">
					<p><label><input type="checkbox" name="hide_on_success" value="on" <?php checked( 'on', $settings['hide_on_success'] ); ?>> <?php esc_html_e( 'Hide the bar once free shipping is unlocked', 'upsell-order-bump-offer-for-woocommerce' ); ?></label></p>
				</td>
			</tr>
			<tr>
				<th scope="row"><?php esc_html_e( 'Colors', 'upsell-order-bump-offer-for-woocommerce' ); ?></th>
				<td>
					<p><label for="wps-ubo-fsb-color_bar"><?php esc_html_e( 'Bar', 'upsell-order-bump-offer-for-woocommerce' ); ?></label><br><input type="text" class="wps-ubo-fsb-color" name="color_bar" id="wps-ubo-fsb-color_bar" value="<?php echo esc_attr( $settings['color_bar'] ); ?>"></p>
					<p><label for="wps-ubo-fsb-color_track"><?php esc_html_e( 'Track', 'upsell-order-bump-offer-for-woocommerce' ); ?></label><br><input type="text" class="wps-ubo-fsb-color" name="color_track" id="wps-ubo-fsb-color_track" value="<?php echo esc_attr( $settings['color_track'] ); ?>"></p>
					<p><label for="wps-ubo-fsb-color_text"><?php esc_html_e( 'Text', 'upsell-order-bump-offer-for-woocommerce' ); ?></label><br><input type="text" class="wps-ubo-fsb-color" name="color_text" id="wps-ubo-fsb-color_text" value="<?php echo esc_attr( $settings['color_text'] ); ?>"></p>
				</td>
			</tr>
			<tr>
				<th scope="row"><?php esc_html_e( 'Preview', 'upsell-order-bump-offer-for-woocommerce' ); ?></th>
				<td style="max-width:480px"><?php echo $preview; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in Upsell_Order_Bump_Fsb::markup(). ?><p class="description"><?php esc_html_e( 'Preview of a cart at 60% of the threshold, with the saved settings.', 'upsell-order-bump-offer-for-woocommerce' ); ?></p></td>
			</tr>
		</table>
		<p class="submit"><button type="submit" name="wps_ubo_fsb_save" value="1" class="button-primary woocommerce-save-button"><?php esc_html_e( 'Save Changes', 'upsell-order-bump-offer-for-woocommerce' ); ?></button></p>
	</form>
</div>
