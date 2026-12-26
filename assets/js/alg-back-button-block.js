/**
 * Back Button Widget - Block editor.
 *
 * @version 2.0.0
 * @since   2.0.0
 *
 * @author WPFactory
 */

( function ( blocks, blockEditor, components, element, i18n, ServerSideRender ) {
	'use strict';

	var el = element.createElement;
	var __ = i18n.__;

	blocks.registerBlockType( 'back-button-widget/back-button', {
		edit: function ( props ) {
			var attributes = props.attributes;

			function set( name ) {
				return function ( value ) {
					var change = {};
					change[ name ] = value || '';
					props.setAttributes( change );
				};
			}

			return el(
				element.Fragment,
				null,
				el(
					blockEditor.BlockControls,
					{ group: 'block' },
					el( blockEditor.AlignmentControl, { value: attributes.textAlign, onChange: set( 'textAlign' ) } )
				),
				el(
					blockEditor.InspectorControls,
					null,
					el(
						components.PanelBody,
						{ title: __( 'Settings', 'back-button-widget' ) },
						el( components.TextControl, {
							label: __( 'Button label', 'back-button-widget' ),
							placeholder: __( 'Back', 'back-button-widget' ),
							value: attributes.label,
							onChange: set( 'label' ),
							__next40pxDefaultSize: true,
							__nextHasNoMarginBottom: true
						} ),
						el( components.SelectControl, {
							label: __( 'Button type', 'back-button-widget' ),
							value: attributes.type,
							options: [
								{ value: 'input', label: __( 'Button', 'back-button-widget' ) },
								{ value: 'simple', label: __( 'Simple text', 'back-button-widget' ) }
							],
							onChange: set( 'type' ),
							__next40pxDefaultSize: true,
							__nextHasNoMarginBottom: true
						} ),
						el( components.TextControl, {
							label: __( 'If there is no earlier page, open', 'back-button-widget' ),
							help: __( 'For visitors who land directly on this page. For example: /shop/. Empty: as in the plugin settings.', 'back-button-widget' ),
							placeholder: '/',
							value: attributes.fallback,
							onChange: set( 'fallback' ),
							__next40pxDefaultSize: true,
							__nextHasNoMarginBottom: true
						} )
					),
					el( blockEditor.PanelColorSettings, {
						title: __( 'Colors', 'back-button-widget' ),
						colorSettings: [
							{ label: __( 'Text', 'back-button-widget' ), value: attributes.color, onChange: set( 'color' ), disableCustomGradients: true },
							{ label: __( 'Background', 'back-button-widget' ), value: attributes.background, onChange: set( 'background' ), disableCustomGradients: true }
						]
					} )
				),
				el(
					'div',
					blockEditor.useBlockProps(),
					el(
						components.Disabled,
						null,
						el( ServerSideRender, { block: 'back-button-widget/back-button', attributes: attributes } )
					)
				)
			);
		},
		save: function () {
			return null;
		}
	} );
}( window.wp.blocks, window.wp.blockEditor, window.wp.components, window.wp.element, window.wp.i18n, window.wp.serverSideRender ) );
