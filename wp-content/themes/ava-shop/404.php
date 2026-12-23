<?php
/**
 * قالب صفحه ۴۰۴.
 *
 * @package Ava_Shop
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<div class="ava-container ava-layout">
	<main id="primary" class="ava-primary ava-404">
		<p class="ava-404__code"><?php echo esc_html( ava_shop_format_digits( '404' ) ); ?></p>
		<h1 class="ava-404__title"><?php esc_html_e( 'این صفحه پیدا نشد', 'ava-shop' ); ?></h1>
		<p class="ava-404__text">
			<?php esc_html_e( 'ممکن است نشانی تغییر کرده باشد یا محصول موردنظر حذف شده باشد. می‌توانید از جست‌وجو استفاده کنید یا به فروشگاه برگردید.', 'ava-shop' ); ?>
		</p>

		<?php get_search_form(); ?>

		<div class="ava-404__actions">
			<a class="ava-button" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<?php esc_html_e( 'بازگشت به صفحه اصلی', 'ava-shop' ); ?>
			</a>
			<?php if ( function_exists( 'wc_get_page_permalink' ) ) : ?>
				<a class="ava-button ava-button--ghost" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>">
					<?php esc_html_e( 'رفتن به فروشگاه', 'ava-shop' ); ?>
				</a>
			<?php endif; ?>
		</div>
	</main>
</div>

<?php
get_footer();
