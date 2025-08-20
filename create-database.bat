@echo off
echo ====================================
echo WordPress Database Setup Script
echo ====================================
echo.

echo Creating database for WordPress...
echo.

REM Create MySQL script to create database
echo CREATE DATABASE IF NOT EXISTS wp_smart_dashboard; > temp_db.sql
echo GRANT ALL PRIVILEGES ON wp_smart_dashboard.* TO 'root'@'localhost'; >> temp_db.sql
echo FLUSH PRIVILEGES; >> temp_db.sql

REM Execute MySQL script
"C:\xampp\mysql\bin\mysql.exe" -u root -p < temp_db.sql

REM Clean up
del temp_db.sql

echo.
echo Database 'wp_smart_dashboard' created successfully!
echo.
echo Now you can:
echo 1. Visit http://localhost/wordpress
echo 2. Complete WordPress installation with these settings:
echo    - Database Name: wp_smart_dashboard
echo    - Username: root
echo    - Password: (leave empty)
echo    - Database Host: localhost
echo    - Table Prefix: wp_
echo.
pause
