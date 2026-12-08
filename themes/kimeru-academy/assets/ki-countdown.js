/* Kimeru Academy: ticks the three digit tiles of the booking bar (days / hours / minutes) once a minute.
   Static markup values stay when JS is off, the date has passed, motion is off (?sp-static, reduced motion) or in the editor. */
( function () {
	'use strict';
	if ( document.documentElement.classList.contains( 'sp-no-motion' ) ) { return; }
	var bars = document.querySelectorAll( '.ki-countdown' );
	if ( ! bars.length ) { return; }
	function pad( n ) { return ( n < 10 ? '0' : '' ) + n; }
	function tick() {
		bars.forEach( function ( bar ) {
			var host = bar.closest( '.ki-bar' );
			var t = host && host.querySelector( 'time[datetime]' );
			var end = t ? Date.parse( t.getAttribute( 'datetime' ) ) : NaN;
			var left = end - Date.now();
			if ( isNaN( end ) || left <= 0 ) { return; }
			var m = Math.floor( left / 60000 );
			var v = { d: Math.floor( m / 1440 ), h: Math.floor( ( m % 1440 ) / 60 ), m: m % 60 };
			bar.querySelectorAll( '[data-u]' ).forEach( function ( el ) { el.textContent = pad( v[ el.getAttribute( 'data-u' ) ] ); } );
		} );
	}
	tick();
	setInterval( tick, 60000 );
}() );
