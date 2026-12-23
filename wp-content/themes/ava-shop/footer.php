<?php
/**
 * پایین صفحه.
 *
 * @package Ava_Shop
 */

?>
	</div><!-- #content -->

	<?php if ( ava_shop_has_footer_widgets() ) : ?>
		<div class="ava-footer-widgets">
			<div class="ava-container ava-footer-widgets__grid">
				<?php for ( $ava_i = 1; $ava_i <= 3; $ava_i++ ) : ?>
					<?php if ( is_active_sidebar( 'footer-' . $ava_i ) ) : ?>
						<div class="ava-footer-column">
							<?php dynamic_sidebar( 'footer-' . $ava_i ); ?>
						</div>
					<?php endif; ?>
				<?php endfor; ?>
			</div>
		</div>
	<?php endif; ?>

	<footer id="colophon" class="ava-site-footer">
		<div class="ava-container ava-footer-inner">
			<div class="ava-footer-brand">
				<?php ava_shop_site_branding(); ?>
				<?php
				$ava_note = get_theme_mod( 'ava_shop_footer_note' );
				if ( $ava_note ) :
					?>
					<p class="ava-footer-note"><?php echo wp_kses_post( ava_shop_t( $ava_note ) ); ?></p>
				<?php endif; ?>
			</div>

			<?php
			if ( has_nav_menu( 'footer' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'container'      => 'nav',
						'container_class'=> 'ava-footer-nav',
						'container_aria_label' => __( 'منوی پایین صفحه', 'ava-shop' ),
						'menu_class'     => 'ava-footer-menu',
						'depth'          => 1,
					)
				);
			}
			?>

			<?php ava_shop_language_switcher(); ?>
		</div>

		<div class="ava-container ava-footer-bottom">
			<p class="ava-copyright">
				<?php
				$ava_copyright = get_theme_mod( 'ava_shop_footer_text' );
				if ( $ava_copyright ) {
					echo wp_kses_post( ava_shop_t( $ava_copyright ) );
				} else {
					printf(
						/* translators: 1: current year, 2: site name. */
						esc_html__( '© %1$s تمامی حقوق برای %2$s محفوظ است.', 'ava-shop' ),
						esc_html( ava_shop_format_digits( gmdate( 'Y' ) ) ),
						esc_html( get_bloginfo( 'name' ) )
					);
				}
				?>
			</p>
			<p class="ava-credits">
				<?php
				printf(
					/* translators: %s: theme name. */
					esc_html__( 'طراحی‌شده با قالب %s', 'ava-shop' ),
					'<a href="https://github.com/ava-shop/ava-shop" rel="nofollow">Ava Shop</a>'
				);
				?>
			</p>
		</div>
	</footer>
</div><!-- #page -->

<?php wp_footer(); ?>
</body>
</html>
