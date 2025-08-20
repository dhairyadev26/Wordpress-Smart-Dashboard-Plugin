# WordPress Local Development Setup Guide

## Step 1: Install XAMPP

1. **Download XAMPP** from https://www.apachefriends.org/
2. **Install XAMPP** to `C:\xampp` (default location)
3. **Start XAMPP Control Panel**
4. **Start Apache and MySQL** services

## Step 2: Setup WordPress

1. **Extract your WordPress zip** to `C:\xampp\htdocs\wp-smart-demo`
2. **Create database**:
   - Open http://localhost/phpmyadmin
   - Create new database: `wp_smart_dashboard`
3. **Configure WordPress**:
   - Visit http://localhost/wp-smart-demo
   - Follow WordPress installation wizard

## Step 3: Install Our Plugin

1. **Copy plugin folder** to `C:\xampp\htdocs\wp-smart-demo\wp-content\plugins\`
2. **Activate plugin** in WordPress admin
3. **View dashboard** to see the Smart Dashboard widget

## Quick Commands (Run these in order):

```powershell
# After XAMPP is installed and running:

# 1. Create WordPress directory
mkdir C:\xampp\htdocs\wp-smart-demo

# 2. Copy our plugin
xcopy "C:\wp-smart-dashboard" "C:\xampp\htdocs\wp-smart-demo\wp-content\plugins\wp-smart-dashboard\" /E /I

# 3. Open WordPress in browser
start http://localhost/wp-smart-demo
```

## Alternative: WordPress CLI Setup

```powershell
# Download WP-CLI
curl -O https://raw.githubusercontent.com/wp-cli/wp-cli/v2.8.1/utils/wp-completion.bash

# Quick WordPress setup
wp core download --path=C:\xampp\htdocs\wp-smart-demo
wp config create --dbname=wp_smart_dashboard --dbuser=root --dbpass="" --path=C:\xampp\htdocs\wp-smart-demo
wp core install --url=http://localhost/wp-smart-demo --title="WP Smart Dashboard Demo" --admin_user=admin --admin_password=admin --admin_email=admin@example.com --path=C:\xampp\htdocs\wp-smart-demo
```

## What You'll See After Setup:

1. **WordPress Dashboard** with our custom "Smart Dashboard Stats" widget
2. **Settings Page** at Settings → WP Smart Dashboard  
3. **REST API** endpoints working at `/wp-json/smartdash/v1/stats`
4. **Interactive Charts** and real dashboard functionality

## Troubleshooting:

- **Port 80 busy**: Change Apache port in XAMPP
- **Database connection error**: Check MySQL is running
- **Plugin not visible**: Check file permissions
- **Charts not loading**: Clear browser cache

Let me know which method you prefer and I'll help you through it step by step!
