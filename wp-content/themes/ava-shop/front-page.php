<?php
/**
 * صفحه اصلی سایت.
 *
 * در صورت فعال بودن ووکامرس، دسته‌بندی‌ها و محصولات ویژه نمایش داده
 * می‌شوند؛ در غیر این صورت آخرین نوشته‌ها.
 *
 * @package Ava_Shop
 */

defined( 'ABSPATH' ) || exit;

get_header();

$ava_hero_badge    = get_theme_mod( 'ava_shop_hero_badge', __( 'ارسال سریع به سراسر ایران', 'ava-shop' ) );
$ava_hero_title    = get_theme_mod( 'ava_shop_hero_title', __( 'ساده بخر، راحت بپوش', 'ava-shop' ) );
$ava_hero_subtitle = get_theme_mod( 'ava_shop_hero_subtitle', __( 'مجموعه‌ای منتخب از پوشاک و اکسسوری باکیفیت؛ سفارش آنلاین، پرداخت امن و بازگشت آسان کالا.', 'ava-shop' ) );
$ava_cta1_label    = get_theme_mod( 'ava_shop_hero_cta_label', __( 'مشاهده محصولات', 'ava-shop' ) );
$ava_cta1_url      = get_theme_mod( 'ava_shop_hero_cta_url', '' );
$ava_cta2_label    = get_theme_mod( 'ava_shop_hero_cta2_label', __( 'تماس با ما', 'ava-shop' ) );
$ava_cta2_url      = get_theme_mod( 'ava_shop_hero_cta2_url', '' );
$ava_hero_image    = (int) get_theme_mod( 'ava_shop_hero_image', 0 );

$ava_shop_url = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
$ava_cta1_url = $ava_cta1_url ? $ava_cta1_url : $ava_shop_url;
$ava_cta2_url = $ava_cta2_url ? $ava_cta2_url : home_url( '/contact/' );
?>

<main id="primary" class="ava-primary ava-front">

	<!-- بخش هیرو -->
	<section class="ava-hero">
		<div class="ava-container ava-hero__inner">
			<div class="ava-hero__content">
				<?php if ( $ava_hero_badge ) : ?>
					<span class="ava-hero__badge"><?php echo esc_html( ava_shop_t( $ava_hero_badge ) ); ?></span>
				<?php endif; ?>

				<h1 class="ava-hero__title"><?php echo esc_html( ava_shop_t( $ava_hero_title ) ); ?></h1>
				<p class="ava-hero__subtitle"><?php echo esc_html( ava_shop_t( $ava_hero_subtitle ) ); ?></p>

				<div class="ava-hero__actions">
					<a class="ava-button ava-button--lg" href="<?php echo esc_url( $ava_cta1_url ); ?>">
						<?php echo esc_html( ava_shop_t( $ava_cta1_label ) ); ?>
					</a>
					<a class="ava-button ava-button--lg ava-button--ghost" href="<?php echo esc_url( $ava_cta2_url ); ?>">
						<?php echo esc_html( ava_shop_t( $ava_cta2_label ) ); ?>
					</a>
				</div>

				<ul class="ava-hero__points">
					<li><?php esc_html_e( 'پرداخت امن', 'ava-shop' ); ?></li>
					<li><?php esc_html_e( 'ارسال ۲۴ ساعته', 'ava-shop' ); ?></li>
					<li><?php esc_html_e( '۷ روز ضمانت بازگشت', 'ava-shop' ); ?></li>
				</ul>
			</div>

			<div class="ava-hero__media">
				<?php if ( $ava_hero_image ) : ?>
					<?php
					echo wp_get_attachment_image(
						$ava_hero_image,
						'large',
						false,
						array(
							'class'         => 'ava-hero__image',
							'fetchpriority' => 'high',
						)
					);
					?>
				<?php else : ?>
					<div class="ava-hero__placeholder" aria-hidden="true">
						<span class="ava-hero__placeholder-dot"></span>
						<span><?php esc_html_e( 'تصویر هیرو را از سازگارساز اضافه کنید', 'ava-shop' ); ?></span>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<?php if ( class_exists( 'WooCommerce' ) ) : ?>

		<?php
		$ava_categories = get_terms(
			array(
				'taxonomy'   => 'product_cat',
				'hide_empty' => true,
				'number'     => 4,
				'orderby'    => 'count',
				'order'      => 'DESC',
			)
		);

		if ( ! is_wp_error( $ava_categories ) && ! empty( $ava_categories ) ) :
			?>
			<section class="ava-section ava-categories">
				<div class="ava-container">
					<header class="ava-section__header">
						<h2 class="ava-section__title"><?php esc_html_e( 'خرید بر اساس دسته‌بندی', 'ava-shop' ); ?></h2>
						<a class="ava-section__link" href="<?php echo esc_url( $ava_shop_url ); ?>">
							<?php esc_html_e( 'همه محصولات', 'ava-shop' ); ?>
						</a>
					</header>

					<div class="ava-category-grid">
						<?php foreach ( $ava_categories as $ava_category ) : ?>
							<?php
							$ava_thumb_id = get_term_meta( $ava_category->term_id, 'thumbnail_id', true );
							?>
							<a class="ava-category-card" href="<?php echo esc_url( get_term_link( $ava_category ) ); ?>">
								<span class="ava-category-card__media">
									<?php
									if ( $ava_thumb_id ) {
										echo wp_get_attachment_image( (int) $ava_thumb_id, 'ava-card' );
									}
									?>
								</span>
								<span class="ava-category-card__body">
									<span class="ava-category-card__name"><?php echo esc_html( $ava_category->name ); ?></span>
									<span class="ava-category-card__count">
										<?php
										printf(
											/* translators: %s: product count. */
											esc_html__( '%s کالا', 'ava-shop' ),
											esc_html( ava_shop_format_digits( number_format_i18n( $ava_category->count ) ) )
										);
										?>
									</span>
								</span>
							</a>
						<?php endforeach; ?>
					</div>
				</div>
			</section>
		<?php endif; ?>

		<section class="ava-section ava-featured">
			<div class="ava-container">
				<header class="ava-section__header">
					<h2 class="ava-section__title"><?php esc_html_e( 'پیشنهاد ویژه آوا', 'ava-shop' ); ?></h2>
					<a class="ava-section__link" href="<?php echo esc_url( $ava_shop_url ); ?>">
						<?php esc_html_e( 'مشاهده فروشگاه', 'ava-shop' ); ?>
					</a>
				</header>

				<?php echo do_shortcode( '[products limit="8" columns="4" orderby="popularity" order="DESC"]' ); ?>
			</div>
		</section>

		<?php echo ava_shop_3d_showcase(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- خروجی escape شده در تابع. ?>

		<section class="ava-section ava-on-sale">
			<div class="ava-container">
				<header class="ava-section__header">
					<h2 class="ava-section__title"><?php esc_html_e( 'تخفیف‌دارها', 'ava-shop' ); ?></h2>
				</header>

				<?php echo do_shortcode( '[products limit="4" columns="4" on_sale="true"]' ); ?>
			</div>
		</section>

	<?php else : ?>

		<section class="ava-section">
			<div class="ava-container">
				<header class="ava-section__header">
					<h2 class="ava-section__title"><?php esc_html_e( 'تازه‌ترین نوشته‌ها', 'ava-shop' ); ?></h2>
				</header>

				<div class="ava-post-grid">
					<?php
					$ava_recent = new WP_Query(
						array(
							'posts_per_page'      => 3,
							'ignore_sticky_posts' => true,
						)
					);

					while ( $ava_recent->have_posts() ) :
						$ava_recent->the_post();
						get_template_part( 'template-parts/content/content' );
					endwhile;
					wp_reset_postdata();
					?>
				</div>
			</div>
		</section>

	<?php endif; ?>

	<!-- مزیت‌ها -->
	<section class="ava-section ava-usps">
		<div class="ava-container ava-usp-grid">
			<div class="ava-usp">
				<span class="ava-usp__icon" aria-hidden="true">🚚</span>
				<h3 class="ava-usp__title"><?php esc_html_e( 'ارسال سریع', 'ava-shop' ); ?></h3>
				<p class="ava-usp__text"><?php esc_html_e( 'سفارش‌های ثبت‌شده تا ساعت ۱۴، همان روز ارسال می‌شوند.', 'ava-shop' ); ?></p>
			</div>
			<div class="ava-usp">
				<span class="ava-usp__icon" aria-hidden="true">🔒</span>
				<h3 class="ava-usp__title"><?php esc_html_e( 'پرداخت امن', 'ava-shop' ); ?></h3>
				<p class="ava-usp__text"><?php esc_html_e( 'درگاه بانکی معتبر و رمزنگاری کامل اطلاعات.', 'ava-shop' ); ?></p>
			</div>
			<div class="ava-usp">
				<span class="ava-usp__icon" aria-hidden="true">↩️</span>
				<h3 class="ava-usp__title"><?php esc_html_e( 'بازگشت آسان', 'ava-shop' ); ?></h3>
				<p class="ava-usp__text"><?php esc_html_e( 'تا ۷ روز پس از دریافت، بدون پرسش و پاسخ اضافه.', 'ava-shop' ); ?></p>
			</div>
			<div class="ava-usp">
				<span class="ava-usp__icon" aria-hidden="true">💬</span>
				<h3 class="ava-usp__title"><?php esc_html_e( 'پشتیبانی واقعی', 'ava-shop' ); ?></h3>
				<p class="ava-usp__text"><?php esc_html_e( 'هر روز از ۹ صبح تا ۹ شب، پاسخ‌گوی شما هستیم.', 'ava-shop' ); ?></p>
			</div>
		</div>
	</section>

	<!-- فراخوان پایانی -->
	<section class="ava-section ava-cta">
		<div class="ava-container ava-cta__inner">
			<div>
				<h2 class="ava-cta__title"><?php esc_html_e( 'اولین خریدت را با تخفیف شروع کن', 'ava-shop' ); ?></h2>
				<p class="ava-cta__text"><?php esc_html_e( 'با عضویت در خبرنامه، کد تخفیف ۱۰٪ برای سفارش نخست دریافت می‌کنی.', 'ava-shop' ); ?></p>
			</div>
			<a class="ava-button ava-button--lg" href="<?php echo esc_url( $ava_shop_url ); ?>">
				<?php esc_html_e( 'شروع خرید', 'ava-shop' ); ?>
			</a>
		</div>
	</section>

</main>

<?php
get_footer();
