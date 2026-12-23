<?php
/**
 * بررسی نحو (syntax) همه فایل‌های PHP یک پوشه.
 *
 * با استفاده از token_get_all و پرچم TOKEN_PARSE، خطاهای نگارشی
 * به‌صورت ParseError قابل گرفتن می‌شوند؛ بنابراین بدون نیاز به
 * دستور `php -l` می‌توان فایل‌ها را بررسی کرد.
 *
 * Usage (inside WordPress Playground):
 *   wp-playground php lint-php.php /wordpress/wp-content/themes/ava-shop
 *
 * @package Ava_Shop
 */

$target = isset( $argv[1] ) ? $argv[1] : '/wordpress/wp-content/themes/ava-shop';

if ( ! is_dir( $target ) ) {
	fwrite( STDERR, "پوشه پیدا نشد: {$target}\n" );
	exit( 2 );
}

$iterator = new RecursiveIteratorIterator(
	new RecursiveDirectoryIterator( $target, FilesystemIterator::SKIP_DOTS )
);

$checked = 0;
$errors  = array();

foreach ( $iterator as $file ) {
	if ( ! $file->isFile() || 'php' !== strtolower( $file->getExtension() ) ) {
		continue;
	}

	$path = $file->getPathname();
	$code = file_get_contents( $path );
	$checked++;

	try {
		// TOKEN_PARSE باعث می‌شود خطاهای نگارشی ParseError پرتاب کنند.
		token_get_all( $code, TOKEN_PARSE );

		// بررسی توازن براکت‌ها به‌عنوان لایه دوم.
		// توجه: در رشته‌های دوکوتیشن، «{$var}» به‌صورت توکن T_CURLY_OPEN باز
		// می‌شود و بستن آن یک «}» ساده است؛ پس هر دو باید شمرده شوند.
		$braces = 0;
		foreach ( token_get_all( $code ) as $token ) {
			if ( is_array( $token ) ) {
				if ( in_array( $token[0], array( T_CURLY_OPEN, T_DOLLAR_OPEN_CURLY_BRACES ), true ) ) {
					$braces++;
				}
				continue;
			}
			if ( '{' === $token ) {
				$braces++;
			} elseif ( '}' === $token ) {
				$braces--;
			}
		}
		if ( 0 !== $braces ) {
			$errors[] = sprintf( '%s — عدم توازن آکولاد (%d)', $path, $braces );
		}
	} catch ( ParseError $error ) {
		$errors[] = sprintf( '%s — خط در خط %d: %s', $path, $error->getLine(), $error->getMessage() );
	} catch ( Throwable $error ) {
		$errors[] = sprintf( '%s — %s', $path, $error->getMessage() );
	}
}

echo "فایل‌های بررسی‌شده: {$checked}\n";

if ( empty( $errors ) ) {
	echo "نتیجه: همه فایل‌ها بدون خطای نگارشی هستند. ✅\n";
	exit( 0 );
}

echo "خطاها (" . count( $errors ) . "):\n";
foreach ( $errors as $error ) {
	echo " - {$error}\n";
}

exit( 1 );
