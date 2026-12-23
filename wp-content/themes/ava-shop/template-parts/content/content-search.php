<?php
/**
 * کارت نتیجه جست‌وجو.
 *
 * @package Ava_Shop
 */

defined( 'ABSPATH' ) || exit;
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'ava-card ava-card--search' ); ?>>
	<?php ava_shop_post_thumbnail( 'ava-card' ); ?>

	<div class="ava-card__body">
		<span class="ava-card__type">
			<?php
			$ava_type = get_post_type_object( get_post_type() );
			echo esc_html( $ava_type && isset( $ava_type->labels->singular_name ) ? $ava_type->labels->singular_name : get_post_type() );
			?>
		</span>

		<h2 class="ava-card__title">
			<a href="<?php the_permalink(); ?>" rel="bookmark"><?php the_title(); ?></a>
		</h2>

		<div class="ava-card__excerpt">
			<?php the_excerpt(); ?>
		</div>
	</div>
</article>
