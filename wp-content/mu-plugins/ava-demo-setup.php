<?php
/**
 * Plugin Name: Ava Shop — راه‌اندازی خودکار سایت نمایشی (تولیدشده)
 * Description: نسخهٔ mu-plugin همان محتوای playground/setup-content.php. یک‌بار در نخستین درخواست، برگه‌ها، منوها، ابزارک‌ها و نوشته‌های نمونه را می‌سازد. برای سایت واقعی این فایل را حذف کنید.
 * Version: 1.0.0
 * Author: Ava Shop
 *
 * ⚠️ این فایل به‌صورت خودکار از playground/setup-content.php ساخته می‌شود.
 * برای تغییر، همان فایل PHP را ویرایش و دستور زیر را اجرا کنید:
 *   node scripts/build-blueprint.mjs
 *
 * @package Ava_Shop
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'init',
	function () {
		if ( get_option( 'ava_demo_core_done' ) ) {
			return;
		}

	/**
	 * Ava Shop — محتوای نمونه و تنظیمات اولیه سایت نمایشی.
	 *
	 * این فایل توسط WordPress Playground و در قالب گام «runPHP» اجرا می‌شود.
	 * باید idempotent باشد؛ یعنی هر بار اجرا شدن، محتوای تکراری نسازد.
	 *
	 * @package Ava_Shop
	 */

	defined( 'ABSPATH' ) || exit;

	if ( ! function_exists( 'update_option' ) ) {
		require_once '/wordpress/wp-load.php';
	}

	/**
	 * ترجمه فارسی رشته‌های ثابت این فایل.
	 *
	 * @param string $text متن.
	 * @return string
	 */
	if ( ! function_exists( 'ava_demo_t' ) ) {
		function ava_demo_t( $text ) {
			return $text;
		}
	}

	/**
	 * نوشتن گزارش راه‌اندازی در uploads/ava-setup-log.txt برای عیب‌یابی.
	 *
	 * @param string $message پیام.
	 */
	if ( ! function_exists( 'ava_demo_log' ) ) {
		function ava_demo_log( $message ) {
			$file = WP_CONTENT_DIR . '/uploads/ava-setup-log.txt';
			$line = sprintf( "[%s] %s\n", gmdate( 'H:i:s' ), $message );

			// phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents
			@file_put_contents( $file, $line, FILE_APPEND );
		}
	}

	/**
	 * ثبت «گام جاری» برای عیب‌یابی (در صورت شکست، می‌فهمیم کجا متوقف شده).
	 *
	 * @param string $step نام گام.
	 */
	if ( ! function_exists( 'ava_demo_step' ) ) {
		function ava_demo_step( $step ) {
			update_option( 'ava_demo_step', $step );
		}
	}

	/**
	 * گرفتن خطاهای کشنده (fatal) و ذخیرهٔ آن‌ها در یک گزینه تا قابل خواندن باشند.
	 */
	register_shutdown_function(
		function () {
			$error = error_get_last();

			if ( $error && in_array( $error['type'], array( E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR ), true ) ) {
				update_option(
					'ava_demo_fatal',
					sprintf(
						'%s — %s:%d',
						$error['message'],
						str_replace( '/wordpress/', '', $error['file'] ),
						$error['line']
					)
				);
			}
		}
	);

	/* -------------------------------------------------------------------------
	 * ۱. تنظیمات پایه سایت
	 * ---------------------------------------------------------------------- */
	ava_demo_step( '1-options' );
	update_option( 'blogname', 'فروشگاه آوا' );
	update_option( 'blogdescription', 'پوشاک و اکسسوری مینیمال' );
	update_option( 'timezone_string', 'Asia/Tehran' );
	update_option( 'date_format', 'j F Y' );
	update_option( 'time_format', 'H:i' );
	update_option( 'start_of_week', 6 );
	update_option( 'posts_per_page', 9 );
	// توجه: blog_public باید ۱ باشد. در وردپرس ۶.۵ به بعد، مقدار ۰ سایت را در
	// حالت «به‌زودی» (Coming soon) قرار می‌دهد و بازدیدکنندهٔ مهمان فقط صفحهٔ
	// «به‌زودی» را می‌بیند، نه فروشگاه را.
	update_option( 'blog_public', 1 );
	update_option( 'permalink_structure', '/%postname%/' );
	update_option( 'default_comment_status', 'open' );

	/* -------------------------------------------------------------------------
	 * ۲. زبان فارسی
	 *
	 * فقط لوکال سایت روی fa_IR تنظیم می‌شود. ترجمه خودِ قالب از فایل
	 * languages/fa_IR.mo خوانده می‌شود و به دانلود نیاز ندارد.
	 *
	 * توجه: اینجا عمداً wp_download_language_pack() صدا زده نمی‌شود؛ آن تابع
	 * کل مجموعهٔ Language_Pack_Upgrader را بار می‌کند و در محیط WebAssembly
	 * (وردپرس پلی‌گراند) حافظه را تمام می‌کند. برای ترجمهٔ پیشخوان، از
	 * «پیشخوان ← به‌روزرسانی‌ها ← ترجمه‌ها» زبان فارسی را نصب کنید.
	 * ---------------------------------------------------------------------- */
	if ( 'fa_IR' !== get_option( 'WPLANG' ) ) {
		update_option( 'WPLANG', 'fa_IR' );
	}

	/* -------------------------------------------------------------------------
	 * ۳. برگه‌ها
	 * ---------------------------------------------------------------------- */

	/**
	 * ساخت برگه در صورت نبودن.
	 *
	 * @param string $title   عنوان.
	 * @param string $content محتوا.
	 * @param string $slug    نامک.
	 * @param string $template قالب برگه (اختیاری).
	 * @return int شناسه برگه.
	 */
	if ( ! function_exists( 'ava_demo_page' ) ) {
		function ava_demo_page( $title, $content, $slug, $template = '' ) {
			$existing = get_page_by_path( $slug );

			if ( $existing ) {
				return (int) $existing->ID;
			}

			$page_id = wp_insert_post(
				array(
					'post_title'     => $title,
					'post_content'   => $content,
					'post_name'      => $slug,
					'post_status'    => 'publish',
					'post_type'      => 'page',
					'comment_status' => 'closed',
				)
			);

			if ( $page_id && $template ) {
				update_post_meta( $page_id, '_wp_page_template', $template );
			}

			return (int) $page_id;
		}
	}

	$ava_home_id = ava_demo_page(
		'خانه',
		'<!-- صفحه اصلی توسط قالب آوا شاپ ساخته می‌شود؛ این متن نمایش داده نمی‌شود. -->',
		'home'
	);

	$ava_blog_id = ava_demo_page( 'وبلاگ', '', 'blog' );

	$ava_about_id = ava_demo_page(
		'درباره ما',
		"<h2>داستان آوا</h2>\n<p>آوا از یک ایدهٔ ساده شروع شد: خرید پوشاک باید راحت، سریع و بدون استرس باشد. ما تعداد محدودی کالای باکیفیت را انتخاب می‌کنیم و به‌جای انبار کردن هزار محصول، روی همان چند قلم تمرکز می‌کنیم.</p>\n<h3>چرا آوا؟</h3>\n<ul><li>پارچه و دوخت بررسی‌شده پیش از عرضه</li><li>قیمت شفاف، بدون تخفیف‌های الکی</li><li>ارسال سریع و بسته‌بندی امن</li></ul>\n<p>اگر سؤالی داری، تیم پشتیبانی هر روز از ۹ صبح تا ۹ شب پاسخ‌گوی توست.</p>",
		'about'
	);

	$ava_contact_id = ava_demo_page(
		'تماس با ما',
		"<p>برای پیگیری سفارش، مشاورهٔ خرید یا هر پرسش دیگری با ما در تماس باش.</p>\n<ul><li>تلفن: ۰۲۱-۱۲۳۴۵۶۷۸</li><li>ایمیل: hello@ava-shop.example</li><li>نشانی: تهران، خیابان ولیعصر، پلاک ۱۰۰</li></ul>\n<p>ساعات پاسخ‌گویی: هر روز ۹ تا ۲۱</p>",
		'contact'
	);

	$ava_faq_id = ava_demo_page(
		'سؤالات متداول',
		"<h3>سفارش چند روزه به دستم می‌رسد؟</h3>\n<p>سفارش‌های ثبت‌شده تا ساعت ۱۴ همان روز ارسال می‌شوند و بسته به شهر، بین ۱ تا ۳ روز کاری به دستت می‌رسد.</p>\n<h3>امکان بازگشت کالا وجود دارد؟</h3>\n<p>بله. تا ۷ روز پس از دریافت، در صورت سالم بودن کالا و بسته‌بندی، بازگشت یا تعویض انجام می‌شود.</p>\n<h3>هزینه ارسال چقدر است؟</h3>\n<p>برای سفارش‌های بالای ۲ میلیون تومان ارسال رایگان است.</p>",
		'faq'
	);

	$ava_terms_id = ava_demo_page(
		'قوانین و مقررات',
		"<h3>ثبت سفارش</h3>\n<p>با ثبت سفارش در فروشگاه آوا، قوانین خرید و بازگشت کالا را می‌پذیرید.</p>\n<h3>حریم خصوصی</h3>\n<p>اطلاعات شما فقط برای پردازش سفارش استفاده می‌شود و در اختیار شخص سومی قرار نمی‌گیرد.</p>",
		'terms'
	);

	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $ava_home_id );
	update_option( 'page_for_posts', $ava_blog_id );

	/* -------------------------------------------------------------------------
	 * ۳-۲. فارسی‌سازی برگه‌های ووکامرس
	 *
	 * ووکامرس هنگام نصب، برگه‌های Shop / Cart / Checkout / My account را با
	 * عنوان انگلیسی می‌سازد. عنوانشان را به فارسی تغییر می‌دهیم و برگهٔ
	 * «قوانین و مقررات» را به تنظیمات ووکامرس وصل می‌کنیم.
	 * ---------------------------------------------------------------------- */
	if ( function_exists( 'wc_get_page_id' ) ) {
		$ava_wc_titles = array(
			'shop'      => 'فروشگاه',
			'cart'      => 'سبد خرید',
			'checkout'  => 'تسویه حساب',
			'myaccount' => 'حساب کاربری',
		);

		foreach ( $ava_wc_titles as $ava_wc_key => $ava_wc_title ) {
			$ava_wc_page = wc_get_page_id( $ava_wc_key );

			if ( $ava_wc_page > 0 && get_the_title( $ava_wc_page ) !== $ava_wc_title ) {
				wp_update_post(
					array(
						'ID'         => $ava_wc_page,
						'post_title' => $ava_wc_title,
					)
				);
			}
		}

		update_option( 'woocommerce_terms_page_id', $ava_terms_id );
	}

	// برگهٔ پیش‌فرض «Sample Page» وردپرس به سایت نمایشی تعلق ندارد.
	$ava_sample_page = get_page_by_path( 'sample-page' );

	if ( $ava_sample_page && 'trash' !== $ava_sample_page->post_status ) {
		wp_trash_post( $ava_sample_page->ID );
	}

	ava_demo_step( '3-pages-done' );

	/* -------------------------------------------------------------------------
	 * ۴. منوها
	 * ---------------------------------------------------------------------- */

	/**
	 * ساخت یا بازگرداندن یک منو.
	 *
	 * @param string $name نام منو.
	 * @return int شناسه منو.
	 */
	if ( ! function_exists( 'ava_demo_menu' ) ) {
		function ava_demo_menu( $name ) {
			$menu = wp_get_nav_menu_object( $name );

			if ( $menu ) {
				return (int) $menu->term_id;
			}

			$menu_id = wp_create_nav_menu( $name );

			return is_wp_error( $menu_id ) ? 0 : (int) $menu_id;
		}
	}

	$ava_primary_menu = ava_demo_menu( 'منوی اصلی' );
	$ava_footer_menu  = ava_demo_menu( 'منوی پایین صفحه' );

	if ( $ava_primary_menu ) {
		$ava_items = array();

		if ( function_exists( 'wc_get_page_id' ) ) {
			$ava_shop_page = wc_get_page_id( 'shop' );
			if ( $ava_shop_page > 0 ) {
				$ava_items[] = array( 'title' => 'فروشگاه', 'object_id' => $ava_shop_page );
			}
		}

		$ava_items[] = array( 'title' => 'درباره ما', 'object_id' => $ava_about_id );
		$ava_items[] = array( 'title' => 'وبلاگ', 'object_id' => $ava_blog_id );
		$ava_items[] = array( 'title' => 'سؤالات متداول', 'object_id' => $ava_faq_id );
		$ava_items[] = array( 'title' => 'تماس با ما', 'object_id' => $ava_contact_id );

		$ava_existing = wp_get_nav_menu_items( $ava_primary_menu );

		if ( empty( $ava_existing ) ) {
			foreach ( $ava_items as $ava_item ) {
				wp_update_nav_menu_item(
					$ava_primary_menu,
					0,
					array(
						'menu-item-title'     => $ava_item['title'],
						'menu-item-object'    => 'page',
						'menu-item-object-id' => $ava_item['object_id'],
						'menu-item-type'      => 'post_type',
						'menu-item-status'    => 'publish',
					)
				);
			}
		}
	}

	if ( $ava_footer_menu ) {
		$ava_existing_footer = wp_get_nav_menu_items( $ava_footer_menu );

		if ( empty( $ava_existing_footer ) ) {
			foreach ( array(
				array( 'title' => 'درباره ما', 'object_id' => $ava_about_id ),
				array( 'title' => 'تماس با ما', 'object_id' => $ava_contact_id ),
				array( 'title' => 'سؤالات متداول', 'object_id' => $ava_faq_id ),
				array( 'title' => 'قوانین و مقررات', 'object_id' => $ava_terms_id ),
			) as $ava_item ) {
				wp_update_nav_menu_item(
					$ava_footer_menu,
					0,
					array(
						'menu-item-title'     => $ava_item['title'],
						'menu-item-object'    => 'page',
						'menu-item-object-id' => $ava_item['object_id'],
						'menu-item-type'      => 'post_type',
						'menu-item-status'    => 'publish',
					)
				);
			}
		}
	}

	set_theme_mod(
		'nav_menu_locations',
		array(
			'primary' => $ava_primary_menu,
			'footer'  => $ava_footer_menu,
		)
	);

	ava_demo_step( '4-menus-done' );

	/* -------------------------------------------------------------------------
	 * ۵. ابزارک‌ها
	 * ---------------------------------------------------------------------- */
	update_option( 'widget_search', array( 2 => array( 'title' => '' ), '_multiwidget' => 1 ) );
	update_option(
		'widget_categories',
		array(
			2 => array(
				'title'        => 'دسته‌بندی‌ها',
				'count'        => 1,
				'hierarchical' => 1,
				'dropdown'     => 0,
			),
			'_multiwidget' => 1,
		)
	);
	update_option(
		'widget_recent-posts',
		array(
			2 => array(
				'title'  => 'آخرین نوشته‌ها',
				'number' => 5,
			),
			'_multiwidget' => 1,
		)
	);
	update_option(
		'widget_text',
		array(
			2 => array(
				'title'  => 'درباره فروشگاه آوا',
				'text'   => 'آوا یک فروشگاه مینیمال پوشاک و اکسسوری است؛ چند قلم کالای باکیفیت، قیمت شفاف و ارسال سریع.',
				'filter' => 1,
				'visual' => 1,
			),
			3 => array(
				'title'  => 'تماس با ما',
				'text'   => "تلفن: ۰۲۱-۱۲۳۴۵۶۷۸\nایمیل: hello@ava-shop.example\nهر روز ۹ تا ۲۱",
				'filter' => 1,
				'visual' => 1,
			),
			'_multiwidget' => 1,
		)
	);
	update_option(
		'widget_nav_menu',
		array(
			2 => array(
				'title'    => 'دسترسی سریع',
				'nav_menu' => $ava_footer_menu,
			),
			'_multiwidget' => 1,
		)
	);

	update_option(
		'sidebars_widgets',
		array(
			'sidebar-blog' => array( 'search-2', 'categories-2', 'recent-posts-2' ),
			'sidebar-shop' => array(),
			'footer-1'     => array( 'text-2' ),
			'footer-2'     => array( 'nav_menu-2' ),
			'footer-3'     => array( 'text-3' ),
			'wp_inactive_widgets' => array(),
		)
	);

	ava_demo_step( '5-widgets-done' );

	/* -------------------------------------------------------------------------
	 * ۶. نوشته‌های نمونه
	 * ---------------------------------------------------------------------- */
	if ( ! get_page_by_path( 'how-to-choose-size' ) ) {
		$ava_posts = array(
			array(
				'title'   => 'راهنمای انتخاب سایز بدون متر',
				'slug'    => 'how-to-choose-size',
				'excerpt' => 'سه ترفند ساده برای اینکه بدون اندازه‌گیری، سایز درست را انتخاب کنی.',
				'content' => "<p>انتخاب سایز مناسب بیشتر از آنکه به اندازه‌ها مربوط باشد، به الگوی دوخت برند بستگی دارد. سه راهکار عملی:</p>\n<ol><li>یک لباس مشابه که اندازه است را روی زمین صاف کن و عرض زیر بغل و قد آستین را اندازه بگیر.</li><li>به جدول سایز همان محصول نگاه کن، نه جدول کلی سایت.</li><li>اگر بین دو سایز هستی، برای پارچه‌های کشی سایز کوچک‌تر و برای پارچه‌های بدون کشسانی سایز بزرگ‌تر را انتخاب کن.</li></ol>\n<p>در آوا برای هر محصول جدول اندازه دقیق قرار داده‌ایم.</p>",
			),
			array(
				'title'   => 'چطور از لباس‌هایت بیشتر استفاده کنی',
				'slug'    => 'capsule-wardrobe',
				'excerpt' => 'کمد کپسولی یعنی چند قطعه محدود که با هم هماهنگ‌اند؛ راهنمای شروع.',
				'content' => "<p>کمد کپسولی به‌معنای کم داشتن نیست، به‌معنای درست داشتن است. با ۱۲ تا ۱۵ قطعه هماهنگ می‌توانی بیش از یک ماه ترکیب متفاوت بسازی.</p>\n<h3>از کجا شروع کنیم؟</h3>\n<p>با سه رنگ پایه (سفید، سرمه‌ای، خاکی) و پنج قطعه اصلی: تیشرت، پیراهن، شلوار، مانتو یا کت و یک کیف ساده.</p>",
			),
			array(
				'title'   => 'نگهداری از چرم طبیعی',
				'slug'    => 'leather-care',
				'excerpt' => 'چرم با گذر زمان زیباتر می‌شود، به شرطی که درست نگهداری شود.',
				'content' => "<p>چرم طبیعی اگر خشک شود، ترک می‌خورد. ماهی یک‌بار با یک وکس مخصوص چرم آن را تمیز و تغذیه کن. از آب و حرارت مستقیم دور نگه دار و برای خشک شدن، هرگز از سشوار استفاده نکن.</p>",
			),
		);

		foreach ( $ava_posts as $ava_post ) {
			wp_insert_post(
				array(
					'post_title'   => $ava_post['title'],
					'post_name'    => $ava_post['slug'],
					'post_excerpt' => $ava_post['excerpt'],
					'post_content' => $ava_post['content'],
					'post_status'  => 'publish',
					'post_type'    => 'post',
				)
			);
		}
	}

	/* -------------------------------------------------------------------------
	 * ۷. محتوای نمونهٔ ووکامرس
	 *
	 * ساخت دسته‌بندی‌ها، محصولات و کوپن در فایل
	 * wp-content/mu-plugins/ava-demo-content.php انجام می‌شود. دلیل جدا بودن:
	 * هنگام راه‌اندازی خودکار، ووکامرس در همین درخواست تازه فعال شده و ممکن است
	 * کلاس‌هایش بارگذاری نشده باشد؛ mu-plugin در هوک init مطمئن‌ترین جاست.
	 * ---------------------------------------------------------------------- */
	ava_demo_log(
		sprintf(
			'وضعیت: locale=%s, WPLANG=%s, WooCommerce=%s, محصولات mu-plugin.',
			function_exists( 'determine_locale' ) ? determine_locale() : get_locale(),
			(string) get_option( 'WPLANG' ),
			class_exists( 'WooCommerce' ) ? 'فعال' : 'غیرفعال'
		)
	);

	/* -------------------------------------------------------------------------
	 * ۸. افزونهٔ چندزبانه (Polylang) — راه‌اندازی خودکار
	 * ---------------------------------------------------------------------- */
	if ( function_exists( 'PLL' ) ) {
		$ava_pll_options = get_option( 'polylang' );

		if ( ! is_array( $ava_pll_options ) ) {
			$ava_pll_options = array();
		}

		if ( empty( $ava_pll_options['default_lang'] ) ) {
			$ava_pll_options['default_lang'] = 'fa';
		}

		update_option( 'polylang', $ava_pll_options );
	}

	/* -------------------------------------------------------------------------
	 * ۹. پاک‌سازی کش
	 * ---------------------------------------------------------------------- */
	// گزینهٔ permalink_structure ممکن است بعد از راه‌اندازی WP_Rewrite نوشته شده باشد؛
	// در آن حالت شیء زندهٔ WP_Rewrite همچنان ساختار خالی را در حافظه دارد و قواعد
	// پیوندهای یکتا (نوشته‌ها) ساخته نمی‌شوند. اینجا شیء را با گزینه همگام می‌کنیم.
	global $wp_rewrite;
	if ( $wp_rewrite instanceof WP_Rewrite ) {
		$wp_rewrite->init();
	}

	// قواعد ذخیره‌شدهٔ ناقص باید حذف شوند؛ در غیر این صورت
	// wp_rewrite_rules() هر آرایهٔ غیرخالی را دست‌نخورده برمی‌گرداند.
	delete_option( 'rewrite_rules' );

	flush_rewrite_rules( false );
	wp_cache_flush();

	ava_demo_log(
		sprintf(
			'وضعیت نهایی: show_on_front=%s, page_on_front=%s, page_for_posts=%s, برگهٔ خانه=%s, برگهٔ وبلاگ=%s',
			(string) get_option( 'show_on_front' ),
			(string) get_option( 'page_on_front' ),
			(string) get_option( 'page_for_posts' ),
			(string) $ava_home_id,
			(string) $ava_blog_id
		)
	);
	// این گزینه باعث می‌شود نسخهٔ mu-plugin همین اسکریپت (ava-demo-setup.php)
	// دوباره محتوا نسازد.
	update_option( 'ava_demo_core_done', 1 );

	ava_demo_log( 'پایان تنظیمات پایه (برگه‌ها، منوها، ابزارک‌ها، نوشته‌ها).' );

	ava_demo_step( '9-done' );


		update_option( 'ava_demo_core_done', 1 );
	},
	15
);
