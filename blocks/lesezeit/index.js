( function ( blocks, blockEditor, components, data, element, i18n, ServerSideRender ) {
	'use strict';

	var el                = element.createElement;
	var Fragment          = element.Fragment;
	var useBlockProps     = blockEditor.useBlockProps;
	var InspectorControls = blockEditor.InspectorControls;
	var useSelect         = data.useSelect;
	var __                = i18n.__;

	blocks.registerBlockType( 'dk/lesezeit', {
		edit: function ( props ) {
			var attributes    = props.attributes;
			var setAttributes = props.setAttributes;
			var blockProps    = useBlockProps();

			var currentPostId = useSelect( function ( select ) {
				var editor = select( 'core/editor' );
				return editor ? editor.getCurrentPostId() : null;
			}, [] );

			var postId = ( props.context && props.context.postId ) || currentPostId;

			var previewAttributes = {
				wordsPerMinute: attributes.wordsPerMinute,
				showIcon: attributes.showIcon,
				prefix: attributes.prefix
			};

			return el(
				Fragment,
				null,

				el(
					InspectorControls,
					null,
					el(
						components.PanelBody,
						{ title: __( 'Lesezeit', 'dk-theme' ), initialOpen: true },
						el( components.RangeControl, {
							label: __( 'Wörter pro Minute', 'dk-theme' ),
							help: __( 'Durchschnittliches Lesetempo. 200 ist ein üblicher Richtwert.', 'dk-theme' ),
							value: attributes.wordsPerMinute,
							min: 50,
							max: 500,
							step: 10,
							onChange: function ( value ) {
								setAttributes( { wordsPerMinute: value } );
							}
						} ),
						el( components.ToggleControl, {
							label: __( 'Symbol anzeigen', 'dk-theme' ),
							checked: !! attributes.showIcon,
							onChange: function ( value ) {
								setAttributes( { showIcon: value } );
							}
						} ),
						el( components.TextControl, {
							label: __( 'Präfix', 'dk-theme' ),
							help: __( 'Steht vor der Zeitangabe, z. B. „ca.“. Leer lassen für keinen Präfix.', 'dk-theme' ),
							value: attributes.prefix,
							onChange: function ( value ) {
								setAttributes( { prefix: value } );
							}
						} )
					)
				),

				el(
					'div',
					blockProps,
					el( ServerSideRender, {
						block: 'dk/lesezeit',
						attributes: previewAttributes,
						urlQueryArgs: postId ? { post_id: postId } : {},
						EmptyResponsePlaceholder: function () {
							return el(
								components.Placeholder,
								{ label: __( 'Lesezeit', 'dk-theme' ) },
								__( 'Noch kein Inhalt zum Auswerten.', 'dk-theme' )
							);
						}
					} )
				)
			);
		}
	} );
} )(
	window.wp.blocks,
	window.wp.blockEditor,
	window.wp.components,
	window.wp.data,
	window.wp.element,
	window.wp.i18n,
	window.wp.serverSideRender
);
