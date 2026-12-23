/**
 * ساخت بستهٔ نصب قالب برای بارگذاری روی هاست واقعی.
 *
 * خروجی: dist/ava-shop-<version>.zip
 * فقط فایل‌های لازم برای اجرا در زیپ قرار می‌گیرند (بدون README توسعه،
 * بدون فایل‌های .po، بدون فایل‌های موقت).
 *
 * Usage: node scripts/package-theme.mjs
 */
import { readdir, readFile, stat, mkdir, rm } from 'node:fs/promises';
import { createWriteStream, existsSync } from 'node:fs';
import { join, relative, sep } from 'node:path';
import { fileURLToPath } from 'node:url';
import { execFileSync } from 'node:child_process';

const projectRoot = join(fileURLToPath(new URL('.', import.meta.url)), '..');
const themeDir = join(projectRoot, 'wp-content', 'themes', 'ava-shop');
const distDir = join(projectRoot, 'dist');

const styleCss = await readFile(join(themeDir, 'style.css'), 'utf8');
const version = (styleCss.match(/^Version:\s*(.+)$/m) || [, '0.0.0'])[1].trim();
const zipPath = join(distDir, `ava-shop-${version}.zip`);

/** فایل‌هایی که در بستهٔ نهایی لازم نیستند. */
const EXCLUDE = [
	/\.DS_Store$/i,
	/Thumbs\.db$/i,
	/\.git/i,
	/node_modules/i,
	/\.pot$/i, // قالب ترجمه؛ فایل‌های .po و .mo همراه بسته هستند
];

async function collect(dir, list = []) {
	for (const entry of await readdir(dir, { withFileTypes: true })) {
		const full = join(dir, entry.name);
		const rel = relative(themeDir, full).split(sep).join('/');

		if (EXCLUDE.some((pattern) => pattern.test(rel))) {
			continue;
		}

		if (entry.isDirectory()) {
			await collect(full, list);
		} else if (entry.isFile()) {
			list.push(rel);
		}
	}
	return list;
}

const files = (await collect(themeDir)).sort();
if (!files.includes('style.css') || !files.includes('index.php')) {
	throw new Error('فایل‌های اصلی قالب پیدا نشد؛ ساخت بسته متوقف شد.');
}

await mkdir(distDir, { recursive: true });
if (existsSync(zipPath)) {
	await rm(zipPath, { force: true });
}

// از Compress-Archive پاورشل استفاده می‌کنیم تا نیازی به کتابخانه خارجی نباشد.
const stagingFiles = files.map((file) => join(themeDir, file));
const args = [
	'-NoProfile',
	'-ExecutionPolicy', 'Bypass',
	'-Command',
	`Compress-Archive -Path ${stagingFiles
		.map((file) => `'${file.replace(/'/g, "''")}'`)
		.join(',')} -DestinationPath '${zipPath}' -Force`,
];

execFileSync('powershell', args, { stdio: 'inherit' });

const size = (await stat(zipPath)).size;
console.log('');
console.log(`بسته ساخته شد: dist/ava-shop-${version}.zip`);
console.log(`تعداد فایل: ${files.length} — حجم: ${(size / 1024).toFixed(0)} کیلوبایت`);
console.log('');
console.log('فهرست فایل‌ها:');
for (const file of files) {
	console.log(`  ${file}`);
}

void createWriteStream;
