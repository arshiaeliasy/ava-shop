<?php
/**
 * کارت نوشته در فهرست‌ها.
 *
 * @package Ava_Shop
 */

defined( 'ABSPATH' ) || exit;
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'ava-card' ); ?>>
	<?php ava_shop_post_thumbnail( 'ava-card' ); ?>

	<div class="ava-card__body">
		<?php if ( 'post' === get_post_type() ) : ?>
			<?php ava_shop_post_meta(); ?>
		<?php endif; ?>

		<h2 class="ava-card__title">
			<a href="<?php the_permalink(); ?>" rel="bookmark"><?php the_title(); ?></a>
		</h2>

		<div class="ava-card__excerpt">
			<?php the_excerpt(); ?>
		</div>

		<a class="ava-card__more" href="<?php the_permalink(); ?>">
			<?php esc_html_e( 'ادامه مطلب', 'ava-shop' ); ?>
			<span aria-hidden="true">←</span>
		</a>
	</div>
</article>
