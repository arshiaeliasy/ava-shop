<?php
/**
 * توابع کمکی نمایشی (template tags).
 *
 * @package Ava_Shop
 */

defined( 'ABSPATH' ) || exit;

/**
 * تبدیل رنگ HEX به اجزای RGB.
 *
 * @param string $hex رنگ هگز، با یا بدون «#».
 * @return array آرایه‌ای شامل r، g، b.
 */
function ava_shop_hex_to_rgb( $hex ) {
	$hex = ltrim( (string) $hex, '#' );

	if ( 3 === strlen( $hex ) ) {
		$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
	}

	if ( 6 !== strlen( $hex ) || ! ctype_xdigit( $hex ) ) {
		return array( 37, 99, 235 );
	}

	return array(
		hexdec( substr( $hex, 0, 2 ) ),
		hexdec( substr( $hex, 2, 2 ) ),
		hexdec( substr( $hex, 4, 2 ) ),
	);
}

/**
 * تبدیل ارقام لاتین به ارقام فارسی.
 *
 * @param string $text متن ورودی.
 * @return string
 */
function ava_shop_to_persian_digits( $text ) {
	$latin   = array( '0', '1', '2', '3', '4', '5', '6', '7', '8', '9' );
	$persian = array( '۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹' );

	return str_replace( $latin, $persian, (string) $text );
}

/**
 * نمایش برند سایت: لوگوی سفارشی یا نام سایت.
 */
function ava_shop_site_branding() {
	if ( has_custom_logo() ) {
		the_custom_logo();
		return;
	}
	?>
	<a class="ava-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
		<span class="ava-brand__mark" aria-hidden="true"><?php echo esc_html( ava_shop_brand_initial() ); ?></span>
		<span class="ava-brand__text">
			<span class="ava-brand__name"><?php bloginfo( 'name' ); ?></span>
			<?php
			$description = get_bloginfo( 'description', 'display' );
			if ( $description ) :
				?>
				<span class="ava-brand__tagline"><?php echo esc_html( $description ); ?></span>
			<?php endif; ?>
		</span>
	</a>
	<?php
}

/**
 * حرف نخست نام سایت برای نشان (mark) پیش‌فرض.
 *
 * @return string
 */
function ava_shop_brand_initial() {
	$name = wp_strip_all_tags( get_bloginfo( 'name' ) );

	if ( '' === $name ) {
		return 'A';
	}

	return function_exists( 'mb_substr' ) ? mb_substr( $name, 0, 1 ) : substr( $name, 0, 1 );
}

/**
 * منوی اصلی با فالبک.
 */
function ava_shop_primary_nav() {
	if ( has_nav_menu( 'primary' ) ) {
		wp_nav_menu(
			array(
				'theme_location' => 'primary',
				'container'      => false,
				'menu_class'     => 'ava-menu',
				'menu_id'        => 'ava-primary-menu',
				'depth'          => 2,
			)
		);
		return;
	}

	// فالبک: فهرست برگه‌ها تا زمانی که منویی ساخته نشده است.
	echo '<ul id="ava-primary-menu" class="ava-menu">';
	wp_list_pages(
		array(
			'title_li' => '',
			'depth'    => 1,
		)
	);
	echo '</ul>';
}

/**
 * لینک سبد خرید برای هدر.
 */
function ava_shop_cart_link() {
	if ( ! function_exists( 'wc_get_cart_url' ) ) {
		return;
	}

	$count = 0;
	if ( function_exists( 'WC' ) && WC()->cart ) {
		$count = WC()->cart->get_cart_contents_count();
	}
	?>
	<a class="ava-cart-link" href="<?php echo esc_url( wc_get_cart_url() ); ?>"
		aria-label="<?php esc_attr_e( 'مشاهده سبد خرید', 'ava-shop' ); ?>">
		<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"
			stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
			<path d="M6 6h15l-1.7 9.2a2 2 0 0 1-2 1.6H9.2a2 2 0 0 1-2-1.6L5.4 4.6A1 1 0 0 0 4.4 4H3" />
			<circle cx="9.5" cy="20" r="1.4" />
			<circle cx="18" cy="20" r="1.4" />
		</svg>
		<span class="ava-cart-count" data-ava-cart-count><?php echo esc_html( ava_shop_format_digits( $count ) ); ?></span>
	</a>
	<?php
}

/**
 * نمایش عدد با ارقام فارسی در صورت فعال بودن گزینه.
 *
 * @param int|string $number عدد یا متن.
 * @return string
 */
function ava_shop_format_digits( $number ) {
	if ( ! get_theme_mod( 'ava_shop_persian_digits', true ) ) {
		return (string) $number;
	}

	if ( ! function_exists( 'ava_shop_current_language_is_persian' ) || ! ava_shop_current_language_is_persian() ) {
		return (string) $number;
	}

	return ava_shop_to_persian_digits( (string) $number );
}

/**
 * تاریخ و نویسنده نوشته.
 */
function ava_shop_posted_on() {
	printf(
		'<time class="ava-meta__date" datetime="%1$s">%2$s</time>',
		esc_attr( get_the_date( DATE_W3C ) ),
		esc_html( ava_shop_format_digits( get_the_date() ) )
	);
}

/**
 * فراداده نوشته: تاریخ، نویسنده، دسته.
 */
function ava_shop_post_meta() {
	echo '<div class="ava-meta">';
	ava_shop_posted_on();

	printf(
		'<span class="ava-meta__author">%s <a href="%s">%s</a></span>',
		esc_html__( 'نوشتهٔ', 'ava-shop' ),
		esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ),
		esc_html( get_the_author() )
	);

	$categories = get_the_category_list( '، ' );
	if ( $categories ) {
		echo '<span class="ava-meta__cats">' . wp_kses_post( $categories ) . '</span>';
	}
	echo '</div>';
}

/**
 * تصویر شاخص با نسبت ثابت.
 *
 * @param string $size اندازه تصویر.
 */
function ava_shop_post_thumbnail( $size = 'ava-wide' ) {
	if ( ! has_post_thumbnail() ) {
		return;
	}
	?>
	<a class="ava-card__media" href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
		<?php the_post_thumbnail( $size, array( 'loading' => 'lazy' ) ); ?>
	</a>
	<?php
}

/**
 * صفحه‌بندی ساده و سازگار با RTL.
 */
function ava_shop_pagination() {
	the_posts_pagination(
		array(
			'mid_size'           => 1,
			'prev_text'          => esc_html__( 'تازه‌تر', 'ava-shop' ),
			'next_text'          => esc_html__( 'قدیمی‌تر', 'ava-shop' ),
			'screen_reader_text' => esc_html__( 'صفحه‌بندی نوشته‌ها', 'ava-shop' ),
			'class'              => 'ava-pagination',
		)
	);
}

/**
 * ساخت فهرست مسیر صفحه (بدون خروجی).
 *
 * جدا از تابع چاپ نگه داشته شده تا داده ساخت‌یافته SEO هم بتواند
 * از همین مسیر استفاده کند و دو نسخه متناقض ساخته نشود.
 *
 * @return array فهرست گزینه‌ها با کلیدهای label و url.
 */
function ava_shop_get_breadcrumb_items() {
	$items = array();
	$items[] = array(
		'label' => esc_html__( 'خانه', 'ava-shop' ),
		'url'   => home_url( '/' ),
	);

	if ( function_exists( 'is_woocommerce' ) && ( is_woocommerce() || is_cart() || is_checkout() || is_account_page() ) ) {
		$shop_id = function_exists( 'wc_get_page_id' ) ? wc_get_page_id( 'shop' ) : 0;
		if ( $shop_id > 0 ) {
			$items[] = array(
				'label' => get_the_title( $shop_id ),
				'url'   => is_shop() ? '' : get_permalink( $shop_id ),
			);
		}
		if ( is_product() ) {
			$items[] = array( 'label' => get_the_title(), 'url' => '' );
		} elseif ( is_product_category() || is_product_tag() ) {
			$items[] = array( 'label' => single_term_title( '', false ), 'url' => '' );
		}
	} elseif ( is_singular() ) {
		if ( is_singular( 'post' ) ) {
			$cats = get_the_category();
			if ( ! empty( $cats ) ) {
				$items[] = array(
					'label' => $cats[0]->name,
					'url'   => get_category_link( $cats[0]->term_id ),
				);
			}
		}
		$items[] = array( 'label' => get_the_title(), 'url' => '' );
	} elseif ( is_archive() ) {
		$items[] = array( 'label' => wp_strip_all_tags( get_the_archive_title() ), 'url' => '' );
	} elseif ( is_search() ) {
		$items[] = array( 'label' => esc_html__( 'نتایج جست‌وجو', 'ava-shop' ), 'url' => '' );
	} elseif ( is_404() ) {
		$items[] = array( 'label' => esc_html__( 'صفحه پیدا نشد', 'ava-shop' ), 'url' => '' );
	}

	return apply_filters( 'ava_shop_breadcrumb_items', $items );
}

/**
 * چاپ بردکرامب مسیر صفحه.
 */
function ava_shop_breadcrumbs() {
	if ( is_front_page() ) {
		return;
	}

	$items = ava_shop_get_breadcrumb_items();

	if ( count( $items ) < 2 ) {
		return;
	}
	?>
	<nav class="ava-breadcrumb" aria-label="<?php esc_attr_e( 'مسیر صفحه', 'ava-shop' ); ?>">
		<ol>
			<?php foreach ( $items as $index => $item ) : ?>
				<li>
					<?php if ( $item['url'] && $index < count( $items ) - 1 ) : ?>
						<a href="<?php echo esc_url( $item['url'] ); ?>"><?php echo esc_html( $item['label'] ); ?></a>
					<?php else : ?>
						<span aria-current="page"><?php echo esc_html( $item['label'] ); ?></span>
					<?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ol>
	</nav>
	<?php
}

/**
 * سوییچر زبان (Polylang / WPML) اگر افزونه‌ای فعال باشد.
 */
function ava_shop_language_switcher() {
	$output = '';

	if ( function_exists( 'pll_the_languages' ) ) {
		$languages = pll_the_languages(
			array(
				'raw'           => 1,
				'hide_if_empty' => 0,
				'hide_current'  => 0,
			)
		);

		if ( is_array( $languages ) && count( $languages ) > 1 ) {
			$output .= '<ul class="ava-lang__list">';
			foreach ( $languages as $language ) {
				$output .= sprintf(
					'<li class="ava-lang__item%1$s"><a href="%2$s" lang="%3$s" hreflang="%3$s">%4$s</a></li>',
					! empty( $language['current_lang'] ) ? ' is-current' : '',
					esc_url( $language['url'] ),
					esc_attr( $language['slug'] ),
					esc_html( $language['name'] )
				);
			}
			$output .= '</ul>';
		}
	} elseif ( defined( 'ICL_LANGUAGE_CODE' ) ) {
		$languages = apply_filters( 'wpml_active_languages', null, array( 'skip_missing' => 0 ) );
		if ( is_array( $languages ) && count( $languages ) > 1 ) {
			$output .= '<ul class="ava-lang__list">';
			foreach ( $languages as $language ) {
				$output .= sprintf(
					'<li class="ava-lang__item%1$s"><a href="%2$s">%3$s</a></li>',
					ICL_LANGUAGE_CODE === $language['code'] ? ' is-current' : '',
					esc_url( $language['url'] ),
					esc_html( $language['translated_name'] )
				);
			}
			$output .= '</ul>';
		}
	}

	if ( '' === $output ) {
		return;
	}
	?>
	<div class="ava-lang" role="navigation" aria-label="<?php esc_attr_e( 'انتخاب زبان', 'ava-shop' ); ?>">
		<?php echo wp_kses_post( $output ); ?>
	</div>
	<?php
}

/**
 * ابزارک‌های پایین صفحه.
 *
 * @return bool آیا ستونی برای نمایش وجود دارد.
 */
function ava_shop_has_footer_widgets() {
	return is_active_sidebar( 'footer-1' ) || is_active_sidebar( 'footer-2' ) || is_active_sidebar( 'footer-3' );
}

/**
 * اطلاعات تماس ثبت‌شده در سازگارساز برای نوار بالای صفحه.
 *
 * @return array
 */
function ava_shop_contact_info() {
	return array(
		'phone'    => get_theme_mod( 'ava_shop_phone', '' ),
		'email'    => get_theme_mod( 'ava_shop_email', '' ),
		'address'  => get_theme_mod( 'ava_shop_address', '' ),
		'telegram' => get_theme_mod( 'ava_shop_telegram', '' ),
		'instagram'=> get_theme_mod( 'ava_shop_instagram', '' ),
		'whatsapp' => get_theme_mod( 'ava_shop_whatsapp', '' ),
	);
}
