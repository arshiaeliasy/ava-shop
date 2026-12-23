/**
 * Ava Shop — پیش‌نمایش زنده در سازگارساز.
 *
 * @package Ava_Shop
 */
( function ( $ ) {
	'use strict';

	wp.customize( 'blogname', function ( value ) {
		value.bind( function ( to ) {
			document.querySelectorAll( '.ava-brand__name' ).forEach( function ( element ) {
				element.textContent = to;
			} );
		} );
	} );

	wp.customize( 'blogdescription', function ( value ) {
		value.bind( function ( to ) {
			document.querySelectorAll( '.ava-brand__tagline' ).forEach( function ( element ) {
				element.textContent = to;
			} );
		} );
	} );

	wp.customize( 'ava_shop_hero_title', function ( value ) {
		value.bind( function ( to ) {
			var element = document.querySelector( '.ava-hero__title' );
			if ( element ) {
				element.textContent = to;
			}
		} );
	} );

	wp.customize( 'ava_shop_hero_subtitle', function ( value ) {
		value.bind( function ( to ) {
			var element = document.querySelector( '.ava-hero__subtitle' );
			if ( element ) {
				element.textContent = to;
			}
		} );
	} );

	wp.customize( 'ava_shop_hero_badge', function ( value ) {
		value.bind( function ( to ) {
			var element = document.querySelector( '.ava-hero__badge' );
			if ( element ) {
				element.textContent = to;
			}
		} );
	} );
} )( jQuery );
