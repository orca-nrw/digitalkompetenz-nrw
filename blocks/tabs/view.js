/**
 * Front-end behaviour for dk/tabs, using the Interactivity API.
 *
 * This is an ES module. WordPress emits an import map, so "@wordpress/interactivity"
 * resolves without a bundler — which is why this whole block needs no build step.
 *
 * Design note: every index is read from the element's own data-index attribute
 * rather than from a per-element context. The alternative — giving each button
 * its own data-wp-context of {index: n} — reads more elegantly but means
 * `context.active = n` writes through an INHERITED property, and whether that
 * updates the ancestor or silently shadows it is exactly the kind of thing you
 * do not want load-bearing. Reading from the DOM keeps every read and write
 * pointed at the single root context.
 */
import { store, getContext, getElement } from '@wordpress/interactivity';

/* The index of whichever element the current directive is evaluating. */
const indexOf = () => Number( getElement().ref.dataset.index );

store( 'dk/tabs', {
	state: {
		/*
		 * Hydration flag. This property exists ONLY here, never in a PHP store,
		 * so server-side directive processing cannot resolve it and the root
		 * ships without the is-ready class. The moment this module runs, the
		 * class appears and the CSS switches from "show everything" to real tab
		 * behaviour. That is the whole progressive-enhancement mechanism.
		 */
		ready: true,

		get isActive() {
			return getContext().active === indexOf();
		},
		get isHidden() {
			return getContext().active !== indexOf();
		},
		/*
		 * Roving tabindex: exactly one tab is in the tab order at a time, and
		 * the arrow keys move between them. Putting every tab at tabindex="0"
		 * is a classic accessibility bug — it forces keyboard users to tab
		 * through all of them to reach the panel.
		 */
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

		/*
		 * Keyboard support per the WAI-ARIA Tabs pattern: Left/Right cycle,
		 * Home/End jump to the ends. Selection follows focus, so activating a
		 * tab also moves focus to it.
		 */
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
