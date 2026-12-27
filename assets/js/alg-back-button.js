/**
 * Back Button Widget - Open another page when there is no earlier page to go back to.
 *
 * @version 2.0.0
 * @since   2.0.0
 *
 * @author WPFactory
 */

( function ( window, document ) {
	'use strict';

	var buttons = '.alg_back_button_simple, .alg_back_button_input, a[href="javascript:history.back()"], a[href="javascript:history.go(-1)"]';

	// Did the visitor see another page of this site before this one, in this tab?
	function hasEarlierPage() {
		var entry = window.navigation && window.navigation.currentEntry;
		if ( entry ) {
			return entry.index > 0;
		}
		return window.history.length > 1 && 0 === document.referrer.indexOf( window.location.origin + '/' );
	}

	document.addEventListener( 'click', function ( event ) {
		var button = event.target.closest ? event.target.closest( buttons ) : null;
		if ( ! button ) {
			return;
		}
		var address = button.getAttribute( 'data-alg-back-fallback' ) || ( window.algBackButton || {} ).fallback;
		if ( ! address || hasEarlierPage() ) {
			return;
		}
		var url = new URL( address, window.location.origin );
		if ( 0 !== url.protocol.indexOf( 'http' ) ) {
			return;
		}
		event.preventDefault();
		event.stopPropagation();
		window.location.assign( url.href );
	}, true );
}( window, document ) );
