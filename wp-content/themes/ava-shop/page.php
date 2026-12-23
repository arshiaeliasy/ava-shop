<?php
/**
 * قالب برگه ثابت.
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
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'ava-entry ava-entry--page' ); ?>>
				<header class="ava-entry__header">
					<h1 class="ava-entry__title"><?php the_title(); ?></h1>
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
			</article>
			<?php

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
