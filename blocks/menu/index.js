( function ( blocks, blockEditor, components, element, i18n, serverSideRender ) {
	'use strict';

	var el = element.createElement;
	var Fragment = element.Fragment;
	var __ = i18n.__;
	var ServerSideRender = serverSideRender && ( serverSideRender.default || serverSideRender );

	blocks.registerBlockType( 'dk/menu', {
		edit: function ( props ) {
			var blockProps = blockEditor.useBlockProps();
			var locations = ( window.dkThemeMenuLocations || [] ).map( function ( item ) {
				return { label: item.label, value: item.slug };
			} );

			var controls = el(
				blockEditor.InspectorControls,
				null,
				el(
					components.PanelBody,
					{ title: __( 'Einstellungen', 'dk-theme' ) },
					el( components.SelectControl, {
						label: __( 'Anzeigeort', 'dk-theme' ),
						value: props.attributes.location,
						options: locations,
						onChange: function ( value ) {
							props.setAttributes( { location: value } );
						},
						__nextHasNoMarginBottom: true,
					} ),
					el(
						components.ExternalLink,
						{ href: 'nav-menus.php' },
						__( 'Menüs bearbeiten', 'dk-theme' )
					)
				)
			);

			var preview = ServerSideRender
				? el( ServerSideRender, {
						block: 'dk/menu',
						attributes: props.attributes,
						EmptyResponsePlaceholder: function () {
							return el(
								components.Placeholder,
								{ label: __( 'Menü (DK)', 'dk-theme' ) },
								__( 'Diesem Anzeigeort ist noch kein Menü zugewiesen.', 'dk-theme' )
							);
						},
				  } )
				: el( components.Placeholder, { label: __( 'Menü (DK)', 'dk-theme' ) } );

			return el( Fragment, null, controls, el( 'div', blockProps, preview ) );
		},
	} );
} )(
	window.wp.blocks,
	window.wp.blockEditor,
	window.wp.components,
	window.wp.element,
	window.wp.i18n,
	window.wp.serverSideRender
);
