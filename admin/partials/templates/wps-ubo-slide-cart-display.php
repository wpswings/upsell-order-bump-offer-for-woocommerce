<?php
/**
 * "Slide Cart" admin tab.
 *
 * @link       https://wpswings.com/?utm_source=wpswings-official&utm_medium=order-bump-org-backend&utm_campaign=official
 * @since      3.2.0
 *
 * @package    Upsell_Order_Bump_Offer_For_Woocommerce
 * @subpackage Upsell_Order_Bump_Offer_For_Woocommerce/admin/partials/templates
 *
 * @var array  $settings   Settings.
 * @var string $notice     Notice key.
 * @var bool   $xoo_active Third-party "Side Cart WooCommerce" plugin active.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="wps-ubo-sc-admin wrap">
	<h2><?php esc_html_e( 'Slide Cart', 'upsell-order-bump-offer-for-woocommerce' ); ?></h2>
	<p><?php esc_html_e( 'A cart drawer that slides in when shoppers add a product: change quantities, remove items, apply coupons, add suggested products and go to checkout without leaving the page. No other side cart plugin is needed.', 'upsell-order-bump-offer-for-woocommerce' ); ?></p>

	<?php if ( 'saved' === $notice ) : ?>
		<div class="notice notice-success inline is-dismissible"><p><?php esc_html_e( 'Settings saved.', 'upsell-order-bump-offer-for-woocommerce' ); ?></p></div>
	<?php endif; ?>
	<?php if ( $xoo_active ) : ?>
		<div class="notice notice-warning inline"><p><?php esc_html_e( 'The "Side Cart Woocommerce" plugin is active. If you enable this Slide Cart, deactivate the other side cart so shoppers do not see two cart drawers.', 'upsell-order-bump-offer-for-woocommerce' ); ?></p></div>
	<?php endif; ?>

	<form method="post" action="">
		<?php wp_nonce_field( Upsell_Order_Bump_Slide_Cart::ADMIN_NONCE ); ?>
		<table class="form-table" role="presentation">
			<tr>
				<th scope="row"><?php esc_html_e( 'Enable', 'upsell-order-bump-offer-for-woocommerce' ); ?></th>
				<td><label><input type="checkbox" name="enabled" value="on" <?php checked( 'on', $settings['enabled'] ); ?>> <?php esc_html_e( 'Use the Slide Cart on the store (not shown on the cart and checkout pages)', 'upsell-order-bump-offer-for-woocommerce' ); ?></label></td>
			</tr>
			<tr>
				<th scope="row"><label for="wps-ubo-sc-title"><?php esc_html_e( 'Title', 'upsell-order-bump-offer-for-woocommerce' ); ?></label></th>
				<td><input type="text" id="wps-ubo-sc-title" class="regular-text" maxlength="60" name="title" value="<?php echo esc_attr( $settings['title'] ); ?>" placeholder="<?php esc_attr_e( 'Your cart', 'upsell-order-bump-offer-for-woocommerce' ); ?>"></td>
			</tr>
			<tr>
				<th scope="row"><?php esc_html_e( 'Side', 'upsell-order-bump-offer-for-woocommerce' ); ?></th>
				<td>
					<label><input type="radio" name="side" value="right" <?php checked( 'right', $settings['side'] ); ?>> <?php esc_html_e( 'Right', 'upsell-order-bump-offer-for-woocommerce' ); ?></label>
					&nbsp; <label><input type="radio" name="side" value="left" <?php checked( 'left', $settings['side'] ); ?>> <?php esc_html_e( 'Left', 'upsell-order-bump-offer-for-woocommerce' ); ?></label>
				</td>
			</tr>
			<tr>
				<th scope="row"><?php esc_html_e( 'Opening', 'upsell-order-bump-offer-for-woocommerce' ); ?></th>
				<td>
					<label><input type="checkbox" name="open_on_add" value="on" <?php checked( 'on', $settings['open_on_add'] ); ?>> <?php esc_html_e( 'Open automatically when a product is added to the cart', 'upsell-order-bump-offer-for-woocommerce' ); ?></label><br>
					<label><input type="checkbox" name="floating" value="on" <?php checked( 'on', $settings['floating'] ); ?>> <?php esc_html_e( 'Show a floating cart button with the item count', 'upsell-order-bump-offer-for-woocommerce' ); ?></label><br>
					<label><input type="checkbox" name="header_trigger" value="on" <?php checked( 'on', $settings['header_trigger'] ); ?>> <?php esc_html_e( 'Open the Slide Cart when the theme\'s header cart is clicked', 'upsell-order-bump-offer-for-woocommerce' ); ?></label>
				</td>
			</tr>
			<tr>
				<th scope="row"><label for="wps-ubo-sc-selectors"><?php esc_html_e( 'Header cart selectors', 'upsell-order-bump-offer-for-woocommerce' ); ?></label></th>
				<td>
					<input type="text" id="wps-ubo-sc-selectors" class="large-text code" maxlength="300" name="selectors" value="<?php echo esc_attr( $settings['selectors'] ); ?>">
					<p class="description"><?php esc_html_e( 'CSS selectors of your theme\'s cart link, separated by commas. The defaults cover Storefront, most classic themes and the Mini-Cart block.', 'upsell-order-bump-offer-for-woocommerce' ); ?></p>
				</td>
			</tr>
			<tr>
				<th scope="row"><?php esc_html_e( 'Show', 'upsell-order-bump-offer-for-woocommerce' ); ?></th>
				<td>
					<label><input type="checkbox" name="show_coupon" value="on" <?php checked( 'on', $settings['show_coupon'] ); ?>> <?php esc_html_e( 'Coupon field', 'upsell-order-bump-offer-for-woocommerce' ); ?></label><br>
					<label><input type="checkbox" name="show_upsells" value="on" <?php checked( 'on', $settings['show_upsells'] ); ?>> <?php esc_html_e( '"You may also like" offers (cross-sells of the products in the cart)', 'upsell-order-bump-offer-for-woocommerce' ); ?></label><br>
					<label><?php esc_html_e( 'Number of offers', 'upsell-order-bump-offer-for-woocommerce' ); ?> <input type="number" min="1" max="6" class="small-text" name="upsell_limit" value="<?php echo esc_attr( $settings['upsell_limit'] ); ?>"></label>
				</td>
			</tr>
			<tr>
				<th scope="row"><?php esc_html_e( 'Accent color', 'upsell-order-bump-offer-for-woocommerce' ); ?></th>
				<td><input type="text" class="wps-ubo-sc-color" name="color_accent" value="<?php echo esc_attr( $settings['color_accent'] ); ?>"></td>
			</tr>
		</table>
		<p class="submit"><button type="submit" name="wps_ubo_slide_cart_save" value="1" class="button-primary woocommerce-save-button"><?php esc_html_e( 'Save Changes', 'upsell-order-bump-offer-for-woocommerce' ); ?></button></p>
	</form>
</div>
