/**
 * Feature tab groups: open and close the dropdowns under the settings tabs.
 */
( function () {
	'use strict';

	function closeAll( except ) {
		document.querySelectorAll( '.wps_ubo_tab_group__toggle[aria-expanded="true"]' ).forEach( function ( toggle ) {
			if ( toggle === except ) {
				return;
			}
			toggle.setAttribute( 'aria-expanded', 'false' );
			var menu = document.getElementById( toggle.getAttribute( 'aria-controls' ) );
			if ( menu ) {
				menu.hidden = true;
			}
		} );
	}

	function placeMenu( menu ) {
		// Keep the panel inside the window: open it to the left when it would overflow.
		menu.style.left = '';
		menu.style.right = '';
		var rect = menu.getBoundingClientRect();
		if ( rect.right > window.innerWidth - 8 ) {
			menu.style.left = 'auto';
			menu.style.right = '0';
		}
	}

	document.addEventListener( 'click', function ( event ) {
		var toggle = event.target.closest( '.wps_ubo_tab_group__toggle' );
		if ( ! toggle ) {
			if ( ! event.target.closest( '.wps_ubo_tab_group__menu' ) ) {
				closeAll();
			}
			return;
		}
		event.preventDefault();
		var menu = document.getElementById( toggle.getAttribute( 'aria-controls' ) );
		if ( ! menu ) {
			return;
		}
		var open = 'true' !== toggle.getAttribute( 'aria-expanded' );
		closeAll( toggle );
		toggle.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
		menu.hidden = ! open;
		if ( open ) {
			placeMenu( menu );
			var first = menu.querySelector( 'a' );
			if ( first && event.detail === 0 ) {
				first.focus(); // Opened from the keyboard.
			}
		}
	} );

	// Tabbing ( or moving focus ) out of an open menu closes it.
	document.addEventListener( 'focusin', function ( event ) {
		var group = event.target.closest( '.wps_ubo_tab_group' );
		closeAll( group ? group.querySelector( '.wps_ubo_tab_group__toggle' ) : null );
	} );

	document.addEventListener( 'keydown', function ( event ) {
		if ( 'Escape' !== event.key ) {
			return;
		}
		var menu = event.target.closest && event.target.closest( '.wps_ubo_tab_group' );
		closeAll();
		if ( menu ) {
			var toggle = menu.querySelector( '.wps_ubo_tab_group__toggle' );
			if ( toggle ) {
				toggle.focus();
			}
		}
	} );
}() );
