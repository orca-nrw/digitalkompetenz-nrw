( function ( blocks, blockEditor, components, element, i18n ) {
	'use strict';

	var el = element.createElement;
	var Fragment = element.Fragment;
	var __ = i18n.__;

	var TEMPLATE = [
		[ 'dk/tab', { label: 'Für Studierende' } ],
		[ 'dk/tab', { label: 'Für Lehrende und Forschende' } ],
		[ 'dk/tab', { label: 'Für Verwaltung' } ]
	];

	blocks.registerBlockType( 'dk/tabs', {
		edit: function ( props ) {
			var blockProps = blockEditor.useBlockProps( { className: 'dk-tabs dk-tabs--editing' } );
			var innerProps = blockEditor.useInnerBlocksProps( blockProps, {
				allowedBlocks: [ 'dk/tab' ],
				template: TEMPLATE,
				orientation: 'vertical'
			} );

			return el(
				Fragment,
				null,
				el(
					blockEditor.InspectorControls,
					null,
					el(
						components.PanelBody,
						{ title: __( 'Barrierefreiheit', 'dk-theme' ), initialOpen: true },
						el( components.TextControl, {
							label: __( 'Beschriftung der Tab-Leiste', 'dk-theme' ),
							help: __( 'Wird Screenreadern als aria-label vorgelesen, z. B. „Zielgruppen“. Nicht sichtbar.', 'dk-theme' ),
							value: props.attributes.tablistLabel,
							onChange: function ( value ) {
								props.setAttributes( { tablistLabel: value } );
							}
						} )
					)
				),
				el( 'div', innerProps )
			);
		},

		save: function () {
			return el( blockEditor.InnerBlocks.Content );
		}
	} );
} )(
	window.wp.blocks,
	window.wp.blockEditor,
	window.wp.components,
	window.wp.element,
	window.wp.i18n
);
