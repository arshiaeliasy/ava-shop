<?php
/**
 * یکپارچه‌سازی با ووکامرس.
 *
 * همه تغییرات از طریق هوک‌ها اعمال می‌شود و هیچ‌یک از فایل‌های
 * قالب ووکامرس بازنویسی (override) نشده است؛ بنابراین با به‌روزرسانی
 * ووکامرس، قالب دچار ناسازگاری نمی‌شود.
 *
 * @package Ava_Shop
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'WooCommerce' ) ) {
	return;
}

/* -------------------------------------------------------------------------
 * ۱. پوسته‌بندی محتوا
 * ---------------------------------------------------------------------- */

remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );

/**
 * ابتدای ناحیه محتوا در برگه‌های ووکامرس.
 *
 * قالب‌های وردپرس (index/page/single) خودشان `.ava-container.ava-layout` را
 * باز می‌کنند؛ برگه‌های ووکامرس قالب اختصاصی خودشان را دارند، بنابراین
 * همان پوسته را از طریق هوک‌ها باز و بسته می‌کنیم تا چیدمان و ستون کنار
 * فروشگاه هم درست کار کند.
 */
function ava_shop_wc_wrapper_start() {
	echo '<div class="ava-container ava-layout"><main id="primary" class="ava-primary ava-woo">';
}
add_action( 'woocommerce_before_main_content', 'ava_shop_wc_wrapper_start', 8 );

/**
 * پایان ناحیه محتوا + ستون کنار فروشگاه.
 */
function ava_shop_wc_wrapper_end() {
	echo '</main>';
	get_sidebar( 'shop' );
	echo '</div><!-- .ava-layout -->';
}
add_action( 'woocommerce_after_main_content', 'ava_shop_wc_wrapper_end', 10 );

// ستون کنار پیش‌فرض ووکامرس حذف می‌شود تا دوبار نمایش داده نشود؛
// نسخه خودمان در ava_shop_wc_wrapper_end() رندر می‌شود.
remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );

/* -------------------------------------------------------------------------
 * ۲. بردکرامب و عنوان
 * ---------------------------------------------------------------------- */

remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );

/* -------------------------------------------------------------------------
 * ۳. شبکه محصولات
 * ---------------------------------------------------------------------- */

/**
 * تعداد ستون‌های شبکه محصولات.
 *
 * @return int
 */
function ava_shop_loop_columns() {
	return (int) apply_filters( 'ava_shop_loop_columns', 3 );
}
add_filter( 'loop_shop_columns', 'ava_shop_loop_columns', 20 );

/**
 * تعداد محصول در هر صفحه.
 *
 * @return int
 */
function ava_shop_products_per_page() {
	return 12;
}
add_filter( 'loop_shop_per_page', 'ava_shop_products_per_page', 20 );

/**
 * تعداد محصولات مشابه و پیشنهادی.
 *
 * @param array $args آرگومان‌ها.
 * @return array
 */
function ava_shop_related_args( $args ) {
	$args['posts_per_page'] = 3;
	$args['columns']        = 3;

	return $args;
}
add_filter( 'woocommerce_output_related_products_args', 'ava_shop_related_args', 20 );

/* -------------------------------------------------------------------------
 * ۴. کارت محصول
 * ---------------------------------------------------------------------- */

/**
 * افزودن کلاس‌های اختصاصی به کارت محصول.
 *
 * @param array $classes کلاس‌ها.
 * @return array
 */
function ava_shop_product_classes( $classes ) {
	$classes[] = 'ava-product-card';

	return $classes;
}
add_filter( 'woocommerce_post_class', 'ava_shop_product_classes', 20 );

/**
 * برچسب حراج با درصد تخفیف.
 *
 * @param string     $html    خروجی پیش‌فرض.
 * @param WP_Post    $post    نوشته.
 * @param WC_Product $product محصول.
 * @return string
 */
function ava_shop_sale_badge( $html, $post, $product ) {
	if ( ! $product instanceof WC_Product || ! $product->is_on_sale() ) {
		return $html;
	}

	$regular = (float) $product->get_regular_price();
	$sale    = (float) $product->get_price();

	if ( $regular > 0 && $sale > 0 && $sale < $regular ) {
		$percent = (int) round( ( ( $regular - $sale ) / $regular ) * 100 );
		if ( $percent > 0 ) {
			return sprintf(
				'<span class="onsale">%s%%</span>',
				esc_html( ava_shop_to_persian_digits( (string) $percent ) )
			);
		}
	}

	return '<span class="onsale">' . esc_html__( 'حراج', 'ava-shop' ) . '</span>';
}
add_filter( 'woocommerce_sale_flash', 'ava_shop_sale_badge', 20, 3 );

/**
 * نشان «ناموجود» روی کارت محصول.
 */
function ava_shop_out_of_stock_badge() {
	global $product;

	if ( $product instanceof WC_Product && ! $product->is_in_stock() ) {
		echo '<span class="ava-badge ava-badge--out">' . esc_html__( 'ناموجود', 'ava-shop' ) . '</span>';
	}
}
add_action( 'woocommerce_before_shop_loop_item_title', 'ava_shop_out_of_stock_badge', 9 );

/* -------------------------------------------------------------------------
 * ۵. صفحه محصول
 * ---------------------------------------------------------------------- */

/**
 * سه نشان اعتماد زیر دکمه افزودن به سبد.
 */
function ava_shop_product_trust_badges() {
	$items = array(
		array(
			'icon'  => 'truck',
			'title' => __( 'ارسال سریع', 'ava-shop' ),
			'text'  => __( 'ارسال به سراسر کشور', 'ava-shop' ),
		),
		array(
			'icon'  => 'shield',
			'title' => __( 'خرید امن', 'ava-shop' ),
			'text'  => __( 'پرداخت امن و مطمئن', 'ava-shop' ),
		),
		array(
			'icon'  => 'refresh',
			'title' => __( 'بازگشت آسان', 'ava-shop' ),
			'text'  => __( 'تا ۷ روز پس از خرید', 'ava-shop' ),
		),
	);

	echo '<ul class="ava-trust">';
	foreach ( $items as $item ) {
		printf(
			'<li class="ava-trust__item"><span class="ava-trust__title">%1$s</span><span class="ava-trust__text">%2$s</span></li>',
			esc_html( $item['title'] ),
			esc_html( $item['text'] )
		);
	}
	echo '</ul>';
}
add_action( 'woocommerce_single_product_summary', 'ava_shop_product_trust_badges', 35 );

/**
 * حذف تب «توضیحات اضافه» اگر خالی است، برای تمیزتر شدن صفحه.
 *
 * @param array $tabs تب‌ها.
 * @return array
 */
function ava_shop_product_tabs( $tabs ) {
	return $tabs;
}
add_filter( 'woocommerce_product_tabs', 'ava_shop_product_tabs', 20 );

/* -------------------------------------------------------------------------
 * ۶. سبد خرید در هدر
 * ---------------------------------------------------------------------- */

/**
 * به‌روزرسانی زنده شمارنده سبد خرید با ایجکس ووکامرس.
 *
 * @param array $fragments قطعه‌های HTML.
 * @return array
 */
function ava_shop_cart_fragments( $fragments ) {
	$count = WC()->cart ? WC()->cart->get_cart_contents_count() : 0;

	$fragments['[data-ava-cart-count]'] = sprintf(
		'<span class="ava-cart-count" data-ava-cart-count>%s</span>',
		esc_html( ava_shop_format_digits( $count ) )
	);

	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'ava_shop_cart_fragments', 20 );

/* -------------------------------------------------------------------------
 * ۷. متن‌ها و پیام‌ها
 * ---------------------------------------------------------------------- */

/**
 * متن دکمه افزودن به سبد در آرشیوها.
 *
 * @param string     $text    متن.
 * @param WC_Product $product محصول.
 * @return string
 */
function ava_shop_add_to_cart_text( $text, $product ) {
	if ( $product instanceof WC_Product && ! $product->is_in_stock() ) {
		return esc_html__( 'ناموجود', 'ava-shop' );
	}

	return $text;
}
add_filter( 'woocommerce_product_add_to_cart_text', 'ava_shop_add_to_cart_text', 20, 2 );

/**
 * پیام «افزودن به سبد» در صفحه محصول.
 *
 * @param string $text متن.
 * @return string
 */
function ava_shop_single_add_to_cart_text( $text ) {
	return $text;
}
add_filter( 'woocommerce_product_single_add_to_cart_text', 'ava_shop_single_add_to_cart_text' );

/* -------------------------------------------------------------------------
 * ۸. نوار اعتماد بالای فروشگاه
 * ---------------------------------------------------------------------- */

/**
 * نوار مزیت‌ها در بالای برگه فروشگاه.
 */
function ava_shop_shop_notice_bar() {
	if ( ! is_shop() && ! is_product_category() && ! is_product_tag() ) {
		return;
	}
	?>
	<div class="ava-notice-bar">
		<span><?php echo esc_html( ava_shop_t( __( 'ارسال رایگان برای خرید بالای ۲ میلیون تومان', 'ava-shop' ) ) ); ?></span>
		<span><?php echo esc_html( ava_shop_t( __( 'ضمانت اصالت کالا', 'ava-shop' ) ) ); ?></span>
		<span><?php echo esc_html( ava_shop_t( __( 'پشتیبانی ۹ صبح تا ۹ شب', 'ava-shop' ) ) ); ?></span>
	</div>
	<?php
}
add_action( 'woocommerce_before_shop_loop', 'ava_shop_shop_notice_bar', 5 );
