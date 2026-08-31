import { store, getContext, getElement } from '@wordpress/interactivity';

const { state } = store( 'dk/menu', {
	state: {
		get toggleLabel() {
			return getContext().open ? state.labels.close : state.labels.open;
		},
	},
	actions: {
		toggle() {
			getContext().open = ! getContext().open;
		},
		onKeydown( event ) {
			const context = getContext();

			if ( 'Escape' !== event.key || ! context.open ) {
				return;
			}

			context.open = false;

			const toggle = getElement().ref.querySelector( '.dk-menu__toggle' );

			if ( toggle ) {
				toggle.focus();
			}
		},
	},
} );
