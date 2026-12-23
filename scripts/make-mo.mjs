/**
 * کامپایل فایل‌های .po به .mo (بدون نیاز به PHP یا gettext).
 *
 * Usage:
 *   node scripts/make-mo.mjs                 → همه فایل‌های .po کنار قالب
 *   node scripts/make-mo.mjs <file.po> ...    → فایل‌های مشخص
 */
import { readdir, readFile, writeFile } from 'node:fs/promises';
import { join, dirname, basename } from 'node:path';
import { fileURLToPath } from 'node:url';

const projectRoot = join(fileURLToPath(new URL('.', import.meta.url)), '..');
const langDir = join(projectRoot, 'wp-content', 'themes', 'ava-shop', 'languages');

/** Parse a .po file into entries. */
function parsePo(source) {
	const entries = [];
	const lines = source.split(/\r?\n/);

	let current = null;
	let mode = null; // msgctxt | msgid | msgid_plural | msgstr:<index>

	const flush = () => {
		if (current && current.msgid !== null) {
			entries.push(current);
		}
		current = null;
	};

	for (const line of lines) {
		if (/^\s*$/.test(line) || line.startsWith('#')) {
			if (/^\s*$/.test(line)) {
				flush();
				mode = null;
			}
			continue;
		}

		if (!current) {
			current = { msgctxt: null, msgid: '', msgid_plural: null, msgstr: [] };
		}

		const contextMatch = line.match(/^msgctxt\s+"(.*)"\s*$/);
		const idMatch = line.match(/^msgid\s+"(.*)"\s*$/);
		const pluralMatch = line.match(/^msgid_plural\s+"(.*)"\s*$/);
		const strMatch = line.match(/^msgstr(?:\[(\d+)\])?\s+"(.*)"\s*$/);
		const continuation = line.match(/^"(.*)"\s*$/);

		if (contextMatch) {
			current.msgctxt = contextMatch[1];
			mode = 'msgctxt';
		} else if (idMatch) {
			current.msgid = idMatch[1];
			mode = 'msgid';
		} else if (pluralMatch) {
			current.msgid_plural = pluralMatch[1];
			mode = 'msgid_plural';
		} else if (strMatch) {
			const index = strMatch[1] === undefined ? 0 : Number(strMatch[1]);
			current.msgstr[index] = strMatch[2];
			mode = `msgstr:${index}`;
		} else if (continuation) {
			const value = continuation[1];
			if (mode === 'msgctxt') current.msgctxt += value;
			else if (mode === 'msgid') current.msgid += value;
			else if (mode === 'msgid_plural') current.msgid_plural += value;
			else if (mode && mode.startsWith('msgstr:')) {
				const index = Number(mode.split(':')[1]);
				current.msgstr[index] = (current.msgstr[index] || '') + value;
			}
		}
	}

	flush();

	return entries;
}

function unescapePo(text) {
	return text
		.replace(/\\n/g, '\n')
		.replace(/\\t/g, '\t')
		.replace(/\\"/g, '"')
		.replace(/\\\\/g, '\\');
}

/** Build the binary .mo buffer. */
function buildMo(entries) {
	const prepared = entries
		.map((entry) => {
			const id = entry.msgctxt ? `${entry.msgctxt}\u0004${entry.msgid}` : entry.msgid;
			const translation = entry.msgid_plural
				? [entry.msgstr[0] || '', entry.msgstr[1] || '']
				: [entry.msgstr[0] || ''];
			return { id, translation };
		})
		// ايندکس .mo باید بر اساس بایت مرتب باشد.
		.sort((a, b) => Buffer.compare(Buffer.from(a.id, 'utf8'), Buffer.from(b.id, 'utf8')));

	const count = prepared.length;
	const headerSize = 28;
	const originalTableOffset = headerSize;
	const translationTableOffset = headerSize + count * 8;
	const dataOffset = translationTableOffset + count * 8;

	const originals = [];
	const translations = [];
	let offset = dataOffset;

	for (const entry of prepared) {
		const idBuffer = Buffer.concat([Buffer.from(entry.id, 'utf8'), Buffer.from([0])]);
		const translationBuffer = Buffer.concat([
			...entry.translation.map((value) => Buffer.from(value, 'utf8')),
			Buffer.from([0]),
		]);

		entry.idBuffer = idBuffer;
		entry.translationBuffer = translationBuffer;
		entry.idOffset = offset;
		originals.push({ length: idBuffer.length - 1, offset });
		offset += idBuffer.length;

		entry.translationOffset = offset;
		translations.push({ length: translationBuffer.length - 1, offset });
		offset += translationBuffer.length;
	}

	const buffer = Buffer.alloc(offset);

	// هدر
	buffer.writeUInt32LE(0x950412de, 0); // magic
	buffer.writeUInt32LE(0, 4); // revision
	buffer.writeUInt32LE(count, 8); // number of strings
	buffer.writeUInt32LE(originalTableOffset, 12);
	buffer.writeUInt32LE(translationTableOffset, 16);
	buffer.writeUInt32LE(0, 20); // hash table size
	buffer.writeUInt32LE(0, 24); // hash table offset

	for (let index = 0; index < count; index++) {
		buffer.writeUInt32LE(originals[index].length, originalTableOffset + index * 8);
		buffer.writeUInt32LE(originals[index].offset, originalTableOffset + index * 8 + 4);
		buffer.writeUInt32LE(translations[index].length, translationTableOffset + index * 8);
		buffer.writeUInt32LE(translations[index].offset, translationTableOffset + index * 8 + 4);
	}

	for (const entry of prepared) {
		entry.idBuffer.copy(buffer, entry.idOffset);
		entry.translationBuffer.copy(buffer, entry.translationOffset);
	}

	return buffer;
}

const args = process.argv.slice(2);
const files = args.length
	? args
	: (await readdir(langDir)).filter((name) => name.endsWith('.po')).map((name) => join(langDir, name));

if (!files.length) {
	console.log('هیچ فایل .po پیدا نشد.');
	process.exit(0);
}

for (const file of files) {
	const source = await readFile(file, 'utf8');
	const entries = parsePo(source);
	const translated = entries.filter((entry) => {
		if (entry.msgid === '') return true; // هدر
		return entry.msgstr.some((value) => value && value.trim() !== '');
	});

	const buffer = buildMo(translated);
	const target = join(dirname(file), basename(file).replace(/\.po$/, '.mo'));
	await writeFile(target, buffer);

	console.log(`${basename(file)} → ${basename(target)}  (${translated.length} رشته)`);
}
