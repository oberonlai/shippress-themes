/* Toki Workshops: pause button for the hero slideshow. A click handler only, no scroll listeners. */
( function () {
	var hero = document.querySelector( '.tk-hero' );
	var pause = hero && hero.querySelector( '.tk-pause' );
	if ( ! pause ) { return; }
	pause.addEventListener( 'click', function () {
		var on = hero.classList.toggle( 'is-paused' );
		pause.setAttribute( 'aria-pressed', on ? 'true' : 'false' );
	} );
} )();
