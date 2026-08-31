( function ( blocks, i18n ) {
	var __ = i18n.__;
	var sections = window.dkThemeSections || [];

	sections.forEach( function ( section, index ) {
		blocks.registerBlockVariation( 'core/pattern', {
			isDefault: index === 0,
			name: 'dk-section-' + section.slug.split( '/' ).pop(),
			title: section.title,
			description: section.description,
			icon: section.icon || 'layout',
			category: 'dk-blocks',
			keywords: section.keywords,
			scope: [ 'inserter' ],
			attributes: { slug: section.slug },
			isActive: function ( attributes ) {
				return attributes.slug === section.slug;
			},
		} );
	} );

	blocks.registerBlockVariation( 'core/group', {
		name: 'dk-logo-card',
		title: __( 'Logo-Karte', 'dk-theme' ),
		description: __( 'Weiße Karte mit einem Logo, für die Logowall.', 'dk-theme' ),
		icon: 'id-alt',
		category: 'dk-blocks',
		keywords: [ 'logo', 'karte', 'card', 'partner' ],
		scope: [ 'inserter' ],
		attributes: {
			className: 'dk-logo-card',
			metadata: { name: __( 'Logo-Karte', 'dk-theme' ) },
			layout: { type: 'default' },
		},
		innerBlocks: [ [ 'core/image', { sizeSlug: 'large' } ] ],
		isActive: function ( attributes ) {
			return typeof attributes.className === 'string' && attributes.className.split( ' ' ).indexOf( 'dk-logo-card' ) !== -1;
		},
	} );
} )( window.wp.blocks, window.wp.i18n );

( function ( blocks, element, domReady ) {
	'use strict';

	var el = element.createElement;
	var shapes = window.dkThemeSocialIcons || {};

	domReady( function () {
	Object.keys( shapes ).forEach( function ( service ) {
		var variations = blocks.getBlockVariations( 'core/social-link' ) || [];
		var current = variations.filter( function ( variation ) {
			return variation.name === service;
		} )[ 0 ];

		if ( ! current ) {
			return;
		}

		var shape = shapes[ service ];
		var icon = el(
			'svg',
			{ viewBox: shape.viewBox, width: 24, height: 24, xmlns: 'http://www.w3.org/2000/svg', 'aria-hidden': true, focusable: 'false' },
			shape.paths.map( function ( path, index ) {
				return el( 'path', { key: index, d: path.d, fill: path.fill } );
			} )
		);

		blocks.unregisterBlockVariation( 'core/social-link', service );
		blocks.registerBlockVariation( 'core/social-link', Object.assign( {}, current, { icon: icon } ) );
	} );
	} );
} )( window.wp.blocks, window.wp.element, window.wp.domReady );
