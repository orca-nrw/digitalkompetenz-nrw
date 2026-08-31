import { store, getContext, getElement } from '@wordpress/interactivity';

const indexOf = () => Number( getElement().ref.dataset.index );

store( 'dk/tabs', {
	state: {
		ready: true,

		get isActive() {
			return getContext().active === indexOf();
		},
		get isHidden() {
			return getContext().active !== indexOf();
		},
		get tabIndex() {
			return getContext().active === indexOf() ? 0 : -1;
		},
	},

	callbacks: {
		activateFirst() {
			const context = getContext();

			if ( context.active === null ) {
				context.active = 0;
			}
		},
	},

	actions: {
		select() {
			getContext().active = indexOf();
		},

		onKeydown( event ) {
			const context = getContext();
			const last = context.count - 1;
			let next = null;

			switch ( event.key ) {
				case 'ArrowRight':
					next = indexOf() === last ? 0 : indexOf() + 1;
					break;
				case 'ArrowLeft':
					next = indexOf() === 0 ? last : indexOf() - 1;
					break;
				case 'Home':
					next = 0;
					break;
				case 'End':
					next = last;
					break;
				default:
					return;
			}

			event.preventDefault();
			context.active = next;

			const list = getElement().ref.closest( '.dk-tabs__list' );
			const target = list && list.querySelectorAll( '[role="tab"]' )[ next ];

			if ( target ) {
				target.focus();
			}
		},
	},
} );
