/**
 * آزمون دود (smoke test) سایت محلی وردپرس.
 *
 * صفحه‌های اصلی را با HTTP می‌گیرد و بررسی می‌کند که نشانه‌های موردانتظار در
 * HTML باشند و هیچ خطای PHP دیده نشود.
 *
 * نکته: سرور Playground در اولین درخواست، برای «ورود خودکار» یک ریدایرکت ۳۰۲
 * همراه با کوکی برمی‌گرداند. fetch در Node حافظهٔ کوکی ندارد، بنابراین این
 * اسکریپت یک حافظهٔ کوکی کوچک و دنبال‌کنندهٔ ریدایرکت دستی دارد.
 *
 * Usage: node scripts/verify-site.mjs [http://127.0.0.1:9400]
 */
const base = (process.argv[2] || 'http://127.0.0.1:9400').replace(/\/$/, '');

const PHP_ERRORS = [
	'Fatal error',
	'Parse error',
	'Warning:',
	'Notice:',
	'Deprecated:',
	'Allowed memory size',
];

/** حافظهٔ کوکی ساده. */
const cookies = new Map();

function cookieHeader() {
	return [...cookies.entries()].map(([name, value]) => `${name}=${value}`).join('; ');
}

function storeCookies(response) {
	const raw =
		typeof response.headers.getSetCookie === 'function'
			? response.headers.getSetCookie()
			: [];

	for (const cookie of raw) {
		const [pair] = cookie.split(';');
		const index = pair.indexOf('=');
		if (index <= 0) continue;

		const name = pair.slice(0, index).trim();
		const value = pair.slice(index + 1).trim();

		if (value === '') cookies.delete(name);
		else cookies.set(name, value);
	}
}

/** درخواست GET با پیگیری دستی ریدایرکت‌ها و نگه‌داشتن کوکی‌ها. */
async function get(url, maxRedirects = 6) {
	let current = url;

	for (let hop = 0; hop <= maxRedirects; hop++) {
		const headers = {};
		const cookie = cookieHeader();
		if (cookie) headers.cookie = cookie;

		const response = await fetch(current, {
			redirect: 'manual',
			headers,
			signal: AbortSignal.timeout(180000),
		});

		storeCookies(response);

		if ([301, 302, 303, 307, 308].includes(response.status)) {
			const location = response.headers.get('location');
			if (!location) return { status: response.status, html: await response.text(), final: current };
			current = new URL(location, current).toString();
			continue;
		}

		return { status: response.status, html: await response.text(), final: current };
	}

	throw new Error('تعداد ریدایرکت‌ها بیش از حد مجاز شد');
}

const pages = [
	{
		label: 'صفحه اصلی',
		url: '/',
		must: ['ava-hero', 'ava-site-header', 'Vazirmatn-Variable.woff2'],
	},
	{ label: 'فروشگاه', url: '/shop/', must: ['woocommerce', 'ava-product-card'] },
	{
		label: 'دسته‌بندی «پوشاک مردانه»',
		url: '/product-category/men/',
		must: ['woocommerce', 'ava-product-card'],
	},
	{ label: 'سبد خرید', url: '/cart/', must: ['woocommerce-cart'] },
	{ label: 'حساب کاربری', url: '/my-account/', must: ['woocommerce-account'] },
	{ label: 'آرشیو دستهٔ نوشته‌ها', url: '/category/uncategorized/', must: ['ava-card', 'ava-post-grid'] },
	{ label: 'یک نوشته', url: '/how-to-choose-size/', must: ['ava-entry'] },
	{ label: 'درباره ما', url: '/about/', must: ['ava-entry__content', 'داستان آوا'] },
	{ label: 'سؤالات متداول', url: '/faq/', must: ['ava-entry__content'] },
	{ label: 'صفحه ۴۰۴', url: '/this-page-does-not-exist-404/', must: ['ava-404'] },
];

let failures = 0;
const results = [];

async function check(page) {
	let response;

	try {
		response = await get(base + page.url);
	} catch (error) {
		failures++;
		results.push(`[x] ${page.label} (${page.url}) — درخواست ناموفق: ${error.message}`);
		return '';
	}

	const problems = [];

	if (response.status >= 500) {
		problems.push(`کد وضعیت ${response.status}`);
	}

	for (const marker of page.must) {
		if (!response.html.includes(marker)) {
			problems.push(`«${marker}» در HTML نیست`);
		}
	}

	for (const error of PHP_ERRORS) {
		if (response.html.includes(error)) {
			const index = response.html.indexOf(error);
			problems.push(
				`خطای PHP: ${response.html
					.slice(Math.max(0, index - 40), index + 120)
					.replace(/<[^>]*>/g, ' ')
					.trim()}`
			);
		}
	}

	if (problems.length) {
		failures++;
		results.push(`[x] ${page.label} (${page.url}) — ${problems.join(' | ')}`);
	} else {
		results.push(
			`[ok] ${page.label} (${page.url}) — ${response.status}, ${(response.html.length / 1024).toFixed(0)}KB`
		);
	}

	return response.html;
}

const homeHtml = await check(pages[0]);
for (const page of pages.slice(1)) {
	await check(page);
}

// --- آزمون API فروشگاه ووکامرس -------------------------------------------
try {
	const response = await get(`${base}/wp-json/wc/store/v1/products?per_page=50`);
	const products = JSON.parse(response.html);

	if (Array.isArray(products) && products.length > 0) {
		const onSale = products.filter((product) => product.on_sale).length;
		const outOfStock = products.filter((product) => !product.is_in_stock).length;
		results.push(`[ok] Store API — ${products.length} محصول (${onSale} تخفیف‌دار، ${outOfStock} ناموجود)`);
		results.push(
			`     نمونه: ${products[0].name} → ${products[0].prices.price} ${products[0].prices.currency_code} (${products[0].prices.currency_symbol})`
		);
	} else {
		failures++;
		results.push('[x] Store API — هیچ محصولی برنگشت');
	}
} catch (error) {
	failures++;
	results.push(`[x] Store API — ${error.message}`);
}

// --- بررسی صفحه محصول از روی لینک صفحه اصلی ------------------------------
let productHtml = '';
if (homeHtml) {
	const links = [...homeHtml.matchAll(/href="([^"]*\/product\/[^"]+)"/g)].map((match) => match[1]);
	if (links.length) {
		productHtml = await check({
			label: 'صفحه محصول',
			url: links[0].replace(base, ''),
			must: ['summary', 'single_add_to_cart_button', 'ava-trust'],
		});
	} else {
		failures++;
		results.push('[x] صفحه محصول — لینکی در صفحه اصلی پیدا نشد');
	}
}

// --- بررسی جریان خرید: افزودن به سبد و سپس تسویه حساب --------------------
//
// برگه‌های سبد و تسویه حساب ووکامرس در این سایت با «بلوک» ساخته شده‌اند، نه
// با شورت‌کد؛ بنابراین نشانه‌ها wc-block-cart و wc-block-checkout هستند.
//
// نکته: ووکامرس اگر سبد خالی باشد، /checkout/ را به /cart/ ریدایرکت می‌کند
// (wc-template-functions.php:39)؛ پس برای آزمون واقعی باید اول کالا اضافه شود.
const productId = (productHtml.match(/name="add-to-cart"[^>]*value="(\d+)"/) || [])[1];

if (productId) {
	await get(`${base}/?add-to-cart=${productId}`);

	const cart = await get(`${base}/cart/`);
	const cartProblems = [];

	// نشانهٔ سبد خالی در بلوک‌ها: نبود wc-block-cart به‌همراه پیام خالی بودن.
	if (!cart.html.includes('wc-block-cart')) {
		cartProblems.push('«wc-block-cart» در HTML نیست');
	}

	if (cart.html.includes('wc-empty-cart-message')) {
		cartProblems.push('سبد خرید پس از افزودن کالا خالی است');
	}

	if (cartProblems.length) {
		failures++;
		results.push(`[x] جریان خرید (افزودن به سبد) — ${cartProblems.join(' | ')}`);
	} else {
		results.push('[ok] جریان خرید — افزودن به سبد و نمایش سبد موفق');
	}

	await check({
		label: 'تسویه حساب (با کالا در سبد)',
		url: '/checkout/',
		must: ['wc-block-checkout'],
	});
} else {
	failures++;
	results.push('[x] جریان خرید — شناسهٔ محصول برای افزودن به سبد پیدا نشد');
}

// --- بررسی صفحه ورود پیشخوان ---------------------------------------------
//
// پلی‌گراند با سوئیچ --login همه را خودکار وارد می‌کند، بنابراین این درخواست
// به پیشخوان می‌رسد و ۲۰۰ می‌گیرد. هر کد ۲۰۰/۳۰۲ پذیرفته است؛ فقط ۵xx خطاست.
try {
	const response = await get(`${base}/wp-login.php`);
	const ok = response.status === 200 || (response.status >= 300 && response.status < 400);
	results.push(
		ok
			? `[ok] ورود به پیشخوان — کد ${response.status} (ورود خودکار پلی‌گراند)`
			: `[x] ورود به پیشخوان — کد ${response.status}`
	);
	if (!ok) failures++;
} catch (error) {
	failures++;
	results.push(`[x] ورود به پیشخوان — ${error.message}`);
}

console.log('');
console.log('=== نتیجه آزمون سایت ===');
for (const line of results) {
	console.log(line);
}
console.log('');
console.log(failures === 0 ? 'همه بررسی‌ها موفق بود.' : `${failures} بررسی ناموفق.`);

process.exit(failures === 0 ? 0 : 1);
