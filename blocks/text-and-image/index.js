/**
 * Editor code for dk/text-and-image.
 *
 * The canonical HTML structure lives in render.php. This file only mirrors it
 * closely enough to be editable — a figure and a body — and adds the controls.
 * The text side is InnerBlocks, so no content markup is written in JavaScript.
 */
( function ( blocks, blockEditor, components, element, i18n ) {
	'use strict';

	var el = element.createElement;
	var Fragment = element.Fragment;
	var __ = i18n.__;

	blocks.registerBlockType( 'dk/text-and-image', {
		edit: function ( props ) {
			var a = props.attributes;
			var set = props.setAttributes;

			var blockProps = blockEditor.useBlockProps( {
				className: 'dk-text-and-image is-media-' + ( a.mediaPosition === 'right' ? 'right' : 'left' )
			} );

			/* The text column. Editors compose it from ordinary core blocks. */
			var innerProps = blockEditor.useInnerBlocksProps(
				{ className: 'dk-text-and-image__body' },
				{
					template: [
						[ 'core/heading', { placeholder: __( 'Überschrift …', 'dk-theme' ) } ],
						[ 'core/paragraph', { placeholder: __( 'Text …', 'dk-theme' ) } ]
					]
				}
			);

			function onSelectImage( media ) {
				set( {
					mediaId: media.id,
					mediaUrl: media.url,
					mediaAlt: media.alt || ''
				} );
			}

			var mediaInner = a.mediaUrl
				? el( 'img', {
					className: 'dk-text-and-image__image',
					src: a.mediaUrl,
					alt: a.mediaAlt
				} )
				: el( blockEditor.MediaPlaceholder, {
					icon: 'format-image',
					labels: { title: __( 'Bild', 'dk-theme' ) },
					accept: 'image/*',
					allowedTypes: [ 'image' ],
					onSelect: onSelectImage
				} );

			return el(
				Fragment,
				null,

				/* Toolbar: swap the image without going to the sidebar. */
				a.mediaUrl && el(
					blockEditor.BlockControls,
					null,
					el( blockEditor.MediaReplaceFlow, {
						mediaId: a.mediaId,
						mediaURL: a.mediaUrl,
						accept: 'image/*',
						allowedTypes: [ 'image' ],
						onSelect: onSelectImage
					} )
				),

				el(
					blockEditor.InspectorControls,
					null,
					el(
						components.PanelBody,
						{ title: __( 'Layout', 'dk-theme' ), initialOpen: true },
						el( components.SelectControl, {
							label: __( 'Bildposition', 'dk-theme' ),
							value: a.mediaPosition,
							options: [
								{ label: __( 'Links', 'dk-theme' ), value: 'left' },
								{ label: __( 'Rechts', 'dk-theme' ), value: 'right' }
							],
							onChange: function ( v ) { set( { mediaPosition: v } ); }
						} ),
						el( components.TextareaControl, {
							label: __( 'Alternativtext', 'dk-theme' ),
							help: __( 'Beschreibt das Bild für Screenreader. Leer lassen, wenn das Bild rein dekorativ ist.', 'dk-theme' ),
							value: a.mediaAlt,
							onChange: function ( v ) { set( { mediaAlt: v } ); }
						} )
					)
				),

				/* Mirrors render.php: figure + body. */
				el(
					'div',
					blockProps,
					el( 'figure', { className: 'dk-text-and-image__media' }, mediaInner ),
					el( 'div', innerProps )
				)
			);
		},

		/* InnerBlocks children must be saved so render.php receives $content. */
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
