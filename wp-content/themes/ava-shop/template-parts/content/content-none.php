<?php
/**
 * پیام «چیزی پیدا نشد».
 *
 * @package Ava_Shop
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="ava-no-results">
	<h2 class="ava-no-results__title"><?php esc_html_e( 'چیزی پیدا نشد', 'ava-shop' ); ?></h2>

	<?php if ( is_search() ) : ?>
		<p><?php esc_html_e( 'برای عبارت جست‌وجوشده نتیجه‌ای نداشتیم. عبارت دیگری را امتحان کنید یا از دسته‌بندی‌ها استفاده کنید.', 'ava-shop' ); ?></p>
		<?php get_search_form(); ?>
	<?php else : ?>
		<p><?php esc_html_e( 'اینجا هنوز محتوایی منتشر نشده است. کمی بعد دوباره سر بزنید.', 'ava-shop' ); ?></p>
		<?php get_search_form(); ?>
	<?php endif; ?>
</section>
