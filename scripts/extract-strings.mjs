/**
 * استخراج رشته‌های قابل ترجمه از فایل‌های PHP قالب و ساخت فایل .pot
 *
 * Usage: node scripts/extract-strings.mjs
 */
import { readdir, readFile, writeFile, stat } from 'node:fs/promises';
import { join, relative, sep } from 'node:path';
import { fileURLToPath } from 'node:url';

const projectRoot = join(fileURLToPath(new URL('.', import.meta.url)), '..');
const themeDir = join(projectRoot, 'wp-content', 'themes', 'ava-shop');
const outFile = join(themeDir, 'languages', 'ava-shop.pot');
const textDomain = 'ava-shop';

const FUNCS_SINGLE = ['__', '_e', 'esc_html__', 'esc_attr__', 'esc_html_e', 'esc_attr_e'];
const FUNCS_CONTEXT = ['_x', 'esc_html_x', 'esc_attr_x'];

async function walk(dir) {
	const files = [];
	for (const entry of await readdir(dir, { withFileTypes: true })) {
		if (entry.name === 'node_modules' || entry.name === '.git') continue;
		const full = join(dir, entry.name);
		if (entry.isDirectory()) {
			files.push(...(await walk(full)));
		} else if (entry.name.endsWith('.php')) {
			files.push(full);
		}
	}
	return files;
}

function unescape(raw) {
	return raw
		.replace(/\\\\/g, '\u0000')
		.replace(/\\'/g, "'")
		.replace(/\\"/g, '"')
		.replace(/\\n/g, '\n')
		.replace(/\\t/g, '\t')
		.replace(/\u0000/g, '\\');
}

function escapePo(text) {
	return text
		.replace(/\\/g, '\\\\')
		.replace(/"/g, '\\"')
		.replace(/\n/g, '\\n')
		.replace(/\t/g, '\\t');
}

/** Extract every translatable string with its line number. */
function extractStrings(code) {
	const found = [];

	const single = new RegExp(
		`\\b(?:${FUNCS_SINGLE.join('|')})\\(\\s*(['"])((?:\\\\.|(?!\\1).)*?)\\1\\s*,\\s*['"]${textDomain}['"]`,
		'g'
	);
	for (const match of code.matchAll(single)) {
		found.push({ text: unescape(match[2]), plural: null, context: null, index: match.index });
	}

	const plural = new RegExp(
		`\\b_n\\(\\s*(['"])((?:\\\\.|(?!\\1).)*?)\\1\\s*,\\s*(['"])((?:\\\\.|(?!\\3).)*?)\\3\\s*,`,
		'g'
	);
	for (const match of code.matchAll(plural)) {
		found.push({
			text: unescape(match[2]),
			plural: unescape(match[4]),
			context: null,
			index: match.index,
		});
	}

	const context = new RegExp(
		`\\b(?:${FUNCS_CONTEXT.join('|')})\\(\\s*(['"])((?:\\\\.|(?!\\1).)*?)\\1\\s*,\\s*(['"])((?:\\\\.|(?!\\3).)*?)\\3\\s*,\\s*['"]${textDomain}['"]`,
		'g'
	);
	for (const match of code.matchAll(context)) {
		found.push({
			text: unescape(match[2]),
			plural: null,
			context: unescape(match[4]),
			index: match.index,
		});
	}

	return found;
}

function lineOf(code, index) {
	return code.slice(0, index).split('\n').length;
}

const files = (await walk(themeDir)).sort();
const entries = new Map();

for (const file of files) {
	const code = await readFile(file, 'utf8');
	const rel = relative(projectRoot, file).split(sep).join('/');

	for (const item of extractStrings(code)) {
		const key = `${item.context || ''}\u0004${item.text}`;
		if (!entries.has(key)) {
			entries.set(key, { ...item, refs: [] });
		}
		entries.get(key).refs.push(`${rel}:${lineOf(code, item.index)}`);
	}
}

const sorted = [...entries.values()].sort((a, b) => a.text.localeCompare(b.text, 'fa'));

const header = `# Copyright (C) 2026 Ava Shop
# This file is distributed under the GNU GPL v2 or later.
msgid ""
msgstr ""
"Project-Id-Version: Ava Shop 1.0.0\\n"
"Report-Msgid-Bugs-To: \\n"
"POT-Creation-Date: ${new Date().toISOString().replace(/\.\d+Z$/, '+0000')}\\n"
"MIME-Version: 1.0\\n"
"Content-Type: text/plain; charset=UTF-8\\n"
"Content-Transfer-Encoding: 8bit\\n"
"X-Generator: scripts/extract-strings.mjs\\n"
"X-Domain: ${textDomain}\\n"
"Language: fa_IR\\n"
"Plural-Forms: nplurals=2; plural=(n > 1);\\n"
`;

let body = '';
for (const entry of sorted) {
	body += `\n#: ${entry.refs.join(' ')}\n`;
	if (entry.context) {
		body += `msgctxt "${escapePo(entry.context)}"\n`;
	}
	body += `msgid "${escapePo(entry.text)}"\n`;
	if (entry.plural) {
		body += `msgid_plural "${escapePo(entry.plural)}"\n`;
		body += 'msgstr[0] ""\nmsgstr[1] ""\n';
	} else {
		body += 'msgstr ""\n';
	}
}

await writeFile(outFile, header + body, 'utf8');

console.log(`فایل‌های بررسی‌شده : ${files.length}`);
console.log(`رشته‌های پیدا‌شده  : ${sorted.length}`);
console.log(`فایل ساخته‌شده     : ${relative(projectRoot, outFile)}`);
