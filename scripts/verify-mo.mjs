/**
 * بازخوانی فایل .mo و بررسی درستی ساختار آن (round-trip).
 *
 * این اسکریپت فایل باینری .mo را مثل خود gettext می‌خواند و چند نمونه
 * را چاپ می‌کند؛ اگر ساختار خراب باشد، اینجا مشخص می‌شود.
 *
 * Usage: node scripts/verify-mo.mjs [path.mo]
 */
import { readFile } from 'node:fs/promises';
import { join } from 'node:path';
import { fileURLToPath } from 'node:url';

const projectRoot = join(fileURLToPath(new URL('.', import.meta.url)), '..');
const defaultFile = join(
	projectRoot,
	'wp-content',
	'themes',
	'ava-shop',
	'languages',
	'fa_IR.mo'
);

const file = process.argv[2] || defaultFile;
const buffer = await readFile(file);

const magic = buffer.readUInt32LE(0);
if (magic !== 0x950412de) {
	console.error(`[x] امضای فایل .mo درست نیست: 0x${magic.toString(16)}`);
	process.exit(1);
}

const count = buffer.readUInt32LE(8);
const originalTable = buffer.readUInt32LE(12);
const translationTable = buffer.readUInt32LE(16);
const hashSize = buffer.readUInt32LE(20);

const readEntry = (tableOffset, index) => {
	const length = buffer.readUInt32LE(tableOffset + index * 8);
	const offset = buffer.readUInt32LE(tableOffset + index * 8 + 4);
	return buffer.subarray(offset, offset + length).toString('utf8');
};

const entries = [];
for (let index = 0; index < count; index++) {
	entries.push({
		id: readEntry(originalTable, index),
		translation: readEntry(translationTable, index),
	});
}

// بررسی مرتب بودن کلیدها (نیاز الگوریتم جست‌وجوی gettext).
let sorted = true;
for (let index = 1; index < entries.length; index++) {
	if (Buffer.compare(Buffer.from(entries[index - 1].id), Buffer.from(entries[index].id)) >= 0) {
		sorted = false;
		break;
	}
}

const header = entries.find((entry) => entry.id === '');
if (!header || !header.translation.includes('Content-Type')) {
	console.error('[x] هدر ترجمه پیدا نشد یا ناقص است.');
	process.exit(1);
}

console.log(`فایل      : ${file}`);
console.log(`تعداد رشته: ${count}`);
console.log(`هدر       : ${header.translation.split('\n').slice(0, 6).join(' | ')}`);
console.log(`مرتب‌بودن  : ${sorted ? 'درست' : 'نادرست (باید اصلاح شود)'}`);
console.log('نمونه‌ها :');
for (const entry of entries.filter((item) => item.id && item.translation).slice(0, 5)) {
	// ترجمه‌های جمعی با کاراکتر NUL از هم جدا می‌شوند.
	const value = entry.translation.split('\u0000').join(' | ');
	console.log(`  "${entry.id}" → "${value}"`);
}

if (!sorted) {
	process.exit(1);
}

console.log('[ok] ساختار فایل .mo سالم است.');
void hashSize;
