/**
 * Ava Shop — المان‌های سه‌بعدی.
 *
 * سه بخش مستقل و تدریجی:
 *   ۱) ویترین حلقه‌ای: چرخش با کشیدن، دکمه‌ها، چرخش خودکار و صفحه‌کلید.
 *   ۲) کارت‌های چرخان: چرخش ملایم کارت با حرکت نشانگر.
 *   ۳) مکث هوشمند: هر انیمیشنی که در دید نباشد متوقف می‌شود.
 *
 * اگر کاربر «کاهش حرکت» را ترجیح دهد یا مرورگر از CSS 3D پشتیبانی نکند،
 * هیچ‌کدام از این‌ها فعال نمی‌شود و چیدمان سادهٔ CSS باقی می‌ماند.
 *
 * @package Ava_Shop
 */
( function () {
	'use strict';

	var reduceQuery = window.matchMedia ? window.matchMedia( '(prefers-reduced-motion: reduce)' ) : null;

	function prefersReducedMotion() {
		return !! ( reduceQuery && reduceQuery.matches );
	}

	function supports3d() {
		if ( ! window.CSS || ! window.CSS.supports ) {
			return true;
		}

		return (
			window.CSS.supports( 'transform-style', 'preserve-3d' ) &&
			window.CSS.supports( 'perspective', '1000px' )
		);
	}

	function clamp( value, min, max ) {
		return Math.min( max, Math.max( min, value ) );
	}

	/* ---------------------------------------------------------------
	   ویترین حلقه‌ای
	   --------------------------------------------------------------- */
	function initShowcase( root ) {
		var stage = root.querySelector( '[data-ava-showcase-stage]' );
		var ring = root.querySelector( '[data-ava-showcase-ring]' );
		var prev = root.querySelector( '[data-ava-showcase-prev]' );
		var next = root.querySelector( '[data-ava-showcase-next]' );
		var toggle = root.querySelector( '[data-ava-showcase-toggle]' );
		var hint = root.querySelector( '[data-ava-showcase-hint]' );

		if ( ! stage || ! ring ) {
			return;
		}

		var items = Array.prototype.slice.call( ring.querySelectorAll( '[data-ava-showcase-item]' ) );
		var total = items.length;

		if ( total < 3 ) {
			root.classList.add( 'ava-showcase--flat' );
			return;
		}

		var step = 360 / total;
		var angle = 0;
		var target = 0;
		var current = 0;
		var index = 0;
		var autoplay = true;
		var dragging = false;
		var pointerId = null;
		var dragStartX = 0;
		var dragStartAngle = 0;
		var frame = null;
		var last = 0;
		var visible = true;
		var lastInteraction = 0;
		var IDLE_MS = 4200;

		root.classList.add( 'ava-showcase--ready' );

		function measure() {
			var width = items[ 0 ].offsetWidth || 240;
			var chord = 2 * Math.sin( Math.PI / total );
			var radius = clamp( ( width * 1.12 ) / chord, width * 0.9, 460 );

			ring.style.setProperty( '--ava-3d-radius', Math.round( radius ) + 'px' );
			ring.style.setProperty( '--ava-3d-item-w', width + 'px' );
		}

		function render() {
			ring.style.setProperty( '--ava-3d-angle', current.toFixed( 2 ) + 'deg' );

			items.forEach( function ( item, i ) {
				var diff = ( ( i * step + current ) % 360 + 540 ) % 360 - 180;
				var off = Math.abs( diff ) / 180;
				var face = 1 - Math.min( 1, off * 1.35 );

				item.style.setProperty( '--ava-3d-fade', clamp( 1 - off * 0.55, 0.18, 1 ).toFixed( 3 ) );
				item.style.setProperty( '--ava-3d-shade', clamp( 1 - off * 0.28, 0.62, 1 ).toFixed( 3 ) );
				item.setAttribute( 'data-ava-3d-active', face > 0.86 ? '1' : '0' );
				item.setAttribute( 'aria-hidden', face < 0.12 ? 'true' : 'false' );
			} );
		}

		function tick( now ) {
			if ( ! last ) {
				last = now;
			}

			var dt = Math.min( 64, now - last );
			last = now;

			if ( autoplay && ! dragging && now - lastInteraction > IDLE_MS ) {
				target -= ( step / 4200 ) * dt;
			}

			current += ( target - current ) * Math.min( 1, dt / 170 );

			if ( Math.abs( target - current ) < 0.01 ) {
				current = target;
			}

			render();
			frame = window.requestAnimationFrame( tick );
		}

		function start() {
			if ( frame === null && visible && ! prefersReducedMotion() ) {
				last = 0;
				frame = window.requestAnimationFrame( tick );
			}
		}

		function stop() {
			if ( frame !== null ) {
				window.cancelAnimationFrame( frame );
				frame = null;
			}
		}

		function noteInteraction() {
			lastInteraction = window.performance && window.performance.now
				? window.performance.now()
				: Date.now();
		}

		function snapTo( value ) {
			target = value;
			index = ( ( Math.round( -value / step ) % total ) + total ) % total;
		}

		function goTo( i ) {
			snapTo( -i * step );
			noteInteraction();
		}

		function move( dir ) {
			var next = ( ( index + dir ) % total + total ) % total;
			snapTo( -next * step );
			noteInteraction();
		}

		/* کشیدن */
		stage.addEventListener( 'pointerdown', function ( event ) {
			if ( event.pointerType === 'mouse' && event.button !== 0 ) {
				return;
			}

			dragging = true;
			pointerId = event.pointerId;
			dragStartX = event.clientX;
			dragStartAngle = current;

			if ( stage.setPointerCapture ) {
				try {
					stage.setPointerCapture( pointerId );
				} catch ( e ) {
					/* بی‌اهمیت */
				}
			}
		} );

		stage.addEventListener( 'pointermove', function ( event ) {
			if ( ! dragging || event.pointerId !== pointerId ) {
				return;
			}

			var dx = event.clientX - dragStartX;
			current = dragStartAngle + dx * 0.32;
			target = current;
			noteInteraction();
			render();
		} );

		function endDrag( event ) {
			if ( ! dragging || ( event && event.pointerId !== pointerId ) ) {
				return;
			}

			dragging = false;
			pointerId = null;
			snapTo( Math.round( current / step ) * step );
		}

		stage.addEventListener( 'pointerup', endDrag );
		stage.addEventListener( 'pointercancel', endDrag );
		stage.addEventListener( 'pointerleave', endDrag );

		/* دکمه‌ها */
		if ( prev ) {
			prev.addEventListener( 'click', function () {
				move( -1 );
			} );
		}

		if ( next ) {
			next.addEventListener( 'click', function () {
				move( 1 );
			} );
		}

		if ( toggle ) {
			toggle.addEventListener( 'click', function () {
				autoplay = ! autoplay;
				toggle.setAttribute( 'aria-pressed', autoplay ? 'true' : 'false' );
				noteInteraction();
			} );
		}

		/* صفحه‌کلید */
		root.addEventListener( 'keydown', function ( event ) {
			if ( event.key === 'ArrowRight' ) {
				move( -1 );
				event.preventDefault();
			} else if ( event.key === 'ArrowLeft' ) {
				move( 1 );
				event.preventDefault();
			}
		} );

		/* چرخ ماوس به‌صورت افقی */
		var wheelLock = 0;
		root.addEventListener(
			'wheel',
			function ( event ) {
				if ( Math.abs( event.deltaX ) < Math.abs( event.deltaY ) ) {
					return;
				}

				var now = Date.now();
				if ( now - wheelLock < 320 ) {
					return;
				}

				wheelLock = now;
				move( event.deltaX > 0 ? 1 : -1 );
			},
			{ passive: true }
		);

		/* توقف وقتی در دید نیست */
		if ( 'IntersectionObserver' in window ) {
			new window.IntersectionObserver(
				function ( entries ) {
					visible = entries[ 0 ].isIntersecting;
					if ( visible ) {
						start();
					} else {
						stop();
					}
				},
				{ threshold: 0.05 }
			).observe( root );
		}

		var resizeTimer = null;
		window.addEventListener( 'resize', function () {
			window.clearTimeout( resizeTimer );
			resizeTimer = window.setTimeout( measure, 150 );
		} );

		if ( reduceQuery ) {
			var onChange = function () {
				if ( prefersReducedMotion() ) {
					stop();
					render();
				} else {
					start();
				}
			};

			if ( reduceQuery.addEventListener ) {
				reduceQuery.addEventListener( 'change', onChange );
			} else if ( reduceQuery.addListener ) {
				reduceQuery.addListener( onChange );
			}
		}

		if ( hint ) {
			stage.addEventListener( 'pointerdown', function () {
				hint.style.display = 'none';
			} );
		}

		noteInteraction();
		measure();
		render();
		objects.push( { type: 'showcase', start: start, stop: stop } );
		start();
	}

	/* ---------------------------------------------------------------
	   کارت‌های چرخان
	   --------------------------------------------------------------- */
	function initTilt( element ) {
		if ( element.classList.contains( 'ava-tilt' ) ) {
			return;
		}

		var max = parseFloat( element.getAttribute( 'data-ava-tilt' ) ) || 7;
		var active = false;

		element.classList.add( 'ava-tilt' );

		function move( event ) {
			var rect = element.getBoundingClientRect();
			if ( ! rect.width || ! rect.height ) {
				return;
			}

			var px = ( event.clientX - rect.left ) / rect.width;
			var py = ( event.clientY - rect.top ) / rect.height;

			element.style.setProperty( '--ava-tilt-x', ( ( px - 0.5 ) * 2 * max ).toFixed( 2 ) + 'deg' );
			element.style.setProperty( '--ava-tilt-y', ( ( 0.5 - py ) * 2 * max ).toFixed( 2 ) + 'deg' );

			if ( ! active ) {
				active = true;
				element.classList.add( 'ava-tilt--active' );
			}
		}

		function reset() {
			active = false;
			element.classList.remove( 'ava-tilt--active' );
			element.style.setProperty( '--ava-tilt-x', '0deg' );
			element.style.setProperty( '--ava-tilt-y', '0deg' );
		}

		element.addEventListener( 'pointermove', move );
		element.addEventListener( 'pointerleave', reset );
		element.addEventListener( 'pointercancel', reset );
		element.addEventListener( 'blur', reset );
	}

	var objects = [];

	function initTilts() {
		var selector = '[data-ava-tilt], .ava-product-card, .ava-category-card, .ava-hero__media';

		Array.prototype.slice.call( document.querySelectorAll( selector ) ).forEach( function ( element ) {
			if ( element.closest( '.ava-showcase' ) ) {
				return;
			}

			initTilt( element );
		} );
	}

	/* ---------------------------------------------------------------
	   راه‌انداز
	   --------------------------------------------------------------- */
	function init() {
		if ( ! supports3d() || prefersReducedMotion() ) {
			return;
		}

		Array.prototype.slice
			.call( document.querySelectorAll( '[data-ava-showcase]' ) )
			.forEach( initShowcase );

		initTilts();
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}
} )();
