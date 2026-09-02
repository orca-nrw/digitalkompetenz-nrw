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
