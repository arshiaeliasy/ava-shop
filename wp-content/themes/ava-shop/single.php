<?php
/**
 * قالب نمایش یک نوشته.
 *
 * @package Ava_Shop
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<div class="ava-container ava-layout">
	<main id="primary" class="ava-primary">
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'ava-entry ava-entry--single' ); ?>>
				<header class="ava-entry__header">
					<?php
					$ava_categories = get_the_category_list( '، ' );
					if ( $ava_categories ) :
						?>
						<div class="ava-entry__cats"><?php echo wp_kses_post( $ava_categories ); ?></div>
					<?php endif; ?>

					<h1 class="ava-entry__title"><?php the_title(); ?></h1>
					<?php ava_shop_post_meta(); ?>
				</header>

				<?php if ( has_post_thumbnail() ) : ?>
					<figure class="ava-entry__thumbnail">
						<?php the_post_thumbnail( 'ava-wide' ); ?>
					</figure>
				<?php endif; ?>

				<div class="ava-entry__content">
					<?php
					the_content();

					wp_link_pages(
						array(
							'before' => '<nav class="ava-page-links">' . esc_html__( 'صفحه‌ها:', 'ava-shop' ),
							'after'  => '</nav>',
						)
					);
					?>
				</div>

				<footer class="ava-entry__footer">
					<?php the_tags( '<div class="ava-tags">', '', '</div>' ); ?>
				</footer>
			</article>

			<?php
			the_post_navigation(
				array(
					'prev_text' => '<span class="ava-nav-post__label">' . esc_html__( 'نوشته پیشین', 'ava-shop' ) . '</span><span class="ava-nav-post__title">%title</span>',
					'next_text' => '<span class="ava-nav-post__label">' . esc_html__( 'نوشته بعدی', 'ava-shop' ) . '</span><span class="ava-nav-post__title">%title</span>',
					'class'     => 'ava-post-navigation',
				)
			);

			if ( comments_open() || get_comments_number() ) {
				comments_template();
			}
		endwhile;
		?>
	</main>

	<?php get_sidebar(); ?>
</div>

<?php
get_footer();
