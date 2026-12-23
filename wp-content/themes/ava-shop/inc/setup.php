<?php
/**
 * راه‌اندازی قالب: پشتیبانی‌ها، منوها، نواحی ابزارک و اندازه تصاویر.
 *
 * @package Ava_Shop
 */

defined( 'ABSPATH' ) || exit;

/**
 * ثبت پشتیبانی‌های قالب و منوها.
 */
function ava_shop_setup() {
	load_theme_textdomain( 'ava-shop', AVA_SHOP_DIR . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'customize-selective-refresh-widgets' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/editor.css' );

	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
			'navigation-widgets',
		)
	);

	add_theme_support(
		'custom-logo',
		array(
			'height'      => 64,
			'width'       => 240,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	register_nav_menus(
		array(
			'primary' => __( 'منوی اصلی', 'ava-shop' ),
			'footer'  => __( 'منوی پایین صفحه', 'ava-shop' ),
		)
	);

	add_image_size( 'ava-card', 640, 640, true );
	add_image_size( 'ava-wide', 1200, 675, true );
}
add_action( 'after_setup_theme', 'ava_shop_setup' );

/**
 * پشتیبانی ووکامرس.
 *
 * جدا نگه داشتن این بخش باعث می‌شود قالب حتی بدون ووکامرس هم
 * بدون خطا کار کند.
 */
function ava_shop_woocommerce_setup() {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return;
	}

	add_theme_support(
		'woocommerce',
		array(
			'thumbnail_image_width' => 600,
			'single_image_width'    => 1000,
			'product_grid'          => array(
				'default_rows'    => 4,
				'min_rows'        => 1,
				'default_columns' => 3,
				'min_columns'     => 2,
				'max_columns'     => 4,
			),
		)
	);

	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );
}
add_action( 'after_setup_theme', 'ava_shop_woocommerce_setup' );

/**
 * عرض محتوا.
 */
function ava_shop_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'ava_shop_content_width', 1200 );
}
add_action( 'after_setup_theme', 'ava_shop_content_width', 0 );

/**
 * ثبت نواحی ابزارک.
 */
function ava_shop_widgets_init() {
	register_sidebar(
		array(
			'name'          => __( 'ستون کنارِ وبلاگ', 'ava-shop' ),
			'id'            => 'sidebar-blog',
			'description'   => __( 'در برگه‌های وبلاگ و نوشته‌ها نمایش داده می‌شود.', 'ava-shop' ),
			'before_widget' => '<section id="%1$s" class="ava-widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="ava-widget__title">',
			'after_title'   => '</h2>',
		)
	);

	register_sidebar(
		array(
			'name'          => __( 'ستون کنارِ فروشگاه', 'ava-shop' ),
			'id'            => 'sidebar-shop',
			'description'   => __( 'در برگه‌های ووکامرس نمایش داده می‌شود.', 'ava-shop' ),
			'before_widget' => '<section id="%1$s" class="ava-widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="ava-widget__title">',
			'after_title'   => '</h2>',
		)
	);

	for ( $i = 1; $i <= 3; $i++ ) {
		register_sidebar(
			array(
				/* translators: %d: footer column number. */
				'name'          => sprintf( __( 'پایین صفحه — ستون %d', 'ava-shop' ), $i ),
				'id'            => 'footer-' . $i,
				'description'   => __( 'ابزارک‌های پایین صفحه.', 'ava-shop' ),
				'before_widget' => '<section id="%1$s" class="ava-widget %2$s">',
				'after_widget'  => '</section>',
				'before_title'  => '<h2 class="ava-widget__title">',
				'after_title'   => '</h2>',
			)
		);
	}
}
add_action( 'widgets_init', 'ava_shop_widgets_init' );

/**
 * کلاس‌های بدنه.
 *
 * @param array $classes کلاس‌های فعلی.
 * @return array
 */
function ava_shop_body_classes( $classes ) {
	$classes[] = 'ava-shop';

	// آیا این نمای جاری ستون کنار دارد؟
	$ava_sidebar_id = 'sidebar-blog';

	if ( function_exists( 'is_woocommerce' ) && ( is_woocommerce() || is_product_taxonomy() ) ) {
		$ava_sidebar_id = 'sidebar-shop';
	}

	$ava_needs_sidebar = is_active_sidebar( $ava_sidebar_id );

	// نماهایی که همیشه تمام‌عرض هستند.
	if ( is_page_template( 'templates/full-width.php' ) || is_front_page() || is_404() ) {
		$ava_needs_sidebar = false;
	}

	if ( function_exists( 'is_cart' ) && ( is_cart() || is_checkout() || is_account_page() ) ) {
		$ava_needs_sidebar = false;
	}

	if ( ! $ava_needs_sidebar ) {
		$classes[] = 'ava-no-sidebar';
	}

	if ( get_theme_mod( 'ava_shop_sticky_header', true ) ) {
		$classes[] = 'ava-sticky-header';
	}

	if ( is_singular() && has_post_thumbnail() ) {
		$classes[] = 'ava-has-thumbnail';
	}

	return $classes;
}
add_filter( 'body_class', 'ava_shop_body_classes' );

/**
 * کوتاه‌کردن خلاصه نوشته‌ها.
 *
 * @return int
 */
function ava_shop_excerpt_length() {
	return 28;
}
add_filter( 'excerpt_length', 'ava_shop_excerpt_length', 999 );

/**
 * «ادامه مطلب» فارسی‌شده.
 *
 * @return string
 */
function ava_shop_excerpt_more() {
	return '…';
}
add_filter( 'excerpt_more', 'ava_shop_excerpt_more' );

/**
 * اسکیپ‌لینک برای دسترس‌پذیری.
 */
function ava_shop_skip_link_focus_fix() {
	?>
	<script>
	/(trident|msie)/i.test(navigator.userAgent)&&document.getElementById&&window.addEventListener&&window.addEventListener("hashchange",function(){var t=document.getElementById(location.hash.substring(1));t&&(/^(?:a|select|input|button|textarea)$/i.test(t.tagName)||(t.tabIndex=-1),t.focus())},!1);
	</script>
	<?php
}
add_action( 'wp_print_footer_scripts', 'ava_shop_skip_link_focus_fix' );
