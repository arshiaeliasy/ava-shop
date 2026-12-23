<#
.SYNOPSIS
    اجرای وردپرس به‌صورت محلی برای توسعه قالب آوا شاپ — بدون نیاز به PHP،
    MySQL یا Docker (وردپرس پلی‌گراند، PHP را به‌صورت WebAssembly در Node اجرا می‌کند).

.DESCRIPTION
    این اسکریپت:
      ۱. blueprint.json را از روی playground/setup-content.php می‌سازد.
      ۲. پوشه‌های wp-content را داخل محیط پلی‌گراند سوار (mount) می‌کند تا
         قالب، افزونه‌ها، رسانه‌ها و پایگاه‌داده بین اجراها باقی بمانند.
      ۳. سرور محلی را روی پورت مشخص راه می‌اندازد و شما را خودکار وارد
         پیشخوان می‌کند.

.EXAMPLE
    .\run-local.ps1
    .\run-local.ps1 -Port 9500
    .\run-local.ps1 -Fresh      # پایگاه‌داده و افزونه‌ها را از صفر می‌سازد
#>
[CmdletBinding()]
param(
    [int]$Port = 9400,
    [switch]$Fresh,
    [ValidateSet('quiet', 'normal', 'debug')]
    [string]$Verbosity = 'normal'
)

$ErrorActionPreference = 'Stop'

$root = Split-Path -Parent $MyInvocation.MyCommand.Path
$themeDir = Join-Path $root 'wp-content\themes\ava-shop'
$cli = Join-Path $root 'node_modules\@wp-playground\cli\wp-playground.js'

# --- ۰. نگه‌داشتن همه فایل‌های موقت داخل پوشه پروژه -------------------------
# پلی‌گراند به‌صورت پیش‌فرض در پوشه کاربر (~/.wordpress-playground) و پوشه
# موقت سیستم فایل می‌سازد. با تنظیم متغیرهای زیر همه‌چیز داخل پروژه می‌ماند؛
# این کار در محیط‌های محدود (sandbox) هم مشکل دسترسی ایجاد نمی‌کند.
$playgroundHome = Join-Path $root '.playground-home'
$playgroundTemp = Join-Path $root '.tmp'
foreach ($dir in @($playgroundHome, $playgroundTemp)) {
    if (-not (Test-Path $dir)) { New-Item -ItemType Directory -Force -Path $dir | Out-Null }
}
$env:USERPROFILE = $playgroundHome
$env:HOME = $playgroundHome
$env:TEMP = $playgroundTemp
$env:TMP = $playgroundTemp
$env:npm_config_cache = Join-Path $root '.npm-cache'
$env:npm_config_update_notifier = 'false'

if (-not (Test-Path $cli)) {
    Write-Host 'ابزار WordPress Playground نصب نیست. اجرا کنید:' -ForegroundColor Yellow
    Write-Host '  npm install' -ForegroundColor Cyan
    exit 1
}

if (-not (Test-Path $themeDir)) {
    Write-Host "پوشه قالب پیدا نشد: $themeDir" -ForegroundColor Red
    exit 1
}

# --- ۱. ساخت blueprint از فایل PHP -----------------------------------------
Write-Host '→ ساخت blueprint.json …' -ForegroundColor Cyan
& node (Join-Path $root 'scripts\build-blueprint.mjs')
if ($LASTEXITCODE -ne 0) { exit $LASTEXITCODE }

# --- ۲. آماده‌سازی پوشه‌ها ---------------------------------------------------
$dirs = @('plugins', 'mu-plugins', 'uploads', 'database') | ForEach-Object {
    Join-Path $root "wp-content\$_"
}

if ($Fresh) {
    foreach ($dir in @('plugins', 'database', 'upgrade')) {
        $path = Join-Path $root "wp-content\$dir"
        if (Test-Path $path) {
            Write-Host "→ پاک‌سازی $dir …" -ForegroundColor Yellow
            Remove-Item -Recurse -Force $path
        }
    }
}

foreach ($dir in $dirs) {
    if (-not (Test-Path $dir)) { New-Item -ItemType Directory -Force -Path $dir | Out-Null }
}

# --- ۳. اجرای سرور ----------------------------------------------------------
Write-Host ''
Write-Host '──────────────────────────────────────────────' -ForegroundColor DarkGray
Write-Host ' فروشگاه آوا — وردپرس محلی' -ForegroundColor Green
Write-Host " آدرس سایت     : http://127.0.0.1:$Port" -ForegroundColor Green
Write-Host " پیشخوان       : http://127.0.0.1:$Port/wp-admin/" -ForegroundColor Green
Write-Host ' ورود          : خودکار (admin / password)' -ForegroundColor Green
Write-Host ' توقف          : Ctrl + C' -ForegroundColor DarkGray
Write-Host '──────────────────────────────────────────────' -ForegroundColor DarkGray
Write-Host ''

$cliArgs = @(
    'server',
    '--port', "$Port",
    '--php', '8.3',
    '--wp', 'latest',
    '--blueprint', (Join-Path $root 'playground\blueprint.json'),
    '--login',
    '--verbosity', $Verbosity,
    # ووکامرس و پولیلنگ حین فعال‌سازی حافظه زیادی می‌خواهند؛ سقف پیش‌فرض
    # پلی‌گراند (۲۵۶ مگابایت) کافی نیست و با خطای memory exhausted قطع می‌شود.
    '--php-ini', 'memory_limit', '1024M',
    '--php-ini', 'max_execution_time', '180',
    '--php-ini', 'max_input_vars', '5000'
)

# سوار کردن پوشه‌ها — دو گروه:
#
# ۱) «قبل از نصب»: پوشه‌هایی که باید پیش از نصب وردپرس حاضر باشند.
#    - قالب: تا همان ابتدا شناسایی و فعال شود.
#    - mu-plugins: تنظیمات فارسی (تومان) از اولین درخواست فعال باشد.
#    - database: فایل SQLite در wp-content/database/.ht.sqlite ساخته می‌شود؛
#      اگر این پوشه بعد از نصب سوار شود، پایگاه‌داده پنهان می‌ماند و وردپرس
#      سایت را «نصب‌نشده» می‌بیند.
#
# ۲) «بعد از نصب»: پوشه‌هایی که خود وردپرس هنگام نصب در آن‌ها فایل می‌سازد
#    (plugins و uploads). اگر این‌ها را قبل از نصب سوار کنیم، باز کردن فایل
#    زیپ وردپرس با خطای «already exists» شکست می‌خورد.
$cliArgs += @('--mount-dir-before-install', $themeDir, '/wordpress/wp-content/themes/ava-shop')
$cliArgs += @('--mount-dir-before-install', (Join-Path $root 'wp-content\mu-plugins'), '/wordpress/wp-content/mu-plugins')
$cliArgs += @('--mount-dir-before-install', (Join-Path $root 'wp-content\database'), '/wordpress/wp-content/database')
$cliArgs += @('--mount-dir', (Join-Path $root 'wp-content\plugins'), '/wordpress/wp-content/plugins')
$cliArgs += @('--mount-dir', (Join-Path $root 'wp-content\uploads'), '/wordpress/wp-content/uploads')

& node $cli @cliArgs
