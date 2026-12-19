/* Raccourci « Image à gratter » dans l'inserteur : une Bannière déjà réglée. */
( function ( blocks, domReady ) {
	'use strict';
	domReady( function () {
		blocks.registerBlockVariation( 'core/cover', {
			name: 'srh-image-a-gratter',
			title: 'Image à gratter',
			description: 'Bannière en noir et blanc que le visiteur gratte pour révéler la couleur ou un duotone or.',
			icon: 'art',
			keywords: [ 'gratter', 'hero', 'en-tête', 'bannière', 'scratch' ],
			scope: [ 'inserter' ],
			attributes: {
				className: 'is-style-a-gratter',
				align: 'full',
				minHeight: 100,
				minHeightUnit: 'vh',
				dimRatio: 40,
				overlayColor: 'black',
				contentPosition: 'bottom left',
				isDark: true
			},
			innerBlocks: [
				[ 'core/heading', { level: 1, content: 'Entraînez-vous autrement' } ],
				[ 'core/paragraph', { content: 'Un coaching personnalisé, des résultats durables, une expérience humaine.' } ],
				[ 'core/buttons', {}, [ [ 'core/button', { text: 'Réserver une séance découverte' } ] ] ]
			],
			isActive: function ( attrs ) {
				return /(^|\s)is-style-a-gratter(\s|$)/.test( attrs.className || '' );
			}
		} );
	} );
} )( window.wp.blocks, window.wp.domReady );
