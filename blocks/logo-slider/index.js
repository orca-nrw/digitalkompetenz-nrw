/**
 * Editor code for dk/logo-slider — plain JS, no JSX, no build step.
 *
 * JSX would compile to exactly these createElement calls:
 *     <RichText tagName="p" value={x} />
 *   → el( RichText, { tagName: 'p', value: x } )
 */
( function ( blocks, blockEditor, element, i18n ) {
	'use strict';

	var el = element.createElement;
	var __ = i18n.__;

	blocks.registerBlockType( 'dk/logo-slider', {
		/*
		 * Only edit() belongs here. Title, icon, attributes and supports are
		 * already in block.json and were read by both PHP and JS — duplicating
		 * them here is how the two halves drift apart.
		 */
		edit: function ( props ) {
			var blockProps = blockEditor.useBlockProps( { className: 'dk-logo-slider' } );

			/*
			 * TODO Sidebar controls go here, wrapped in InspectorControls:
			 *
			 *   el( blockEditor.InspectorControls, null,
			 *       el( components.PanelBody, { title: __( 'Einstellungen' ) },
			 *           el( components.ToggleControl, { ... } ) ) )
			 *
			 * Add 'wp-components' to index.asset.php first.
			 * Colour / spacing / typography panels are NOT built here — they
			 * come free from "supports" in block.json.
			 */
			return el( blockEditor.RichText, Object.assign( {}, blockProps, {
				tagName: 'p',
				value: props.attributes.message,
				placeholder: __( 'Text eingeben …', 'dk-theme' ),
				onChange: function ( value ) {
					/* setAttributes takes a PARTIAL object and merges it.
					   Never mutate props.attributes directly. */
					props.setAttributes( { message: value } );
				}
			} ) );
		}

		/*
		 * No save(). block.json declares "render", so this is a dynamic block:
		 * nothing but the delimiter comment is stored, render.php produces the
		 * output on every request, and the block can therefore never show
		 * "This block contains unexpected or invalid content".
		 *
		 * The exception is a block with InnerBlocks — that one DOES need
		 * save: function () { return el( blockEditor.InnerBlocks.Content ); }
		 * so the children reach render.php. See dk/tabs.
		 */
	} );
} )(
	window.wp.blocks,
	window.wp.blockEditor,
	window.wp.element,
	window.wp.i18n
);
