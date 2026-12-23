/**
 * Ava Shop — اسکریپت قالب.
 *
 * بدون هیچ وابستگی خارجی نوشته شده است (بدون jQuery) تا سرعت بارگذاری
 * سایت حفظ شود. همه بخش‌ها به‌صورت تدریجی (progressive enhancement)
 * کار می‌کنند: اگر جاوااسکریپت اجرا نشود، سایت همچنان قابل استفاده است.
 *
 * @package Ava_Shop
 */
( function () {
	'use strict';

	var config = window.avaShop || {};

	/* ------------------------------------------------------------------
	 * ۱. منوی موبایل
	 * --------------------------------------------------------------- */
	function initNav() {
		var toggle = document.querySelector( '[data-ava-nav-toggle]' );
		var nav = document.querySelector( '.ava-nav' );

		if ( ! toggle || ! nav ) {
			return;
		}

		function closeNav() {
			nav.classList.remove( 'is-open' );
			document.body.classList.remove( 'ava-nav-open' );
			toggle.setAttribute( 'aria-expanded', 'false' );
		}

		toggle.addEventListener( 'click', function () {
			var isOpen = nav.classList.toggle( 'is-open' );
			document.body.classList.toggle( 'ava-nav-open', isOpen );
			toggle.setAttribute( 'aria-expanded', isOpen ? 'true' : 'false' );
		} );

		// بستن با کلید Escape.
		document.addEventListener( 'keydown', function ( event ) {
			if ( 'Escape' === event.key ) {
				closeNav();
			}
		} );

		// بستن با کلیک روی پس‌زمینه تیره.
		document.addEventListener( 'click', function ( event ) {
			if ( ! document.body.classList.contains( 'ava-nav-open' ) ) {
				return;
			}
			if ( nav.contains( event.target ) || toggle.contains( event.target ) ) {
				return;
			}
			closeNav();
		} );

		// بستن هنگام تغییر اندازه به حالت دسکتاپ.
		window.addEventListener( 'resize', function () {
			if ( window.innerWidth > 999 ) {
				closeNav();
			}
		} );

		// زیرمنوها در موبایل با لمس باز می‌شوند.
		nav.querySelectorAll( '.menu-item-has-children > a' ).forEach( function ( link ) {
			link.addEventListener( 'click', function ( event ) {
				if ( window.innerWidth > 999 ) {
					return;
				}
				var parent = link.parentElement;
				if ( ! parent.classList.contains( 'is-open' ) ) {
					event.preventDefault();
					parent.classList.add( 'is-open' );
					link.setAttribute( 'aria-expanded', 'true' );
				}
			} );
		} );
	}

	/* ------------------------------------------------------------------
	 * ۲. پنل جست‌وجو در هدر
	 * --------------------------------------------------------------- */
	function initSearch() {
		var toggle = document.querySelector( '[data-ava-search-toggle]' );
		var panel = document.querySelector( '[data-ava-search]' );

		if ( ! toggle || ! panel ) {
			return;
		}

		toggle.addEventListener( 'click', function () {
			var isHidden = panel.hasAttribute( 'hidden' );

			if ( isHidden ) {
				panel.removeAttribute( 'hidden' );
				toggle.setAttribute( 'aria-expanded', 'true' );

				var field = panel.querySelector( 'input[type="search"]' );
				if ( field ) {
					field.focus();
				}
			} else {
				panel.setAttribute( 'hidden', '' );
				toggle.setAttribute( 'aria-expanded', 'false' );
			}
		} );
	}

	/* ------------------------------------------------------------------
	 * ۳. کلاس اسکرول هدر
	 * --------------------------------------------------------------- */
	function initHeaderScroll() {
		var header = document.querySelector( '.ava-site-header' );

		if ( ! header ) {
			return;
		}

		var update = function () {
			document.body.classList.toggle( 'ava-scrolled', window.scrollY > 24 );
		};

		update();
		window.addEventListener( 'scroll', update, { passive: true } );
	}

	/* ------------------------------------------------------------------
	 * ۴. دکمه‌های کم/زیاد کردن تعداد در صفحه محصول
	 * --------------------------------------------------------------- */
	function initQuantityButtons() {
		var quantities = document.querySelectorAll( '.woocommerce .quantity input.qty' );

		quantities.forEach( function ( input ) {
			if ( input.dataset.avaEnhanced ) {
				return;
			}
			input.dataset.avaEnhanced = '1';

			var minus = document.createElement( 'button' );
			minus.type = 'button';
			minus.className = 'ava-qty ava-qty--minus';
			minus.innerHTML = '&minus;';
			minus.setAttribute( 'aria-label', 'کاهش تعداد' );

			var plus = document.createElement( 'button' );
			plus.type = 'button';
			plus.className = 'ava-qty ava-qty--plus';
			plus.innerHTML = '+';
			plus.setAttribute( 'aria-label', 'افزایش تعداد' );

			minus.addEventListener( 'click', function () {
				var step = parseFloat( input.step ) || 1;
				var min = parseFloat( input.min ) || 1;
				var value = parseFloat( input.value ) || min;

				input.value = Math.max( min, value - step );
				input.dispatchEvent( new Event( 'change', { bubbles: true } ) );
			} );

			plus.addEventListener( 'click', function () {
				var step = parseFloat( input.step ) || 1;
				var max = parseFloat( input.max ) || Infinity;
				var value = parseFloat( input.value ) || 1;

				input.value = Math.min( max, value + step );
				input.dispatchEvent( new Event( 'change', { bubbles: true } ) );
			} );

			input.parentNode.insertBefore( minus, input );
			input.parentNode.appendChild( plus );
		} );
	}

	/* ------------------------------------------------------------------
	 * ۵. دکمه بازگشت به بالا
	 * --------------------------------------------------------------- */
	function initBackToTop() {
		var button = document.createElement( 'button' );
		button.type = 'button';
		button.className = 'ava-to-top';
		button.setAttribute( 'aria-label', 'بازگشت به بالای صفحه' );
		button.innerHTML = '↑';
		button.hidden = true;
		document.body.appendChild( button );

		var style = document.createElement( 'style' );
		style.textContent =
			'.ava-to-top{position:fixed;inset-block-end:1.25rem;inset-inline-end:1.25rem;width:46px;height:46px;' +
			'border:0;border-radius:50%;background:var(--ava-accent,#2563eb);color:#fff;font-size:1.15rem;' +
			'cursor:pointer;box-shadow:0 8px 24px rgba(16,24,40,.18);z-index:90;transition:opacity .2s ease}' +
			'.ava-to-top:hover{background:var(--ava-ink,#14161a)}';
		document.head.appendChild( style );

		button.addEventListener( 'click', function () {
			window.scrollTo( { top: 0, behavior: 'smooth' } );
		} );

		var update = function () {
			button.hidden = window.scrollY < 500;
		};

		update();
		window.addEventListener( 'scroll', update, { passive: true } );
	}

	/* ------------------------------------------------------------------
	 * راه‌اندازی
	 * --------------------------------------------------------------- */
	function init() {
		initNav();
		initSearch();
		initHeaderScroll();
		initQuantityButtons();
		initBackToTop();
	}

	if ( 'loading' === document.readyState ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}

	// پس از افزودن محصول به سبد با ایجکس، دکمه‌های تعداد را دوباره بساز.
	// ووکامرس این رویدادها را با jQuery منتشر می‌کند؛ شنونده‌های
	// addEventListener رویدادهای jQuery را دریافت نمی‌کنند.
	if ( window.jQuery ) {
		window.jQuery( document.body ).on(
			'updated_wc_div updated_cart_totals wc_fragments_refreshed',
			initQuantityButtons
		);
	}
} )();
