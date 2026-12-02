/* Nobasu Growth: arrow buttons of the card rail (click only, no scroll listener). */
( function () {
	document.querySelectorAll( '.nb-rail' ).forEach( function ( rail ) {
		var track = rail.querySelector( '.nb-rail__track' );
		var ctl = rail.querySelector( '.nb-rail__ctl' );
		if ( ! track || ! ctl ) {
			return;
		}
		ctl.hidden = false;
		ctl.addEventListener( 'click', function ( e ) {
			var b = e.target.closest( '[data-nb-rail]' );
			if ( b ) {
				track.scrollBy( { left: 408 * parseInt( b.getAttribute( 'data-nb-rail' ), 10 ), behavior: 'smooth' } );
			}
		} );
	} );
}() );

/* Nobasu Growth: 90-day timeline on small screens (snap scroll, step buttons, 1/5 counter via IntersectionObserver). */
( function () {
	var wrap = document.querySelector( '.nb-tlw' );
	if ( ! wrap ) {
		return;
	}
	var box = wrap.querySelector( '.nb-tl' );
	var ctl = wrap.querySelector( '.nb-tl__ctl' );
	var out = wrap.querySelector( '[data-nb-tl-n]' );
	var nodes = wrap.querySelectorAll( '.nb-node' );
	if ( ! box || ! ctl || ! out || ! nodes.length ) {
		return;
	}
	var mq = window.matchMedia( '(max-width: 959px)' );
	function sync() {
		ctl.hidden = ! mq.matches;
	}
	sync();
	if ( mq.addEventListener ) {
		mq.addEventListener( 'change', sync );
	}
	ctl.addEventListener( 'click', function ( e ) {
		var b = e.target.closest( '[data-nb-tl]' );
		if ( b ) {
			box.scrollBy( { left: 232 * parseInt( b.getAttribute( 'data-nb-tl' ), 10 ), behavior: 'smooth' } );
		}
	} );
	if ( 'IntersectionObserver' in window ) {
		var seen = {};
		var io = new IntersectionObserver( function ( entries ) {
			entries.forEach( function ( en ) {
				seen[ Array.prototype.indexOf.call( nodes, en.target ) ] = en.intersectionRatio > 0.6;
			} );
			var first = 0;
			for ( var i = 0; i < nodes.length; i++ ) {
				if ( seen[ i ] ) {
					first = i;
					break;
				}
			}
			out.textContent = ( first + 1 ) + '/' + nodes.length;
		}, { root: box, threshold: [ 0.61, 0.9 ] } );
		nodes.forEach( function ( n ) {
			io.observe( n );
		} );
	}
}() );
