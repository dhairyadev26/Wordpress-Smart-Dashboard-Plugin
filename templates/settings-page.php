<?php
/**
 * Settings Page Template
 * 
 * @package WPSmartDashboard
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Check user permissions
if (!current_user_can('manage_options')) {
    wp_die(__('You do not have sufficient permissions to access this page.'));
}

$settings = WP_Smart_Dashboard_Settings::get_settings();
?>

<div class="wrap">
    <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
    
    <div class="wp-smart-dashboard-settings-page">
        <!-- Header Info -->
        <div class="wp-smart-dashboard-header">
            <div class="header-content">
                <h2><?php _e('WP Smart Dashboard Settings', 'wp-smart-dashboard'); ?></h2>
                <p class="description">
                    <?php _e('Configure your smart dashboard widget settings. These settings control what information is displayed in your dashboard widget.', 'wp-smart-dashboard'); ?>
                </p>
            </div>
            
            <div class="header-actions">
                <button type="button" class="button button-secondary" id="test-api-connection">
                    <span class="dashicons dashicons-admin-tools"></span>
                    <?php _e('Test API', 'wp-smart-dashboard'); ?>
                </button>
                
                <button type="button" class="button button-secondary" id="refresh-sample-data">
                    <span class="dashicons dashicons-update"></span>
                    <?php _e('Refresh Sample Data', 'wp-smart-dashboard'); ?>
                </button>
            </div>
        </div>
        
        <!-- Settings Form -->
        <form method="post" action="options.php" id="wp-smart-dashboard-settings-form">
            <?php
            settings_fields('wp_smart_dashboard_settings_group');
            do_settings_sections('wp-smart-dashboard');
            ?>
            
            <div class="wp-smart-dashboard-settings-grid">
                <!-- Left Column -->
                <div class="settings-column">
                    <div class="settings-card">
                        <h3><?php _e('Widget Display Options', 'wp-smart-dashboard'); ?></h3>
                        
                        <table class="form-table" role="presentation">
                            <tbody>
                                <tr>
                                    <th scope="row">
                                        <label for="show_analytics"><?php _e('Show Analytics', 'wp-smart-dashboard'); ?></label>
                                    </th>
                                    <td>
                                        <input type="checkbox" id="show_analytics" name="wp_smart_dashboard_settings[show_analytics]" value="1" <?php checked(1, $settings['show_analytics']); ?> />
                                        <p class="description"><?php _e('Display website analytics in the dashboard widget', 'wp-smart-dashboard'); ?></p>
                                    </td>
                                </tr>
                                
                                <tr>
                                    <th scope="row">
                                        <label for="show_server_info"><?php _e('Show Server Info', 'wp-smart-dashboard'); ?></label>
                                    </th>
                                    <td>
                                        <input type="checkbox" id="show_server_info" name="wp_smart_dashboard_settings[show_server_info]" value="1" <?php checked(1, $settings['show_server_info']); ?> />
                                        <p class="description"><?php _e('Display server health information in the dashboard widget', 'wp-smart-dashboard'); ?></p>
                                    </td>
                                </tr>
                                
                                <tr>
                                    <th scope="row">
                                        <label for="show_blog_stats"><?php _e('Show Blog Stats', 'wp-smart-dashboard'); ?></label>
                                    </th>
                                    <td>
                                        <input type="checkbox" id="show_blog_stats" name="wp_smart_dashboard_settings[show_blog_stats]" value="1" <?php checked(1, $settings['show_blog_stats']); ?> />
                                        <p class="description"><?php _e('Display blog statistics in the dashboard widget', 'wp-smart-dashboard'); ?></p>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="settings-card">
                        <h3><?php _e('Refresh Settings', 'wp-smart-dashboard'); ?></h3>
                        
                        <table class="form-table" role="presentation">
                            <tbody>
                                <tr>
                                    <th scope="row">
                                        <label for="refresh_interval"><?php _e('Refresh Interval', 'wp-smart-dashboard'); ?></label>
                                    </th>
                                    <td>
                                        <select id="refresh_interval" name="wp_smart_dashboard_settings[refresh_interval]">
                                            <option value="60" <?php selected($settings['refresh_interval'], 60); ?>><?php _e('1 Minute', 'wp-smart-dashboard'); ?></option>
                                            <option value="300" <?php selected($settings['refresh_interval'], 300); ?>><?php _e('5 Minutes', 'wp-smart-dashboard'); ?></option>
                                            <option value="600" <?php selected($settings['refresh_interval'], 600); ?>><?php _e('10 Minutes', 'wp-smart-dashboard'); ?></option>
                                            <option value="1800" <?php selected($settings['refresh_interval'], 1800); ?>><?php _e('30 Minutes', 'wp-smart-dashboard'); ?></option>
                                            <option value="3600" <?php selected($settings['refresh_interval'], 3600); ?>><?php _e('1 Hour', 'wp-smart-dashboard'); ?></option>
                                        </select>
                                        <p class="description"><?php _e('How often to refresh the dashboard data automatically', 'wp-smart-dashboard'); ?></p>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <!-- Right Column -->
                <div class="settings-column">
                    <div class="settings-card">
                        <h3><?php _e('Analytics Settings', 'wp-smart-dashboard'); ?></h3>
                        
                        <table class="form-table" role="presentation">
                            <tbody>
                                <tr>
                                    <th scope="row">
                                        <label for="analytics_source"><?php _e('Analytics Source', 'wp-smart-dashboard'); ?></label>
                                    </th>
                                    <td>
                                        <select id="analytics_source" name="wp_smart_dashboard_settings[analytics_source]">
                                            <option value="mock" <?php selected($settings['analytics_source'], 'mock'); ?>><?php _e('Mock Data (Demo)', 'wp-smart-dashboard'); ?></option>
                                            <option value="google_analytics" <?php selected($settings['analytics_source'], 'google_analytics'); ?> disabled><?php _e('Google Analytics (Coming Soon)', 'wp-smart-dashboard'); ?></option>
                                        </select>
                                        <p class="description"><?php _e('Choose the source for analytics data. Google Analytics integration is planned for future releases.', 'wp-smart-dashboard'); ?></p>
                                    </td>
                                </tr>
                                
                                <tr>
                                    <th scope="row">
                                        <label for="ga_view_id"><?php _e('Google Analytics View ID', 'wp-smart-dashboard'); ?></label>
                                    </th>
                                    <td>
                                        <input type="text" id="ga_view_id" name="wp_smart_dashboard_settings[ga_view_id]" value="<?php echo esc_attr($settings['ga_view_id']); ?>" class="regular-text" placeholder="e.g., 123456789" disabled />
                                        <p class="description"><?php _e('Your Google Analytics View ID (for future Google Analytics integration)', 'wp-smart-dashboard'); ?></p>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="settings-card">
                        <h3><?php _e('Plugin Information', 'wp-smart-dashboard'); ?></h3>
                        
                        <div class="plugin-info">
                            <p><strong><?php _e('Version:', 'wp-smart-dashboard'); ?></strong> <?php echo WP_SMART_DASHBOARD_VERSION; ?></p>
                            <p><strong><?php _e('REST API Endpoint:', 'wp-smart-dashboard'); ?></strong> <code><?php echo rest_url('smartdash/v1/stats'); ?></code></p>
                            <p><strong><?php _e('Database Table:', 'wp-smart-dashboard'); ?></strong> <code><?php global $wpdb; echo $wpdb->prefix . 'smart_dashboard_analytics'; ?></code></p>
                            
                            <div class="api-test-result" id="api-test-result" style="display: none;">
                                <h4><?php _e('API Test Result:', 'wp-smart-dashboard'); ?></h4>
                                <pre id="api-test-output"></pre>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Save Button -->
            <div class="wp-smart-dashboard-submit">
                <?php submit_button(__('Save Settings', 'wp-smart-dashboard'), 'primary', 'submit', false); ?>
                
                <div class="save-status" id="save-status" style="display: none;">
                    <span class="dashicons"></span>
                    <span class="message"></span>
                </div>
            </div>
        </form>
        
        <!-- Sample Data Section -->
        <div class="wp-smart-dashboard-sample-data">
            <h3><?php _e('Sample Data Management', 'wp-smart-dashboard'); ?></h3>
            <p class="description">
                <?php _e('This plugin uses sample analytics data for demonstration purposes. You can refresh this data to see different values in your dashboard.', 'wp-smart-dashboard'); ?>
            </p>
            
            <div class="sample-data-actions">
                <button type="button" class="button" id="add-sample-day">
                    <span class="dashicons dashicons-plus"></span>
                    <?php _e('Add Today\'s Data', 'wp-smart-dashboard'); ?>
                </button>
                
                <button type="button" class="button" id="reset-sample-data">
                    <span class="dashicons dashicons-backup"></span>
                    <?php _e('Reset All Sample Data', 'wp-smart-dashboard'); ?>
                </button>
            </div>
            
            <div class="sample-data-status" id="sample-data-status" style="display: none;">
                <span class="dashicons"></span>
                <span class="message"></span>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
jQuery(document).ready(function($) {
    // Test API connection
    $('#test-api-connection').on('click', function() {
        var $button = $(this);
        var $result = $('#api-test-result');
        var $output = $('#api-test-output');
        
        $button.prop('disabled', true).text('<?php _e('Testing...', 'wp-smart-dashboard'); ?>');
        
        $.get(wpSmartDashboard.rest_url + 'stats', {
            _wpnonce: wpSmartDashboard.nonce
        })
        .done(function(data) {
            $output.text(JSON.stringify(data, null, 2));
            $result.show();
            $button.text('<?php _e('Test Successful!', 'wp-smart-dashboard'); ?>');
        })
        .fail(function(xhr) {
            $output.text('Error: ' + xhr.status + ' ' + xhr.statusText + '\n' + xhr.responseText);
            $result.show();
            $button.text('<?php _e('Test Failed', 'wp-smart-dashboard'); ?>');
        })
        .always(function() {
            setTimeout(function() {
                $button.prop('disabled', false).html('<span class="dashicons dashicons-admin-tools"></span> <?php _e('Test API', 'wp-smart-dashboard'); ?>');
            }, 2000);
        });
    });
    
    // Add sample day data
    $('#add-sample-day').on('click', function() {
        var $button = $(this);
        var $status = $('#sample-data-status');
        
        $button.prop('disabled', true);
        
        $.post(wpSmartDashboard.rest_url + 'refresh-analytics', {
            _wpnonce: wpSmartDashboard.nonce
        })
        .done(function(data) {
            $status.removeClass('error').addClass('success')
                .find('.dashicons').removeClass('dashicons-no').addClass('dashicons-yes');
            $status.find('.message').text(data.message);
            $status.show();
        })
        .fail(function(xhr) {
            $status.removeClass('success').addClass('error')
                .find('.dashicons').removeClass('dashicons-yes').addClass('dashicons-no');
            $status.find('.message').text('<?php _e('Error adding sample data', 'wp-smart-dashboard'); ?>');
            $status.show();
        })
        .always(function() {
            $button.prop('disabled', false);
            setTimeout(function() {
                $status.hide();
            }, 3000);
        });
    });
});
</script>
