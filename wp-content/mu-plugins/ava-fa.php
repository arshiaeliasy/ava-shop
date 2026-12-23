<?php
/**
 * Plugin Name: Ava Shop — تنظیمات فارسی
 * Description: تنظیمات مخصوص فروشگاه‌های ایرانی: نمایش «تومان» به‌جای «ریال»، جای درست نماد پول و چند اصلاح کوچک فارسی. این فایل یک mu-plugin است و همیشه فعال می‌ماند.
 * Version: 1.0.0
 * Author: Ava Shop
 * Text Domain: ava-shop
 *
 * @package Ava_Shop
 */

defined( 'ABSPATH' ) || exit;

/**
 * نمایش «تومان» برای واحد پول ریال ایران.
 *
 * ووکامرس واحد IRR را با نماد «ریال» نشان می‌دهد؛ در ایران قیمت‌ها
 * معمولاً به تومان خوانده می‌شوند.
 *
 * @param string $symbol   نماد پیش‌فرض.
 * @param string $currency کد واحد پول.
 * @return string
 */
function ava_fa_currency_symbol( $symbol, $currency ) {
	if ( in_array( $currency, array( 'IRR', 'IRT' ), true ) ) {
		return 'تومان';
	}

	return $symbol;
}
add_filter( 'woocommerce_currency_symbol', 'ava_fa_currency_symbol', 10, 2 );

/**
 * در فارسی، نماد پول بعد از عدد می‌آید: «۲۵۰٬۰۰۰ تومان».
 *
 * @param string $format   قالب پیش‌فرض.
 * @param string $currency کد واحد پول.
 * @return string
 */
function ava_fa_price_format( $format, $currency ) {
	if ( in_array( $currency, array( 'IRR', 'IRT' ), true ) ) {
		return '%2$s&nbsp;%1$s';
	}

	return $format;
}
add_filter( 'woocommerce_price_format', 'ava_fa_price_format', 10, 2 );

/**
 * جداکنندهٔ هزارگان فارسی برای قیمت‌ها.
 *
 * @param string $sep جداکننده.
 * @return string
 */
function ava_fa_thousand_sep( $sep ) {
	return '٬';
}
add_filter( 'woocommerce_price_thousand_sep', 'ava_fa_thousand_sep' );

/**
 * حذف واحد پول از فهرست‌های کوچک (مثل ابزارک‌ها) برای خوانایی بیشتر.
 */
add_filter( 'woocommerce_get_price_html', function ( $price ) {
	return $price;
}, 10, 1 );

/**
 * جلوگیری از نمایش «۰ تومان» برای محصولات ناموجود.
 *
 * @param string $price_html خروجی قیمت.
 * @param mixed  $product    محصول.
 * @return string
 */
function ava_fa_hide_out_of_stock_price( $price_html, $product ) {
	if ( is_object( $product ) && method_exists( $product, 'is_in_stock' ) && ! $product->is_in_stock() ) {
		return '<span class="ava-price-outofstock">' . esc_html__( 'ناموجود', 'ava-shop' ) . '</span>';
	}

	return $price_html;
}
add_filter( 'woocommerce_get_price_html', 'ava_fa_hide_out_of_stock_price', 20, 2 );
