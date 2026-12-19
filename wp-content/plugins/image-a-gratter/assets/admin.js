( function ( $ ) {
	'use strict';
	$( function () {
		$( '.srh-color' ).wpColorPicker();

		$( '.srh-range' ).on( 'input', function () {
			$( this ).next( '.srh-out' ).text( this.value + ( $( this ).data( 'unit' ) || '' ) );
		} );

		var frame;
		var $wrap = $( '.srh-media' );
		var $id = $( '#srh-image_id' );
		var $img = $wrap.find( '.srh-media__preview' );
		var $remove = $wrap.find( '.srh-media__remove' );

		$wrap.find( '.srh-media__pick' ).on( 'click', function ( e ) {
			e.preventDefault();
			if ( ! frame ) {
				frame = wp.media( {
					title: 'Choisir la photo à gratter',
					button: { text: 'Utiliser cette photo' },
					library: { type: 'image' },
					multiple: false
				} );
				frame.on( 'select', function () {
					var a = frame.state().get( 'selection' ).first().toJSON();
					var url = ( a.sizes && ( a.sizes.medium_large || a.sizes.large || a.sizes.full ) || a ).url;
					$id.val( a.id );
					$img.attr( 'src', url ).prop( 'hidden', false );
					$remove.prop( 'hidden', false );
				} );
			}
			frame.open();
		} );

		$remove.on( 'click', function ( e ) {
			e.preventDefault();
			$id.val( '' );
			$img.attr( 'src', '' ).prop( 'hidden', true );
			$remove.prop( 'hidden', true );
		} );
	} );
} )( jQuery );
