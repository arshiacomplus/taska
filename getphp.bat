@echo off
chcp 65001 > nul
setlocal enabledelayedexpansion

del debug.txt 2>nul

echo شروع جمع‌آوری محتوای فایل‌های متنی... >> debug.txt
echo. >> debug.txt


set "text_ext=.php .txt .html .htm .css .js .json .xml .md  .log .bat .cmd .ps1 .yml .yaml .ini  .conf .env .gitignore  "


for /r . %%f in (*) do (
    set "ext=%%~xf"

    echo !text_ext! | findstr /i "!ext!" > nul
    if !errorlevel! equ 0 (
        echo ###################>> debug.txt
        echo # نام فایل: %%f >> debug.txt
        echo ################### >> debug.txt
        type "%%f" >> debug.txt
        echo. >> debug.txt
        echo. >> debug.txt
    )
)

echo. >> debug.txt
echo پایان جمع‌آوری محتوای فایل‌ها. >> debug.txt
echo عملیات با موفقیت به پایان رسید. فایل debug.txt ایجاد شد.
pause