<?php
/**
 * Template Name: تمام‌عرض (بدون ستون کنار)
 * Template Post Type: page
 *
 * قالب برگه‌های تمام‌عرض؛ مناسب صفحه‌های فرود، «درباره ما» و
 * برگه‌هایی که با ویرایشگر بلوکی ساخته می‌شوند.
 *
 * @package Ava_Shop
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<div class="ava-container ava-layout ava-layout--full">
	<main id="primary" class="ava-primary">
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'ava-entry ava-entry--page' ); ?>>
				<?php if ( ! is_front_page() ) : ?>
					<header class="ava-entry__header">
						<h1 class="ava-entry__title"><?php the_title(); ?></h1>
					</header>
				<?php endif; ?>

				<div class="ava-entry__content ava-entry__content--full">
					<?php the_content(); ?>
				</div>
			</article>
			<?php
		endwhile;
		?>
	</main>
</div>

<?php
get_footer();
