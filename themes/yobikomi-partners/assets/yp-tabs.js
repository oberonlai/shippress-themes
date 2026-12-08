/* Yobikomi Partners: show-cycle tabs. Click and arrow keys only; no scroll listener. Without JS (and in the editor)
   all three panels stay visible, each with its own heading. */
( function () {
	var roots = document.querySelectorAll( '.yp-cycle' );
	Array.prototype.forEach.call( roots, function ( root ) {
		var tabs = Array.prototype.slice.call( root.querySelectorAll( '.yp-tabs a' ) );
		var panels = Array.prototype.slice.call( root.querySelectorAll( '.yp-tabpanel' ) );
		if ( ! tabs.length || tabs.length !== panels.length ) {
			return;
		}
		root.classList.add( 'yp-cycle--js' );
		tabs[0].parentNode.setAttribute( 'role', 'tablist' );
		function select( i, focus ) {
			tabs.forEach( function ( t, n ) {
				var on = n === i;
				t.setAttribute( 'aria-selected', on ? 'true' : 'false' );
				t.setAttribute( 'tabindex', on ? '0' : '-1' );
				if ( on ) {
					t.setAttribute( 'aria-current', 'true' );
				} else {
					t.removeAttribute( 'aria-current' );
				}
				panels[ n ].hidden = ! on;
			} );
			if ( focus ) {
				tabs[ i ].focus();
			}
		}
		tabs.forEach( function ( t, n ) {
			t.setAttribute( 'role', 'tab' );
			if ( panels[ n ].id ) {
				t.setAttribute( 'aria-controls', panels[ n ].id );
				panels[ n ].setAttribute( 'aria-labelledby', t.id || '' );
			}
			panels[ n ].setAttribute( 'role', 'tabpanel' );
			t.addEventListener( 'click', function ( e ) {
				e.preventDefault();
				select( n, false );
			} );
			t.addEventListener( 'keydown', function ( e ) {
				var k = e.key;
				if ( k === 'ArrowRight' || k === 'ArrowLeft' ) {
					e.preventDefault();
					select( ( n + ( k === 'ArrowRight' ? 1 : tabs.length - 1 ) ) % tabs.length, true );
				}
			} );
		} );
		select( 0, false );
	} );
}() );
