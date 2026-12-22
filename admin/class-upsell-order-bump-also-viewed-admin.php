<?php
/**
 * "Customers also viewed" settings tab.
 *
 * @link       https://wpswings.com/?utm_source=wpswings-official&utm_medium=order-bump-org-backend&utm_campaign=official
 * @since      3.2.0
 *
 * @package    Upsell_Order_Bump_Offer_For_Woocommerce
 * @subpackage Upsell_Order_Bump_Offer_For_Woocommerce/admin
 * @author     WP Swings <webmaster@wpswings.com>
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Admin tab: settings and a small co-view report.
 */
class Upsell_Order_Bump_Also_Viewed_Admin {

	const TAB          = 'also-viewed';
	const PAGE         = 'upsell-order-bump-offer-for-woocommerce-setting';
	const NONCE_ACTION = 'wps_ubo_also_viewed_save';
	const CAPABILITY   = 'manage_woocommerce';

	/**
	 * Plugin version.
	 *
	 * @var string
	 */
	private $version;

	/**
	 * Constructor.
	 *
	 * @param string $version Plugin version.
	 */
	public function __construct( $version ) {
		$this->version = $version;
	}

	/**
	 * Whether the current admin screen is this tab.
	 *
	 * @return bool
	 */
	private function is_tab() {
		// phpcs:disable WordPress.Security.NonceVerification.Recommended -- Read-only routing.
		$page = isset( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : '';
		$tab  = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : '';
		// phpcs:enable
		return self::PAGE === $page && self::TAB === $tab;
	}

	/**
	 * Tab URL.
	 *
	 * @param array $args Extra query args.
	 * @return string
	 */
	public static function url( $args = array() ) {
		return add_query_arg(
			array_merge(
				array(
					'page' => self::PAGE,
					'tab'  => self::TAB,
				),
				$args
			),
			admin_url( 'admin.php' )
		);
	}

	/**
	 * Action: wps_ubo_setting_tab — nav link.
	 *
	 * @return void
	 */
	public function render_tab_link() {
		if ( ! current_user_can( self::CAPABILITY ) ) {
			return;
		}
		?>
		<a class="nav-tab <?php echo $this->is_tab() ? 'nav-tab-active' : ''; ?>" href="<?php echo esc_url( self::url() ); ?>"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
<path d="M2.5 12C4.5 7.5 8 5.5 12 5.5C16 5.5 19.5 7.5 21.5 12C19.5 16.5 16 18.5 12 18.5C8 18.5 4.5 16.5 2.5 12Z" stroke="#303030" stroke-linejoin="round"/>
<circle cx="12" cy="12" r="3" stroke="#303030"/>
</svg>
<?php esc_html_e( 'Also Viewed', 'upsell-order-bump-offer-for-woocommerce' ); ?></a>
		<?php
	}

	/**
	 * Filter: wps_ubo_lite_show_sidebar.
	 *
	 * @param bool   $show Show.
	 * @param string $tab  Active tab.
	 * @return bool
	 */
	public function hide_sidebar( $show, $tab = '' ) {
		return self::TAB === $tab ? false : $show;
	}

	/**
	 * Action: admin_enqueue_scripts.
	 *
	 * @return void
	 */
	public function enqueue_assets() {
		if ( $this->is_tab() ) {
			wp_enqueue_style( 'wps-ubo-also-viewed-admin', plugin_dir_url( __FILE__ ) . 'css/wps-ubo-also-viewed-admin.css', array(), $this->version );
		}
	}

	/**
	 * Action: admin_init — save settings / clear data ( POST → redirect → GET ).
	 *
	 * @return void
	 */
	public function handle_post() {
		if ( empty( $_POST['wps_ubo_av_action'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing -- Verified below.
			return;
		}
		check_admin_referer( self::NONCE_ACTION, 'wps_ubo_av_nonce' );
		if ( ! current_user_can( self::CAPABILITY ) ) {
			wp_die( esc_html__( 'You are not allowed to do this.', 'upsell-order-bump-offer-for-woocommerce' ), 403 );
		}
		$action = sanitize_key( wp_unslash( $_POST['wps_ubo_av_action'] ) );

		if ( 'clear' === $action ) {
			Upsell_Order_Bump_Also_Viewed::clear_data();
			wp_safe_redirect( self::url( array( 'av_notice' => 'cleared' ) ) );
			exit;
		}

		$raw = isset( $_POST['wps_ubo_av'] ) && is_array( $_POST['wps_ubo_av'] ) ? map_deep( wp_unslash( $_POST['wps_ubo_av'] ), 'sanitize_text_field' ) : array();
		foreach ( array( 'enabled', 'hide_out_of_stock', 'exclude_in_cart', 'fallback' ) as $box ) {
			$raw[ $box ] = empty( $raw[ $box ] ) ? 'no' : 'yes';
		}
		$settings = Upsell_Order_Bump_Also_Viewed::sanitize_settings( $raw );
		update_option( Upsell_Order_Bump_Also_Viewed::SETTINGS_OPTION, $settings );
		if ( 'yes' === $settings['enabled'] ) {
			Upsell_Order_Bump_Also_Viewed::maybe_upgrade();
		}
		Upsell_Order_Bump_Also_Viewed::flush_cache();
		wp_safe_redirect( self::url( array( 'av_notice' => 'saved' ) ) );
		exit;
	}

	/**
	 * Product name for the report.
	 *
	 * @param int $id Product id.
	 * @return string
	 */
	private static function product_link( $id ) {
		$product = wc_get_product( $id );
		if ( ! $product ) {
			/* translators: %d: product id. */
			return esc_html( sprintf( __( 'Product #%d (deleted)', 'upsell-order-bump-offer-for-woocommerce' ), $id ) );
		}
		return '<a href="' . esc_url( get_edit_post_link( $id ) ) . '">' . esc_html( $product->get_name() ) . '</a>';
	}

	/**
	 * Action: wps_ubo_lite_setting_tab_html — tab content.
	 *
	 * @return void
	 */
	public function render_tab_content() {
		if ( ! $this->is_tab() || ! current_user_can( self::CAPABILITY ) ) {
			return;
		}
		$s      = Upsell_Order_Bump_Also_Viewed::get_settings();
		$totals = Upsell_Order_Bump_Also_Viewed::totals();
		$pairs  = Upsell_Order_Bump_Also_Viewed::top_pairs( 10 );
		$notice = isset( $_GET['av_notice'] ) ? sanitize_key( wp_unslash( $_GET['av_notice'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		?>
		<div class="wps-ubo-av">
			<?php if ( 'saved' === $notice ) : ?>
				<div class="wps-ubo-av__notice wps-ubo-av__notice--ok" role="status"><?php esc_html_e( 'Settings saved.', 'upsell-order-bump-offer-for-woocommerce' ); ?></div>
			<?php elseif ( 'cleared' === $notice ) : ?>
				<div class="wps-ubo-av__notice wps-ubo-av__notice--ok" role="status"><?php esc_html_e( 'All "also viewed" data was deleted.', 'upsell-order-bump-offer-for-woocommerce' ); ?></div>
			<?php endif; ?>

			<div class="wps-ubo-av__card">
				<h2><?php esc_html_e( 'Customers also viewed', 'upsell-order-bump-offer-for-woocommerce' ); ?></h2>
				<p class="wps-ubo-av__intro"><?php esc_html_e( 'Show shoppers the products other shoppers looked at in the same visit. Views are counted anonymously per product pair (no personal data), and it keeps working on cached pages. Until there is enough data, best sellers from the same category are shown.', 'upsell-order-bump-offer-for-woocommerce' ); ?></p>

				<form method="post" action="">
					<?php wp_nonce_field( self::NONCE_ACTION, 'wps_ubo_av_nonce' ); ?>
					<input type="hidden" name="wps_ubo_av_action" value="save">
					<table class="form-table" role="presentation">
						<tr>
							<th scope="row"><?php esc_html_e( 'Enable', 'upsell-order-bump-offer-for-woocommerce' ); ?></th>
							<td><label><input type="checkbox" name="wps_ubo_av[enabled]" value="yes" <?php checked( 'yes', $s['enabled'] ); ?>> <?php esc_html_e( 'Count co-views and show the widget', 'upsell-order-bump-offer-for-woocommerce' ); ?></label></td>
						</tr>
						<tr>
							<th scope="row"><label for="wps-ubo-av-position"><?php esc_html_e( 'Position', 'upsell-order-bump-offer-for-woocommerce' ); ?></label></th>
							<td>
								<select id="wps-ubo-av-position" name="wps_ubo_av[position]">
									<?php foreach ( Upsell_Order_Bump_Also_Viewed::position_labels() as $key => $label ) : ?>
										<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $s['position'], $key ); ?>><?php echo esc_html( $label ); ?></option>
									<?php endforeach; ?>
								</select>
								<p class="description">
									<?php
									printf(
										/* translators: 1: shortcode, 2: block name. */
										esc_html__( 'Anywhere else: shortcode %1$s (optional product_id, title, count, columns) or the "%2$s" block. Block themes: add the block to the Single Product template.', 'upsell-order-bump-offer-for-woocommerce' ),
										'<code>[' . esc_html( Upsell_Order_Bump_Also_Viewed::SHORTCODE ) . ']</code>',
										esc_html__( 'Customers also viewed', 'upsell-order-bump-offer-for-woocommerce' )
									);
									?>
								</p>
							</td>
						</tr>
						<tr>
							<th scope="row"><label for="wps-ubo-av-title"><?php esc_html_e( 'Title', 'upsell-order-bump-offer-for-woocommerce' ); ?></label></th>
							<td><input type="text" class="regular-text" id="wps-ubo-av-title" name="wps_ubo_av[title]" value="<?php echo esc_attr( $s['title'] ); ?>"></td>
						</tr>
						<tr>
							<th scope="row"><label for="wps-ubo-av-count"><?php esc_html_e( 'Products', 'upsell-order-bump-offer-for-woocommerce' ); ?></label></th>
							<td>
								<input type="number" class="small-text" id="wps-ubo-av-count" name="wps_ubo_av[count]" min="2" max="8" value="<?php echo esc_attr( $s['count'] ); ?>">
								<label for="wps-ubo-av-columns" class="wps-ubo-av__inline"><?php esc_html_e( 'Columns', 'upsell-order-bump-offer-for-woocommerce' ); ?></label>
								<input type="number" class="small-text" id="wps-ubo-av-columns" name="wps_ubo_av[columns]" min="1" max="6" value="<?php echo esc_attr( $s['columns'] ); ?>">
							</td>
						</tr>
						<tr>
							<th scope="row"><?php esc_html_e( 'Exclude', 'upsell-order-bump-offer-for-woocommerce' ); ?></th>
							<td>
								<label><input type="checkbox" name="wps_ubo_av[hide_out_of_stock]" value="yes" <?php checked( 'yes', $s['hide_out_of_stock'] ); ?>> <?php esc_html_e( 'Out-of-stock products', 'upsell-order-bump-offer-for-woocommerce' ); ?></label><br>
								<label><input type="checkbox" name="wps_ubo_av[exclude_in_cart]" value="yes" <?php checked( 'yes', $s['exclude_in_cart'] ); ?>> <?php esc_html_e( 'Products already in the cart', 'upsell-order-bump-offer-for-woocommerce' ); ?></label>
								<p class="description"><?php esc_html_e( 'The product itself and hidden products are never shown.', 'upsell-order-bump-offer-for-woocommerce' ); ?></p>
							</td>
						</tr>
						<tr>
							<th scope="row"><?php esc_html_e( 'Fallback', 'upsell-order-bump-offer-for-woocommerce' ); ?></th>
							<td><label><input type="checkbox" name="wps_ubo_av[fallback]" value="yes" <?php checked( 'yes', $s['fallback'] ); ?>> <?php esc_html_e( 'Fill empty places with best sellers from the same category', 'upsell-order-bump-offer-for-woocommerce' ); ?></label></td>
						</tr>
						<tr>
							<th scope="row"><label for="wps-ubo-av-min"><?php esc_html_e( 'Minimum co-views', 'upsell-order-bump-offer-for-woocommerce' ); ?></label></th>
							<td>
								<input type="number" class="small-text" id="wps-ubo-av-min" name="wps_ubo_av[min_views]" min="1" max="1000" value="<?php echo esc_attr( $s['min_views'] ); ?>">
								<p class="description"><?php esc_html_e( 'A product is suggested only after it was viewed together with this product at least this many times.', 'upsell-order-bump-offer-for-woocommerce' ); ?></p>
							</td>
						</tr>
						<tr>
							<th scope="row"><label for="wps-ubo-av-days"><?php esc_html_e( 'Keep data for', 'upsell-order-bump-offer-for-woocommerce' ); ?></label></th>
							<td><input type="number" class="small-text" id="wps-ubo-av-days" name="wps_ubo_av[lookback_days]" min="7" max="365" value="<?php echo esc_attr( $s['lookback_days'] ); ?>"> <?php esc_html_e( 'days', 'upsell-order-bump-offer-for-woocommerce' ); ?></td>
						</tr>
					</table>
					<p><button type="submit" class="button button-primary"><?php esc_html_e( 'Save changes', 'upsell-order-bump-offer-for-woocommerce' ); ?></button></p>
				</form>
			</div>

			<div class="wps-ubo-av__card">
				<h2><?php esc_html_e( 'Most viewed together', 'upsell-order-bump-offer-for-woocommerce' ); ?></h2>
				<p>
					<?php
					printf(
						/* translators: 1: product pairs, 2: co-views, 3: days. */
						esc_html__( '%1$s product pairs, %2$s co-views in the last %3$s days.', 'upsell-order-bump-offer-for-woocommerce' ),
						esc_html( number_format_i18n( $totals['pairs'] ) ),
						esc_html( number_format_i18n( $totals['views'] ) ),
						esc_html( number_format_i18n( $s['lookback_days'] ) )
					);
					?>
				</p>
				<?php if ( $pairs ) : ?>
					<div class="wps-ubo-av__scroll">
					<table class="widefat striped wps-ubo-av__pairs">
						<thead><tr><th><?php esc_html_e( 'Product', 'upsell-order-bump-offer-for-woocommerce' ); ?></th><th><?php esc_html_e( 'Viewed together with', 'upsell-order-bump-offer-for-woocommerce' ); ?></th><th><?php esc_html_e( 'Co-views', 'upsell-order-bump-offer-for-woocommerce' ); ?></th></tr></thead>
						<tbody>
						<?php foreach ( $pairs as $pair ) : ?>
							<tr>
								<td><?php echo self::product_link( (int) $pair['product_id'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></td>
								<td><?php echo self::product_link( (int) $pair['related_id'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></td>
								<td><?php echo esc_html( number_format_i18n( (int) $pair['views'] ) ); ?></td>
							</tr>
						<?php endforeach; ?>
						</tbody>
					</table>
					</div>
				<?php else : ?>
					<p class="description"><?php esc_html_e( 'No data yet. Views by shop staff and bots are not counted.', 'upsell-order-bump-offer-for-woocommerce' ); ?></p>
				<?php endif; ?>
				<form method="post" action="" class="wps-ubo-av__clear" onsubmit="return window.confirm('<?php echo esc_js( __( 'Delete all "also viewed" data?', 'upsell-order-bump-offer-for-woocommerce' ) ); ?>');">
					<?php wp_nonce_field( self::NONCE_ACTION, 'wps_ubo_av_nonce' ); ?>
					<input type="hidden" name="wps_ubo_av_action" value="clear">
					<button type="submit" class="button"><?php esc_html_e( 'Clear data', 'upsell-order-bump-offer-for-woocommerce' ); ?></button>
				</form>
			</div>
		</div>
		<?php
	}
}
