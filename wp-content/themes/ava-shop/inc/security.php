<?php
/**
 * سخت‌سازی امنیتی سایت.
 *
 * همه تغییرات در سطح هوک‌ها اعمال می‌شود: هدرهای امنیتی، پنهان‌سازی
 * نسخه وردپرس، بستن درِ شمارش کاربران و غیرفعال‌سازی pingback.
 *
 * @package Ava_Shop
 */

defined( 'ABSPATH' ) || exit;

/**
 * هدرهای امنیتی پاسخ‌ها.
 *
 * وردپرس این هدرها را خودش نمی‌فرستد. این‌ها از حملات رایج مرورگری
 * (MIME sniffing، clickjacking، ارجاع اطلاعات) جلوگیری می‌کنند.
 */
function ava_shop_security_headers() {
	if ( is_admin() || headers_sent() ) {
		return;
	}

	header( 'X-Content-Type-Options: nosniff' );
	header( 'Referrer-Policy: strict-origin-when-cross-origin' );
	header( 'X-Frame-Options: SAMEORIGIN' );
	header( 'Permissions-Policy: geolocation=(), microphone=(), camera=()' );

	if ( is_ssl() ) {
		header( 'Strict-Transport-Security: max-age=31536000; includeSubDomains' );
	}
}
add_action( 'send_headers', 'ava_shop_security_headers' );

/**
 * پنهان‌سازی نسخه وردپرس از <head>.
 *
 * نمایش نسخه دقیق، انتخاب آسیب‌پذیری متناظر را برای مهاجم آسان می‌کند.
 * قالب پیش از اجرای wp_head بارگذاری می‌شود، پس حذف همین‌جا اثر دارد.
 */
remove_action( 'wp_head', 'wp_generator' );

/**
 * حذف پارامتر نسخه وردپرس از نشانی فایل‌های CSS/JS.
 *
 * @param string $src نشانی فایل.
 * @return string
 */
function ava_shop_remove_version_query( $src ) {
	if ( is_admin() || ! is_string( $src ) || '' === $src ) {
		return $src;
	}

	if ( false !== strpos( $src, 'ver=' . get_bloginfo( 'version' ) ) ) {
		$src = remove_query_arg( 'ver', $src );
	}

	return $src;
}
add_filter( 'style_loader_src', 'ava_shop_remove_version_query', 9999 );
add_filter( 'script_loader_src', 'ava_shop_remove_version_query', 9999 );

/**
 * غیرفعال‌سازی pingback در XML-RPC.
 *
 * pingback پرکاربردترین وسیله سوءاستفاده از XML-RPC برای حمله DDoS و
 * شناسایی نشانی واقعی سرور است. بقیه قابلیت‌ها دست‌نخورده می‌ماند تا
 * اپلیکیشن‌های موبایل از کار نیفتند.
 *
 * @param array $methods روش‌های مجاز.
 * @return array
 */
function ava_shop_disable_pingback( $methods ) {
	unset( $methods['pingback.ping'], $methods['pingback.extensions.getPingbacks'] );

	return $methods;
}
add_filter( 'xmlrpc_methods', 'ava_shop_disable_pingback' );

/**
 * حذف هدر X-Pingback از پاسخ‌ها.
 *
 * @param array $headers هدرها.
 * @return array
 */
function ava_shop_remove_pingback_header( $headers ) {
	unset( $headers['X-Pingback'] );

	return $headers;
}
add_filter( 'wp_headers', 'ava_shop_remove_pingback_header' );

/**
 * نمایش پیام یکسان برای نام کاربری و رمز عبور اشتباه.
 *
 * پیام پیش‌فرض وردپرس مشخص می‌کند کدام یک اشتباه بوده، یعنی به مهاجم
 * می‌گوید نام کاربری درست را پیدا کرده است.
 *
 * @return string
 */
function ava_shop_login_error_message() {
	return esc_html__( 'نام کاربری یا رمز عبور نادرست است.', 'ava-shop' );
}
add_filter( 'login_errors', 'ava_shop_login_error_message' );

/**
 * بستن شمارش کاربران از راه REST API.
 *
 * `/wp-json/wp/v2/users` فهرست کاربران را بی‌نیاز از احراز هویت برمی‌گرداند
 * و نام کاربری مدیر را لو می‌دهد؛ همان چیزی که حمله brute-force لازم دارد.
 *
 * @param array $endpoints مسیرهای REST.
 * @return array
 */
function ava_shop_restrict_users_endpoint( $endpoints ) {
	if ( is_user_logged_in() || ! is_array( $endpoints ) ) {
		return $endpoints;
	}

	foreach ( array_keys( $endpoints ) as $route ) {
		if ( 0 === strpos( (string) $route, '/wp/v2/users' ) ) {
			unset( $endpoints[ $route ] );
		}
	}

	return $endpoints;
}
add_filter( 'rest_endpoints', 'ava_shop_restrict_users_endpoint' );

/**
 * بستن افشای کاربران از راه پارامتر author در نشانی.
 *
 * `?author=1` به آرشیو نویسنده می‌رود و نام کاربری را در بدنه پاسخ نشان
 * می‌دهد. آرشیو نویسنده در این سایت کاربرد نمایشی ندارد.
 */
function ava_shop_block_author_scan() {
	if ( is_admin() || is_user_logged_in() ) {
		return;
	}

	if ( '' !== (string) get_query_var( 'author' ) ) {
		wp_safe_redirect( home_url( '/' ), 301 );
		exit;
	}
}
add_action( 'template_redirect', 'ava_shop_block_author_scan' );

/**
 * جلوگیری از نمایه‌شدن برگه‌های ورود و بازیابی رمز.
 */
function ava_shop_noindex_login() {
	echo '<meta name="robots" content="noindex, nofollow">' . "\n";
}
add_action( 'login_head', 'ava_shop_noindex_login' );
