<?php
/**
 * Groups the feature tabs added on `wps_ubo_setting_tab` into labelled dropdowns.
 *
 * Each feature prints its own `<a class="nav-tab">` on that action. With every
 * feature active there are 35+ of them, which wrapped into seven rows of tabs.
 * The links are collected here and placed into a few groups instead, so the
 * nav stays at two short rows; the links themselves are printed unchanged.
 *
 * @package    Upsell_Order_Bump_Offer_For_Woocommerce
 * @subpackage Upsell_Order_Bump_Offer_For_Woocommerce/admin/partials
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'wps_ubo_lite_tab_groups' ) ) {

	/**
	 * Feature tab groups, in display order: group key => label and tab slugs.
	 *
	 * @return array
	 */
	function wps_ubo_lite_tab_groups() {
		$groups = array(
			'cart'      => array(
				'label' => __( 'Cart & AOV', 'upsell-order-bump-offer-for-woocommerce' ),
				'tabs'  => array( 'milestone-rewards', 'tiered-discounts', 'free-gifts', 'free-shipping-bar', 'bundles', 'auto-coupons', 'cart-carousel', 'slide-cart', 'sticky-add-to-cart', 'also-viewed' ),
			),
			'checkout'  => array(
				'label' => __( 'Checkout', 'upsell-order-bump-offer-for-woocommerce' ),
				'tabs'  => array( 'express-checkout', 'checkout-switcher', 'checkout-templates', 'checkout-optimizations', 'address-autocomplete', 'phone-field', 'thankyou-pages', 'page-templates' ),
			),
			'funnels'   => array(
				'label' => __( 'Funnels & Analytics', 'upsell-order-bump-offer-for-woocommerce' ),
				'tabs'  => array( 'funnel-map', 'funnel-kits', 'ab-tests', 'server-tracking' ),
			),
			'gamify'    => array(
				'label' => __( 'Gamification', 'upsell-order-bump-offer-for-woocommerce' ),
				'tabs'  => array( 'spin-wheel', 'mystery-box', 'gamified-offers', 'points-rewards', 'social-proof' ),
			),
			'marketing' => array(
				'label' => __( 'Recovery & Marketing', 'upsell-order-bump-offer-for-woocommerce' ),
				'tabs'  => array( 'cart-recovery', 'recovery-sequence', 'post-purchase', 'sms-recovery', 'optin-leads', 'contacts' ),
			),
			'tools'     => array(
				'label' => __( 'Tools', 'upsell-order-bump-offer-for-woocommerce' ),
				'tabs'  => array( 'mcp-server', 'setup-wizard' ),
			),
		);

		/**
		 * Filters the feature tab groups.
		 *
		 * @param array $groups Group key => array( 'label' => string, 'tabs' => string[] ).
		 */
		return (array) apply_filters( 'wps_ubo_lite_tab_groups', $groups );
	}
}

if ( ! function_exists( 'wps_ubo_lite_is_feature_tab' ) ) {

	/**
	 * Whether a tab slug is one of the grouped feature tabs.
	 *
	 * @param string $tab Tab slug.
	 * @return bool
	 */
	function wps_ubo_lite_is_feature_tab( $tab ) {
		if ( '' === (string) $tab ) {
			return false;
		}
		foreach ( wps_ubo_lite_tab_groups() as $group ) {
			if ( in_array( $tab, (array) $group['tabs'], true ) ) {
				return true;
			}
		}
		return false;
	}
}

if ( ! function_exists( 'wps_ubo_lite_tab_slug_from_link' ) ) {

	/**
	 * The tab slug a nav link points to.
	 *
	 * @param string $href Link href.
	 * @return string
	 */
	function wps_ubo_lite_tab_slug_from_link( $href ) {
		$query = wp_parse_url( html_entity_decode( $href ), PHP_URL_QUERY );
		$args  = array();
		if ( $query ) {
			wp_parse_str( $query, $args );
		}
		if ( isset( $args['page'] ) && 'wps-ubo-setup-wizard' === $args['page'] ) {
			return 'setup-wizard';
		}
		return isset( $args['tab'] ) ? sanitize_key( $args['tab'] ) : '';
	}
}

if ( ! function_exists( 'wps_ubo_lite_render_tab_groups' ) ) {

	/**
	 * Prints the feature tab links grouped into dropdowns.
	 *
	 * @param string $html       Markup printed on `wps_ubo_setting_tab`.
	 * @param string $active_tab Active tab slug.
	 * @return void
	 */
	function wps_ubo_lite_render_tab_groups( $html, $active_tab ) {
		if ( '' === trim( $html ) ) {
			return;
		}

		// Split the markup into its top-level links; anything else is printed as it was.
		if ( ! preg_match_all( '#<a\b[^>]*>.*?</a>#si', $html, $matches ) ) {
			echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- markup from the tab callbacks, already escaped there.
			return;
		}
		$rest = trim( str_replace( $matches[0], '', $html ) );

		$groups  = wps_ubo_lite_tab_groups();
		$by_slug = array();
		foreach ( $groups as $key => $group ) {
			foreach ( (array) $group['tabs'] as $slug ) {
				$by_slug[ $slug ] = $key;
			}
		}

		$items        = array();
		$active_group = '';
		foreach ( $matches[0] as $link ) {
			$href   = preg_match( '#\bhref=(["\'])(.*?)\1#si', $link, $m ) ? $m[2] : '';
			$slug   = wps_ubo_lite_tab_slug_from_link( $href );
			$key    = isset( $by_slug[ $slug ] ) ? $by_slug[ $slug ] : 'more';
			$active = ( '' !== $slug && $slug === $active_tab ) || preg_match( '#class=(["\'])[^"\']*\bnav-tab-active\b#i', $link );
			if ( $active ) {
				$active_group = $key;
			}
			$items[ $key ][] = array(
				'slug' => $slug,
				'link' => $link,
			);
		}

		// Order each group's links as its tab list does; unlisted links keep their place at the end.
		foreach ( $items as $key => $list ) {
			$order = isset( $groups[ $key ]['tabs'] ) ? array_flip( (array) $groups[ $key ]['tabs'] ) : array();
			$pos   = array();
			foreach ( $list as $i => $item ) {
				$pos[ $i ] = isset( $order[ $item['slug'] ] ) ? $order[ $item['slug'] ] : 1000 + $i;
			}
			asort( $pos );
			$sorted = array();
			foreach ( array_keys( $pos ) as $i ) {
				$sorted[] = $list[ $i ]['link'];
			}
			$items[ $key ] = $sorted;
		}

		if ( isset( $items['more'] ) ) {
			$groups['more'] = array( 'label' => __( 'More', 'upsell-order-bump-offer-for-woocommerce' ) );
		}
		?>
		<div class="wps_ubo_tab_groups" role="group" aria-label="<?php esc_attr_e( 'Features', 'upsell-order-bump-offer-for-woocommerce' ); ?>">
			<span class="wps_ubo_tab_groups__label"><?php esc_html_e( 'Features', 'upsell-order-bump-offer-for-woocommerce' ); ?></span>
			<?php
			foreach ( $groups as $key => $group ) {
				if ( empty( $items[ $key ] ) ) {
					continue;
				}
				$is_active = ( $key === $active_group );
				$menu_id   = 'wps_ubo_tab_group_' . sanitize_html_class( $key );
				?>
				<div class="wps_ubo_tab_group<?php echo $is_active ? ' is-active' : ''; ?>">
					<button type="button" class="wps_ubo_tab_group__toggle" aria-expanded="false" aria-haspopup="true" aria-controls="<?php echo esc_attr( $menu_id ); ?>">
						<span class="wps_ubo_tab_group__name"><?php echo esc_html( $group['label'] ); ?></span>
						<span class="wps_ubo_tab_group__count"><?php echo esc_html( count( $items[ $key ] ) ); ?></span>
						<span class="dashicons dashicons-arrow-down-alt2" aria-hidden="true"></span>
					</button>
					<div class="wps_ubo_tab_group__menu<?php echo count( $items[ $key ] ) > 5 ? ' wps_ubo_tab_group__menu--cols' : ''; ?>" id="<?php echo esc_attr( $menu_id ); ?>" hidden>
						<?php echo implode( '', $items[ $key ] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- links from the tab callbacks, already escaped there. ?>
					</div>
				</div>
				<?php
			}
			?>
		</div>
		<?php
		// Show where you are: the active group's tabs as a row under the nav.
		if ( '' !== $active_group && ! empty( $items[ $active_group ] ) ) {
			?>
			<div class="wps_ubo_tab_group_row" aria-label="<?php echo esc_attr( $groups[ $active_group ]['label'] ); ?>">
				<span class="wps_ubo_tab_group_row__label"><?php echo esc_html( $groups[ $active_group ]['label'] ); ?></span>
				<?php echo implode( '', $items[ $active_group ] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- links from the tab callbacks, already escaped there. ?>
			</div>
			<?php
		}

		if ( '' !== $rest ) {
			echo $rest; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- markup from the tab callbacks, already escaped there.
		}
	}
}
