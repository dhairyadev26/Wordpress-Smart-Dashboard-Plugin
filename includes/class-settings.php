<?php
/**
 * Settings Management Class
 * 
 * @package WPSmartDashboard
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

class WP_Smart_Dashboard_Settings {
    
    /**
     * Settings option name
     */
    private $option_name = 'wp_smart_dashboard_settings';
    
    /**
     * Constructor
     */
    public function __construct() {
        add_action('admin_init', array($this, 'init_settings'));
        add_action('wp_ajax_wp_smart_dashboard_save_settings', array($this, 'save_settings_ajax'));
    }
    
    /**
     * Initialize settings
     */
    public function init_settings() {
        register_setting(
            'wp_smart_dashboard_settings_group',
            $this->option_name,
            array($this, 'sanitize_settings')
        );
        
        // General Settings Section
        add_settings_section(
            'wp_smart_dashboard_general',
            __('General Settings', 'wp-smart-dashboard'),
            array($this, 'general_section_callback'),
            'wp-smart-dashboard'
        );
        
        // Widget Display Options
        add_settings_field(
            'show_analytics',
            __('Show Analytics', 'wp-smart-dashboard'),
            array($this, 'checkbox_field_callback'),
            'wp-smart-dashboard',
            'wp_smart_dashboard_general',
            array(
                'label_for' => 'show_analytics',
                'description' => __('Display website analytics in the dashboard widget', 'wp-smart-dashboard')
            )
        );
        
        add_settings_field(
            'show_server_info',
            __('Show Server Info', 'wp-smart-dashboard'),
            array($this, 'checkbox_field_callback'),
            'wp-smart-dashboard',
            'wp_smart_dashboard_general',
            array(
                'label_for' => 'show_server_info',
                'description' => __('Display server health information in the dashboard widget', 'wp-smart-dashboard')
            )
        );
        
        add_settings_field(
            'show_blog_stats',
            __('Show Blog Stats', 'wp-smart-dashboard'),
            array($this, 'checkbox_field_callback'),
            'wp-smart-dashboard',
            'wp_smart_dashboard_general',
            array(
                'label_for' => 'show_blog_stats',
                'description' => __('Display blog statistics in the dashboard widget', 'wp-smart-dashboard')
            )
        );
        
        // Refresh Interval
        add_settings_field(
            'refresh_interval',
            __('Refresh Interval', 'wp-smart-dashboard'),
            array($this, 'select_field_callback'),
            'wp-smart-dashboard',
            'wp_smart_dashboard_general',
            array(
                'label_for' => 'refresh_interval',
                'description' => __('How often to refresh the dashboard data (in seconds)', 'wp-smart-dashboard'),
                'options' => array(
                    '60' => __('1 Minute', 'wp-smart-dashboard'),
                    '300' => __('5 Minutes', 'wp-smart-dashboard'),
                    '600' => __('10 Minutes', 'wp-smart-dashboard'),
                    '1800' => __('30 Minutes', 'wp-smart-dashboard'),
                    '3600' => __('1 Hour', 'wp-smart-dashboard')
                )
            )
        );
        
        // Analytics Source
        add_settings_field(
            'analytics_source',
            __('Analytics Source', 'wp-smart-dashboard'),
            array($this, 'select_field_callback'),
            'wp-smart-dashboard',
            'wp_smart_dashboard_general',
            array(
                'label_for' => 'analytics_source',
                'description' => __('Source for analytics data', 'wp-smart-dashboard'),
                'options' => array(
                    'mock' => __('Mock Data (Demo)', 'wp-smart-dashboard'),
                    'google_analytics' => __('Google Analytics (Coming Soon)', 'wp-smart-dashboard')
                )
            )
        );
        
        // Analytics Settings Section
        add_settings_section(
            'wp_smart_dashboard_analytics',
            __('Analytics Settings', 'wp-smart-dashboard'),
            array($this, 'analytics_section_callback'),
            'wp-smart-dashboard'
        );
        
        // Google Analytics View ID (for future use)
        add_settings_field(
            'ga_view_id',
            __('Google Analytics View ID', 'wp-smart-dashboard'),
            array($this, 'text_field_callback'),
            'wp-smart-dashboard',
            'wp_smart_dashboard_analytics',
            array(
                'label_for' => 'ga_view_id',
                'description' => __('Your Google Analytics View ID (for future Google Analytics integration)', 'wp-smart-dashboard'),
                'placeholder' => 'e.g., 123456789'
            )
        );
    }
    
    /**
     * General section callback
     */
    public function general_section_callback() {
        echo '<p>' . __('Configure the general settings for WP Smart Dashboard.', 'wp-smart-dashboard') . '</p>';
    }
    
    /**
     * Analytics section callback
     */
    public function analytics_section_callback() {
        echo '<p>' . __('Configure analytics settings. Google Analytics integration is planned for future releases.', 'wp-smart-dashboard') . '</p>';
    }
    
    /**
     * Checkbox field callback
     */
    public function checkbox_field_callback($args) {
        $settings = get_option($this->option_name, array());
        $value = isset($settings[$args['label_for']]) ? $settings[$args['label_for']] : 1;
        
        printf(
            '<input type="checkbox" id="%1$s" name="%2$s[%1$s]" value="1" %3$s />',
            esc_attr($args['label_for']),
            esc_attr($this->option_name),
            checked(1, $value, false)
        );
        
        if (isset($args['description'])) {
            printf('<p class="description">%s</p>', esc_html($args['description']));
        }
    }
    
    /**
     * Select field callback
     */
    public function select_field_callback($args) {
        $settings = get_option($this->option_name, array());
        $value = isset($settings[$args['label_for']]) ? $settings[$args['label_for']] : '';
        
        printf('<select id="%1$s" name="%2$s[%1$s]">', 
            esc_attr($args['label_for']), 
            esc_attr($this->option_name)
        );
        
        foreach ($args['options'] as $option_value => $option_label) {
            printf(
                '<option value="%s" %s>%s</option>',
                esc_attr($option_value),
                selected($value, $option_value, false),
                esc_html($option_label)
            );
        }
        
        echo '</select>';
        
        if (isset($args['description'])) {
            printf('<p class="description">%s</p>', esc_html($args['description']));
        }
    }
    
    /**
     * Text field callback
     */
    public function text_field_callback($args) {
        $settings = get_option($this->option_name, array());
        $value = isset($settings[$args['label_for']]) ? $settings[$args['label_for']] : '';
        
        printf(
            '<input type="text" id="%1$s" name="%2$s[%1$s]" value="%3$s" class="regular-text" placeholder="%4$s" />',
            esc_attr($args['label_for']),
            esc_attr($this->option_name),
            esc_attr($value),
            isset($args['placeholder']) ? esc_attr($args['placeholder']) : ''
        );
        
        if (isset($args['description'])) {
            printf('<p class="description">%s</p>', esc_html($args['description']));
        }
    }
    
    /**
     * Sanitize settings
     */
    public function sanitize_settings($input) {
        $sanitized = array();
        
        // Boolean fields
        $boolean_fields = array('show_analytics', 'show_server_info', 'show_blog_stats');
        foreach ($boolean_fields as $field) {
            $sanitized[$field] = isset($input[$field]) ? 1 : 0;
        }
        
        // Numeric fields
        if (isset($input['refresh_interval'])) {
            $sanitized['refresh_interval'] = absint($input['refresh_interval']);
        }
        
        // Text fields
        if (isset($input['analytics_source'])) {
            $sanitized['analytics_source'] = sanitize_text_field($input['analytics_source']);
        }
        
        if (isset($input['ga_view_id'])) {
            $sanitized['ga_view_id'] = sanitize_text_field($input['ga_view_id']);
        }
        
        return $sanitized;
    }
    
    /**
     * Save settings via AJAX
     */
    public function save_settings_ajax() {
        // Check nonce
        if (!check_ajax_referer('wp_smart_dashboard_nonce', 'nonce', false)) {
            wp_die(json_encode(array(
                'success' => false,
                'message' => __('Security check failed', 'wp-smart-dashboard')
            )));
        }
        
        // Check permissions
        if (!current_user_can('manage_options')) {
            wp_die(json_encode(array(
                'success' => false,
                'message' => __('Insufficient permissions', 'wp-smart-dashboard')
            )));
        }
        
        // Get and sanitize input
        $settings = array();
        if (isset($_POST['settings'])) {
            $settings = $this->sanitize_settings($_POST['settings']);
        }
        
        // Save settings
        $updated = update_option($this->option_name, $settings);
        
        if ($updated) {
            wp_die(json_encode(array(
                'success' => true,
                'message' => __('Settings saved successfully', 'wp-smart-dashboard')
            )));
        } else {
            wp_die(json_encode(array(
                'success' => false,
                'message' => __('No changes were made', 'wp-smart-dashboard')
            )));
        }
    }
    
    /**
     * Get settings with defaults
     */
    public static function get_settings() {
        $defaults = array(
            'show_analytics' => 1,
            'show_server_info' => 1,
            'show_blog_stats' => 1,
            'refresh_interval' => 300,
            'analytics_source' => 'mock',
            'ga_view_id' => ''
        );
        
        $settings = get_option('wp_smart_dashboard_settings', array());
        return wp_parse_args($settings, $defaults);
    }
}
