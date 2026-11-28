/**
 * Cartiva Commerce: count WhatsApp order clicks on landing pages.
 */
( function () {
	'use strict';
	var cfg = window.cartivaWa || {};
	document.addEventListener( 'click', function ( event ) {
		var link = event.target.closest ? event.target.closest( '[data-cartiva-wa]' ) : null;
		if ( ! link || ! cfg.url || ! navigator.sendBeacon ) {
			return;
		}
		var body = new FormData();
		body.append( 'landing', link.getAttribute( 'data-cartiva-wa' ) );
		navigator.sendBeacon( cfg.url, body );
	} );
}() );
