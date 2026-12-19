/* Image à gratter — 6clicks. Vanilla JS, sans dépendance. */
( function () {
	'use strict';

	function rgb( hex ) {
		hex = String( hex || '#c4ae7d' ).replace( '#', '' );
		if ( hex.length === 3 ) hex = hex.split( '' ).map( function ( c ) { return c + c; } ).join( '' );
		var n = parseInt( hex, 16 ) || 0xc4ae7d;
		return [ ( n >> 16 ) & 255, ( n >> 8 ) & 255, n & 255 ];
	}
	function mix( a, b, k ) { return a.map( function ( x, i ) { return x + ( b[ i ] - x ) * k; } ); }

	function init( root ) {
		var o = { reveal: 'duo', win: 20, reset: 5, fade: 3, size: 120, flakes: 7, gold: '#c4ae7d', prize: true, glitter: true };
		try { Object.assign( o, JSON.parse( root.getAttribute( 'data-srh' ) || '{}' ) ); } catch ( e ) {}

		var img = root.querySelector( 'img.wp-block-cover__image-background' ), cv = root.querySelector( '.srh__fx' ),
			gc = root.querySelector( '.srh__glit' ), prize = root.querySelector( '.srh__prize' ),
			hint = root.querySelector( '.srh__hint' );
		if ( ! img || ! cv ) return;

		if ( hint && matchMedia( '(hover: none)' ).matches && hint.dataset.mobile ) {
			hint.querySelector( 'span' ).textContent = hint.dataset.mobile;
		}
		if ( matchMedia( '(prefers-reduced-motion: reduce)' ).matches ) {
			root.classList.add( 'srh--still' );
			if ( prize ) prize.remove();
			return;
		}

		var ctx = cv.getContext( '2d' ), gx = gc ? gc.getContext( '2d' ) : null;
		var mk = document.createElement( 'canvas' ), m = mk.getContext( '2d' );
		var GOLD = rgb( o.gold ), GOLDCSS = 'rgb(' + GOLD.join( ',' ) + ')';
		var W = 0, H = 0, dpr = 1, crop = null, src = img, duo = null, gray = false;
		var last = null, lastMove = 0, lastCov = 0, running = false, prev = 0;
		var won = false, claimed = false, winEnd = 0, rt = 0;
		var parts = [], glit = [], gRun = false, gPrev = 0;

		/* ---- image : recadrage « cover » + duotone ---- */
		function fit() {
			var r = root.getBoundingClientRect();
			dpr = Math.min( window.devicePixelRatio || 1, 2 );
			W = Math.round( r.width * dpr ); H = Math.round( r.height * dpr );
			cv.width = mk.width = W; cv.height = mk.height = H;
			if ( gc ) { gc.width = W; gc.height = H; }
			var iw = img.naturalWidth, ih = img.naturalHeight;
			if ( ! iw ) return;
			var s = Math.max( W / iw, H / ih ), sw = W / s, sh = H / s;
			/* Point focal de la Bannière (object-position en %). */
			var op = ( getComputedStyle( img ).objectPosition || '50% 50%' ).split( ' ' );
			var fx = parseFloat( op[ 0 ] ), fy = parseFloat( op[ 1 ] );
			fx = isNaN( fx ) ? 0.5 : fx / 100; fy = isNaN( fy ) ? 0.5 : fy / 100;
			crop = [ ( iw - sw ) * fx, ( ih - sh ) * fy, sw, sh ];
		}

		function buildDuo() {
			var iw = img.naturalWidth, ih = img.naturalHeight;
			if ( ! iw ) return;
			var c = document.createElement( 'canvas' ); c.width = iw; c.height = ih;
			var g = c.getContext( '2d', { willReadFrequently: true } ), d;
			g.drawImage( img, 0, 0 );
			try { d = g.getImageData( 0, 0, iw, ih ); } catch ( e ) { src = img; return; } // image d'un autre domaine : pas de duotone
			var stops = [ [ 0, [ 14, 14, 14 ] ], [ 0.55, mix( [ 14, 14, 14 ], GOLD, 0.77 ) ], [ 0.8, GOLD ], [ 1, mix( GOLD, [ 255, 255, 255 ], 0.65 ) ] ];
			var lut = [], v, i;
			for ( v = 0; v < 256; v++ ) {
				var t = v / 255; i = 0;
				while ( t > stops[ i + 1 ][ 0 ] ) i++;
				lut.push( mix( stops[ i ][ 1 ], stops[ i + 1 ][ 1 ], ( t - stops[ i ][ 0 ] ) / ( stops[ i + 1 ][ 0 ] - stops[ i ][ 0 ] ) ) );
			}
			var px = d.data, chroma = 0, n = 0;
			for ( i = 0; i < px.length; i += 4 ) {
				var r = px[ i ], gg = px[ i + 1 ], b = px[ i + 2 ];
				if ( ! ( i % 64 ) ) { chroma += Math.max( r, gg, b ) - Math.min( r, gg, b ); n++; }
				var L = lut[ Math.round( 0.2126 * r + 0.7152 * gg + 0.0722 * b ) ];
				px[ i ] = L[ 0 ]; px[ i + 1 ] = L[ 1 ]; px[ i + 2 ] = L[ 2 ];
			}
			g.putImageData( d, 0, 0 );
			duo = c; gray = n ? chroma / n < 10 : false;
			src = ( o.reveal === 'duo' || ( o.reveal === 'auto' && gray ) ) ? duo : img;
		}

		/* ---- grattage ---- */
		function scratch( x0, y0, x1, y1 ) {
			var w = o.size * dpr * 0.32, dx = x1 - x0, dy = y1 - y0, len = Math.hypot( dx, dy ) || 1,
				nx = -dy / len, ny = dx / len, k;
			m.save(); m.strokeStyle = m.fillStyle = '#000'; m.lineCap = 'round';
			m.globalAlpha = 1; m.lineWidth = w * 0.7;
			m.beginPath(); m.moveTo( x0, y0 ); m.lineTo( x1, y1 ); m.stroke();
			m.lineCap = 'butt';
			for ( k = 0; k < 9; k++ ) {
				var off = ( Math.random() < 0.5 ? -1 : 1 ) * w * ( 0.33 + Math.random() * 0.25 );
				m.setLineDash( [ 2 + Math.random() * 10 * dpr, 1 + Math.random() * 6 * dpr ] );
				m.lineWidth = ( 0.6 + Math.random() * 2.2 ) * dpr; m.globalAlpha = 0.5 + Math.random() * 0.5;
				m.beginPath(); m.moveTo( x0 + nx * off, y0 + ny * off ); m.lineTo( x1 + nx * off, y1 + ny * off ); m.stroke();
			}
			m.setLineDash( [] );
			for ( k = 0; k < 6; k++ ) {
				var t = Math.random(), o2 = ( Math.random() - 0.5 ) * w * 1.3;
				m.globalAlpha = 0.6; m.beginPath();
				m.arc( x0 + dx * t + nx * o2, y0 + dy * t + ny * o2, ( 0.4 + Math.random() * 1.4 ) * dpr, 0, Math.PI * 2 ); m.fill();
			}
			m.restore();
			var f = Math.min( 6, 1 + len / ( 8 * dpr ) ) * ( o.flakes / 7 );
			for ( k = 0; k < f; k++ ) {
				parts.push( {
					x: x1 + nx * ( Math.random() - 0.5 ) * w, y: y1 + ny * ( Math.random() - 0.5 ) * w,
					vx: ( Math.random() - 0.5 ) * 120 * dpr + dx * 2, vy: -Math.random() * 160 * dpr,
					r: ( 1.2 + Math.random() * 2.6 ) * dpr, a: Math.random() * 6.3, va: ( Math.random() - 0.5 ) * 14,
					life: 1.4, c: Math.random() < 0.3 ? GOLDCSS : '#b9b6ae'
				} );
			}
			lastMove = performance.now(); start(); schedule();
		}

		var covC = document.createElement( 'canvas' ); covC.width = 80; covC.height = 50;
		var covG = covC.getContext( '2d', { willReadFrequently: true } );
		function coverage() {
			covG.clearRect( 0, 0, 80, 50 ); covG.drawImage( mk, 0, 0, 80, 50 );
			var d = covG.getImageData( 0, 0, 80, 50 ).data, n = 0;
			for ( var i = 3; i < d.length; i += 4 ) if ( d[ i ] > 120 ) n++;
			return n / 40;
		}

		/* ---- effacement / gain ---- */
		function fadeMask( done ) {
			var t0 = performance.now(), dur = o.fade * 1000, a = 1 - Math.pow( 0.02, 1 / ( o.fade * 60 ) );
			( function go() {
				var k = Math.min( ( performance.now() - t0 ) / dur, 1 );
				m.save(); m.globalCompositeOperation = 'destination-out'; m.globalAlpha = a; m.fillRect( 0, 0, W, H ); m.restore();
				lastMove = performance.now(); start();
				if ( k < 1 ) requestAnimationFrame( go );
				else { m.clearRect( 0, 0, W, H ); last = null; start(); if ( done ) done(); }
			} )();
		}
		function schedule() { clearTimeout( rt ); rt = setTimeout( function () { if ( ! won ) fadeMask(); }, o.reset * 1000 ); }
		function win() {
			if ( won || claimed || ! prize ) return;
			won = claimed = true; clearTimeout( rt );
			prize.classList.add( 'is-on' );
			if ( o.glitter ) burst();
			fadeMask( function () { won = false; winEnd = performance.now(); } );
		}

		/* ---- paillettes ---- */
		var GC = [ GOLDCSS, 'rgb(' + mix( GOLD, [ 255, 255, 255 ], 0.4 ).map( Math.round ).join( ',' ) + ')', 'rgb(' + mix( GOLD, [ 255, 255, 255 ], 0.75 ).map( Math.round ).join( ',' ) + ')', 'rgb(' + mix( GOLD, [ 0, 0, 0 ], 0.15 ).map( Math.round ).join( ',' ) + ')', '#ffffff' ];
		function burst() {
			if ( ! gx ) return;
			var hr = root.getBoundingClientRect(), pr = prize.getBoundingClientRect();
			var cx = ( pr.left - hr.left + pr.width / 2 ) * dpr, cy = ( pr.top - hr.top + pr.height / 2 ) * dpr;
			for ( var i = 0; i < 220; i++ ) {
				var a = Math.random() * Math.PI * 2, v = ( 250 + Math.random() * 900 ) * dpr, life = 1.4 + Math.random() * 1.4;
				glit.push( {
					x: cx + ( Math.random() - 0.5 ) * pr.width * dpr * 0.6, y: cy + ( Math.random() - 0.5 ) * pr.height * dpr * 0.5,
					vx: Math.cos( a ) * v, vy: Math.sin( a ) * v - 300 * dpr, s: ( 1.5 + Math.random() * 3.5 ) * dpr,
					r: Math.random() * 6.3, vr: ( Math.random() - 0.5 ) * 16, life: life, max: life, ph: Math.random() * 6.3,
					c: GC[ Math.floor( Math.random() * GC.length ) ], star: Math.random() < 0.15
				} );
			}
			if ( ! gRun ) { gRun = true; gPrev = 0; requestAnimationFrame( gDraw ); }
		}
		function gDraw( t ) {
			var dt = Math.min( ( t - ( gPrev || t ) ) / 1000, 0.05 ); gPrev = t;
			gx.clearRect( 0, 0, gc.width, gc.height );
			for ( var i = glit.length - 1; i >= 0; i-- ) {
				var p = glit[ i ];
				p.vx *= 0.985; p.vy = p.vy * 0.985 + 900 * dpr * dt; p.x += p.vx * dt; p.y += p.vy * dt; p.r += p.vr * dt; p.life -= dt;
				if ( p.life <= 0 ) { glit.splice( i, 1 ); continue; }
				gx.globalAlpha = Math.min( 1, p.life / p.max * 2 ) * ( 0.55 + 0.45 * Math.sin( t / 70 + p.ph ) );
				gx.fillStyle = gx.strokeStyle = p.c;
				gx.save(); gx.translate( p.x, p.y ); gx.rotate( p.r );
				if ( p.star ) {
					gx.lineWidth = 0.8 * dpr; gx.beginPath();
					gx.moveTo( -p.s * 2, 0 ); gx.lineTo( p.s * 2, 0 ); gx.moveTo( 0, -p.s * 2 ); gx.lineTo( 0, p.s * 2 ); gx.stroke();
					gx.fillRect( -p.s * 0.4, -p.s * 0.4, p.s * 0.8, p.s * 0.8 );
				} else {
					gx.fillRect( -p.s / 2, -p.s / 3, p.s, p.s * 0.66 * Math.abs( Math.cos( p.r * 1.7 ) ) + 0.5 );
				}
				gx.restore();
			}
			gx.globalAlpha = 1;
			if ( glit.length ) requestAnimationFrame( gDraw ); else gRun = false;
		}

		/* ---- boucle de rendu (s'arrête quand rien ne bouge) ---- */
		function draw( now ) {
			var dt = Math.min( ( now - ( prev || now ) ) / 1000, 0.05 ), g = 2600 * dpr, i, p; prev = now;
			for ( i = parts.length - 1; i >= 0; i-- ) {
				p = parts[ i ];
				p.vy += g * dt * 0.45; p.vx *= 0.97; p.x += p.vx * dt; p.y += p.vy * dt; p.a += p.va * dt; p.life -= dt;
				if ( p.life <= 0 || p.y > H + 10 ) parts.splice( i, 1 );
			}
			ctx.globalCompositeOperation = 'source-over'; ctx.clearRect( 0, 0, W, H );
			if ( crop ) {
				ctx.drawImage( mk, 0, 0 );
				ctx.globalCompositeOperation = 'source-in';
				ctx.drawImage( src, crop[ 0 ], crop[ 1 ], crop[ 2 ], crop[ 3 ], 0, 0, W, H );
				ctx.globalCompositeOperation = 'source-over';
			}
			for ( i = 0; i < parts.length; i++ ) {
				p = parts[ i ];
				ctx.save(); ctx.globalAlpha = Math.min( 1, p.life * 1.5 ); ctx.fillStyle = p.c;
				ctx.translate( p.x, p.y ); ctx.rotate( p.a ); ctx.fillRect( -p.r, -p.r * 0.45, p.r * 2, p.r * 0.9 ); ctx.restore();
			}
			if ( parts.length || performance.now() - lastMove < 150 ) requestAnimationFrame( draw );
			else { running = false; prev = 0; }
		}
		function start() { if ( ! running ) { running = true; prev = 0; requestAnimationFrame( draw ); } }

		/* ---- pointeur ---- */
		function pos( e ) { var r = cv.getBoundingClientRect(); return [ ( e.clientX - r.left ) * dpr, ( e.clientY - r.top ) * dpr ]; }
		function move( e ) {
			if ( e.target.closest && e.target.closest( 'a,button,input,select,textarea,.srh__prize' ) ) { last = null; return; }
			var q = pos( e ), now = performance.now();
			if ( won || now - winEnd < 1500 ) { last = { x: q[ 0 ], y: q[ 1 ] }; return; }
			if ( last && Math.hypot( q[ 0 ] - last.x, q[ 1 ] - last.y ) > 1.5 * dpr ) scratch( last.x, last.y, q[ 0 ], q[ 1 ] );
			last = { x: q[ 0 ], y: q[ 1 ] };
			if ( prize && ! claimed && now - lastCov > 250 ) { lastCov = now; if ( coverage() >= o.win ) win(); }
		}
		root.addEventListener( 'pointermove', move );
		root.addEventListener( 'pointerdown', function ( e ) { var q = pos( e ); last = { x: q[ 0 ], y: q[ 1 ] }; } );
		root.addEventListener( 'pointerleave', function () { last = null; } );
		root.addEventListener( 'pointercancel', function () { last = null; } );

		/* ---- démarrage ---- */
		var ro = new ResizeObserver( function () { fit(); start(); } );
		function boot() { buildDuo(); fit(); ro.observe( root ); }
		if ( img.complete && img.naturalWidth ) boot(); else img.addEventListener( 'load', boot, { once: true } );
		img.addEventListener( 'load', function () { buildDuo(); fit(); start(); } ); // srcset : nouvelle taille chargée
	}

	function all() { document.querySelectorAll( '.srh[data-srh]' ).forEach( init ); }
	if ( document.readyState === 'loading' ) document.addEventListener( 'DOMContentLoaded', all ); else all();
} )();
