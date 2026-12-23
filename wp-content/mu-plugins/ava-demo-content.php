<?php
/**
 * Plugin Name: Ava Shop — محتوای نمونهٔ فروشگاه
 * Description: یک‌بار محصولات، دسته‌بندی‌ها و کوپن نمونهٔ ووکامرس را می‌سازد تا سایت نمایشی آماده باشد. برای سایت واقعی این فایل را حذف کنید.
 * Version: 1.0.0
 * Author: Ava Shop
 *
 * چرا این کار در mu-plugin انجام می‌شود؟
 * هنگام راه‌اندازی خودکار سایت (Blueprint)، ممکن است ووکامرس در همان درخواست
 * فعال شده باشد ولی کلاس‌هایش بارگذاری نشده باشند. mu-plugin ها زودتر از
 * افزونه‌های عادی بارگذاری می‌شوند و در هوک init ووکامرس قطعاً حاضر است؛
 * پس ساخت محصولات اینجا قابل‌اعتماد است.
 *
 * @package Ava_Shop
 */

defined( 'ABSPATH' ) || exit;

/**
 * نوشتن گزارش راه‌اندازی در پوشهٔ uploads (برای عیب‌یابی).
 *
 * @param string $message پیام.
 */
function ava_demo_log( $message ) {
	$file = WP_CONTENT_DIR . '/uploads/ava-setup-log.txt';
	$line = sprintf( "[%s] %s\n", gmdate( 'H:i:s' ), $message );

	// phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents
	@file_put_contents( $file, $line, FILE_APPEND );
}

/**
 * ساخت محتوای نمونهٔ ووکامرس (یک‌بار).
 */
function ava_demo_woocommerce_content() {
	if ( ! class_exists( 'WooCommerce' ) ) {
		ava_demo_log( 'WooCommerce هنوز بارگذاری نشده؛ تلاش در درخواست بعدی.' );

		return;
	}

	if ( get_option( 'ava_demo_content_done' ) ) {
		return;
	}

	$existing = wc_get_products(
		array(
			'limit'  => 1,
			'status' => 'publish',
			'return' => 'ids',
		)
	);

	if ( ! empty( $existing ) ) {
		update_option( 'ava_demo_content_done', 1 );
		ava_demo_log( 'محصولات از قبل وجود دارند؛ نیازی به ساخت نبود.' );

		return;
	}

	ava_demo_log( 'شروع ساخت محتوای نمونهٔ ووکامرس…' );

	/* ---------------------------------------------------------------- تنظیمات */
	update_option( 'woocommerce_currency', 'IRR' );
	update_option( 'woocommerce_price_num_decimals', 0 );
	update_option( 'woocommerce_currency_pos', 'right_space' );
	update_option( 'woocommerce_price_thousand_sep', ',' );
	update_option( 'woocommerce_price_decimal_sep', '.' );
	update_option( 'woocommerce_enable_reviews', 'yes' );
	update_option( 'woocommerce_review_rating_verification_required', 'no' );
	update_option( 'woocommerce_enable_guest_checkout', 'yes' );
	update_option( 'woocommerce_enable_checkout_login_reminder', 'yes' );
	update_option( 'woocommerce_enable_coupons', 'yes' );
	update_option( 'woocommerce_weight_unit', 'kg' );
	update_option( 'woocommerce_dimension_unit', 'cm' );
	update_option( 'woocommerce_catalog_columns', 3 );
	update_option( 'woocommerce_catalog_rows', 4 );
	update_option( 'woocommerce_default_country', 'IR:THR' );

	/* ------------------------------------------------------- دسته‌بندی محصولات */
	$categories = array(
		'men'       => 'پوشاک مردانه',
		'women'     => 'پوشاک زنانه',
		'bag-shoes' => 'کیف و کفش',
		'accessory' => 'اکسسوری',
	);

	$category_ids = array();

	foreach ( $categories as $slug => $name ) {
		try {
			$term = term_exists( $slug, 'product_cat' );

			if ( ! $term ) {
				$term = wp_insert_term( $name, 'product_cat', array( 'slug' => $slug ) );
			}

			if ( ! is_wp_error( $term ) && is_array( $term ) ) {
				$category_ids[ $slug ] = (int) $term['term_id'];
			}
		} catch ( Throwable $error ) {
			ava_demo_log( sprintf( 'دستهٔ %s ساخته نشد: %s', $slug, $error->getMessage() ) );
		}
	}

	ava_demo_log( sprintf( 'دسته‌بندی‌ها: %d ساخته/پیدا شد.', count( $category_ids ) ) );

	/* -------------------------------------------------------------- محصولات */
	$products = array(
		array( 'پیراهن مردانه آستین‌بلند', 'men', 1250000, 990000, 12, 'پیراهن نخی با دوخت تمیز و یقهٔ کلاسیک؛ مناسب محیط کار و استفادهٔ روزمره.', true ),
		array( 'تی‌شرت نخی یقه‌گرد', 'men', 480000, 0, 30, 'تی‌شرت پنبهٔ ۱۰۰٪ با یقهٔ کشباف که پس از چند بار شست‌وشو فرم خود را از دست نمی‌دهد.', false ),
		array( 'شلوار جین اسلیم', 'men', 1890000, 0, 8, 'جین با کشسانی کم، رنگ ثابت و دوخت مقاوم؛ برش اسلیم و راحت.', false ),
		array( 'مانتو کتان جلو دکمه', 'women', 2350000, 1990000, 6, 'کتان نخی خنک با برش آزاد و دکمه‌های مات؛ گزینه‌ای مناسب بهار و تابستان.', true ),
		array( 'شال نخی زنانه', 'women', 390000, 0, 25, 'شال سبک با رنگ‌بندی آرام و لبهٔ دوخته‌شده.', false ),
		array( 'کیف چرم دست‌دوز', 'bag-shoes', 2900000, 0, 4, 'چرم طبیعی با دوخت دست و آستر پارچه‌ای؛ جای لپ‌تاپ ۱۴ اینچ.', true ),
		array( 'کفش اسنیکر روزمره', 'bag-shoes', 3150000, 2690000, 7, 'زیرهٔ لاستیکی سبک با فوم نرم؛ مناسب پیاده‌روی طولانی.', true ),
		array( 'کلاه لبه‌دار تابستانی', 'accessory', 320000, 0, 0, 'کلاه حصیری با محافظ UV؛ قابل جمع شدن در سفر.', false ),
		array( 'کمربند چرم کلاسیک', 'accessory', 650000, 0, 18, 'چرم طبیعی با سگک فلزی مات و پهنای ۳٫۵ سانتی‌متر.', false ),
		array( 'عینک آفتابی کلاسیک', 'accessory', 780000, 620000, 14, 'فریم سبک با لنز پولاریزه و محافظ UV400.', false ),
	);

	$created = 0;
	$index   = 0;

	foreach ( $products as $row ) {
		list( $name, $category, $price, $sale, $stock, $description, $featured ) = $row;
		$index++;
		$sku = sprintf( 'AVA-%03d', $index );

		if ( wc_get_product_id_by_sku( $sku ) ) {
			continue;
		}

		try {
			$product = new WC_Product_Simple();
			$product->set_name( $name );
			$product->set_status( 'publish' );
			$product->set_catalog_visibility( 'visible' );
			$product->set_description( $description );
			$product->set_short_description( $description );
			$product->set_sku( $sku );
			$product->set_regular_price( (string) $price );

			if ( $sale > 0 ) {
				$product->set_sale_price( (string) $sale );
			}

			$product->set_manage_stock( true );
			$product->set_stock_quantity( (int) $stock );
			$product->set_stock_status( $stock > 0 ? 'instock' : 'outofstock' );
			$product->set_featured( (bool) $featured );

			if ( isset( $category_ids[ $category ] ) ) {
				$product->set_category_ids( array( $category_ids[ $category ] ) );
			}

			$product->save();
			$created++;
		} catch ( Throwable $error ) {
			ava_demo_log( sprintf( 'محصول «%s» ساخته نشد: %s', $name, $error->getMessage() ) );
		}
	}

	/* --------------------------------------------------- محصول متغیر نمونه */
	$variable_sku = 'AVA-VAR-01';

	if ( ! wc_get_product_id_by_sku( $variable_sku ) ) {
		try {
			$attribute = new WC_Product_Attribute();
			$attribute->set_name( 'Size' );
			$attribute->set_options( array( 'S', 'M', 'L', 'XL' ) );
			$attribute->set_position( 0 );
			$attribute->set_visible( true );
			$attribute->set_variation( true );

			$variable = new WC_Product_Variable();
			$variable->set_name( 'هودی یقه‌گرد با سایزبندی' );
			$variable->set_status( 'publish' );
			$variable->set_sku( $variable_sku );
			$variable->set_description( 'هودی نخی ضخیم با آستر کرکی؛ سایزبندی S تا XL.' );
			$variable->set_short_description( 'هودی گرم با کلاه دوخته‌شده.' );
			$variable->set_attributes( array( $attribute ) );

			if ( isset( $category_ids['men'] ) ) {
				$variable->set_category_ids( array( $category_ids['men'] ) );
			}

			$variable->save();
			$parent_id = $variable->get_id();

			foreach ( array( 'S' => 1450000, 'M' => 1450000, 'L' => 1490000, 'XL' => 1550000 ) as $size => $variation_price ) {
				$variation = new WC_Product_Variation();
				$variation->set_parent_id( $parent_id );
				$variation->set_attributes( array( 'size' => $size ) );
				$variation->set_regular_price( (string) $variation_price );
				$variation->set_manage_stock( true );
				$variation->set_stock_quantity( 5 );
				$variation->set_status( 'publish' );
				$variation->save();
			}

			$created++;
		} catch ( Throwable $error ) {
			ava_demo_log( 'محصول متغیر ساخته نشد: ' . $error->getMessage() );
		}
	}

	/* --------------------------------------------------------------- کوپن */
	if ( class_exists( 'WC_Coupon' ) && ! wc_get_coupon_id_by_code( 'AVA10' ) ) {
		try {
			$coupon = new WC_Coupon();
			$coupon->set_code( 'AVA10' );
			$coupon->set_discount_type( 'percent' );
			$coupon->set_amount( 10 );
			$coupon->set_description( 'کد تخفیف ۱۰٪ برای اولین خرید' );
			$coupon->save();
		} catch ( Throwable $error ) {
			ava_demo_log( 'کوپن ساخته نشد: ' . $error->getMessage() );
		}
	}

	update_option( 'ava_demo_content_done', 1 );

	if ( function_exists( 'wc_delete_product_transients' ) ) {
		wc_delete_product_transients();
	}

	ava_demo_log( sprintf( 'پایان: %d محصول ساخته شد.', $created ) );
}
add_action( 'init', 'ava_demo_woocommerce_content', 20 );
