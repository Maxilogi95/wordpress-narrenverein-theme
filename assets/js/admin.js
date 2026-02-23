/**
 * Narrenverein — admin.js
 * Media uploader + Häs Bestandteile repeater + Impressionen picker.
 * Loaded only on appearance_page_narrenverein-einstellungen.
 */

( function ( $ ) {
	'use strict';

	// ── Generic image upload (targets fields via data attributes) ─────────────
	$( document ).on( 'click', '.nv-img-upload', function ( e ) {
		e.preventDefault();

		var $btn        = $( this );
		var idTarget    = $btn.data( 'id-target' );
		var prevTarget  = $btn.data( 'preview-target' );

		var frame = wp.media( {
			title:    'Bild aus Mediathek wählen',
			button:   { text: 'Dieses Bild verwenden' },
			multiple: false,
		} );

		frame.on( 'select', function () {
			var attachment = frame.state().get( 'selection' ).first().toJSON();
			$( idTarget ).val( attachment.id );
			var thumbUrl = ( attachment.sizes && attachment.sizes.thumbnail )
				? attachment.sizes.thumbnail.url
				: attachment.url;
			$( prevTarget ).html( '<img src="' + thumbUrl + '" style="max-width:200px;border-radius:4px" alt="">' );
		} );

		frame.open();
	} );

	$( document ).on( 'click', '.nv-img-remove', function ( e ) {
		e.preventDefault();
		var $btn       = $( this );
		var idTarget   = $btn.data( 'id-target' );
		var prevTarget = $btn.data( 'preview-target' );
		$( idTarget ).val( '0' );
		$( prevTarget ).empty();
	} );

	// ── Shared helper ─────────────────────────────────────────────────────────

	function cloneTemplate( id ) {
		var tpl   = document.getElementById( id );
		var $wrap = $( '<div>' ).append( $( tpl.content.cloneNode( true ) ) );
		return $wrap.children().first();
	}

	// ── Häs Bestandteile repeater ─────────────────────────────────────────────

	var $btList  = $( '#nv-bestandteile-list' );
	var $btHidden = $( '#narrenverein_haes_bestandteile_hidden' );

	function serializeBestandteile() {
		var items = [];
		$btList.find( '.nv-bestandteil-item' ).each( function () {
			var $item = $( this );
			items.push( {
				image_id:    parseInt( $item.find( '[data-field="image_id"]' ).val(), 10 ) || 0,
				name:        $item.find( '[data-field="name"]' ).val(),
				description: $item.find( '[data-field="description"]' ).val(),
				detail:      $item.find( '[data-field="detail"]' ).val(),
			} );
		} );
		$btHidden.val( JSON.stringify( items ) );
	}

	function addBestandteil( data ) {
		var $item = cloneTemplate( 'bestandteil-tpl' );
		if ( data ) {
			$item.find( '[data-field="image_id"]' ).val( data.image_id || 0 );
			$item.find( '[data-field="name"]' ).val( data.name || '' );
			$item.find( '[data-field="description"]' ).val( data.description || '' );
			$item.find( '[data-field="detail"]' ).val( data.detail || '' );
			if ( data.img_url ) {
				$item.find( '.nv-bt-img-preview' ).attr( 'src', data.img_url ).show();
				$item.find( '.nv-bt-img-remove' ).show();
			}
		}
		$btList.append( $item );
		return $item;
	}

	// Load existing items
	if ( typeof nvAdminData !== 'undefined' && nvAdminData.bestandteileData ) {
		$.each( nvAdminData.bestandteileData, function ( i, data ) {
			addBestandteil( data );
		} );
	}

	$( '#nv-bestandteile-add' ).on( 'click', function () {
		addBestandteil( null );
	} );

	$( document ).on( 'click', '.nv-bt-remove', function () {
		$( this ).closest( '.nv-bestandteil-item' ).remove();
		serializeBestandteile();
	} );

	$( document ).on( 'click', '.nv-bt-move-up', function () {
		var $item = $( this ).closest( '.nv-bestandteil-item' );
		var $prev = $item.prev( '.nv-bestandteil-item' );
		if ( $prev.length ) {
			$item.insertBefore( $prev );
			serializeBestandteile();
		}
	} );

	$( document ).on( 'click', '.nv-bt-move-down', function () {
		var $item = $( this ).closest( '.nv-bestandteil-item' );
		var $next = $item.next( '.nv-bestandteil-item' );
		if ( $next.length ) {
			$item.insertAfter( $next );
			serializeBestandteile();
		}
	} );

	// Image upload within repeater item
	$( document ).on( 'click', '.nv-bt-img-upload', function ( e ) {
		e.preventDefault();
		var $btn  = $( this );
		var $item = $btn.closest( '.nv-bestandteil-item' );

		var frame = wp.media( {
			title:    'Bild wählen',
			button:   { text: 'Dieses Bild verwenden' },
			multiple: false,
		} );

		frame.on( 'select', function () {
			var att     = frame.state().get( 'selection' ).first().toJSON();
			var thumbUrl = ( att.sizes && att.sizes.thumbnail )
				? att.sizes.thumbnail.url : att.url;
			$item.find( '[data-field="image_id"]' ).val( att.id );
			$item.find( '.nv-bt-img-preview' ).attr( 'src', thumbUrl ).show();
			$item.find( '.nv-bt-img-remove' ).show();
			serializeBestandteile();
		} );

		frame.open();
	} );

	$( document ).on( 'click', '.nv-bt-img-remove', function ( e ) {
		e.preventDefault();
		var $item = $( this ).closest( '.nv-bestandteil-item' );
		$item.find( '[data-field="image_id"]' ).val( 0 );
		$item.find( '.nv-bt-img-preview' ).attr( 'src', '' ).hide();
		$( this ).hide();
		serializeBestandteile();
	} );

	// Serialize on any field change inside list
	$( document ).on( 'change input', '.nv-bestandteil-item input, .nv-bestandteil-item textarea', function () {
		serializeBestandteile();
	} );

	// Serialize before form submit
	$( 'form' ).on( 'submit', function () {
		serializeBestandteile();
		serializeAnsprechpartner();
		serializeImpressionen();
	} );

	// ── Ansprechpartner repeater ───────────────────────────────────────────────

	var $apList   = $( '#nv-ansprechpartner-list' );
	var $apHidden = $( '#narrenverein_ansprechpartner_hidden' );

	function serializeAnsprechpartner() {
		var items = [];
		$apList.find( '.nv-ap-item' ).each( function () {
			var $item = $( this );
			items.push( {
				role:  $item.find( '[data-field="role"]' ).val(),
				name:  $item.find( '[data-field="name"]' ).val(),
				email: $item.find( '[data-field="email"]' ).val(),
				phone: $item.find( '[data-field="phone"]' ).val(),
			} );
		} );
		$apHidden.val( JSON.stringify( items ) );
	}

	function addAnsprechpartner( data ) {
		var $item = cloneTemplate( 'ansprechpartner-tpl' );
		if ( data ) {
			$item.find( '[data-field="role"]' ).val( data.role || '' );
			$item.find( '[data-field="name"]' ).val( data.name || '' );
			$item.find( '[data-field="email"]' ).val( data.email || '' );
			$item.find( '[data-field="phone"]' ).val( data.phone || '' );
		}
		$apList.append( $item );
		return $item;
	}

	if ( typeof nvAdminData !== 'undefined' && nvAdminData.ansprechpartnerData ) {
		$.each( nvAdminData.ansprechpartnerData, function ( i, data ) {
			addAnsprechpartner( data );
		} );
	}

	$( '#nv-ansprechpartner-add' ).on( 'click', function () {
		addAnsprechpartner( null );
	} );

	$( document ).on( 'click', '.nv-ap-remove', function () {
		$( this ).closest( '.nv-ap-item' ).remove();
		serializeAnsprechpartner();
	} );

	$( document ).on( 'click', '.nv-ap-move-up', function () {
		var $item = $( this ).closest( '.nv-ap-item' );
		var $prev = $item.prev( '.nv-ap-item' );
		if ( $prev.length ) { $item.insertBefore( $prev ); serializeAnsprechpartner(); }
	} );

	$( document ).on( 'click', '.nv-ap-move-down', function () {
		var $item = $( this ).closest( '.nv-ap-item' );
		var $next = $item.next( '.nv-ap-item' );
		if ( $next.length ) { $item.insertAfter( $next ); serializeAnsprechpartner(); }
	} );

	$( document ).on( 'change input', '.nv-ap-item input', function () {
		serializeAnsprechpartner();
	} );

	// ── Impressionen picker ───────────────────────────────────────────────────

	var $impHidden  = $( '#narrenverein_impressionen_images_hidden' );
	var $impPreview = $( '#nv-impressionen-preview' );
	var impIds      = [];

	// Load existing
	if ( typeof nvAdminData !== 'undefined' && nvAdminData.impressionenData ) {
		$.each( nvAdminData.impressionenData, function ( i, item ) {
			impIds.push( item.id );
			if ( item.url ) {
				$impPreview.append(
					'<div style="position:relative;display:inline-block">' +
					'<img src="' + item.url + '" style="width:80px;height:80px;object-fit:cover;border-radius:3px" alt="">' +
					'</div>'
				);
			}
		} );
	}

	function serializeImpressionen() {
		$impHidden.val( JSON.stringify( impIds ) );
	}

	$( '#nv-impressionen-select' ).on( 'click', function () {
		var frame = wp.media( {
			title:    'Impressionen-Bilder wählen (max. 6)',
			button:   { text: 'Auswahl übernehmen' },
			multiple: true,
		} );

		frame.on( 'select', function () {
			var sel = frame.state().get( 'selection' );
			impIds  = [];
			$impPreview.empty();
			sel.each( function ( att ) {
				if ( impIds.length >= 6 ) {
					return;
				}
				var id  = att.get( 'id' );
				var sizes = att.get( 'sizes' );
				var url = sizes && sizes.thumbnail ? sizes.thumbnail.url : att.get( 'url' );
				impIds.push( id );
				$impPreview.append(
					'<img src="' + url + '" style="width:80px;height:80px;object-fit:cover;border-radius:3px" alt="">'
				);
			} );
			serializeImpressionen();
		} );

		frame.open();
	} );

	$( '#nv-impressionen-clear' ).on( 'click', function () {
		impIds = [];
		$impPreview.empty();
		serializeImpressionen();
	} );

}( jQuery ) );
