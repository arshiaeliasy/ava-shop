<?php
/**
 * هدر سایت.
 *
 * @package Ava_Shop
 */

?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div id="page" class="ava-site">
	<a class="ava-skip-link" href="#content"><?php esc_html_e( 'رفتن به محتوای اصلی', 'ava-shop' ); ?></a>

	<?php
	$ava_contact = ava_shop_contact_info();
	$ava_has_topbar = $ava_contact['phone'] || $ava_contact['email'] || $ava_contact['address']
		|| $ava_contact['instagram'] || $ava_contact['telegram'] || $ava_contact['whatsapp'];
	?>

	<?php if ( $ava_has_topbar ) : ?>
		<div class="ava-topbar">
			<div class="ava-container ava-topbar__inner">
				<div class="ava-topbar__contact">
					<?php if ( $ava_contact['phone'] ) : ?>
						<a href="<?php echo esc_url( 'tel:' . preg_replace( '/[^0-9+]/', '', $ava_contact['phone'] ) ); ?>">
							<?php echo esc_html( ava_shop_t( $ava_contact['phone'] ) ); ?>
						</a>
					<?php endif; ?>
					<?php if ( $ava_contact['email'] ) : ?>
						<a href="<?php echo esc_url( 'mailto:' . $ava_contact['email'] ); ?>">
							<?php echo esc_html( $ava_contact['email'] ); ?>
						</a>
					<?php endif; ?>
					<?php if ( $ava_contact['address'] ) : ?>
						<span class="ava-topbar__address"><?php echo esc_html( ava_shop_t( $ava_contact['address'] ) ); ?></span>
					<?php endif; ?>
				</div>

				<div class="ava-topbar__actions">
					<?php if ( $ava_contact['instagram'] ) : ?>
						<a href="<?php echo esc_url( $ava_contact['instagram'] ); ?>" target="_blank" rel="noopener noreferrer nofollow">
							<?php esc_html_e( 'اینستاگرام', 'ava-shop' ); ?>
						</a>
					<?php endif; ?>
					<?php if ( $ava_contact['telegram'] ) : ?>
						<a href="<?php echo esc_url( $ava_contact['telegram'] ); ?>" target="_blank" rel="noopener noreferrer nofollow">
							<?php esc_html_e( 'تلگرام', 'ava-shop' ); ?>
						</a>
					<?php endif; ?>
					<?php if ( $ava_contact['whatsapp'] ) : ?>
						<a href="<?php echo esc_url( 'https://wa.me/' . preg_replace( '/[^0-9]/', '', $ava_contact['whatsapp'] ) ); ?>" target="_blank" rel="noopener noreferrer nofollow">
							<?php esc_html_e( 'واتس‌اپ', 'ava-shop' ); ?>
						</a>
					<?php endif; ?>
					<?php ava_shop_language_switcher(); ?>
				</div>
			</div>
		</div>
	<?php endif; ?>

	<header id="masthead" class="ava-site-header">
		<div class="ava-container ava-header-inner">
			<button class="ava-nav-toggle" type="button" aria-controls="ava-primary-menu" aria-expanded="false"
				data-ava-nav-toggle>
				<span class="ava-nav-toggle__bars" aria-hidden="true"></span>
				<span class="screen-reader-text"><?php esc_html_e( 'نمایش منو', 'ava-shop' ); ?></span>
			</button>

			<div class="ava-site-branding">
				<?php ava_shop_site_branding(); ?>
			</div>

			<nav class="ava-nav" aria-label="<?php esc_attr_e( 'منوی اصلی', 'ava-shop' ); ?>">
				<?php ava_shop_primary_nav(); ?>
			</nav>

			<div class="ava-header-actions">
				<button class="ava-icon-button" type="button" aria-expanded="false" aria-controls="ava-header-search"
					data-ava-search-toggle>
					<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
						stroke-linecap="round" aria-hidden="true" focusable="false">
						<circle cx="11" cy="11" r="7" />
						<path d="m20 20-3.6-3.6" />
					</svg>
					<span class="screen-reader-text"><?php esc_html_e( 'جست‌وجو', 'ava-shop' ); ?></span>
				</button>

				<?php if ( function_exists( 'wc_get_page_permalink' ) ) : ?>
					<a class="ava-icon-button" href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>">
						<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
							stroke-linecap="round" aria-hidden="true" focusable="false">
							<circle cx="12" cy="8" r="3.6" />
							<path d="M4.5 20c1.3-3.6 4.1-5.4 7.5-5.4S18.2 16.4 19.5 20" />
						</svg>
						<span class="screen-reader-text"><?php esc_html_e( 'حساب کاربری', 'ava-shop' ); ?></span>
					</a>
				<?php endif; ?>

				<?php ava_shop_cart_link(); ?>
			</div>
		</div>

		<div id="ava-header-search" class="ava-header-search" data-ava-search hidden>
			<div class="ava-container">
				<?php get_search_form(); ?>
			</div>
		</div>
	</header>

	<div id="content" class="ava-site-content">
		<?php ava_shop_breadcrumbs(); ?>
