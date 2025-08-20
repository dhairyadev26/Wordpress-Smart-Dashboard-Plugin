<?php
/**
 * WP Smart Dashboard - Test Script
 * 
 * This file helps verify that the plugin is working correctly
 * Place this in your WordPress root directory and visit it to test
 */

// Only run if WordPress is loaded
if (!defined('ABSPATH')) {
    // Try to load WordPress
    if (file_exists('./wp-config.php')) {
        require_once('./wp-config.php');
    } elseif (file_exists('../wp-config.php')) {
        require_once('../wp-config.php');
    } else {
        die('WordPress not found. Make sure this file is in your WordPress directory.');
    }
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>WP Smart Dashboard - Test</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background: #f1f1f1; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .success { color: #46b450; }
        .error { color: #dc3232; }
        .info { color: #0073aa; }
        .test-result { padding: 10px; margin: 10px 0; border-left: 4px solid; }
        .test-result.success { border-color: #46b450; background: #f7fff7; }
        .test-result.error { border-color: #dc3232; background: #fff7f7; }
        .test-result.info { border-color: #0073aa; background: #f7fbff; }
        pre { background: #f9f9f9; padding: 15px; border-radius: 4px; overflow-x: auto; }
        .button { display: inline-block; padding: 10px 20px; background: #0073aa; color: white; text-decoration: none; border-radius: 4px; margin: 5px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔥 WP Smart Dashboard - Test Results</h1>
        
        <?php
        echo '<div class="test-result info">';
        echo '<strong>WordPress Version:</strong> ' . get_bloginfo('version') . '<br>';
        echo '<strong>PHP Version:</strong> ' . phpversion() . '<br>';
        echo '<strong>Site URL:</strong> ' . home_url() . '<br>';
        echo '<strong>Admin URL:</strong> ' . admin_url();
        echo '</div>';
        
        // Test 1: Check if plugin exists
        $plugin_path = WP_PLUGIN_DIR . '/wp-smart-dashboard/wp-smart-dashboard.php';
        if (file_exists($plugin_path)) {
            echo '<div class="test-result success">';
            echo '✓ <strong>Plugin Files Found</strong><br>';
            echo 'Plugin is correctly placed in: ' . $plugin_path;
            echo '</div>';
        } else {
            echo '<div class="test-result error">';
            echo '✗ <strong>Plugin Files Not Found</strong><br>';
            echo 'Expected location: ' . $plugin_path . '<br>';
            echo 'Please copy the wp-smart-dashboard folder to your plugins directory.';
            echo '</div>';
        }
        
        // Test 2: Check if plugin is active
        if (is_plugin_active('wp-smart-dashboard/wp-smart-dashboard.php')) {
            echo '<div class="test-result success">';
            echo '✓ <strong>Plugin is Active</strong>';
            echo '</div>';
        } else {
            echo '<div class="test-result error">';
            echo '✗ <strong>Plugin is Not Active</strong><br>';
            echo 'Please activate the plugin in WordPress admin.';
            echo '</div>';
        }
        
        // Test 3: Check if classes exist
        if (class_exists('WP_Smart_Dashboard')) {
            echo '<div class="test-result success">';
            echo '✓ <strong>Main Class Loaded</strong>';
            echo '</div>';
        } else {
            echo '<div class="test-result error">';
            echo '✗ <strong>Main Class Not Found</strong><br>';
            echo 'The plugin may not be properly activated.';
            echo '</div>';
        }
        
        // Test 4: Check database table
        global $wpdb;
        $table_name = $wpdb->prefix . 'smart_dashboard_analytics';
        $table_exists = $wpdb->get_var("SHOW TABLES LIKE '$table_name'") == $table_name;
        
        if ($table_exists) {
            $row_count = $wpdb->get_var("SELECT COUNT(*) FROM $table_name");
            echo '<div class="test-result success">';
            echo '✓ <strong>Database Table Created</strong><br>';
            echo "Table: $table_name (with $row_count sample records)";
            echo '</div>';
        } else {
            echo '<div class="test-result error">';
            echo '✗ <strong>Database Table Missing</strong><br>';
            echo 'Try deactivating and reactivating the plugin.';
            echo '</div>';
        }
        
        // Test 5: Check REST API
        $rest_url = rest_url('smartdash/v1/stats');
        echo '<div class="test-result info">';
        echo '<strong>REST API Endpoint:</strong><br>';
        echo '<a href="' . $rest_url . '" target="_blank">' . $rest_url . '</a><br>';
        echo '<small>Note: You need to be logged in as admin to access this endpoint.</small>';
        echo '</div>';
        
        // Test 6: Plugin info
        if (function_exists('get_plugin_data')) {
            $plugin_data = get_plugin_data($plugin_path);
            if (!empty($plugin_data['Name'])) {
                echo '<div class="test-result success">';
                echo '✓ <strong>Plugin Information:</strong><br>';
                echo 'Name: ' . $plugin_data['Name'] . '<br>';
                echo 'Version: ' . $plugin_data['Version'] . '<br>';
                echo 'Description: ' . $plugin_data['Description'];
                echo '</div>';
            }
        }
        ?>
        
        <h2>Quick Actions</h2>
        <a href="<?php echo admin_url('plugins.php'); ?>" class="button">Manage Plugins</a>
        <a href="<?php echo admin_url(); ?>" class="button">View Dashboard</a>
        <a href="<?php echo admin_url('options-general.php?page=wp-smart-dashboard'); ?>" class="button">Plugin Settings</a>
        <a href="<?php echo rest_url('smartdash/v1/stats'); ?>" class="button" target="_blank">Test API</a>
        
        <h2>Next Steps</h2>
        <ol>
            <li>If the plugin files are found but not active, go to <strong>Plugins → Installed Plugins</strong> and activate "WP Smart Dashboard"</li>
            <li>Once activated, visit your <strong>WordPress Dashboard</strong> to see the new widget</li>
            <li>Configure settings at <strong>Settings → WP Smart Dashboard</strong></li>
            <li>Test the REST API endpoints (requires admin login)</li>
        </ol>
        
        <p><em>Generated on <?php echo date('Y-m-d H:i:s'); ?></em></p>
    </div>
</body>
</html>
