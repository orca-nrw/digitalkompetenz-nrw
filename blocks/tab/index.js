( function ( blocks, blockEditor, components, element, i18n ) {
	'use strict';

	var el = element.createElement;
	var Fragment = element.Fragment;
	var __ = i18n.__;

	blocks.registerBlockType( 'dk/tab', {
		edit: function ( props ) {
			var blockProps = blockEditor.useBlockProps( { className: 'dk-tab dk-tab--editing' } );

			/*
			 * Not merged with blockProps here, because this block renders TWO
			 * children — the label and the content area — and only the content
			 * area should accept inner blocks.
			 */
			var innerProps = blockEditor.useInnerBlocksProps(
				{ className: 'dk-tab__content' },
				{
					template: [ [ 'core/paragraph', { placeholder: __( 'Inhalt des Tabs …', 'dk-theme' ) } ] ]
				}
			);

			return el(
				Fragment,
				null,
				el(
					blockEditor.InspectorControls,
					null,
					el(
						components.PanelBody,
						{ title: __( 'Tab-Beschriftung', 'dk-theme' ), initialOpen: true },
						el( components.TextControl, {
							label: __( 'Kurze Beschriftung (mobil)', 'dk-theme' ),
							help: __( 'Wird unter 600 px statt des vollen Titels angezeigt, z. B. „Studierende“. Leer lassen, um immer den vollen Titel zu zeigen.', 'dk-theme' ),
							value: props.attributes.shortLabel,
							onChange: function ( value ) {
								props.setAttributes( { shortLabel: value } );
							}
						} )
					)
				),
				el(
				'div',
				blockProps,
				el( blockEditor.RichText, {
					tagName: 'span',
					className: 'dk-tab__label',
					value: props.attributes.label,
					/*
					 * allowedFormats: [] keeps the label plain text. The label
					 * is rendered into a <button>, and bold/link markup inside
					 * a tab button is both invalid and an accessibility problem.
					 * render.php also runs wp_strip_all_tags() as a second line
					 * of defence.
					 */
					allowedFormats: [],
					placeholder: __( 'Tab-Titel …', 'dk-theme' ),
					onChange: function ( value ) {
						props.setAttributes( { label: value } );
					}
				} ),
				el( 'div', innerProps )
				)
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
