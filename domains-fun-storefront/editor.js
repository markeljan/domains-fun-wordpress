/* global wp */
( function ( blocks, element, editor, components, i18n ) {
	'use strict';
	const el = element.createElement;
	const __ = i18n.__;
	blocks.registerBlockType( 'domains-fun/storefront', {
		edit: function EditStorefront() {
			return el(
				'div',
				editor.useBlockProps(),
				el(
					components.Placeholder,
					{ icon: 'store', label: __( 'Domain storefront', 'domains-fun-storefront' ) },
					el( 'p', null, __( 'Preview this page to see your current listings. An administrator can connect the portfolio under Settings → Domain storefront.', 'domains-fun-storefront' ) )
				)
			);
		},
		save: function () { return null; }
	} );
}( wp.blocks, wp.element, wp.blockEditor, wp.components, wp.i18n ) );
