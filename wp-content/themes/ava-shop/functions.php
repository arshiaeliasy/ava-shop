<?php
/**
 * Ava Shop — راه‌انداز قالب.
 *
 * این فایل فقط نقش بارگذارنده (bootstrap) دارد؛ منطق هر بخش
 * در پوشه inc/ و به‌صورت جداگانه نگهداری می‌شود.
 *
 * @package Ava_Shop
 */

defined( 'ABSPATH' ) || exit;

define( 'AVA_SHOP_VERSION', '1.0.0' );
define( 'AVA_SHOP_DIR', get_template_directory() );
define( 'AVA_SHOP_URI', get_template_directory_uri() );

require_once AVA_SHOP_DIR . '/inc/setup.php';
require_once AVA_SHOP_DIR . '/inc/template-tags.php';
require_once AVA_SHOP_DIR . '/inc/enqueue.php';
require_once AVA_SHOP_DIR . '/inc/customizer.php';
require_once AVA_SHOP_DIR . '/inc/multilingual.php';
require_once AVA_SHOP_DIR . '/inc/woocommerce.php';
require_once AVA_SHOP_DIR . '/inc/security.php';
require_once AVA_SHOP_DIR . '/inc/seo.php';
require_once AVA_SHOP_DIR . '/inc/three-d.php';
