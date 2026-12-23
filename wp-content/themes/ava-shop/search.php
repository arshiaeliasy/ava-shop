<?php
/**
 * قالب نتایج جست‌وجو.
 *
 * @package Ava_Shop
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<div class="ava-container ava-layout">
	<main id="primary" class="ava-primary">
		<header class="ava-page-header">
			<h1 class="ava-page-title">
				<?php
				printf(
					/* translators: %s: search query. */
					esc_html__( 'نتایج جست‌وجو برای: %s', 'ava-shop' ),
					'<span class="ava-search-term">' . esc_html( get_search_query() ) . '</span>'
				);
				?>
			</h1>
			<?php
			global $wp_query;
			if ( isset( $wp_query->found_posts ) ) :
				?>
				<p class="ava-page-description">
					<?php
					printf(
						/* translators: %s: number of results. */
						esc_html__( '%s مورد پیدا شد.', 'ava-shop' ),
						esc_html( ava_shop_format_digits( number_format_i18n( $wp_query->found_posts ) ) )
					);
					?>
				</p>
			<?php endif; ?>
			<?php get_search_form(); ?>
		</header>

		<?php if ( have_posts() ) : ?>
			<div class="ava-post-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/content/content', 'search' );
				endwhile;
				?>
			</div>

			<?php ava_shop_pagination(); ?>
		<?php else : ?>
			<?php get_template_part( 'template-parts/content/content', 'none' ); ?>
		<?php endif; ?>
	</main>

	<?php get_sidebar(); ?>
</div>

<?php
get_footer();
