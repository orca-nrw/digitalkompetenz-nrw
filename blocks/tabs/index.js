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
			/*
			 * useInnerBlocksProps MERGES the block props with the inner-blocks
			 * props and returns one object to spread on a single element. The
			 * older pattern of nesting <InnerBlocks /> inside a wrapper still
			 * works but loses the drag-and-drop affordances the editor attaches
			 * to the merged props.
			 *
			 * In the editor every tab is shown stacked and expanded rather than
			 * as a real tab strip. That is a deliberate trade-off: editing
			 * content hidden behind an inactive tab is the single most annoying
			 * thing about tab blocks, and showing everything sidesteps it. The
			 * front end is what actually tabs.
			 */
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

		/*
		 * A dynamic block normally saves nothing. This one is the exception:
		 * it must save its CHILDREN, or render.php would receive an empty
		 * inner-block tree. InnerBlocks.Content writes the children and nothing
		 * else — no wrapper — which is exactly right, because render.php builds
		 * the wrapper itself.
		 */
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
