@echo off
title Taska Project Structure Builder

echo Creating project structure for Taska...

:: ----------------------------------------------------
:: 1. Create Main Directories
:: ----------------------------------------------------
echo Creating main directories...
mkdir app
mkdir app\Controllers
mkdir app\Controllers\Admin
mkdir app\Models
mkdir app\Core
mkdir app\Lib
mkdir config
mkdir content
mkdir content\themes
mkdir content\themes\default
mkdir content\themes\default\views
mkdir content\themes\default\views\admin
mkdir content\themes\default\views\layouts
mkdir content\themes\default\assets
mkdir content\themes\default\assets\css
mkdir content\themes\default\assets\js
mkdir content\themes\default\assets\images
mkdir content\languages
mkdir public
mkdir routes
mkdir vendor
mkdir installer

echo Directories created successfully.
echo.

:: ----------------------------------------------------
:: 2. Create Core Files
:: ----------------------------------------------------
echo Creating core files...

:: public folder
echo. > public\index.php
echo. > public\.htaccess

:: config folder
echo. > config\app.php
echo. > config\database.php

:: routes folder
echo. > routes\web.php

:: app folder
echo. > app\Controllers\Admin\DashboardController.php
echo. > app\Controllers\BoardController.php
echo. > app\Models\User.php
echo. > app\Core\Router.php
echo. > app\Core\Request.php
echo. > app\Core\Controller.php
echo. > app\Lib\Language.php

:: content folder
echo. > content\themes\default\views\admin\dashboard.pug
echo. > content\themes\default\views\layouts\main.pug
echo. > content\themes\default\assets\css\style.css
echo. > content\themes\default\assets\js\app.js
echo. > content\languages\en_US.php
echo. > content\languages\fa_IR.php

:: installer folder
echo. > installer\index.php
echo. > installer\install.sql

:: root files
echo. > .gitignore
echo. > composer.json
echo. > README.md

echo Core files created successfully.
echo.

:: ----------------------------------------------------
:: 3. Add Initial Content to Key Files
:: ----------------------------------------------------
echo Adding initial content to key files...

:: composer.json
(
    echo {
    echo     "name": "your-name/taska",
    echo     "description": "Taska is a project management tool inspired by Trello.",
    echo     "require": {
    echo         "php": ">=7.4",
    echo         "bladeone/bladeone": "^4.0",
    echo         "bramus/router": "~1.6"
    echo     },
    echo     "autoload": {
    echo         "psr-4": {
    echo             "App\\": "app/"
    echo         }
    echo     }
    echo }
) > composer.json

:: .gitignore
(
    echo /vendor/
    echo .env
    echo composer.lock
) > .gitignore

:: public/.htaccess
(
    echo RewriteEngine On
    echo RewriteCond %%{REQUEST_FILENAME} !-f
    echo RewriteCond %%{REQUEST_FILENAME} !-d
    echo RewriteRule . index.php [L]
) > .htaccess

:: README.md
(
    echo # Taska
    echo.
    echo A project management tool for university final project.
    echo.
    echo **Tech Stack:**
    echo * PHP (MVC Architecture)
    echo * Custom ORM (from professor)
    echo * bramus/router
    echo * bladeone/bladeone
    echo * Phug (for frontend templating)
) > README.md

echo Initial content added successfully.
echo.
echo --- Project structure for Taska created! ---
pause