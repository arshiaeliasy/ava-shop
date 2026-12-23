<?php
/**
 * ستون کنارِ فروشگاه.
 *
 * ووکامرس برای نمایش ستون کنار، این فایل را بارگذاری می‌کند
 * (get_sidebar( 'shop' )).
 *
 * @package Ava_Shop
 */

defined( 'ABSPATH' ) || exit;

if ( ! is_active_sidebar( 'sidebar-shop' ) ) {
	return;
}
?>
<aside id="secondary" class="ava-sidebar ava-sidebar--shop"
	aria-label="<?php esc_attr_e( 'ستون کنار فروشگاه', 'ava-shop' ); ?>">
	<?php dynamic_sidebar( 'sidebar-shop' ); ?>
</aside>
