<?php
/**
 * قالب آرشیوها (دسته، برچسب، نویسنده، تاریخ).
 *
 * @package Ava_Shop
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<div class="ava-container ava-layout">
	<main id="primary" class="ava-primary">
		<?php if ( have_posts() ) : ?>
			<header class="ava-page-header">
				<?php
				the_archive_title( '<h1 class="ava-page-title">', '</h1>' );
				the_archive_description( '<div class="ava-page-description">', '</div>' );
				?>
			</header>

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
