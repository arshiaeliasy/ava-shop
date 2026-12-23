<?php
/**
 * بارگذاری فایل‌های CSS و JS.
 *
 * @package Ava_Shop
 */

defined( 'ABSPATH' ) || exit;

/**
 * نسخه فایل بر اساس زمان تغییر، برای شکستن کش مرورگر.
 *
 * @param string $relative_path مسیر نسبی فایل داخل قالب.
 * @return string
 */
function ava_shop_asset_version( $relative_path ) {
	$file = AVA_SHOP_DIR . '/' . ltrim( $relative_path, '/' );

	return file_exists( $file ) ? (string) filemtime( $file ) : AVA_SHOP_VERSION;
}

/**
 * فایل‌های استایل و اسکریپت.
 */
function ava_shop_enqueue_assets() {
	// استایل هدر قالب (style.css) — وردپرس وجود آن را الزامی می‌داند.
	wp_enqueue_style( 'ava-shop', get_stylesheet_uri(), array(), AVA_SHOP_VERSION );

	// استایل اصلی.
	wp_enqueue_style(
		'ava-shop-theme',
		AVA_SHOP_URI . '/assets/css/theme.css',
		array( 'ava-shop' ),
		ava_shop_asset_version( 'assets/css/theme.css' )
	);

	// ووکامرس در صورت فعال بودن. وابستگی به استایل‌های خود ووکامرس
	// تضمین می‌کند استایل ما بعد از آن‌ها بارگذاری شود.
	if ( class_exists( 'WooCommerce' ) ) {
		$woo_deps = array( 'ava-shop-theme' );
		foreach ( array( 'woocommerce-layout', 'woocommerce-smallscreen', 'woocommerce-general' ) as $handle ) {
			if ( wp_style_is( $handle, 'registered' ) ) {
				$woo_deps[] = $handle;
			}
		}

		wp_enqueue_style(
			'ava-shop-woocommerce',
			AVA_SHOP_URI . '/assets/css/woocommerce.css',
			$woo_deps,
			ava_shop_asset_version( 'assets/css/woocommerce.css' )
		);
	}

	// توجه: rtl.css را دستی بارگذاری نمی‌کنیم. وردپرس در سایت‌های
	// راست‌به‌چپ خودش فایل rtl.css قالب را از طریق locale_stylesheet()
	// در wp_head 출력 می‌کند؛ بارگذاری دوباره فقط یک درخواست تکراری است.
	// استایل اصلی هم با ویژگی‌های منطقی CSS نوشته شده و در هر دو جهت درست است.

	wp_enqueue_script(
		'ava-shop',
		AVA_SHOP_URI . '/assets/js/theme.js',
		array(),
		ava_shop_asset_version( 'assets/js/theme.js' ),
		true
	);

	wp_localize_script(
		'ava-shop',
		'avaShop',
		array(
			'menuLabel'    => __( 'منو', 'ava-shop' ),
			'closeLabel'   => __( 'بستن', 'ava-shop' ),
			'searchLabel'  => __( 'جست‌وجو', 'ava-shop' ),
			'copiedLabel'  => __( 'کپی شد', 'ava-shop' ),
			'isRtl'        => is_rtl(),
		)
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'ava_shop_enqueue_assets', 20 );

/**
 * متغیرهای رنگ و تنظیمات ظاهری به‌صورت CSS سفارشی.
 *
 * از این روش استفاده می‌کنیم تا کاربر بتواند رنگ سایت را از
 * «نمایش ← سازگارسازی» تغییر دهد بدون نیاز به کامپایل مجدد CSS.
 */
function ava_shop_custom_properties() {
	$accent = get_theme_mod( 'ava_shop_accent_color', '#2563eb' );
	$rgb    = ava_shop_hex_to_rgb( $accent );

	$accent_dark = sprintf(
		'rgb(%d, %d, %d)',
		max( 0, (int) round( $rgb[0] * 0.78 ) ),
		max( 0, (int) round( $rgb[1] * 0.78 ) ),
		max( 0, (int) round( $rgb[2] * 0.78 ) )
	);

	$css = sprintf(
		':root{--ava-accent:%1$s;--ava-accent-rgb:%2$d, %3$d, %4$d;--ava-accent-soft:rgba(%2$d, %3$d, %4$d, .10);--ava-accent-dark:%5$s;}',
		esc_attr( $accent ),
		(int) $rgb[0],
		(int) $rgb[1],
		(int) $rgb[2],
		esc_attr( $accent_dark )
	);

	wp_add_inline_style( 'ava-shop-theme', $css );
}
add_action( 'wp_enqueue_scripts', 'ava_shop_custom_properties', 20 );

/**
 * پیش‌بارگذاری فونت وزیرمتن برای جلوگیری از پرش متن (FOUT).
 */
function ava_shop_preload_font() {
	$font = AVA_SHOP_URI . '/assets/fonts/Vazirmatn-Variable.woff2';
	printf(
		'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
		esc_url( $font )
	);
}
add_action( 'wp_head', 'ava_shop_preload_font', 1 );
