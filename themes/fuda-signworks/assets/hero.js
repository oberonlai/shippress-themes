/* Fuda Signworks: pause button and pager dots for the hero slideshow. Click handlers only, no scroll listeners. */
( function () {
	var card = document.querySelector( '.fs-hero__card' );
	if ( ! card ) { return; }
	var slides = card.querySelectorAll( '.fs-fade__i' );
	var titles = card.querySelectorAll( '.fs-strip__t' );
	var dots = card.querySelectorAll( '.fs-dot' );
	var pause = card.querySelector( '.fs-pause' );
	function show( n ) {
		[].forEach.call( slides, function ( el, i ) { el.classList.toggle( 'is-on', i === n ); if ( i === n ) { el.removeAttribute( 'aria-hidden' ); } else { el.setAttribute( 'aria-hidden', 'true' ); } } );
		[].forEach.call( titles, function ( el, i ) { el.classList.toggle( 'is-on', i === n ); if ( i === n ) { el.removeAttribute( 'aria-hidden' ); } else { el.setAttribute( 'aria-hidden', 'true' ); } } );
		[].forEach.call( dots, function ( el, i ) { el.classList.toggle( 'is-on', i === n ); } );
	}
	[].forEach.call( dots, function ( d ) {
		d.addEventListener( 'click', function () {
			card.classList.add( 'is-manual' );
			if ( pause ) { pause.setAttribute( 'aria-pressed', 'true' ); }
			show( parseInt( d.getAttribute( 'data-i' ), 10 ) );
		} );
	} );
	if ( pause ) {
		pause.addEventListener( 'click', function () {
			var on = card.classList.toggle( 'is-manual' );
			pause.setAttribute( 'aria-pressed', on ? 'true' : 'false' );
			if ( ! on ) { show( 0 ); }
		} );
	}
} )();
