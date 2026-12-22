<?php
/**
 * Cart Recovery setup wizard (Cart Recovery tab, ?acr_section=setup).
 *
 * Four steps in one form: capture, emails, offer, go live. Saved by
 * Upsell_Order_Bump_Acr_Admin::handle_post() ( action "wizard" ), which only changes the
 * settings asked here and keeps email texts and advanced settings.
 *
 * @link       https://wpswings.com/?utm_source=wpswings-official&utm_medium=order-bump-org-backend&utm_campaign=official
 * @since      3.2.0
 *
 * @package    Upsell_Order_Bump_Offer_For_Woocommerce
 * @subpackage Upsell_Order_Bump_Offer_For_Woocommerce/admin/partials/templates
 *
 * @var array $settings    Settings.
 * @var bool  $external    CartFlows cart abandonment plugin active.
 * @var bool  $reco_on     Smart Recommendations ready.
 * @var bool  $wizard_done Wizard finished before.
 * @var string $notice     Notice key.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$wps_offer_product = $settings['offer_product'] ? wc_get_product( $settings['offer_product'] ) : null;
$wps_units         = array(
	'minutes' => __( 'minutes', 'upsell-order-bump-offer-for-woocommerce' ),
	'hours'   => __( 'hours', 'upsell-order-bump-offer-for-woocommerce' ),
	'days'    => __( 'days', 'upsell-order-bump-offer-for-woocommerce' ),
);
$wps_email_names   = array(
	__( 'Reminder email', 'upsell-order-bump-offer-for-woocommerce' ),
	__( 'Offer email', 'upsell-order-bump-offer-for-woocommerce' ),
	__( 'Last chance email', 'upsell-order-bump-offer-for-woocommerce' ),
);
$wps_steps         = array(
	__( 'Capture carts', 'upsell-order-bump-offer-for-woocommerce' ),
	__( 'Emails', 'upsell-order-bump-offer-for-woocommerce' ),
	__( 'Upsell offer', 'upsell-order-bump-offer-for-woocommerce' ),
	__( 'Go live', 'upsell-order-bump-offer-for-woocommerce' ),
);
?>
<div class="wps-ubo-acr wps-ubo-acr-wizard">
	<div class="wps-ubo-acr__header">
		<div class="wps-ubo-acr__heading">
			<h2 class="wps-ubo-acr__title"><?php esc_html_e( 'Set up Cart Recovery', 'upsell-order-bump-offer-for-woocommerce' ); ?></h2>
		</div>
		<p class="wps-ubo-acr__subtitle"><?php esc_html_e( 'Four quick steps. You can change everything later in the Cart Recovery tab.', 'upsell-order-bump-offer-for-woocommerce' ); ?></p>
	</div>

	<?php if ( $external ) : ?>
		<div class="wps-ubo-acr__notice is-warning" role="status"><p><?php esc_html_e( 'The "WooCommerce Cart Abandonment Recovery" plugin is active. While it is, automatic emails from Cart Recovery stay paused so customers do not get two reminders.', 'upsell-order-bump-offer-for-woocommerce' ); ?></p></div>
	<?php endif; ?>

	<?php if ( 'wizard_product' === $notice ) : ?>
		<div class="wps-ubo-acr__notice is-warning" role="alert"><p><?php esc_html_e( 'Your answers were saved, but setup is not finished: choose the product to offer in the "Upsell offer" step, or let us pick one automatically.', 'upsell-order-bump-offer-for-woocommerce' ); ?></p></div>
	<?php endif; ?>

	<ol class="wps-ubo-acr-wizard__steps">
		<?php foreach ( $wps_steps as $wps_step_label ) : ?>
			<li><?php echo esc_html( $wps_step_label ); ?></li>
		<?php endforeach; ?>
	</ol>

	<form method="post" action="" id="wps-ubo-acr-wizard">
		<?php wp_nonce_field( Upsell_Order_Bump_Acr_Admin::NONCE_ACTION, 'wps_ubo_acr_nonce' ); ?>
		<input type="hidden" name="wps_ubo_acr_action" value="wizard">

		<fieldset class="wps-ubo-acr-wizard__step">
			<legend><?php esc_html_e( 'When is a cart abandoned?', 'upsell-order-bump-offer-for-woocommerce' ); ?></legend>
			<div class="wps-ubo-acr-wizard__field">
				<label for="wps-ubo-acr-wiz-abandon"><?php esc_html_e( 'Mark a cart as abandoned after', 'upsell-order-bump-offer-for-woocommerce' ); ?></label>
				<span class="wps-ubo-acr__unit"><input id="wps-ubo-acr-wiz-abandon" type="number" name="acr[abandon_minutes]" min="5" max="1440" required value="<?php echo esc_attr( $settings['abandon_minutes'] ); ?>"><span><?php esc_html_e( 'minutes without activity', 'upsell-order-bump-offer-for-woocommerce' ); ?></span></span>
			</div>
			<div class="wps-ubo-acr-wizard__field">
				<label><input type="checkbox" name="acr[capture_guests]" value="on" <?php checked( 'on', $settings['capture_guests'] ); ?>> <?php esc_html_e( 'Also save carts of guests (once they type their email at checkout)', 'upsell-order-bump-offer-for-woocommerce' ); ?></label>
			</div>
			<div class="wps-ubo-acr-wizard__field">
				<label for="wps-ubo-acr-wiz-consent"><?php esc_html_e( 'Notice shown under the checkout email field', 'upsell-order-bump-offer-for-woocommerce' ); ?></label>
				<input id="wps-ubo-acr-wiz-consent" type="text" class="large-text" maxlength="300" name="acr[consent_notice]" value="<?php echo esc_attr( $settings['consent_notice'] ); ?>">
				<p class="description"><?php esc_html_e( 'Tells customers why their email is saved. Leave empty to show no notice (check your privacy rules first).', 'upsell-order-bump-offer-for-woocommerce' ); ?></p>
			</div>
		</fieldset>

		<fieldset class="wps-ubo-acr-wizard__step">
			<legend><?php esc_html_e( 'Which reminder emails should go out?', 'upsell-order-bump-offer-for-woocommerce' ); ?></legend>
			<p class="description"><?php esc_html_e( 'Ready-written emails, counted from the moment the cart is abandoned. Edit the texts later under "Email sequence".', 'upsell-order-bump-offer-for-woocommerce' ); ?></p>
			<?php foreach ( $settings['steps'] as $wps_i => $wps_step ) : ?>
				<div class="wps-ubo-acr-wizard__email">
					<label><input type="checkbox" name="acr[steps][<?php echo esc_attr( $wps_i ); ?>][enabled]" value="on" <?php checked( 'on', $wps_step['enabled'] ); ?>> <strong><?php echo esc_html( $wps_email_names[ $wps_i ] ?? sprintf( /* translators: %d: email number. */ __( 'Email %d', 'upsell-order-bump-offer-for-woocommerce' ), $wps_i + 1 ) ); ?></strong></label>
					<span><?php esc_html_e( 'after', 'upsell-order-bump-offer-for-woocommerce' ); ?></span>
					<input type="number" min="1" max="999" required name="acr[steps][<?php echo esc_attr( $wps_i ); ?>][delay]" value="<?php echo esc_attr( $wps_step['delay'] ); ?>" aria-label="<?php esc_attr_e( 'Delay', 'upsell-order-bump-offer-for-woocommerce' ); ?>">
					<select name="acr[steps][<?php echo esc_attr( $wps_i ); ?>][unit]" aria-label="<?php esc_attr_e( 'Unit', 'upsell-order-bump-offer-for-woocommerce' ); ?>">
						<?php foreach ( $wps_units as $wps_unit => $wps_unit_label ) : ?>
							<option value="<?php echo esc_attr( $wps_unit ); ?>" <?php selected( $wps_step['unit'], $wps_unit ); ?>><?php echo esc_html( $wps_unit_label ); ?></option>
						<?php endforeach; ?>
					</select>
					<?php if ( 2 === $wps_i ) : ?>
						<span><?php esc_html_e( 'with a coupon of', 'upsell-order-bump-offer-for-woocommerce' ); ?></span>
						<span class="wps-ubo-acr__unit"><input type="number" min="0" max="90" name="acr[steps][2][coupon]" value="<?php echo esc_attr( $wps_step['coupon'] ); ?>" aria-label="<?php esc_attr_e( 'Coupon percent', 'upsell-order-bump-offer-for-woocommerce' ); ?>"><span>%</span></span>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		</fieldset>

		<fieldset class="wps-ubo-acr-wizard__step">
			<legend><?php esc_html_e( 'Add an upsell offer to the emails', 'upsell-order-bump-offer-for-woocommerce' ); ?></legend>
			<p class="description"><?php esc_html_e( 'The offer and last chance emails show one extra product at an exclusive price, which the customer adds in one click.', 'upsell-order-bump-offer-for-woocommerce' ); ?></p>
			<div class="wps-ubo-acr-wizard__field">
				<label for="wps-ubo-acr-wiz-source"><?php esc_html_e( 'Pick the offered product', 'upsell-order-bump-offer-for-woocommerce' ); ?></label>
				<select id="wps-ubo-acr-wiz-source" name="acr[offer_source]">
					<option value="auto" <?php selected( $settings['offer_source'], 'auto' ); ?>><?php esc_html_e( 'Automatically (recommended)', 'upsell-order-bump-offer-for-woocommerce' ); ?></option>
					<option value="bump" <?php selected( $settings['offer_source'], 'bump' ); ?>><?php esc_html_e( 'From my order bumps', 'upsell-order-bump-offer-for-woocommerce' ); ?></option>
					<option value="fixed" <?php selected( $settings['offer_source'], 'fixed' ); ?>><?php esc_html_e( 'Always the same product', 'upsell-order-bump-offer-for-woocommerce' ); ?></option>
					<?php if ( 'smart' === $settings['offer_source'] ) : ?>
						<option value="smart" selected><?php esc_html_e( 'Smart Recommendations', 'upsell-order-bump-offer-for-woocommerce' ); ?></option>
					<?php endif; ?>
				</select>
				<?php if ( ! $reco_on ) : ?>
					<p class="description"><?php esc_html_e( '"Automatically" uses a matching order bump, then the product below. Train Smart Recommendations later for personalised offers.', 'upsell-order-bump-offer-for-woocommerce' ); ?></p>
				<?php endif; ?>
			</div>
			<div class="wps-ubo-acr-wizard__field wps-ubo-acr-wizard__fixed">
				<span class="label" data-fixed="<?php esc_attr_e( 'Product to offer', 'upsell-order-bump-offer-for-woocommerce' ); ?>" data-fallback="<?php esc_attr_e( 'Fallback product (when nothing else matches)', 'upsell-order-bump-offer-for-woocommerce' ); ?>"><?php esc_html_e( 'Fallback product (when nothing else matches)', 'upsell-order-bump-offer-for-woocommerce' ); ?></span>
				<select class="wc-product-search" name="acr[offer_product]" style="width:100%;max-width:420px" data-placeholder="<?php esc_attr_e( 'Search for a product…', 'upsell-order-bump-offer-for-woocommerce' ); ?>" data-action="woocommerce_json_search_products_and_variations" data-exclude_type="variable" data-allow_clear="true" aria-label="<?php esc_attr_e( 'Offer product', 'upsell-order-bump-offer-for-woocommerce' ); ?>">
					<?php if ( $wps_offer_product ) : ?>
						<option value="<?php echo esc_attr( $wps_offer_product->get_id() ); ?>" selected><?php echo esc_html( wp_strip_all_tags( $wps_offer_product->get_formatted_name() ) ); ?></option>
					<?php endif; ?>
				</select>
				<p class="wps-ubo-acr-wizard__error" role="alert" hidden><?php esc_html_e( 'Choose the product to offer.', 'upsell-order-bump-offer-for-woocommerce' ); ?></p>
			</div>
			<div class="wps-ubo-acr-wizard__field">
				<label for="wps-ubo-acr-wiz-discount"><?php esc_html_e( 'Offer discount', 'upsell-order-bump-offer-for-woocommerce' ); ?></label>
				<span class="wps-ubo-acr__unit"><input id="wps-ubo-acr-wiz-discount" type="number" name="acr[offer_discount]" min="0" max="90" required value="<?php echo esc_attr( $settings['offer_discount'] ); ?>"><span>%</span></span>
			</div>
			<div class="wps-ubo-acr-wizard__field">
				<label><input type="checkbox" name="acr[checkout_offer]" value="on" <?php checked( 'on', $settings['checkout_offer'] ); ?>> <?php esc_html_e( 'Also show a "Welcome back" offer at checkout to customers who return from an email', 'upsell-order-bump-offer-for-woocommerce' ); ?></label>
			</div>
		</fieldset>

		<fieldset class="wps-ubo-acr-wizard__step">
			<legend><?php esc_html_e( 'Ready to go live', 'upsell-order-bump-offer-for-woocommerce' ); ?></legend>
			<div class="wps-ubo-acr-wizard__field">
				<label><input type="checkbox" name="acr[enabled]" value="on" checked> <?php esc_html_e( 'Turn on Cart Recovery now', 'upsell-order-bump-offer-for-woocommerce' ); ?></label>
				<p class="description"><?php esc_html_e( 'Carts are saved from now on and emails go out automatically. Shop managers and administrators are never emailed. Send yourself a test from "Email sequence" at any time.', 'upsell-order-bump-offer-for-woocommerce' ); ?></p>
			</div>
		</fieldset>

		<div class="wps-ubo-acr-wizard__nav">
			<a href="<?php echo esc_url( Upsell_Order_Bump_Acr_Admin::url( array( 'acr_section' => 'dashboard' ) ) ); ?>"><?php echo $wizard_done ? esc_html__( 'Back to Cart Recovery', 'upsell-order-bump-offer-for-woocommerce' ) : esc_html__( 'Skip setup', 'upsell-order-bump-offer-for-woocommerce' ); ?></a>
			<span>
				<button type="button" class="button" data-wizard="back" hidden><?php esc_html_e( 'Back', 'upsell-order-bump-offer-for-woocommerce' ); ?></button>
				<button type="button" class="button button-primary" data-wizard="next" hidden><?php esc_html_e( 'Continue', 'upsell-order-bump-offer-for-woocommerce' ); ?></button>
				<button type="submit" class="button button-primary" data-wizard="finish"><?php esc_html_e( 'Finish setup', 'upsell-order-bump-offer-for-woocommerce' ); ?></button>
			</span>
		</div>
	</form>
</div>
