/**
 * ساخت فایل Blueprint وردپرس پلی‌گراند از روی فایل PHP محتوای نمونه.
 *
 * این کار باعث می‌شود کد PHP خوانا بماند و نیازی به escape دستی
 * برای JSON نداشته باشیم.
 *
 * Usage: node scripts/build-blueprint.mjs
 */
import { readFile, writeFile, mkdir } from 'node:fs/promises';
import { join } from 'node:path';
import { fileURLToPath } from 'node:url';

const projectRoot = join(fileURLToPath(new URL('.', import.meta.url)), '..');
const playgroundDir = join(projectRoot, 'playground');
const contentFile = join(playgroundDir, 'setup-content.php');
const blueprintFile = join(playgroundDir, 'blueprint.json');

const php = await readFile(contentFile, 'utf8');

const blueprint = {
	$schema: 'https://playground.wordpress.net/blueprint-schema.json',
	description:
		'فروشگاه نمونه آوا شاپ: وردپرس فارسی، ووکامرس، پولیلنگ و محتوای نمونه (محصول، برگه، منو، ابزارک).',
	landingPage: '/',
	login: true,
	steps: [
		{
			step: 'activateTheme',
			themeFolderName: 'ava-shop',
		},
		// افزونه‌ها از قبل با scripts/fetch-plugins.mjs دانلود و در
		// wp-content/plugins باز شده‌اند؛ بنابراین فقط فعال می‌شوند.
		// (نصب افزونه از داخل PHP به شبکه وابسته است و شکننده‌تر است.)
		{
			step: 'activatePlugin',
			pluginPath: 'woocommerce/woocommerce.php',
			pluginName: 'WooCommerce',
		},
		{
			step: 'activatePlugin',
			pluginPath: 'polylang/polylang.php',
			pluginName: 'Polylang',
		},
		// توجه: گام setSiteLanguage عمداً حذف شده است. آن گام تلاش می‌کند ترجمهٔ
		// «پوستهٔ فعال» را از wordpress.org دانلود کند؛ چون ava-shop یک قالب
		// اختصاصی است و در مخزن نیست، آن گام خطا می‌دهد و اجرای گام‌های بعدی
		// (از جمله ساخت محتوا) متوقف می‌شود. زبان فارسی از طریق گزینهٔ WPLANG و
		// فایل‌های ترجمهٔ خود قالب تنظیم می‌شود و برای ترجمهٔ پیشخوان، از
		// «پیشخوان ← به‌روزرسانی‌ها ← ترجمه‌ها» نصب می‌شود.
		{
			step: 'setSiteOptions',
			options: {
				blogname: 'فروشگاه آوا',
				blogdescription: 'پوشاک و اکسسوری مینیمال',
				permalink_structure: '/%postname%/',
				timezone_string: 'Asia/Tehran',
			},
		},
		{
			step: 'runPHP',
			code: php,
		},
	],
};

await mkdir(playgroundDir, { recursive: true });
await writeFile(blueprintFile, JSON.stringify(blueprint, null, '\t') + '\n', 'utf8');

// ---------------------------------------------------------------------------
// نسخهٔ mu-plugin همان اسکریپت.
//
// چرا؟ گام runPHP در Blueprint ممکن است در شرایطی محتوایش پایدار نماند
// (مثلاً وقتی چند worker هم‌زمان راه‌اندازی می‌شوند). mu-plugin زیر در نخستین
// درخواست واقعی سایت و در هوک init اجرا می‌شود و اگر محتوا ساخته نشده باشد،
// همان کار را انجام می‌دهد. این فایل «تولیدشده» است؛ منبع اصلی همان
// playground/setup-content.php است.
// ---------------------------------------------------------------------------
const phpBody = php
	.replace(/^\s*<\?php\s*/, '')
	.replace(/echo "AVA_DEMO_SETUP_OK\\n";/, "ava_demo_step( '9-done' );");

const indented = phpBody
	.split('\n')
	.map((line) => (line.trim() === '' ? '' : '\t' + line))
	.join('\n');

const muPlugin = `<?php
/**
 * Plugin Name: Ava Shop — راه‌اندازی خودکار سایت نمایشی (تولیدشده)
 * Description: نسخهٔ mu-plugin همان محتوای playground/setup-content.php. یک‌بار در نخستین درخواست، برگه‌ها، منوها، ابزارک‌ها و نوشته‌های نمونه را می‌سازد. برای سایت واقعی این فایل را حذف کنید.
 * Version: 1.0.0
 * Author: Ava Shop
 *
 * ⚠️ این فایل به‌صورت خودکار از playground/setup-content.php ساخته می‌شود.
 * برای تغییر، همان فایل PHP را ویرایش و دستور زیر را اجرا کنید:
 *   node scripts/build-blueprint.mjs
 *
 * @package Ava_Shop
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'init',
	function () {
		if ( get_option( 'ava_demo_core_done' ) ) {
			return;
		}

${indented}

		update_option( 'ava_demo_core_done', 1 );
	},
	15
);
`;

await writeFile(join(projectRoot, 'wp-content', 'mu-plugins', 'ava-demo-setup.php'), muPlugin, 'utf8');

console.log(`blueprint.json ساخته شد (${blueprint.steps.length} گام).`);
console.log('mu-plugins/ava-demo-setup.php هم از همان فایل PHP بازتولید شد.');
