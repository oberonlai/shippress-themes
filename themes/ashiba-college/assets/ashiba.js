/* Ashiba College: hero hour rotation (5s, five hours, pause disc) and header shrink via IntersectionObserver. No scroll listener. */
( function () {
	var d = document, h = d.querySelector( '.ac-hero' ), b = d.querySelector( '.ac-pause' );
	if ( 'IntersectionObserver' in window ) {
		var s = d.createElement( 'i' ), t = d.querySelector( '.ac-hero-wrap' ) || d.body, root = d.documentElement;
		s.className = 'ac-hero-sentinel'; s.setAttribute( 'aria-hidden', 'true' );
		s.style.cssText = 'position:absolute;top:85px;left:0;width:1px;height:1px;pointer-events:none';
		( d.body ).insertBefore( s, d.body.firstChild );
		d.body.style.position = d.body.style.position || 'relative';
		new IntersectionObserver( function ( e ) {
			root.classList.toggle( 'ac-shrunk', ! e[0].isIntersecting && e[0].boundingClientRect.top < 0 );
		} ).observe( s );
	}
	if ( ! h ) { return; }
	var I = h.querySelectorAll( '.ac-pager__i' ), C = h.querySelectorAll( '.ac-cap__l' ), D = h.querySelectorAll( '.ac-dot' ), n = I.length, k = 0, timer = null;
	function show( i ) {
		k = ( i + n ) % n;
		[ I, C, D ].forEach( function ( L ) { for ( var j = 0; j < L.length; j++ ) { L[j].classList.toggle( 'is-on', j === k ); } } );
	}
	function stop() { if ( timer ) { clearInterval( timer ); timer = null; } }
	function go() {
		stop();
		if ( h.classList.contains( 'is-paused' ) || ! window.matchMedia || window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches || d.documentElement.classList.contains( 'sp-no-motion' ) ) { return; }
		timer = setInterval( function () { show( k + 1 ); }, 5000 );
	}
	show( 0 );
	for ( var j = 0; j < I.length; j++ ) { ( function ( x ) { I[x].addEventListener( 'click', function () { show( x ); go(); } ); }( j ) ); }
	h.addEventListener( 'mouseenter', stop ); h.addEventListener( 'mouseleave', go );
	h.addEventListener( 'focusin', stop ); h.addEventListener( 'focusout', go );
	if ( b ) {
		b.addEventListener( 'click', function () {
			var p = h.classList.toggle( 'is-paused' );
			b.setAttribute( 'aria-pressed', p ? 'true' : 'false' );
			go();
		} );
	}
	go();
}() );
