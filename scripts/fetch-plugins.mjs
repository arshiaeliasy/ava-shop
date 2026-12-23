/**
 * دانلود افزونه‌های موردنیاز سایت نمایشی (ووکامرس، پولیلنگ).
 *
 * چرا این کار لازم است؟ نصب افزونه از داخل خود وردپرس پلی‌گراند به شبکه
 * وابسته است؛ دانلود با Node قابل‌اعتمادتر است. پس از دانلود، فایل‌ها با
 * Expand-Archive باز می‌شوند و در گام‌های blueprint فقط «فعال» می‌شوند.
 *
 * Usage: node scripts/fetch-plugins.mjs [--force]
 */
import { mkdir, writeFile, readdir, readFile, rm } from 'node:fs/promises';
import { existsSync } from 'node:fs';
import { join } from 'node:path';
import { fileURLToPath } from 'node:url';

const projectRoot = join(fileURLToPath(new URL('.', import.meta.url)), '..');
const downloadDir = join(projectRoot, '.tmp', 'downloads');
const outputFile = join(projectRoot, '.tmp', 'plugins-to-extract.json');

/** افزونه‌هایی که سایت نمایشی به آن‌ها نیاز دارد. */
const plugins = [
	{
		slug: 'woocommerce',
		url: 'https://downloads.wordpress.org/plugin/woocommerce.zip',
		// پوشه‌ای که باید بعد از باز کردن زیپ در wp-content/plugins ساخته شود.
		folder: 'woocommerce',
	},
	{
		slug: 'polylang',
		url: 'https://downloads.wordpress.org/plugin/polylang.zip',
		folder: 'polylang',
	},
];

const force = process.argv.includes('--force');

await mkdir(downloadDir, { recursive: true });

const queued = [];

for (const plugin of plugins) {
	const target = join(downloadDir, `${plugin.slug}.zip`);
	const pluginDir = join(projectRoot, 'wp-content', 'plugins', plugin.folder);

	if (!force && existsSync(pluginDir)) {
		console.log(`[skip] ${plugin.slug} از قبل نصب است.`);
		continue;
	}

	if (force) {
		await rm(pluginDir, { recursive: true, force: true });
	}

	console.log(`[get ] ${plugin.url}`);
	const response = await fetch(plugin.url);
	if (!response.ok) {
		throw new Error(`دانلود ${plugin.slug} ناموفق بود: HTTP ${response.status}`);
	}

	const buffer = Buffer.from(await response.arrayBuffer());
	await writeFile(target, buffer);
	console.log(`[ok  ] ${plugin.slug}.zip → ${(buffer.length / 1024 / 1024).toFixed(1)} مگابایت`);

	queued.push({ slug: plugin.slug, zip: target, folder: plugin.folder });
}

await writeFile(outputFile, JSON.stringify(queued, null, 2), 'utf8');

// فهرست پوشه‌های موجود، برای تأیید اینکه همه‌چیز سر جایش است.
const installed = await readdir(join(projectRoot, 'wp-content', 'plugins'), { withFileTypes: true });
const folders = installed.filter((entry) => entry.isDirectory()).map((entry) => entry.name);

console.log('');
console.log('افزونه‌های موجود در wp-content/plugins:', folders.length ? folders.join(', ') : '(خالی)');
console.log(`فایل‌های آماده باز شدن: ${queued.length} (فهرست در .tmp/plugins-to-extract.json)`);

if (queued.length) {
	console.log('');
	console.log('گام بعدی (PowerShell):');
	for (const item of queued) {
		console.log(
			`  Expand-Archive -Path "${item.zip}" -DestinationPath "${join(projectRoot, 'wp-content', 'plugins')}" -Force`
		);
	}
	process.exit(0);
}

// بررسی سریع اینکه فایل اصلی افزونه‌ها وجود دارد.
for (const plugin of plugins) {
	const folder = join(projectRoot, 'wp-content', 'plugins', plugin.folder);
	try {
		const files = await readdir(folder);
		console.log(`[ok  ] ${plugin.folder}: ${files.length} فایل/پوشه`);
	} catch (error) {
		console.log(`[warn] ${plugin.folder} خوانده نشد: ${error.message}`);
	}
}

void readFile;
