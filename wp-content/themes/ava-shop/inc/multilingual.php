<?php
/**
 * پشتیبانی دوزبانه (فارسی/انگلیسی).
 *
 * قالب به‌صورت پیش‌فرض دوزبانه است: همه رشته‌ها با text domain
 * «ava-shop» قابل ترجمه‌اند و فایل ترجمه فارسی همراه قالب است.
 * برای مدیریت محتوا به دو زبان، افزونه Polylang (رایگان) پیشنهاد می‌شود.
 * این فایل سازگاری با Polylang و WPML را اضافه می‌کند.
 *
 * @package Ava_Shop
 */

defined( 'ABSPATH' ) || exit;

/**
 * کد زبان جاری سایت.
 *
 * @return string کد دوحرفی زبان، مثلاً fa یا en.
 */
function ava_shop_current_language() {
	static $cached = null;

	if ( null !== $cached ) {
		return $cached;
	}

	$cached = 'fa';

	if ( function_exists( 'pll_current_language' ) ) {
		$language = pll_current_language( 'slug' );
		if ( $language ) {
			$cached = $language;

			return $cached;
		}
	}

	if ( defined( 'ICL_LANGUAGE_CODE' ) ) {
		$cached = (string) ICL_LANGUAGE_CODE;

		return $cached;
	}

	$locale = function_exists( 'determine_locale' ) ? determine_locale() : get_locale();
	$cached = 0 === strpos( (string) $locale, 'fa' ) ? 'fa' : substr( (string) $locale, 0, 2 );

	return $cached;
}

/**
 * آیا زبان جاری فارسی است؟
 *
 * @return bool
 */
function ava_shop_current_language_is_persian() {
	return in_array( ava_shop_current_language(), array( 'fa', 'fa_IR', 'persian' ), true );
}

/**
 * ترجمه رشته‌های ثبت‌شده (متن‌های سازگارساز) با Polylang.
 *
 * @param string $text متن اصلی.
 * @return string
 */
function ava_shop_t( $text ) {
	if ( '' === $text ) {
		return '';
	}

	if ( function_exists( 'pll__' ) ) {
		return pll__( $text );
	}

	return $text;
}

/**
 * ثبت متن‌های پویا برای ترجمه در Polylang.
 *
 * Polylang فقط رشته‌هایی را ترجمه می‌کند که در فهرست «Strings translations»
 * ثبت شده باشند؛ متن‌های واردشده در سازگارساز چنین وضعیتی دارند.
 *
 * @param string $name  نام گروه.
 * @param string $value مقدار.
 */
function ava_shop_register_dynamic_string( $name, $value ) {
	if ( '' === $value || ! function_exists( 'pll_register_string' ) ) {
		return;
	}

	pll_register_string( $name, $value, __( 'قالب آوا شاپ', 'ava-shop' ), false );
}

/**
 * ثبت خودکار متن‌های سازگارساز در Polylang.
 */
function ava_shop_register_customizer_strings() {
	static $done = false;

	if ( $done || ! function_exists( 'pll_register_string' ) ) {
		return;
	}
	$done = true;

	$map = array(
		'AVA Hero Badge'    => get_theme_mod( 'ava_shop_hero_badge' ),
		'AVA Hero Title'    => get_theme_mod( 'ava_shop_hero_title' ),
		'AVA Hero Subtitle' => get_theme_mod( 'ava_shop_hero_subtitle' ),
		'AVA Hero CTA'      => get_theme_mod( 'ava_shop_hero_cta_label' ),
		'AVA Hero CTA 2'    => get_theme_mod( 'ava_shop_hero_cta2_label' ),
		'AVA Address'       => get_theme_mod( 'ava_shop_address' ),
		'AVA Footer Note'   => get_theme_mod( 'ava_shop_footer_note' ),
	);

	foreach ( $map as $name => $value ) {
		ava_shop_register_dynamic_string( $name, (string) $value );
	}
}
add_action( 'init', 'ava_shop_register_customizer_strings', 20 );

/**
 * اعداد فارسی در قیمت‌های ووکامرس.
 *
 * @param string $price_html خروجی قیمت.
 * @param float  $price      مقدار قیمت.
 * @return string
 */
function ava_shop_persian_price( $price_html, $price ) { // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter
	if ( ! get_theme_mod( 'ava_shop_persian_digits', true ) || ! ava_shop_current_language_is_persian() ) {
		return $price_html;
	}

	return ava_shop_to_persian_digits( $price_html );
}
add_filter( 'wc_price', 'ava_shop_persian_price', 10, 2 );

/**
 * افزودن کلاس جهت متن به بدنه بر اساس زبان جاری.
 *
 * در سایت دوزبانه، زبان انگلیسی باید چپ‌به‌راست نمایش داده شود
 * حتی اگر زبان پیش‌فرض وردپرس فارسی باشد.
 *
 * @param array $classes کلاس‌ها.
 * @return array
 */
function ava_shop_language_direction_class( $classes ) {
	$classes[] = ava_shop_current_language_is_persian() ? 'ava-lang-fa' : 'ava-lang-en';

	return $classes;
}
add_filter( 'body_class', 'ava_shop_language_direction_class' );

/**
 * اطمینان از راست‌به‌چپ بودن جهت متن در نسخه فارسی.
 *
 * ⚠️ هشدار مهم برای توسعه‌دهندگان:
 * این تابع نباید به هوک `locale` وصل شود. `determine_locale()` در نهایت
 * `get_locale()` را صدا می‌زند و `get_locale()` خودش فیلتر `locale` را
 * اجرا می‌کند؛ نتیجه یک بازگشت بی‌پایان و خطای «حافظه تمام شد» است.
 * جهت صفحه در این قالب از طریق کلاس‌های body و فایل rtl.css مدیریت می‌شود
 * و Polylang/WPML لوکال هر زبان را خودشان تعیین می‌کنند.
 *
 * @return bool
 */
function ava_shop_is_rtl() {
	return ava_shop_current_language_is_persian();
}

/**
 * لینک زبان جایگزین برای صفحه جاری (SEO).
 *
 * Polylang و WPML این تگ را خودشان تولید می‌کنند؛ این تابع
 * فقط به‌عنوان پشتیبان برای حالت‌های دیگر است.
 */
function ava_shop_hreflang_fallback() {
	if ( function_exists( 'pll_the_languages' ) || defined( 'ICL_LANGUAGE_CODE' ) ) {
		return;
	}

	$languages = apply_filters( 'ava_shop_hreflang_languages', array() );
	if ( ! is_array( $languages ) || empty( $languages ) ) {
		return;
	}

	foreach ( $languages as $code => $url ) {
		printf(
			'<link rel="alternate" hreflang="%1$s" href="%2$s" />' . "\n",
			esc_attr( $code ),
			esc_url( $url )
		);
	}
}
add_action( 'wp_head', 'ava_shop_hreflang_fallback', 2 );
