/* Moku Floors hero: the board cards, dots and arrows step together and the two stills cross-fade.
   Click and a timer only; no scroll listener. Static / reduced-motion / no-JS: oak card and the first still stay. */
( function () {
	var hero = document.querySelector( '.mk-hero' );
	if ( ! hero ) { return; }
	var cards = hero.querySelectorAll( '.mk-card' );
	var dots = hero.querySelectorAll( '.mk-dot' );
	var n = cards.length, cur = 0, timer = null, pausedUntil = 0;
	if ( ! n ) { return; }
	function show( i ) {
		cur = ( i + n ) % n;
		cards.forEach( function ( c, k ) { c.classList.toggle( 'is-active', k === cur ); } );
		dots.forEach( function ( d, k ) { d.classList.toggle( 'is-active', k === cur ); d.setAttribute( 'aria-pressed', k === cur ? 'true' : 'false' ); } );
		hero.classList.toggle( 'is-alt', cur >= 2 );
	}
	function motionOn() { var h = document.documentElement; return h.classList.contains( 'sp-js' ) && ! h.classList.contains( 'sp-no-motion' ); }
	function pause() { pausedUntil = Date.now() + 15000; }
	hero.querySelector( '.mk-arrow--prev' ).addEventListener( 'click', function () { pause(); show( cur - 1 ); } );
	hero.querySelector( '.mk-arrow--next' ).addEventListener( 'click', function () { pause(); show( cur + 1 ); } );
	dots.forEach( function ( d, k ) { d.addEventListener( 'click', function () { pause(); show( k ); } ); } );
	if ( motionOn() ) {
		timer = setInterval( function () { if ( Date.now() > pausedUntil && ! document.hidden ) { show( cur + 1 ); } }, 5000 );
	}
}() );
