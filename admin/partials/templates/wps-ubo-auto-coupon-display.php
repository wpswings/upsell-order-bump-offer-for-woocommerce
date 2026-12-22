<?php
/**
 * "Auto Coupons" admin tab.
 *
 * @link       https://wpswings.com/?utm_source=wpswings-official&utm_medium=order-bump-org-backend&utm_campaign=official
 * @since      3.2.0
 *
 * @package    Upsell_Order_Bump_Offer_For_Woocommerce
 * @subpackage Upsell_Order_Bump_Offer_For_Woocommerce/admin/partials/templates
 *
 * @var array    $settings    Settings.
 * @var string   $notice      Notice key.
 * @var string[] $missing     Rule coupon codes that do not exist.
 * @var string   $sample_link Example share link.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$wps_rules = $settings['rules'] ? $settings['rules'] : array(
	array(
		'coupon'       => '',
		'min_subtotal' => '',
		'products'     => array(),
		'enabled'      => 'on',
	),
);
?>
<div class="wps-ubo-auto-coupon-admin wrap">
	<h2><?php esc_html_e( 'Auto-apply Coupons', 'upsell-order-bump-offer-for-woocommerce' ); ?></h2>
	<p><?php esc_html_e( 'Apply WooCommerce coupons for the shopper: from a link (e.g. in an email or ad) or automatically when the cart matches a rule.', 'upsell-order-bump-offer-for-woocommerce' ); ?></p>

	<?php if ( 'saved' === $notice ) : ?>
		<div class="notice notice-success inline is-dismissible"><p><?php esc_html_e( 'Settings saved.', 'upsell-order-bump-offer-for-woocommerce' ); ?></p></div>
	<?php endif; ?>
	<?php if ( $missing ) : ?>
		<div class="notice notice-warning inline"><p>
			<?php
			/* translators: %s: coupon codes. */
			printf( esc_html__( 'These coupons do not exist in WooCommerce > Marketing > Coupons, so their rules are skipped: %s', 'upsell-order-bump-offer-for-woocommerce' ), esc_html( implode( ', ', $missing ) ) );
			?>
		</p></div>
	<?php endif; ?>

	<form method="post" action="">
		<?php wp_nonce_field( Upsell_Order_Bump_Auto_Coupon_Admin::NONCE_ACTION ); ?>

		<h3><?php esc_html_e( 'Coupon from URL', 'upsell-order-bump-offer-for-woocommerce' ); ?></h3>
		<table class="form-table" role="presentation">
			<tr>
				<th scope="row"><?php esc_html_e( 'Enable', 'upsell-order-bump-offer-for-woocommerce' ); ?></th>
				<td><label><input type="checkbox" name="url_enabled" value="on" <?php checked( 'on', $settings['url_enabled'] ); ?>> <?php esc_html_e( 'Apply the coupon given in the page link', 'upsell-order-bump-offer-for-woocommerce' ); ?></label></td>
			</tr>
			<tr>
				<th scope="row"><label for="wps-ubo-ac-param"><?php esc_html_e( 'URL parameter', 'upsell-order-bump-offer-for-woocommerce' ); ?></label></th>
				<td>
					<input type="text" id="wps-ubo-ac-param" class="regular-text" name="url_param" value="<?php echo esc_attr( $settings['url_param'] ); ?>">
					<p class="description">
						<?php
						/* translators: %s: example link. */
						printf( esc_html__( 'Example link: %s. Works on any page of the store. If the cart is empty, the coupon is kept and applied once products are added (and once the coupon\'s own conditions, like minimum spend, are met).', 'upsell-order-bump-offer-for-woocommerce' ), '<code>' . esc_html( $sample_link ) . '</code>' );
						?>
					</p>
				</td>
			</tr>
		</table>

		<h3><?php esc_html_e( 'Rule based coupons', 'upsell-order-bump-offer-for-woocommerce' ); ?></h3>
		<table class="form-table" role="presentation">
			<tr>
				<th scope="row"><?php esc_html_e( 'Enable', 'upsell-order-bump-offer-for-woocommerce' ); ?></th>
				<td>
					<label><input type="checkbox" name="rules_enabled" value="on" <?php checked( 'on', $settings['rules_enabled'] ); ?>> <?php esc_html_e( 'Apply coupons automatically when the cart matches a rule', 'upsell-order-bump-offer-for-woocommerce' ); ?></label>
					<p class="description"><?php esc_html_e( 'A rule coupon is removed again when the cart stops matching. It is skipped when it cannot be combined with a coupon already in the cart (individual use). If the shopper removes it, it is not added back in that session. Usage limits, expiry dates and the coupon\'s own restrictions still apply.', 'upsell-order-bump-offer-for-woocommerce' ); ?></p>
				</td>
			</tr>
		</table>

		<div style="position:relative;max-width:100%;overflow-x:auto">
		<table class="widefat striped wps-ubo-ac-rules">
			<thead>
				<tr>
					<th style="width:60px"><?php esc_html_e( 'Active', 'upsell-order-bump-offer-for-woocommerce' ); ?></th>
					<th><?php esc_html_e( 'Coupon code', 'upsell-order-bump-offer-for-woocommerce' ); ?></th>
					<th><?php esc_html_e( 'Minimum cart subtotal', 'upsell-order-bump-offer-for-woocommerce' ); ?></th>
					<th><?php esc_html_e( 'Cart contains any of (optional)', 'upsell-order-bump-offer-for-woocommerce' ); ?></th>
					<th style="width:40px"><span class="screen-reader-text"><?php esc_html_e( 'Remove', 'upsell-order-bump-offer-for-woocommerce' ); ?></span></th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ( $wps_rules as $wps_i => $wps_rule ) : ?>
					<tr class="wps-ubo-ac-rule">
						<td><input type="checkbox" name="rules[<?php echo esc_attr( $wps_i ); ?>][enabled]" value="on" <?php checked( 'on', $wps_rule['enabled'] ); ?>></td>
						<td><input type="text" class="regular-text" name="rules[<?php echo esc_attr( $wps_i ); ?>][coupon]" value="<?php echo esc_attr( $wps_rule['coupon'] ); ?>" placeholder="<?php esc_attr_e( 'e.g. save10', 'upsell-order-bump-offer-for-woocommerce' ); ?>"></td>
						<td><span class="wps-ubo-price-field wps-ubo-price-field--<?php echo esc_attr( false !== strpos( (string) get_option( 'woocommerce_currency_pos', 'left' ), 'right' ) ? 'right' : 'left' ); ?>"><span class="wps-ubo-price-field__symbol" aria-hidden="true"><?php echo esc_html( get_woocommerce_currency_symbol() ); ?></span><input type="text" class="small-text wc_input_price" name="rules[<?php echo esc_attr( $wps_i ); ?>][min_subtotal]" value="<?php echo esc_attr( wc_format_localized_price( $wps_rule['min_subtotal'] ) ); ?>"></span></td>
						<td>
							<select class="wc-product-search" multiple="multiple" style="width:100%" name="rules[<?php echo esc_attr( $wps_i ); ?>][products][]" data-placeholder="<?php esc_attr_e( 'Any product', 'upsell-order-bump-offer-for-woocommerce' ); ?>" data-action="woocommerce_json_search_products_and_variations">
								<?php
								foreach ( $wps_rule['products'] as $wps_product_id ) {
									$wps_product = wc_get_product( $wps_product_id );
									if ( $wps_product ) {
										echo '<option value="' . esc_attr( $wps_product_id ) . '" selected="selected">' . esc_html( wp_strip_all_tags( $wps_product->get_formatted_name() ) ) . '</option>';
									}
								}
								?>
							</select>
						</td>
						<td><button type="button" class="button-link wps-ubo-ac-remove" aria-label="<?php esc_attr_e( 'Remove rule', 'upsell-order-bump-offer-for-woocommerce' ); ?>"><span class="dashicons dashicons-trash" aria-hidden="true"></span></button></td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
		</div>
		<p><button type="button" class="button wps-ubo-ac-add"><?php esc_html_e( 'Add rule', 'upsell-order-bump-offer-for-woocommerce' ); ?></button></p>

		<p class="submit"><button type="submit" name="wps_ubo_auto_coupon_save" value="1" class="button-primary woocommerce-save-button"><?php esc_html_e( 'Save Changes', 'upsell-order-bump-offer-for-woocommerce' ); ?></button></p>
	</form>
</div>
