<?php
/**
 * "Sticky Add to Cart" admin tab.
 *
 * @link       https://wpswings.com/?utm_source=wpswings-official&utm_medium=order-bump-org-backend&utm_campaign=official
 * @since      3.2.0
 *
 * @package    Upsell_Order_Bump_Offer_For_Woocommerce
 * @subpackage Upsell_Order_Bump_Offer_For_Woocommerce/admin/partials/templates
 *
 * @var array  $settings Settings.
 * @var string $notice   Notice key.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="wps-ubo-satc-admin wrap">
	<h2><?php esc_html_e( 'Sticky Add to Cart', 'upsell-order-bump-offer-for-woocommerce' ); ?></h2>
	<p><?php esc_html_e( 'Keep the add-to-cart button in reach: a slim bar with the product, price and button appears once shoppers scroll past the product\'s own button.', 'upsell-order-bump-offer-for-woocommerce' ); ?></p>

	<?php if ( 'saved' === $notice ) : ?>
		<div class="notice notice-success inline is-dismissible"><p><?php esc_html_e( 'Settings saved.', 'upsell-order-bump-offer-for-woocommerce' ); ?></p></div>
	<?php endif; ?>

	<form method="post" action="">
		<?php wp_nonce_field( Upsell_Order_Bump_Sticky_Atc::NONCE_ACTION ); ?>
		<table class="form-table" role="presentation">
			<tr>
				<th scope="row"><?php esc_html_e( 'Enable', 'upsell-order-bump-offer-for-woocommerce' ); ?></th>
				<td><label><input type="checkbox" name="enabled" value="on" <?php checked( 'on', $settings['enabled'] ); ?>> <?php esc_html_e( 'Show the sticky add-to-cart bar on product pages', 'upsell-order-bump-offer-for-woocommerce' ); ?></label></td>
			</tr>
			<tr>
				<th scope="row"><?php esc_html_e( 'Position', 'upsell-order-bump-offer-for-woocommerce' ); ?></th>
				<td>
					<label><input type="radio" name="position" value="bottom" <?php checked( 'bottom', $settings['position'] ); ?>> <?php esc_html_e( 'Bottom of the screen', 'upsell-order-bump-offer-for-woocommerce' ); ?></label><br>
					<label><input type="radio" name="position" value="top" <?php checked( 'top', $settings['position'] ); ?>> <?php esc_html_e( 'Top of the screen', 'upsell-order-bump-offer-for-woocommerce' ); ?></label>
				</td>
			</tr>
			<tr>
				<th scope="row"><?php esc_html_e( 'Devices', 'upsell-order-bump-offer-for-woocommerce' ); ?></th>
				<td>
					<label><input type="checkbox" name="devices[]" value="desktop" <?php checked( in_array( 'desktop', $settings['devices'], true ) ); ?>> <?php esc_html_e( 'Desktop and tablet', 'upsell-order-bump-offer-for-woocommerce' ); ?></label><br>
					<label><input type="checkbox" name="devices[]" value="mobile" <?php checked( in_array( 'mobile', $settings['devices'], true ) ); ?>> <?php esc_html_e( 'Mobile (up to 600px wide)', 'upsell-order-bump-offer-for-woocommerce' ); ?></label>
				</td>
			</tr>
			<tr>
				<th scope="row"><?php esc_html_e( 'Show', 'upsell-order-bump-offer-for-woocommerce' ); ?></th>
				<td>
					<label><input type="checkbox" name="show_image" value="on" <?php checked( 'on', $settings['show_image'] ); ?>> <?php esc_html_e( 'Product image', 'upsell-order-bump-offer-for-woocommerce' ); ?></label><br>
					<label><input type="checkbox" name="show_rating" value="on" <?php checked( 'on', $settings['show_rating'] ); ?>> <?php esc_html_e( 'Star rating (when the product has reviews)', 'upsell-order-bump-offer-for-woocommerce' ); ?></label><br>
					<label><input type="checkbox" name="show_qty" value="on" <?php checked( 'on', $settings['show_qty'] ); ?>> <?php esc_html_e( 'Quantity field', 'upsell-order-bump-offer-for-woocommerce' ); ?></label>
				</td>
			</tr>
			<tr>
				<th scope="row"><label for="wps-ubo-satc-button"><?php esc_html_e( 'Button text', 'upsell-order-bump-offer-for-woocommerce' ); ?></label></th>
				<td>
					<input type="text" id="wps-ubo-satc-button" class="regular-text" maxlength="40" name="button_text" value="<?php echo esc_attr( $settings['button_text'] ); ?>" placeholder="<?php esc_attr_e( 'Same as the product page button', 'upsell-order-bump-offer-for-woocommerce' ); ?>">
					<p class="description"><?php esc_html_e( 'For variable products the button says "Select options" until a variation is chosen, then scrolls to the options if needed.', 'upsell-order-bump-offer-for-woocommerce' ); ?></p>
				</td>
			</tr>
			<tr>
				<th scope="row"><?php esc_html_e( 'Colors', 'upsell-order-bump-offer-for-woocommerce' ); ?></th>
				<td>
					<p><label for="wps-ubo-satc-color_bg"><?php esc_html_e( 'Background', 'upsell-order-bump-offer-for-woocommerce' ); ?></label><br><input type="text" class="wps-ubo-satc-color" name="color_bg" id="wps-ubo-satc-color_bg" value="<?php echo esc_attr( $settings['color_bg'] ); ?>"></p>
					<p><label for="wps-ubo-satc-color_text"><?php esc_html_e( 'Text', 'upsell-order-bump-offer-for-woocommerce' ); ?></label><br><input type="text" class="wps-ubo-satc-color" name="color_text" id="wps-ubo-satc-color_text" value="<?php echo esc_attr( $settings['color_text'] ); ?>"></p>
					<p><label for="wps-ubo-satc-color_button"><?php esc_html_e( 'Button', 'upsell-order-bump-offer-for-woocommerce' ); ?></label><br><input type="text" class="wps-ubo-satc-color" name="color_button" id="wps-ubo-satc-color_button" value="<?php echo esc_attr( $settings['color_button'] ); ?>"></p>
					<p><label for="wps-ubo-satc-color_btn_tx"><?php esc_html_e( 'Button text', 'upsell-order-bump-offer-for-woocommerce' ); ?></label><br><input type="text" class="wps-ubo-satc-color" name="color_btn_tx" id="wps-ubo-satc-color_btn_tx" value="<?php echo esc_attr( $settings['color_btn_tx'] ); ?>"></p>
				</td>
			</tr>
			<tr>
				<th scope="row"><label for="wps-ubo-satc-exclude"><?php esc_html_e( 'Hide on these products', 'upsell-order-bump-offer-for-woocommerce' ); ?></label></th>
				<td>
					<select id="wps-ubo-satc-exclude" class="wc-product-search" multiple="multiple" style="width:100%;max-width:480px" name="exclude[]" data-placeholder="<?php esc_attr_e( 'Search for a product…', 'upsell-order-bump-offer-for-woocommerce' ); ?>" data-action="woocommerce_json_search_products">
						<?php
						foreach ( $settings['exclude'] as $wps_id ) {
							$wps_product = wc_get_product( $wps_id );
							if ( $wps_product ) {
								echo '<option value="' . esc_attr( $wps_id ) . '" selected="selected">' . esc_html( wp_strip_all_tags( $wps_product->get_formatted_name() ) ) . '</option>';
							}
						}
						?>
					</select>
					<p class="description"><?php esc_html_e( 'Not shown for grouped or out-of-stock products.', 'upsell-order-bump-offer-for-woocommerce' ); ?></p>
				</td>
			</tr>
		</table>
		<p class="submit"><button type="submit" name="wps_ubo_sticky_atc_save" value="1" class="button-primary woocommerce-save-button"><?php esc_html_e( 'Save Changes', 'upsell-order-bump-offer-for-woocommerce' ); ?></button></p>
	</form>
</div>
