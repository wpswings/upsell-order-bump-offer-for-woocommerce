/**
 * "Customers also viewed" block ( server-rendered, no build step ).
 *
 * @package Upsell_Order_Bump_Offer_For_Woocommerce
 */
( function ( wp ) {
	'use strict';

	if ( ! wp || ! wp.blocks || wp.blocks.getBlockType( 'wps-ubo/customers-also-viewed' ) ) {
		return;
	}

	var el                = wp.element.createElement;
	var __                = wp.i18n.__;
	var InspectorControls = wp.blockEditor.InspectorControls;
	var useBlockProps     = wp.blockEditor.useBlockProps;
	var PanelBody         = wp.components.PanelBody;
	var RangeControl      = wp.components.RangeControl;
	var TextControl       = wp.components.TextControl;
	var ServerSideRender  = wp.serverSideRender;

	wp.blocks.registerBlockType( 'wps-ubo/customers-also-viewed', {
		apiVersion: 3,
		title: __( 'Customers also viewed', 'upsell-order-bump-offer-for-woocommerce' ),
		description: __( 'Products other shoppers viewed together with this product.', 'upsell-order-bump-offer-for-woocommerce' ),
		category: 'woocommerce',
		icon: 'visibility',
		attributes: {
			productId: { type: 'number', default: 0 },
			title: { type: 'string', default: '' },
			count: { type: 'number', default: 0 },
			columns: { type: 'number', default: 0 }
		},
		edit: function ( props ) {
			var a   = props.attributes;
			var set = props.setAttributes;
			return el(
				'div',
				useBlockProps(),
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{ title: __( 'Settings', 'upsell-order-bump-offer-for-woocommerce' ) },
						el( TextControl, {
							label: __( 'Title (empty = setting)', 'upsell-order-bump-offer-for-woocommerce' ),
							value: a.title,
							onChange: function ( v ) { set( { title: v } ); }
						} ),
						el( RangeControl, {
							label: __( 'Products (0 = setting)', 'upsell-order-bump-offer-for-woocommerce' ),
							min: 0, max: 8, value: a.count,
							onChange: function ( v ) { set( { count: v || 0 } ); }
						} ),
						el( RangeControl, {
							label: __( 'Columns (0 = setting)', 'upsell-order-bump-offer-for-woocommerce' ),
							min: 0, max: 6, value: a.columns,
							onChange: function ( v ) { set( { columns: v || 0 } ); }
						} ),
						el( TextControl, {
							label: __( 'Product ID (empty = current product)', 'upsell-order-bump-offer-for-woocommerce' ),
							type: 'number',
							value: a.productId || '',
							onChange: function ( v ) { set( { productId: parseInt( v, 10 ) || 0 } ); }
						} )
					)
				),
				el( ServerSideRender, { block: 'wps-ubo/customers-also-viewed', attributes: a } )
			);
		},
		save: function () {
			return null;
		}
	} );
}( window.wp ) );
