<?php
/**
 * تنظیمات سازگارساز (Customizer).
 *
 * @package Ava_Shop
 */

defined( 'ABSPATH' ) || exit;

/**
 * پاک‌سازی مقدار چک‌باکس.
 *
 * @param mixed $value مقدار ورودی.
 * @return bool
 */
function ava_shop_sanitize_checkbox( $value ) {
	return (bool) $value;
}

/**
 * پاک‌سازی انتخاب از میان گزینه‌های مجاز.
 *
 * @param string               $value   مقدار ورودی.
 * @param WP_Customize_Setting $setting شیء تنظیم.
 * @return string
 */
function ava_shop_sanitize_select( $value, $setting ) {
	$choices = $setting->manager->get_control( $setting->id )->choices;

	return array_key_exists( $value, $choices ) ? $value : $setting->default;
}

/**
 * ثبت تنظیمات.
 *
 * @param WP_Customize_Manager $wp_customize شیء سازگارساز.
 */
function ava_shop_customize_register( $wp_customize ) {
	$wp_customize->get_setting( 'blogname' )->transport        = 'postMessage';
	$wp_customize->get_setting( 'blogdescription' )->transport = 'postMessage';

	/* ---------------------------------------------------------------------
	 * بخش ۱: ظاهر و رنگ
	 * ------------------------------------------------------------------ */
	$wp_customize->add_section(
		'ava_shop_appearance',
		array(
			'title'       => __( 'ظاهر فروشگاه آوا', 'ava-shop' ),
			'priority'    => 25,
			'description' => __( 'رنگ تأکیدی، اعداد فارسی و هدر چسبان.', 'ava-shop' ),
		)
	);

	$wp_customize->add_setting(
		'ava_shop_accent_color',
		array(
			'default'           => '#2563eb',
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'refresh',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'ava_shop_accent_color',
			array(
				'label'   => __( 'رنگ تأکیدی', 'ava-shop' ),
				'section' => 'ava_shop_appearance',
			)
		)
	);

	$wp_customize->add_setting(
		'ava_shop_persian_digits',
		array(
			'default'           => true,
			'sanitize_callback' => 'ava_shop_sanitize_checkbox',
		)
	);
	$wp_customize->add_control(
		'ava_shop_persian_digits',
		array(
			'label'       => __( 'نمایش اعداد فارسی در نسخه فارسی', 'ava-shop' ),
			'description' => __( 'قیمت‌ها و شمارنده‌ها با ارقام ۰۱۲۳ نمایش داده می‌شوند.', 'ava-shop' ),
			'section'     => 'ava_shop_appearance',
			'type'        => 'checkbox',
		)
	);

	$wp_customize->add_setting(
		'ava_shop_sticky_header',
		array(
			'default'           => true,
			'sanitize_callback' => 'ava_shop_sanitize_checkbox',
		)
	);
	$wp_customize->add_control(
		'ava_shop_sticky_header',
		array(
			'label'   => __( 'هدر چسبان هنگام اسکرول', 'ava-shop' ),
			'section' => 'ava_shop_appearance',
			'type'    => 'checkbox',
		)
	);

	/* ---------------------------------------------------------------------
	 * بخش ۲: بخش هیرو صفحه اصلی
	 * ------------------------------------------------------------------ */
	$wp_customize->add_section(
		'ava_shop_hero',
		array(
			'title'    => __( 'بخش هیرو صفحه اصلی', 'ava-shop' ),
			'priority' => 26,
		)
	);

	$hero_fields = array(
		'ava_shop_hero_badge'     => array(
			'label'   => __( 'برچسب کوچک بالای عنوان', 'ava-shop' ),
			'default' => __( 'ارسال سریع به سراسر ایران', 'ava-shop' ),
		),
		'ava_shop_hero_title'     => array(
			'label'   => __( 'عنوان هیرو', 'ava-shop' ),
			'default' => __( 'ساده بخر، راحت بپوش', 'ava-shop' ),
		),
		'ava_shop_hero_subtitle'  => array(
			'label'   => __( 'توضیح هیرو', 'ava-shop' ),
			'default' => __( 'مجموعه‌ای منتخب از پوشاک و اکسسوری باکیفیت؛ سفارش آنلاین، پرداخت امن و بازگشت آسان کالا.', 'ava-shop' ),
		),
		'ava_shop_hero_cta_label' => array(
			'label'   => __( 'متن دکمه اصلی', 'ava-shop' ),
			'default' => __( 'مشاهده محصولات', 'ava-shop' ),
		),
		'ava_shop_hero_cta_url'   => array(
			'label'   => __( 'لینک دکمه اصلی', 'ava-shop' ),
			'default' => '',
			'type'    => 'url',
		),
		'ava_shop_hero_cta2_label'=> array(
			'label'   => __( 'متن دکمه دوم', 'ava-shop' ),
			'default' => __( 'تماس با ما', 'ava-shop' ),
		),
		'ava_shop_hero_cta2_url'  => array(
			'label'   => __( 'لینک دکمه دوم', 'ava-shop' ),
			'default' => '',
			'type'    => 'url',
		),
	);

	foreach ( $hero_fields as $setting_id => $field ) {
		$wp_customize->add_setting(
			$setting_id,
			array(
				'default'           => $field['default'],
				'sanitize_callback' => isset( $field['type'] ) && 'url' === $field['type'] ? 'esc_url_raw' : 'sanitize_text_field',
			)
		);
		$wp_customize->add_control(
			$setting_id,
			array(
				'label'   => $field['label'],
				'section' => 'ava_shop_hero',
				'type'    => isset( $field['type'] ) ? $field['type'] : 'text',
			)
		);
	}

	$wp_customize->add_setting(
		'ava_shop_hero_image',
		array(
			'default'           => '',
			'sanitize_callback' => 'absint',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Media_Control(
			$wp_customize,
			'ava_shop_hero_image',
			array(
				'label'     => __( 'تصویر هیرو', 'ava-shop' ),
				'section'   => 'ava_shop_hero',
				'mime_type' => 'image',
			)
		)
	);

	/* ---------------------------------------------------------------------
	 * بخش ۳: اطلاعات تماس
	 * ------------------------------------------------------------------ */
	$wp_customize->add_section(
		'ava_shop_contact',
		array(
			'title'    => __( 'اطلاعات تماس', 'ava-shop' ),
			'priority' => 27,
		)
	);

	$contact_fields = array(
		'ava_shop_phone'     => __( 'تلفن', 'ava-shop' ),
		'ava_shop_email'     => __( 'ایمیل', 'ava-shop' ),
		'ava_shop_address'   => __( 'نشانی', 'ava-shop' ),
		'ava_shop_instagram' => __( 'نشانی اینستاگرام (URL)', 'ava-shop' ),
		'ava_shop_telegram'  => __( 'نشانی تلگرام (URL)', 'ava-shop' ),
		'ava_shop_whatsapp'  => __( 'شماره واتس‌اپ (با کد کشور)', 'ava-shop' ),
	);

	foreach ( $contact_fields as $setting_id => $label ) {
		$is_url = in_array( $setting_id, array( 'ava_shop_instagram', 'ava_shop_telegram' ), true );

		$wp_customize->add_setting(
			$setting_id,
			array(
				'default'           => '',
				'sanitize_callback' => $is_url ? 'esc_url_raw' : 'sanitize_text_field',
			)
		);
		$wp_customize->add_control(
			$setting_id,
			array(
				'label'   => $label,
				'section' => 'ava_shop_contact',
				'type'    => $is_url ? 'url' : 'text',
			)
		);
	}

	/* ---------------------------------------------------------------------
	 * بخش ۴: پایین صفحه
	 * ------------------------------------------------------------------ */
	$wp_customize->add_section(
		'ava_shop_footer',
		array(
			'title'    => __( 'پایین صفحه', 'ava-shop' ),
			'priority' => 28,
		)
	);

	$wp_customize->add_setting(
		'ava_shop_footer_text',
		array(
			'default'           => '',
			'sanitize_callback' => 'wp_kses_post',
		)
	);
	$wp_customize->add_control(
		'ava_shop_footer_text',
		array(
			'label'       => __( 'متن کپی‌رایت', 'ava-shop' ),
			'description' => __( 'اگر خالی بماند، نام سایت به‌همراه سال جاری نمایش داده می‌شود.', 'ava-shop' ),
			'section'     => 'ava_shop_footer',
			'type'        => 'textarea',
		)
	);

	$wp_customize->add_setting(
		'ava_shop_footer_note',
		array(
			'default'           => '',
			'sanitize_callback' => 'wp_kses_post',
		)
	);
	$wp_customize->add_control(
		'ava_shop_footer_note',
		array(
			'label'   => __( 'یادداشت کوتاه پایین صفحه', 'ava-shop' ),
			'section' => 'ava_shop_footer',
			'type'    => 'textarea',
		)
	);
}
add_action( 'customize_register', 'ava_shop_customize_register' );

/**
 * اسکریپت پیش‌نمایش زنده در سازگارساز.
 */
function ava_shop_customize_preview_js() {
	wp_enqueue_script(
		'ava-shop-customizer',
		AVA_SHOP_URI . '/assets/js/customizer.js',
		array( 'customize-preview' ),
		AVA_SHOP_VERSION,
		true
	);
}
add_action( 'customize_preview_init', 'ava_shop_customize_preview_js' );
