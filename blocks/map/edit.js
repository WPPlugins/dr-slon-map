( function ( blocks, element, blockEditor, components, i18n ) {
	var el = element.createElement;
	var __ = i18n.__;
	var useBlockProps = blockEditor.useBlockProps;
	var InspectorControls = blockEditor.InspectorControls;
	var PanelBody = components.PanelBody;
	var TextControl = components.TextControl;
	var TextareaControl = components.TextareaControl;
	var RangeControl = components.RangeControl;

	blocks.registerBlockType( 'dr-slon-map/map', {
		edit: function ( props ) {
			var attributes = props.attributes;
			var setAttributes = props.setAttributes;

			return el(
				'div',
				useBlockProps( { className: 'dr-slon-map-block' } ),
				el(
					InspectorControls,
					{},
					el(
						PanelBody,
						{ title: __( 'Map', 'dr-slon-map' ), initialOpen: true },
						el( TextControl, {
							label: __( 'Map URL', 'dr-slon-map' ),
							value: attributes.src || '',
							placeholder: 'https://yandex.ru/map-widget/v1/?um=...',
							onChange: function ( value ) {
								setAttributes( { src: value } );
							},
							help: __( 'Leave empty to use the URL from the plugin settings.', 'dr-slon-map' )
						} ),
						el( RangeControl, {
							label: __( 'Height (px)', 'dr-slon-map' ),
							value: attributes.height || 400,
							min: 120,
							max: 1600,
							step: 10,
							onChange: function ( value ) {
								setAttributes( { height: value } );
							}
						} )
					),
					el(
						PanelBody,
						{ title: __( 'Consent text', 'dr-slon-map' ), initialOpen: false },
						el( TextControl, {
							label: __( 'Heading', 'dr-slon-map' ),
							value: attributes.consentText || '',
							onChange: function ( value ) {
								setAttributes( { consentText: value } );
							}
						} ),
						el( TextControl, {
							label: __( 'Button label', 'dr-slon-map' ),
							value: attributes.buttonLabel || '',
							onChange: function ( value ) {
								setAttributes( { buttonLabel: value } );
							}
						} ),
						el( TextareaControl, {
							label: __( 'Privacy note', 'dr-slon-map' ),
							value: attributes.privacyNote || '',
							onChange: function ( value ) {
								setAttributes( { privacyNote: value } );
							}
						} )
					)
				),
				el(
					'div',
					{ className: 'dr-slon-map-block__frame' },
					el( 'span', { className: 'dashicons dashicons-location-alt' } ),
					el( 'span', {}, attributes.src || __( 'Uses the URL from the plugin settings.', 'dr-slon-map' ) )
				)
			);
		}
	} );
} )( window.wp.blocks, window.wp.element, window.wp.blockEditor, window.wp.components, window.wp.i18n );
