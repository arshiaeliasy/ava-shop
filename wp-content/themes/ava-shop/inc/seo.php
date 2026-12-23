<?php
/**
 * لایه سئو و داده‌های ساخت‌یافته (بدون افزونه).
 *
 * این فایل توضیح متا، تگ‌های اشتراک‌گذاری شبکه‌های اجتماعی و
 * داده‌های ساخت‌یافته JSON-LD را تولید می‌کند. اگر افزونه سئو
 * (Yoast / Rank Math / SEOPress) فعال باشد، همه خروجی‌ها غیرفعال
 * می‌شوند تا محتوای تکراری در <head> ایجاد نشود.
 *
 * @package Ava_Shop
 */

defined( 'ABSPATH' ) || exit;

/**
 * آیا افزونه سئوی شخص ثالث فعال است؟
 *
 * @return bool
 */
function ava_shop_seo_plugin_active() {
	return defined( 'WPSEO_VERSION' )
		|| class_exists( 'RankMath' )
		|| defined( 'SEOPRESS_VERSION' )
		|| defined( 'AIOSEO_VERSION' )
		|| class_exists( 'All_in_One_SEO_Pack' );
}

/**
 * حذف تگ کانونیکال هسته وردپرس.
 *
 * هسته روی `is_singular()` یک canonical چاپ می‌کند که با خروجی
 * `ava_shop_seo_canonical()` تکراری می‌شود.
 */
function ava_shop_seo_remove_core_canonical() {
	if ( ! ava_shop_seo_plugin_active() ) {
		remove_action( 'wp_head', 'rel_canonical' );
	}
}
add_action( 'init', 'ava_shop_seo_remove_core_canonical' );

/**
 * حداکثر طول متن توضیح، با برش در مرز واژه.
 *
 * @param string $text  متن خام.
 * @param int    $limit تعداد کاراکتر.
 * @return string
 */
function ava_shop_seo_trim( $text, $limit = 160 ) {
	$text = trim( preg_replace( '/\s+/u', ' ', wp_strip_all_tags( (string) $text, true ) ) );

	if ( '' === $text ) {
		return '';
	}

	if ( function_exists( 'mb_strlen' ) && mb_strlen( $text, 'UTF-8' ) <= $limit ) {
		return $text;
	}

	if ( ! function_exists( 'mb_strlen' ) && strlen( $text ) <= $limit ) {
		return $text;
	}

	$cut = function_exists( 'mb_substr' ) ? mb_substr( $text, 0, $limit, 'UTF-8' ) : substr( $text, 0, $limit );
	$pos = function_exists( 'mb_strrpos' ) ? mb_strrpos( $cut, ' ', 0, 'UTF-8' ) : strrpos( $cut, ' ' );

	if ( $pos && $pos > $limit * 0.6 ) {
		$cut = function_exists( 'mb_substr' ) ? mb_substr( $cut, 0, $pos, 'UTF-8' ) : substr( $cut, 0, $pos );
	}

	return rtrim( $cut, " \t\n\r\0\x0B.,،؛;" ) . '…';
}

/**
 * توضیح متای مناسب برای صفحه جاری.
 *
 * @return string
 */
function ava_shop_seo_description() {
	$description = '';

	if ( function_exists( 'is_shop' ) && ( is_shop() || is_product_category() || is_product_tag() ) ) {
		$term = is_product_category() || is_product_tag() ? get_queried_object() : null;

		if ( $term && ! empty( $term->description ) ) {
			$description = $term->description;
		} elseif ( $term ) {
			$description = sprintf(
				/* translators: 1: term name, 2: site name. */
				__( 'خرید %1$s از %2$s؛ ارسال سریع، پرداخت امن و بازگشت آسان کالا.', 'ava-shop' ),
				$term->name,
				get_bloginfo( 'name' )
			);
		} else {
			$description = sprintf(
				/* translators: %s: site name. */
				__( 'فروشگاه آنلاین %s؛ پوشاک و اکسسوری باکیفیت، ارسال سریع و پرداخت امن.', 'ava-shop' ),
				get_bloginfo( 'name' )
			);
		}
	} elseif ( function_exists( 'is_product' ) && is_product() ) {
		$product = get_queried_object();

		if ( $product instanceof WP_Post ) {
			$description = $product->post_excerpt ? $product->post_excerpt : $product->post_content;
		}
	} elseif ( is_singular() ) {
		$post = get_queried_object();

		if ( $post instanceof WP_Post ) {
			$description = $post->post_excerpt ? $post->post_excerpt : $post->post_content;
		}
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$term = get_queried_object();

		if ( $term instanceof WP_Term ) {
			$description = $term->description
				? $term->description
				: sprintf(
					/* translators: 1: term name, 2: site name. */
					__( 'آرشیو %1$s در %2$s', 'ava-shop' ),
					$term->name,
					get_bloginfo( 'name' )
				);
		}
	} elseif ( is_author() ) {
		$description = sprintf(
			/* translators: 1: author name, 2: site name. */
			__( 'نوشته‌های %1$s در %2$s', 'ava-shop' ),
			get_the_author_meta( 'display_name', (int) get_query_var( 'author' ) ),
			get_bloginfo( 'name' )
		);
	} elseif ( is_search() ) {
		$description = sprintf(
			/* translators: %s: search phrase. */
			__( 'نتایج جست‌وجو برای «%s»', 'ava-shop' ),
			get_search_query()
		);
	} elseif ( is_404() ) {
		$description = sprintf(
			/* translators: %s: site name. */
			__( 'صفحه مورد نظر در %s پیدا نشد؛ از جست‌وجو یا فهرست فروشگاه استفاده کنید.', 'ava-shop' ),
			get_bloginfo( 'name' )
		);
	} elseif ( is_home() ) {
		$description = get_bloginfo( 'description' );
	}

	// متای چشم‌انداز صفحه اصلی معمولاً فقط یک توضیح HTML است؛ پیش از تصمیم
	// درباره خالی‌بودن باید تگ‌ها حذف شوند، وگرنه سقوط به توضیح سایت رخ نمی‌دهد.
	$description = trim( wp_strip_all_tags( (string) $description, true ) );

	if ( '' === $description ) {
		$description = get_bloginfo( 'description' );
	}

	if ( '' === trim( (string) $description ) ) {
		$description = sprintf(
			/* translators: %s: site name. */
			__( '%s؛ فروشگاه آنلاین پوشاک و اکسسوری با ارسال سریع و پرداخت امن.', 'ava-shop' ),
			get_bloginfo( 'name' )
		);
	}

	return ava_shop_seo_trim( ava_shop_t( $description ), 160 );
}

/**
 * تصویر شاخص برای تگ‌های اشتراک‌گذاری.
 *
 * @return string نشانی تصویر یا رشته خالی.
 */
function ava_shop_seo_image() {
	if ( is_singular() && has_post_thumbnail() ) {
		$image = wp_get_attachment_image_src( (int) get_post_thumbnail_id(), 'ava-wide' );

		if ( ! empty( $image[0] ) ) {
			return $image[0];
		}
	}

	if ( function_exists( 'is_product_category' ) && ( is_product_category() || is_product_tag() ) ) {
		$term = get_queried_object();

		if ( $term instanceof WP_Term ) {
			$thumb = (int) get_term_meta( $term->term_id, 'thumbnail_id', true );

			if ( $thumb ) {
				$image = wp_get_attachment_image_src( $thumb, 'ava-wide' );

				if ( ! empty( $image[0] ) ) {
					return $image[0];
				}
			}
		}
	}

	$hero = (int) get_theme_mod( 'ava_shop_hero_image', 0 );

	if ( $hero ) {
		$image = wp_get_attachment_image_src( $hero, 'ava-wide' );

		if ( ! empty( $image[0] ) ) {
			return $image[0];
		}
	}

	$site_icon = get_site_icon_url( 512 );

	return $site_icon ? $site_icon : '';
}

/**
 * نوع محتوا برای Open Graph.
 *
 * @return string
 */
function ava_shop_seo_og_type() {
	if ( function_exists( 'is_product' ) && is_product() ) {
		return 'product';
	}

	if ( is_front_page() ) {
		return 'website';
	}

	if ( function_exists( 'is_shop' ) && ( is_shop() || is_product_category() || is_product_tag() ) ) {
		return 'website';
	}

	return is_singular() ? 'article' : 'website';
}

/**
 * نشانی کانونیکال صفحه جاری.
 *
 * @return string
 */
function ava_shop_seo_canonical() {
	if ( is_singular() ) {
		$url = wp_get_canonical_url();
	} elseif ( function_exists( 'is_shop' ) && is_shop() ) {
		$url = get_permalink( wc_get_page_id( 'shop' ) );
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$url = get_term_link( get_queried_object() );
	} elseif ( is_author() ) {
		$url = get_author_posts_url( (int) get_query_var( 'author' ) );
	} elseif ( is_home() ) {
		$blog_id = (int) get_option( 'page_for_posts' );
		$url     = $blog_id ? get_permalink( $blog_id ) : home_url( '/' );
	} elseif ( is_front_page() ) {
		$url = home_url( '/' );
	} else {
		$url = '';
	}

	if ( function_exists( 'is_paged' ) && is_paged() && $url ) {
		$url = add_query_arg( 'paged', (int) get_query_var( 'paged' ), $url );
	}

	return is_wp_error( $url ) ? '' : (string) $url;
}

/**
 * آیا صفحه جاری باید از فهرست موتورهای جست‌وجو خارج شود؟
 *
 * @return bool
 */
function ava_shop_seo_noindex() {
	if ( is_search() || is_404() ) {
		return true;
	}

	if ( function_exists( 'is_cart' ) && ( is_cart() || is_checkout() || is_account_page() ) ) {
		return true;
	}

	return (bool) apply_filters( 'ava_shop_seo_noindex', false );
}

/**
 * خروجی تگ‌های متا در <head>.
 */
function ava_shop_seo_head() {
	if ( ava_shop_seo_plugin_active() || is_feed() ) {
		return;
	}

	$description = ava_shop_seo_description();
	$canonical   = ava_shop_seo_canonical();
	$image       = ava_shop_seo_image();
	$type        = ava_shop_seo_og_type();
	$noindex     = ava_shop_seo_noindex();
	$site_name   = get_bloginfo( 'name' );
	$title       = wp_get_document_title();
	$locale      = str_replace( '-', '_', determine_locale() );

	if ( $description ) {
		printf( '<meta name="description" content="%s">' . "\n", esc_attr( $description ) );
	}

	printf( '<meta name="robots" content="%s">' . "\n", $noindex ? 'noindex, nofollow' : 'index, follow, max-image-preview:large, max-snippet:-1' );

	if ( $noindex ) {
		printf( '<meta name="googlebot" content="noindex, follow">' . "\n" );
	}

	if ( $canonical ) {
		printf( '<link rel="canonical" href="%s">' . "\n", esc_url( $canonical ) );
	}

	printf( '<meta name="theme-color" content="%s">' . "\n", esc_attr( get_theme_mod( 'ava_shop_accent_color', '#2563eb' ) ) );

	// Open Graph.
	printf( '<meta property="og:site_name" content="%s">' . "\n", esc_attr( $site_name ) );
	printf( '<meta property="og:type" content="%s">' . "\n", esc_attr( $type ) );
	printf( '<meta property="og:title" content="%s">' . "\n", esc_attr( $title ) );
	printf( '<meta property="og:locale" content="%s">' . "\n", esc_attr( $locale ) );

	if ( $description ) {
		printf( '<meta property="og:description" content="%s">' . "\n", esc_attr( $description ) );
	}

	if ( $canonical ) {
		printf( '<meta property="og:url" content="%s">' . "\n", esc_url( $canonical ) );
	}

	if ( $image ) {
		printf( '<meta property="og:image" content="%s">' . "\n", esc_url( $image ) );
	}

	if ( 'article' === $type && is_singular() ) {
		printf( '<meta property="article:published_time" content="%s">' . "\n", esc_attr( get_the_date( DATE_W3C ) ) );
		printf( '<meta property="article:modified_time" content="%s">' . "\n", esc_attr( get_the_modified_date( DATE_W3C ) ) );
	}

	// Twitter.
	printf( '<meta name="twitter:card" content="%s">' . "\n", $image ? 'summary_large_image' : 'summary' );
	printf( '<meta name="twitter:title" content="%s">' . "\n", esc_attr( $title ) );

	if ( $description ) {
		printf( '<meta name="twitter:description" content="%s">' . "\n", esc_attr( $description ) );
	}

	if ( $image ) {
		printf( '<meta name="twitter:image" content="%s">' . "\n", esc_url( $image ) );
	}
}
add_action( 'wp_head', 'ava_shop_seo_head', 5 );

/**
 * چاپ یک بلوک JSON-LD.
 *
 * @param array $data داده ساخت‌یافته.
 */
function ava_shop_seo_print_jsonld( $data ) {
	if ( empty( $data ) ) {
		return;
	}

	$json = wp_json_encode( $data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES );

	if ( ! $json ) {
		return;
	}

	echo '<script type="application/ld+json">' . $json . '</script>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON تولیدشده توسط wp_json_encode.
}

/**
 * سازمان، وب‌سایت و اطلاعات تماس.
 *
 * @return array
 */
function ava_shop_seo_organization() {
	$contact = ava_shop_contact_info();
	$graph   = array();

	$organization = array(
		'@type' => 'Organization',
		'@id'   => home_url( '/#organization' ),
		'name'  => get_bloginfo( 'name' ),
		'url'   => home_url( '/' ),
	);

	$logo = get_site_icon_url( 512 );

	if ( $logo ) {
		$organization['logo'] = array(
			'@type' => 'ImageObject',
			'url'   => $logo,
		);
	}

	if ( $contact['phone'] ) {
		$organization['telephone'] = $contact['phone'];
	}

	if ( $contact['email'] ) {
		$organization['email'] = $contact['email'];
	}

	if ( $contact['address'] ) {
		$organization['address'] = array(
			'@type'           => 'PostalAddress',
			'streetAddress'   => ava_shop_t( $contact['address'] ),
			'addressCountry'  => 'IR',
		);
	}

	$same_as = array_filter(
		array(
			$contact['instagram'],
			$contact['telegram'],
			$contact['whatsapp'] ? 'https://wa.me/' . preg_replace( '/[^0-9]/', '', $contact['whatsapp'] ) : '',
		)
	);

	if ( $same_as ) {
		$organization['sameAs'] = array_values( $same_as );
	}

	$graph[] = $organization;

	$graph[] = array(
		'@type'           => 'WebSite',
		'@id'             => home_url( '/#website' ),
		'url'             => home_url( '/' ),
		'name'            => get_bloginfo( 'name' ),
		'description'     => get_bloginfo( 'description' ),
		'inLanguage'      => get_bloginfo( 'language' ),
		'publisher'       => array( '@id' => home_url( '/#organization' ) ),
		'potentialAction' => array(
			'@type'       => 'SearchAction',
			'target'      => array(
				'@type'       => 'EntryPoint',
				'urlTemplate' => home_url( '/?s={search_term_string}' ),
			),
			'query-input' => 'required name=search_term_string',
		),
	);

	return $graph;
}

/**
 * داده ساخت‌یافته محصول برای برگه محصول.
 *
 * @return array
 */
function ava_shop_seo_product_schema() {
	if ( ! function_exists( 'wc_get_product' ) || ! is_product() ) {
		return array();
	}

	$product = wc_get_product( get_queried_object_id() );

	if ( ! $product instanceof WC_Product ) {
		return array();
	}

	$schema = array(
		'@type'       => 'Product',
		'@id'         => get_permalink() . '#product',
		'name'        => $product->get_name(),
		'url'         => get_permalink(),
		'sku'         => $product->get_sku(),
		'description' => ava_shop_seo_trim( $product->get_short_description() ? $product->get_short_description() : $product->get_description(), 300 ),
	);

	$image_ids = array_filter( array_merge( array( $product->get_image_id() ), $product->get_gallery_image_ids() ) );

	if ( $image_ids ) {
		$images = array();

		foreach ( $image_ids as $image_id ) {
			$src = wp_get_attachment_image_src( (int) $image_id, 'ava-wide' );

			if ( ! empty( $src[0] ) ) {
				$images[] = $src[0];
			}
		}

		if ( $images ) {
			$schema['image'] = $images;
		}
	}

	$brand = $product->get_attribute( 'brand' );

	if ( $brand ) {
		$schema['brand'] = array(
			'@type' => 'Brand',
			'name'  => $brand,
		);
	}

	$price = $product->get_price();

	if ( '' !== $price && null !== $price ) {
		$schema['offers'] = array(
			'@type'           => 'Offer',
			'url'             => get_permalink(),
			'priceCurrency'   => get_woocommerce_currency(),
			'price'           => wc_format_decimal( $price, wc_get_price_decimals() ),
			'priceValidUntil' => gmdate( 'Y-m-d', strtotime( '+1 year' ) ),
			'availability'    => $product->is_in_stock()
				? 'https://schema.org/InStock'
				: 'https://schema.org/OutOfStock',
			'itemCondition'   => 'https://schema.org/NewCondition',
			'seller'          => array( '@id' => home_url( '/#organization' ) ),
		);
	}

	$rating_count = (int) $product->get_rating_count();

	if ( $rating_count > 0 ) {
		$schema['aggregateRating'] = array(
			'@type'       => 'AggregateRating',
			'ratingValue' => (float) $product->get_average_rating(),
			'reviewCount' => $rating_count,
		);
	}

	if ( $product->get_sku() ) {
		$schema['sku'] = $product->get_sku();
	}

	return $schema;
}

/**
 * مسیر صفحه به‌صورت BreadcrumbList.
 *
 * @return array
 */
function ava_shop_seo_breadcrumb_schema() {
	$items = function_exists( 'ava_shop_get_breadcrumb_items' ) ? ava_shop_get_breadcrumb_items() : array();

	if ( ! is_array( $items ) || count( $items ) < 2 ) {
		return array();
	}

	$list = array();

	foreach ( array_values( $items ) as $index => $item ) {
		$entry = array(
			'@type'    => 'ListItem',
			'position' => $index + 1,
			'name'     => wp_strip_all_tags( (string) $item['label'] ),
		);

		if ( ! empty( $item['url'] ) ) {
			$entry['item'] = $item['url'];
		}

		$list[] = $entry;
	}

	return array(
		'@type'           => 'BreadcrumbList',
		'@id'             => ava_shop_seo_canonical() . '#breadcrumb',
		'itemListElement' => $list,
	);
}

/**
 * ساخت گراف JSON-LD صفحه جاری از روی مسیر بردکرامب واقعی سایت.
 *
 * @return array
 */
function ava_shop_seo_graph() {
	$graph = ava_shop_seo_organization();

	if ( is_front_page() ) {
		return $graph;
	}

	$product = ava_shop_seo_product_schema();

	if ( $product ) {
		$graph[] = $product;
	}

	$breadcrumb = ava_shop_seo_breadcrumb_schema();

	if ( $breadcrumb ) {
		$graph[] = $breadcrumb;
	}

	return $graph;
}

/**
 * چاپ داده ساخت‌یافته در انتهای <head>.
 */
function ava_shop_seo_jsonld() {
	if ( ava_shop_seo_plugin_active() || is_feed() || is_404() || ava_shop_seo_noindex() ) {
		return;
	}

	$graph = ava_shop_seo_graph();

	if ( count( $graph ) < 1 ) {
		return;
	}

	ava_shop_seo_print_jsonld(
		array(
			'@context' => 'https://schema.org',
			'@graph'   => $graph,
		)
	);
}
add_action( 'wp_head', 'ava_shop_seo_jsonld', 6 );
