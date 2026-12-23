<?php
/**
 * بخش دیدگاه‌ها.
 *
 * @package Ava_Shop
 */

defined( 'ABSPATH' ) || exit;

/*
 * اگر نوشته با رمز محافظت شده و کاربر رمز را وارد نکرده باشد،
 * دیدگاه‌ها نمایش داده نمی‌شوند.
 */
if ( post_password_required() ) {
	return;
}
?>

<section id="comments" class="ava-comments">

	<?php if ( have_comments() ) : ?>
		<h2 class="ava-comments__title">
			<?php
			$ava_comment_count = get_comments_number();
			printf(
				/* translators: %s: comment count. */
				esc_html( _n( '%s دیدگاه', '%s دیدگاه', $ava_comment_count, 'ava-shop' ) ),
				esc_html( ava_shop_format_digits( number_format_i18n( $ava_comment_count ) ) )
			);
			?>
		</h2>

		<ol class="ava-comment-list">
			<?php
			wp_list_comments(
				array(
					'style'       => 'ol',
					'short_ping'  => true,
					'avatar_size' => 48,
				)
			);
			?>
		</ol>

		<?php
		the_comments_navigation(
			array(
				'prev_text' => esc_html__( 'دیدگاه‌های پیشین', 'ava-shop' ),
				'next_text' => esc_html__( 'دیدگاه‌های بعدی', 'ava-shop' ),
			)
		);
		?>

		<?php if ( ! comments_open() ) : ?>
			<p class="ava-comments__closed"><?php esc_html_e( 'دیدگاه‌ها برای این نوشته بسته شده است.', 'ava-shop' ); ?></p>
		<?php endif; ?>
	<?php endif; ?>

	<?php
	comment_form(
		array(
			'title_reply'          => esc_html__( 'دیدگاه خود را بنویسید', 'ava-shop' ),
			'title_reply_before'   => '<h2 id="reply-title" class="ava-comments__title comment-reply-title">',
			'title_reply_after'    => '</h2>',
			'comment_notes_before' => '<p class="ava-comments__notes">' . esc_html__( 'نشانی ایمیل شما منتشر نمی‌شود.', 'ava-shop' ) . '</p>',
			'label_submit'         => esc_html__( 'ارسال دیدگاه', 'ava-shop' ),
			'class_submit'         => 'ava-button',
			'comment_field'        => '<p class="comment-form-comment"><label for="comment">' . esc_html__( 'دیدگاه', 'ava-shop' ) . '</label><textarea id="comment" name="comment" cols="45" rows="6" required></textarea></p>',
		)
	);
	?>
</section>
