# WordPress Installation Fix Guide

## The Problem
You're getting "Error establishing a database connection" because:
1. No database exists yet for WordPress
2. WordPress needs a wp-config.php file with database credentials

## Quick Fix Steps

### Step 1: Create Database
**Option A - Via phpMyAdmin:**
1. Open http://localhost/phpmyadmin
2. Click "New" on left sidebar
3. Database name: `wp_smart_dashboard`
4. Click "Create"

**Option B - Run our script:**
```
cd C:\wp-smart-dashboard
create-database.bat
```

### Step 2: Complete WordPress Installation
1. Visit: http://localhost/wordpress
2. Click "Let's go!" 
3. Enter database details:
   - **Database Name:** `wp_smart_dashboard`
   - **Username:** `root`
   - **Password:** (leave empty)
   - **Database Host:** `localhost`
   - **Table Prefix:** `wp_`

### Step 3: Finish Setup
1. Click "Submit" then "Run the installation"
2. Fill in site information:
   - **Site Title:** "WP Smart Dashboard Demo"
   - **Username:** `admin`
   - **Password:** `admin123`
   - **Email:** `admin@example.com`
3. Click "Install WordPress"

### Step 4: Activate Our Plugin
1. Login to WordPress admin
2. Go to **Plugins → Installed Plugins**
3. Find "WP Smart Dashboard" 
4. Click "Activate"
5. Visit **Dashboard** to see our widget!

## Troubleshooting

**If phpMyAdmin won't open:**
- Check XAMPP Control Panel
- Make sure Apache and MySQL are "Running" (green)
- Try http://localhost/phpmyadmin again

**If database creation fails:**
- Open XAMPP Control Panel as Administrator
- Stop and restart MySQL service
- Try again

**If WordPress still shows database error:**
- Check if database `wp_smart_dashboard` exists in phpMyAdmin
- Verify XAMPP MySQL is running
- Check wp-config.php has correct credentials

## Expected Results

After fixing:
✅ WordPress loads at http://localhost/wordpress
✅ You can complete the 5-minute installation
✅ Our plugin appears in Plugins list
✅ Dashboard widget shows Smart Dashboard Stats
✅ Settings page available at Settings → WP Smart Dashboard

## Current Status Check

Run these to verify everything:
```powershell
# Check if XAMPP is running
Get-Process | Where-Object {$_.ProcessName -like "*apache*" -or $_.ProcessName -like "*mysql*"}

# Test database connection
start http://localhost/phpmyadmin

# Test WordPress
start http://localhost/wordpress
```
