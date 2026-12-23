<?php
/**
 * المان‌های سه‌بعدی.
 *
 * ویترین حلقه‌ای محصولات با CSS 3D، کارت‌های چرخان و عمق پارالاکس.
 * همه‌چیز بدون وابستگی خارجی و به‌صورت تدریجی کار می‌کند: اگر جاوااسکریپت
 * اجرا نشود یا کاربر حرکت کم را ترجیح دهد، همان ویترین به شکل شبکهٔ ساده
 * نمایش داده می‌شود.
 *
 * @package Ava_Shop
 */

defined( 'ABSPATH' ) || exit;

/**
 * بارگذاری استایل و اسکریپت المان‌های سه‌بعدی.
 */
function ava_shop_enqueue_3d() {
	wp_enqueue_style(
		'ava-shop-3d',
		AVA_SHOP_URI . '/assets/css/three-d.css',
		array( 'ava-shop-theme' ),
		ava_shop_asset_version( 'assets/css/three-d.css' )
	);

	wp_enqueue_script(
		'ava-shop-3d',
		AVA_SHOP_URI . '/assets/js/three-d.js',
		array(),
		ava_shop_asset_version( 'assets/js/three-d.js' ),
		true
	);
}
add_action( 'wp_enqueue_scripts', 'ava_shop_enqueue_3d', 25 );

/**
 * محصولاتی که در ویترین سه‌بعدی نمایش داده می‌شوند.
 *
 * @param int $limit تعداد.
 * @return WC_Product[]
 */
function ava_shop_3d_products( $limit = 6 ) {
	if ( ! function_exists( 'wc_get_products' ) ) {
		return array();
	}

	$ids = wc_get_products(
		array(
			'status'   => 'publish',
			'limit'    => $limit,
			'featured' => true,
			'return'   => 'ids',
		)
	);

	if ( count( $ids ) < 3 ) {
		$ids = wc_get_products(
			array(
				'status'  => 'publish',
				'limit'   => $limit,
				'orderby' => 'total_sales',
				'order'   => 'DESC',
				'return'  => 'ids',
			)
		);
	}

	$products = array();
	foreach ( $ids as $id ) {
		$product = wc_get_product( $id );
		if ( $product instanceof WC_Product ) {
			$products[] = $product;
		}
	}

	return $products;
}

/**
 * ویترین حلقه‌ای سه‌بعدی.
 *
 * @param array $args آرگومان‌ها: limit و title.
 * @return string
 */
function ava_shop_3d_showcase( $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'limit' => 6,
			'title' => __( 'ویترین سه‌بعدی', 'ava-shop' ),
		)
	);

	$products = ava_shop_3d_products( (int) $args['limit'] );

	if ( count( $products ) < 3 ) {
		return '';
	}

	ob_start();
	?>
	<section class="ava-section ava-showcase-section">
		<div class="ava-container">
			<?php if ( $args['title'] ) : ?>
				<header class="ava-section__header">
					<h2 class="ava-section__title"><?php echo esc_html( ava_shop_t( $args['title'] ) ); ?></h2>
					<a class="ava-section__link" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>">
						<?php esc_html_e( 'مشاهده فروشگاه', 'ava-shop' ); ?>
					</a>
				</header>
			<?php endif; ?>

			<div class="ava-showcase" data-ava-showcase>
				<div class="ava-showcase__viewport">
					<p class="ava-showcase__hint" data-ava-showcase-hint>
						<?php esc_html_e( 'برای چرخاندن ویترین، آن را بکشید.', 'ava-shop' ); ?>
					</p>

					<div class="ava-showcase__stage" data-ava-showcase-stage role="group" aria-label="<?php esc_attr_e( 'ویترین محصولات', 'ava-shop' ); ?>">
						<div class="ava-showcase__ring" data-ava-showcase-ring>
							<?php foreach ( $products as $ava_3d_index => $ava_3d_product ) : ?>
								<?php
								$ava_3d_image = $ava_3d_product->get_image( 'ava-card', array( 'loading' => 'lazy' ) );
								$ava_3d_image = $ava_3d_image ? $ava_3d_image : '<span class="ava-showcase__blank" aria-hidden="true"></span>';
								?>
								<article class="ava-showcase__item" data-ava-showcase-item>
									<a class="ava-showcase__card" href="<?php echo esc_url( $ava_3d_product->get_permalink() ); ?>">
										<span class="ava-showcase__media">
											<?php echo $ava_3d_image; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- خروجی wp_get_attachment_image. ?>
											<span class="ava-showcase__glare" aria-hidden="true"></span>
										</span>
										<span class="ava-showcase__body">
											<span class="ava-showcase__name"><?php echo esc_html( $ava_3d_product->get_name() ); ?></span>
											<span class="ava-showcase__price"><?php echo wp_kses_post( $ava_3d_product->get_price_html() ); ?></span>
										</span>
									</a>
								</article>
							<?php endforeach; ?>
						</div>
					</div>

					<div class="ava-showcase__controls">
						<button type="button" class="ava-showcase__nav" data-ava-showcase-prev aria-label="<?php esc_attr_e( 'محصول قبلی', 'ava-shop' ); ?>">‹</button>
						<button type="button" class="ava-showcase__nav" data-ava-showcase-next aria-label="<?php esc_attr_e( 'محصول بعدی', 'ava-shop' ); ?>">›</button>
						<button type="button" class="ava-showcase__toggle" data-ava-showcase-toggle aria-pressed="false">
							<?php esc_html_e( 'چرخش خودکار', 'ava-shop' ); ?>
						</button>
					</div>
				</div>
			</div>
		</div>
	</section>
	<?php
	return (string) ob_get_clean();
}

/**
 * شورت‌کد ویترین سه‌بعدی.
 *
 * @param array $atts ویژگی‌ها.
 * @return string
 */
function ava_shop_3d_shortcode( $atts ) {
	$atts = shortcode_atts(
		array(
			'limit' => 6,
			'title' => '',
		),
		$atts,
		'ava_showcase_3d'
	);

	return ava_shop_3d_showcase( $atts );
}
add_shortcode( 'ava_showcase_3d', 'ava_shop_3d_shortcode' );
