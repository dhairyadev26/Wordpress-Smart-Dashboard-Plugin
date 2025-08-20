# 🚀 Quick WordPress Setup for WP Smart Dashboard

## Option A: XAMPP Setup (Recommended)

### 1. Install XAMPP
- Download from: https://www.apachefriends.org/
- Install to default location (C:\xampp)
- Start XAMPP Control Panel
- Click "Start" for Apache and MySQL

### 2. Setup WordPress
```powershell
# Run our setup script
cd C:\wp-smart-dashboard
setup.bat

# Then extract your WordPress zip to:
# C:\xampp\htdocs\wp-smart-demo
```

### 3. Install WordPress
- Visit: http://localhost/wp-smart-demo
- Create database: `wp_smart_dashboard` (via http://localhost/phpmyadmin)
- Follow WordPress setup wizard
- Use these database settings:
  - Database Name: `wp_smart_dashboard`
  - Username: `root`
  - Password: (leave empty)
  - Host: `localhost`

### 4. Activate Plugin
- Login to WordPress admin
- Go to Plugins → Installed Plugins
- Activate "WP Smart Dashboard"
- Visit Dashboard to see the widget!

## Option B: Local by Flywheel (Easiest)

### 1. Download Local
- Get it from: https://localwp.com/
- Install and create new site
- Choose "Custom" and upload your WordPress zip

### 2. Install Plugin
- Drag `wp-smart-dashboard` folder to `app/public/wp-content/plugins/`
- Activate in WordPress admin

## Verification Steps

1. **Copy test file to WordPress root:**
   ```
   copy test-plugin.php C:\xampp\htdocs\wp-smart-demo\
   ```

2. **Visit test page:**
   ```
   http://localhost/wp-smart-demo/test-plugin.php
   ```

3. **Check plugin status and get troubleshooting info**

## What You Should See

After setup, you'll have:

✅ **Dashboard Widget** - "Smart Dashboard Stats" in wp-admin  
✅ **Settings Page** - Settings → WP Smart Dashboard  
✅ **REST API** - Working endpoints  
✅ **Sample Data** - 30 days of mock analytics  
✅ **Interactive Charts** - Chart.js visualizations  

## Troubleshooting

| Problem | Solution |
|---------|----------|
| Port 80 in use | Change Apache port in XAMPP config |
| Plugin not visible | Check file permissions and folder structure |
| Database error | Ensure MySQL is running in XAMPP |
| Charts not loading | Clear browser cache, check console for errors |

## File Structure Check

Your WordPress should look like:
```
C:\xampp\htdocs\wp-smart-demo\
├── wp-content/
│   └── plugins/
│       └── wp-smart-dashboard/
│           ├── wp-smart-dashboard.php
│           ├── includes/
│           ├── templates/
│           └── assets/
└── (other WordPress files)
```

Ready to impress recruiters with a fully functional WordPress plugin! 🎯
