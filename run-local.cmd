@echo off
REM اجرای ساده سرور وردپرس محلی روی ویندوز (بدون نیاز به تنظیم ExecutionPolicy)
REM Simple launcher for the local WordPress development server on Windows.
setlocal
cd /d "%~dp0"
powershell -NoProfile -ExecutionPolicy Bypass -File "%~dp0run-local.ps1" %*
