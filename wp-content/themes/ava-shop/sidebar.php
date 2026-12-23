<?php
/**
 * ستون کنارِ وبلاگ.
 *
 * @package Ava_Shop
 */

defined( 'ABSPATH' ) || exit;

if ( ! is_active_sidebar( 'sidebar-blog' ) ) {
	return;
}
?>
<aside id="secondary" class="ava-sidebar" aria-label="<?php esc_attr_e( 'ستون کنار', 'ava-shop' ); ?>">
	<?php dynamic_sidebar( 'sidebar-blog' ); ?>
</aside>
