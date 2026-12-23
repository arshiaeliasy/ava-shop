<?php
/**
 * قالب پیش‌فرض: فهرست نوشته‌ها (وبلاگ).
 *
 * @package Ava_Shop
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<div class="ava-container ava-layout">
	<main id="primary" class="ava-primary">
		<?php if ( have_posts() ) : ?>

			<?php if ( is_home() && ! is_front_page() ) : ?>
				<header class="ava-page-header">
					<h1 class="ava-page-title"><?php single_post_title(); ?></h1>
					<?php
					$ava_description = get_bloginfo( 'description', 'display' );
					if ( $ava_description ) :
						?>
						<p class="ava-page-description"><?php echo esc_html( $ava_description ); ?></p>
					<?php endif; ?>
				</header>
			<?php endif; ?>

			<div class="ava-post-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/content/content', get_post_type() );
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
