/**
 * Dr.Slon Map: load the iframe only after the visitor opts in.
 * No framework, no remote requests.
 */
( function () {
	'use strict';

	/**
	 * Replace a placeholder with the real iframe.
	 *
	 * @param {HTMLElement} map Map container.
	 */
	function activate( map ) {
		var src = map.getAttribute( 'data-src' );
		if ( ! src ) {
			return;
		}

		var title = map.getAttribute( 'data-title' ) || '';

		var iframe = document.createElement( 'iframe' );
		iframe.setAttribute( 'src', src );
		iframe.setAttribute( 'loading', 'lazy' );
		iframe.setAttribute( 'allowfullscreen', 'true' );
		iframe.setAttribute( 'referrerpolicy', 'no-referrer-when-downgrade' );
		if ( title ) {
			iframe.setAttribute( 'title', title );
		}

		map.textContent = '';
		map.appendChild( iframe );
		map.classList.add( 'dr-slon-map--active' );

		var event;
		try {
			event = new CustomEvent( 'dr-slon-map-loaded', { detail: { map: map } } );
		} catch ( error ) {
			event = document.createEvent( 'CustomEvent' );
			event.initCustomEvent( 'dr-slon-map-loaded', false, false, { map: map } );
		}
		map.dispatchEvent( event );
	}

	/**
	 * Wire every placeholder on the page.
	 */
	function init() {
		var maps = document.querySelectorAll( '.dr-slon-map:not(.dr-slon-map--active)' );

		Array.prototype.forEach.call( maps, function ( map ) {
			var button = map.querySelector( '.dr-slon-map__button' );
			if ( ! button ) {
				return;
			}

			button.addEventListener( 'click', function ( event ) {
				event.preventDefault();
				activate( map );
			} );
		} );
	}

	if ( 'loading' === document.readyState ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}
} )();
