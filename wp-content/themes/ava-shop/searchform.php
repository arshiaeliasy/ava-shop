<?php
/**
 * فرم جست‌وجو.
 *
 * @package Ava_Shop
 */

defined( 'ABSPATH' ) || exit;

$ava_search_id = 'ava-search-' . wp_unique_id();
?>
<form role="search" method="get" class="ava-search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $ava_search_id ); ?>">
		<?php esc_html_e( 'جست‌وجو در سایت', 'ava-shop' ); ?>
	</label>
	<input type="search" id="<?php echo esc_attr( $ava_search_id ); ?>" class="ava-search-field"
		placeholder="<?php echo esc_attr( ava_shop_t( __( 'نام محصول یا نوشته را بنویسید…', 'ava-shop' ) ) ); ?>"
		value="<?php echo esc_attr( get_search_query() ); ?>" name="s" required />
	<?php
	// فقط در برگه‌های فروشگاه جست‌وجو را به محصولات محدود می‌کنیم؛
	// در وبلاگ، جست‌وجو باید نوشته‌ها را هم پیدا کند.
	if (
		class_exists( 'WooCommerce' )
		&& ( ( function_exists( 'is_shop' ) && is_shop() ) || ( function_exists( 'is_product_taxonomy' ) && is_product_taxonomy() ) )
	) :
		?>
		<input type="hidden" name="post_type" value="product" />
	<?php endif; ?>
	<button type="submit" class="ava-search-submit">
		<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
			stroke-linecap="round" aria-hidden="true" focusable="false">
			<circle cx="11" cy="11" r="7" />
			<path d="m20 20-3.6-3.6" />
		</svg>
		<span class="screen-reader-text"><?php esc_html_e( 'جست‌وجو', 'ava-shop' ); ?></span>
	</button>
</form>
