@echo off
echo ====================================
echo WP Smart Dashboard - Setup Script
echo ====================================
echo.

REM Check if XAMPP directory exists
if not exist "C:\xampp" (
    echo ERROR: XAMPP not found at C:\xampp
    echo Please install XAMPP first from https://www.apachefriends.org/
    echo.
    pause
    exit /b 1
)

echo [1/4] Checking XAMPP installation...
if exist "C:\xampp\htdocs" (
    echo ✓ XAMPP found
) else (
    echo ✗ XAMPP htdocs directory not found
    pause
    exit /b 1
)

echo.
echo [2/4] Setting up WordPress directory...
if not exist "C:\xampp\htdocs\wp-smart-demo" (
    mkdir "C:\xampp\htdocs\wp-smart-demo"
    echo ✓ Created wp-smart-demo directory
) else (
    echo ✓ Directory already exists
)

echo.
echo [3/4] Creating plugins directory structure...
if not exist "C:\xampp\htdocs\wp-smart-demo\wp-content" (
    mkdir "C:\xampp\htdocs\wp-smart-demo\wp-content"
)
if not exist "C:\xampp\htdocs\wp-smart-demo\wp-content\plugins" (
    mkdir "C:\xampp\htdocs\wp-smart-demo\wp-content\plugins"
)

echo.
echo [4/4] Copying WP Smart Dashboard plugin...
if exist "C:\wp-smart-dashboard" (
    xcopy "C:\wp-smart-dashboard" "C:\xampp\htdocs\wp-smart-demo\wp-content\plugins\wp-smart-dashboard\" /E /I /Q
    echo ✓ Plugin copied successfully
) else (
    echo ✗ Plugin source not found
)

echo.
echo ====================================
echo Setup Complete!
echo ====================================
echo.
echo Next steps:
echo 1. Start XAMPP Control Panel
echo 2. Start Apache and MySQL services
echo 3. Extract your WordPress zip to: C:\xampp\htdocs\wp-smart-demo
echo 4. Visit: http://localhost/wp-smart-demo
echo 5. Complete WordPress installation
echo 6. Activate "WP Smart Dashboard" plugin
echo.
echo Plugin location: C:\xampp\htdocs\wp-smart-demo\wp-content\plugins\wp-smart-dashboard
echo.
pause
