/* Kuren College hero pager. Click picks one of the three yard stills; the "01 / 03" counter follows the CSS cross-fade via animationiteration events. No scroll listener, no library. */
( function () {
	var pager = document.querySelector( '[data-kc-pager]' );
	var stills = document.querySelector( '.kc-hero__stills' );
	if ( ! pager || ! stills ) { return; }
	var images = stills.querySelectorAll( 'img' );
	var count = images.length || 3;
	var counter = pager.querySelector( '[data-kc-n]' );
	var current = 1;
	function show( n ) {
		current = n;
		if ( counter ) { counter.textContent = '0' + n; }
	}
	pager.addEventListener( 'click', function ( event ) {
		var button = event.target.closest( '[data-kc-dir]' );
		if ( ! button ) { return; }
		show( ( ( current - 1 + parseInt( button.getAttribute( 'data-kc-dir' ), 10 ) + count ) % count ) + 1 );
		stills.setAttribute( 'data-still', String( current ) );
		stills.classList.add( 'is-paused' );
	} );
	/* The counter follows the cross-fade through the animationiteration event of a 4 s tick animation on the stills
	   wrapper (one iteration per still, same clock as the 12 s fades). No timer. */
	stills.addEventListener( 'animationiteration', function ( event ) {
		if ( event.animationName !== 'kc-tick' || stills.classList.contains( 'is-paused' ) ) { return; }
		show( ( Math.round( event.elapsedTime / 4 ) % count ) + 1 );
	} );
} )();
