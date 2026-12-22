<?php
/**
 * "Checkout Templates" admin tab.
 *
 * @link       https://wpswings.com/?utm_source=wpswings-official&utm_medium=order-bump-org-backend&utm_campaign=official
 * @since      3.2.0
 *
 * @package    Upsell_Order_Bump_Offer_For_Woocommerce
 * @subpackage Upsell_Order_Bump_Offer_For_Woocommerce/admin/partials/templates
 *
 * @var array  $settings       Settings.
 * @var bool   $block_checkout The checkout page uses the Checkout block.
 * @var string $notice         Notice key.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="wps-ubo-ct-admin wrap">
	<h2><?php esc_html_e( 'One-Page Checkout Templates', 'upsell-order-bump-offer-for-woocommerce' ); ?></h2>
	<p><?php esc_html_e( 'Ready-made layouts for your checkout page, and a one-page checkout you can put on any page: pick the products and pay on the same page.', 'upsell-order-bump-offer-for-woocommerce' ); ?></p>

	<?php if ( 'saved' === $notice ) : ?>
		<div class="notice notice-success inline is-dismissible"><p><?php esc_html_e( 'Settings saved.', 'upsell-order-bump-offer-for-woocommerce' ); ?></p></div>
	<?php endif; ?>
	<?php if ( $block_checkout ) : ?>
		<div class="notice notice-warning inline"><p><?php esc_html_e( 'Your checkout page uses the Checkout block, which has its own layout: these templates apply to the classic [woocommerce_checkout] checkout and to the one-page checkout shortcode below.', 'upsell-order-bump-offer-for-woocommerce' ); ?></p></div>
	<?php endif; ?>

	<form method="post" action="">
		<?php wp_nonce_field( Upsell_Order_Bump_Checkout_Templates::NONCE_ACTION ); ?>
		<table class="form-table" role="presentation">
			<tr>
				<th scope="row"><?php esc_html_e( 'Checkout page', 'upsell-order-bump-offer-for-woocommerce' ); ?></th>
				<td><label><input type="checkbox" name="enabled" value="on" <?php checked( 'on', $settings['enabled'] ); ?>> <?php esc_html_e( 'Use a template on the checkout page', 'upsell-order-bump-offer-for-woocommerce' ); ?></label></td>
			</tr>
			<tr>
				<th scope="row"><?php esc_html_e( 'Template', 'upsell-order-bump-offer-for-woocommerce' ); ?></th>
				<td>
					<fieldset class="wps-ubo-ct-admin__choices">
						<?php foreach ( Upsell_Order_Bump_Checkout_Templates::templates() as $wps_key => $wps_label ) : ?>
							<label class="wps-ubo-ct-admin__choice">
								<input type="radio" name="template" value="<?php echo esc_attr( $wps_key ); ?>" <?php checked( $wps_key, $settings['template'] ); ?>>
								<span class="wps-ubo-ct-admin__preview wps-ubo-ct-admin__preview--<?php echo esc_attr( str_replace( '_', '-', $wps_key ) ); ?>" aria-hidden="true"><i></i><i></i><i></i></span>
								<?php echo esc_html( $wps_label ); ?>
							</label>
						<?php endforeach; ?>
					</fieldset>
				</td>
			</tr>
			<tr>
				<th scope="row"><label for="wps-ubo-ct-accent"><?php esc_html_e( 'Accent colour', 'upsell-order-bump-offer-for-woocommerce' ); ?></label></th>
				<td><input type="text" id="wps-ubo-ct-accent" class="wps-ubo-ct-color" name="accent" value="<?php echo esc_attr( $settings['accent'] ); ?>"></td>
			</tr>
			<tr>
				<th scope="row"><label for="wps-ubo-ct-trust"><?php esc_html_e( 'Trust message', 'upsell-order-bump-offer-for-woocommerce' ); ?></label></th>
				<td><input type="text" id="wps-ubo-ct-trust" class="large-text" maxlength="160" name="trust" value="<?php echo esc_attr( $settings['trust'] ); ?>"><p class="description"><?php esc_html_e( 'Shown above the checkout form. Leave empty to hide.', 'upsell-order-bump-offer-for-woocommerce' ); ?></p></td>
			</tr>
		</table>

		<h3><?php esc_html_e( 'One-page checkout shortcode', 'upsell-order-bump-offer-for-woocommerce' ); ?></h3>
		<p><?php esc_html_e( 'Put this on any page (a landing page, a product launch, …) to show a product picker and the checkout form together. The first product (or "default") is put in the cart when the shopper arrives with an empty cart.', 'upsell-order-bump-offer-for-woocommerce' ); ?></p>
		<p><code>[wps_one_page_checkout products="12,34,56" template="two_column" default="12"]</code></p>
		<p class="description"><?php esc_html_e( 'products: simple product ids. template: two_column, focused or compact (optional, defaults to the template above). default: product added to an empty cart (optional).', 'upsell-order-bump-offer-for-woocommerce' ); ?></p>

		<p class="submit"><button type="submit" name="wps_ubo_checkout_templates_save" value="1" class="button-primary woocommerce-save-button"><?php esc_html_e( 'Save Changes', 'upsell-order-bump-offer-for-woocommerce' ); ?></button></p>
	</form>
</div>
<style>
.wps-ubo-ct-admin__choices{display:flex;gap:16px;flex-wrap:wrap}
.wps-ubo-ct-admin__choice{display:flex;flex-direction:column;gap:6px;width:190px;font-size:12px}
.wps-ubo-ct-admin__preview{position:relative;display:block;height:90px;border:1px solid #c3c4c7;border-radius:4px;background:#fff}
.wps-ubo-ct-admin__preview i{position:absolute;background:#dcdcde;border-radius:2px}
.wps-ubo-ct-admin__preview--two-column i:nth-child(1){left:8px;top:8px;width:55%;height:74px}
.wps-ubo-ct-admin__preview--two-column i:nth-child(2){right:8px;top:8px;width:30%;height:44px;background:#2271b1;opacity:.35}
.wps-ubo-ct-admin__preview--two-column i:nth-child(3){display:none}
.wps-ubo-ct-admin__preview--focused i:nth-child(1){left:30%;top:6px;width:40%;height:8px}
.wps-ubo-ct-admin__preview--focused i:nth-child(2){left:8px;top:22px;width:55%;height:60px}
.wps-ubo-ct-admin__preview--focused i:nth-child(3){right:8px;top:22px;width:30%;height:40px;background:#2271b1;opacity:.35}
.wps-ubo-ct-admin__preview--compact i:nth-child(1){left:25%;top:8px;width:50%;height:30px}
.wps-ubo-ct-admin__preview--compact i:nth-child(2){left:25%;top:44px;width:50%;height:18px;background:#2271b1;opacity:.35}
.wps-ubo-ct-admin__preview--compact i:nth-child(3){left:25%;top:68px;width:50%;height:14px}
</style>
