/**
 * Narrenverein — lightbox.js
 * Vanilla JS lightbox for single-gallery. ~3KB, zero dependencies.
 * Keyboard (Escape, Arrow keys), touch swipe, ARIA.
 */

( function () {
	'use strict';

	var lightbox  = document.getElementById( 'nv-lightbox' );
	var img       = document.getElementById( 'nv-lightbox-img' );
	var counter   = document.getElementById( 'nv-lightbox-counter' );
	var btnClose  = document.getElementById( 'nv-lightbox-close' );
	var btnPrev   = document.getElementById( 'nv-lightbox-prev' );
	var btnNext   = document.getElementById( 'nv-lightbox-next' );

	if ( ! lightbox || ! img ) {
		return;
	}

	var items       = Array.from( document.querySelectorAll( '[data-lightbox-src]' ) );
	var currentIdx  = 0;
	var touchStartX = 0;

	if ( ! items.length ) {
		return;
	}

	// ── Core ──────────────────────────────────────────────────────────────────

	function openAt( idx ) {
		currentIdx = idx;
		show();
	}

	function show() {
		var item = items[ currentIdx ];
		if ( ! item ) {
			return;
		}
		img.src = item.dataset.lightboxSrc;
		img.alt = item.querySelector( 'img' ) ? item.querySelector( 'img' ).alt : '';
		updateCounter();
		lightbox.hidden = false;
		document.body.style.overflow = 'hidden';
		btnClose.focus();
	}

	function close() {
		lightbox.hidden = true;
		img.src         = '';
		document.body.style.overflow = '';
		// Return focus to the trigger
		if ( items[ currentIdx ] ) {
			items[ currentIdx ].focus();
		}
	}

	function prev() {
		currentIdx = ( currentIdx - 1 + items.length ) % items.length;
		show();
	}

	function next() {
		currentIdx = ( currentIdx + 1 ) % items.length;
		show();
	}

	function updateCounter() {
		counter.textContent = ( currentIdx + 1 ) + ' / ' + items.length;
	}

	// ── Event listeners ───────────────────────────────────────────────────────

	// Trigger items
	items.forEach( function ( item ) {
		item.addEventListener( 'click', function () {
			openAt( parseInt( item.dataset.lightboxIndex, 10 ) || 0 );
		} );
	} );

	// Controls
	btnClose.addEventListener( 'click', close );
	btnPrev.addEventListener( 'click', prev );
	btnNext.addEventListener( 'click', next );

	// Click outside image → close
	lightbox.addEventListener( 'click', function ( e ) {
		if ( e.target === lightbox ) {
			close();
		}
	} );

	// Keyboard
	document.addEventListener( 'keydown', function ( e ) {
		if ( lightbox.hidden ) {
			return;
		}
		switch ( e.key ) {
			case 'Escape':
				close();
				break;
			case 'ArrowLeft':
				prev();
				break;
			case 'ArrowRight':
				next();
				break;
		}
	} );

	// Touch swipe
	lightbox.addEventListener( 'touchstart', function ( e ) {
		touchStartX = e.changedTouches[ 0 ].screenX;
	}, { passive: true } );

	lightbox.addEventListener( 'touchend', function ( e ) {
		var dx = e.changedTouches[ 0 ].screenX - touchStartX;
		if ( Math.abs( dx ) > 50 ) {
			if ( dx < 0 ) {
				next();
			} else {
				prev();
			}
		}
	}, { passive: true } );

}() );
