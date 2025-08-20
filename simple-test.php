<?php
/**
 * Simple API Test - No Authentication Required
 * Place this in your WordPress root and visit it to test basic functionality
 */

// Load WordPress
require_once('./wp-config.php');
require_once('./wp-load.php');

?>
<!DOCTYPE html>
<html>
<head>
    <title>WP Smart Dashboard - Simple API Test</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background: #f1f1f1; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px; }
        .success { color: #46b450; }
        .error { color: #dc3232; }
        .test-result { padding: 10px; margin: 10px 0; border-left: 4px solid; }
        .test-result.success { border-color: #46b450; background: #f7fff7; }
        .test-result.error { border-color: #dc3232; background: #fff7f7; }
        pre { background: #f9f9f9; padding: 15px; border-radius: 4px; overflow-x: auto; }
        .button { display: inline-block; padding: 10px 20px; background: #0073aa; color: white; text-decoration: none; border-radius: 4px; margin: 5px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔥 WP Smart Dashboard - API Test</h1>
        
        <?php
        // Test 1: Check if plugin is active
        if (function_exists('is_plugin_active') && is_plugin_active('wp-smart-dashboard/wp-smart-dashboard.php')) {
            echo '<div class="test-result success">✓ <strong>Plugin is Active</strong></div>';
            
            // Test 2: Check if classes exist
            if (class_exists('WP_Smart_Dashboard_Stats')) {
                echo '<div class="test-result success">✓ <strong>Plugin Classes Loaded</strong></div>';
                
                // Test 3: Try to get stats directly (bypass REST API)
                try {
                    $blog_stats = WP_Smart_Dashboard_Stats::get_blog_stats();
                    echo '<div class="test-result success">✓ <strong>Blog Stats Working</strong></div>';
                    echo '<pre>' . print_r($blog_stats, true) . '</pre>';
                    
                    $server_health = WP_Smart_Dashboard_Stats::get_server_health();
                    echo '<div class="test-result success">✓ <strong>Server Health Working</strong></div>';
                    echo '<pre>' . print_r($server_health, true) . '</pre>';
                    
                    $analytics = WP_Smart_Dashboard_Stats::get_analytics_data(7);
                    echo '<div class="test-result success">✓ <strong>Analytics Data Working</strong></div>';
                    echo '<pre>Page Views: ' . $analytics['total_page_views'] . '</pre>';
                    echo '<pre>Unique Visitors: ' . $analytics['total_unique_visitors'] . '</pre>';
                    
                } catch (Exception $e) {
                    echo '<div class="test-result error">✗ <strong>Error getting stats:</strong> ' . $e->getMessage() . '</div>';
                }
                
            } else {
                echo '<div class="test-result error">✗ <strong>Plugin Classes Not Found</strong></div>';
            }
            
        } else {
            echo '<div class="test-result error">✗ <strong>Plugin is Not Active</strong><br>';
            echo 'Please activate the plugin in WordPress admin first.</div>';
        }
        
        // Test 4: Database table check
        global $wpdb;
        $table_name = $wpdb->prefix . 'smart_dashboard_analytics';
        $table_exists = $wpdb->get_var("SHOW TABLES LIKE '$table_name'") == $table_name;
        
        if ($table_exists) {
            $row_count = $wpdb->get_var("SELECT COUNT(*) FROM $table_name");
            echo '<div class="test-result success">✓ <strong>Database Table Exists</strong> (' . $row_count . ' records)</div>';
        } else {
            echo '<div class="test-result error">✗ <strong>Database Table Missing</strong></div>';
        }
        
        // Test 5: Check current user
        $current_user = wp_get_current_user();
        if ($current_user->ID) {
            echo '<div class="test-result success">✓ <strong>User Logged In:</strong> ' . $current_user->user_login . '</div>';
            if (current_user_can('manage_options')) {
                echo '<div class="test-result success">✓ <strong>User Has Admin Permissions</strong></div>';
            } else {
                echo '<div class="test-result error">✗ <strong>User Lacks Admin Permissions</strong></div>';
            }
        } else {
            echo '<div class="test-result error">✗ <strong>No User Logged In</strong> - Please login to WordPress admin first</div>';
        }
        ?>
        
        <h2>REST API Test</h2>
        <p>The REST API requires you to be logged in as admin. If the above tests pass, you can test the API:</p>
        
        <script>
        function testAPI() {
            fetch('<?php echo rest_url('smartdash/v1/stats'); ?>', {
                credentials: 'same-origin',
                headers: {
                    'X-WP-Nonce': '<?php echo wp_create_nonce('wp_rest'); ?>'
                }
            })
            .then(response => response.json())
            .then(data => {
                document.getElementById('api-result').innerHTML = '<pre>' + JSON.stringify(data, null, 2) + '</pre>';
                document.getElementById('api-status').className = 'test-result success';
                document.getElementById('api-status').innerHTML = '✓ <strong>API Working!</strong>';
            })
            .catch(error => {
                document.getElementById('api-result').innerHTML = '<pre>Error: ' + error + '</pre>';
                document.getElementById('api-status').className = 'test-result error';
                document.getElementById('api-status').innerHTML = '✗ <strong>API Failed:</strong> ' + error;
            });
        }
        </script>
        
        <button onclick="testAPI()" class="button">Test REST API</button>
        <div id="api-status"></div>
        <div id="api-result"></div>
        
        <h2>Quick Actions</h2>
        <a href="<?php echo admin_url('plugins.php'); ?>" class="button">Manage Plugins</a>
        <a href="<?php echo admin_url(); ?>" class="button">View Dashboard</a>
        <a href="<?php echo admin_url('options-general.php?page=wp-smart-dashboard'); ?>" class="button">Plugin Settings</a>
        
    </div>
</body>
</html>
