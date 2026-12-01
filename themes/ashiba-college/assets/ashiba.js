/* Ashiba College: the hero's hour pager pauses on click. No scroll listener, no dependencies. */
( function () {
	var b = document.querySelector( '.ac-pause' ), h = document.querySelector( '.ac-hero' );
	if ( ! b || ! h ) { return; }
	b.addEventListener( 'click', function () {
		var p = h.classList.toggle( 'is-paused' );
		b.setAttribute( 'aria-pressed', p ? 'true' : 'false' );
	} );
}() );
