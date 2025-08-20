<?php
/**
 * Plugin Name: WP Smart Dashboard
 * Plugin URI: https://example.com/wp-smart-dashboard
 * Description: A comprehensive dashboard widget that displays website analytics, blog stats, and server health information.
 * Version: 1.0.0
 * Author: Your Name
 * Author URI: https://example.com
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: wp-smart-dashboard
 * Domain Path: /languages
 * 
 * @package WPSmartDashboard
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
define('WP_SMART_DASHBOARD_VERSION', '1.0.0');
define('WP_SMART_DASHBOARD_PLUGIN_URL', plugin_dir_url(__FILE__));
define('WP_SMART_DASHBOARD_PLUGIN_PATH', plugin_dir_path(__FILE__));
define('WP_SMART_DASHBOARD_PLUGIN_FILE', __FILE__);

/**
 * Main WP Smart Dashboard Class
 */
class WP_Smart_Dashboard {
    
    /**
     * Single instance of the class
     */
    private static $instance = null;
    
    /**
     * Get instance
     */
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    /**
     * Constructor
     */
    private function __construct() {
        $this->init_hooks();
        $this->load_dependencies();
    }
    
    /**
     * Initialize hooks
     */
    private function init_hooks() {
        add_action('init', array($this, 'init'));
        add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_assets'));
        add_action('wp_dashboard_setup', array($this, 'add_dashboard_widget'));
        add_action('admin_menu', array($this, 'add_admin_menu'));
        
        // Plugin activation/deactivation
        register_activation_hook(__FILE__, array($this, 'activate'));
        register_deactivation_hook(__FILE__, array($this, 'deactivate'));
    }
    
    /**
     * Load dependencies
     */
    private function load_dependencies() {
        require_once WP_SMART_DASHBOARD_PLUGIN_PATH . 'includes/class-stats.php';
        require_once WP_SMART_DASHBOARD_PLUGIN_PATH . 'includes/rest-api.php';
        require_once WP_SMART_DASHBOARD_PLUGIN_PATH . 'includes/class-settings.php';
    }
    
    /**
     * Initialize plugin
     */
    public function init() {
        // Initialize REST API
        new WP_Smart_Dashboard_REST_API();
        
        // Initialize settings
        new WP_Smart_Dashboard_Settings();
        
        // Load text domain for translations
        load_plugin_textdomain('wp-smart-dashboard', false, dirname(plugin_basename(__FILE__)) . '/languages');
    }
    
    /**
     * Enqueue admin assets
     */
    public function enqueue_admin_assets($hook) {
        // Only load on dashboard and plugin settings page
        if ('index.php' !== $hook && 'settings_page_wp-smart-dashboard' !== $hook) {
            return;
        }
        
        // Enqueue CSS
        wp_enqueue_style(
            'wp-smart-dashboard-admin',
            WP_SMART_DASHBOARD_PLUGIN_URL . 'assets/css/admin.css',
            array(),
            WP_SMART_DASHBOARD_VERSION
        );
        
        // Enqueue JavaScript
        wp_enqueue_script(
            'wp-smart-dashboard-admin',
            WP_SMART_DASHBOARD_PLUGIN_URL . 'assets/js/dashboard.js',
            array('jquery', 'wp-api'),
            WP_SMART_DASHBOARD_VERSION,
            true
        );
        
        // Enqueue Chart.js
        wp_enqueue_script(
            'chartjs',
            'https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js',
            array(),
            '3.9.1',
            true
        );
        
        // Localize script
        wp_localize_script('wp-smart-dashboard-admin', 'wpSmartDashboard', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'rest_url' => rest_url('smartdash/v1/'),
            'nonce' => wp_create_nonce('wp_smart_dashboard_nonce'),
            'strings' => array(
                'loading' => __('Loading...', 'wp-smart-dashboard'),
                'error' => __('Error loading data', 'wp-smart-dashboard'),
            )
        ));
    }
    
    /**
     * Add dashboard widget
     */
    public function add_dashboard_widget() {
        wp_add_dashboard_widget(
            'wp_smart_dashboard_widget',
            __('Smart Dashboard Stats', 'wp-smart-dashboard'),
            array($this, 'render_dashboard_widget'),
            null,
            null,
            'normal',
            'high'
        );
    }
    
    /**
     * Render dashboard widget
     */
    public function render_dashboard_widget() {
        include WP_SMART_DASHBOARD_PLUGIN_PATH . 'templates/dashboard-widget.php';
    }
    
    /**
     * Add admin menu
     */
    public function add_admin_menu() {
        add_options_page(
            __('WP Smart Dashboard Settings', 'wp-smart-dashboard'),
            __('WP Smart Dashboard', 'wp-smart-dashboard'),
            'manage_options',
            'wp-smart-dashboard',
            array($this, 'render_settings_page')
        );
    }
    
    /**
     * Render settings page
     */
    public function render_settings_page() {
        include WP_SMART_DASHBOARD_PLUGIN_PATH . 'templates/settings-page.php';
    }
    
    /**
     * Plugin activation
     */
    public function activate() {
        // Set default options
        add_option('wp_smart_dashboard_settings', array(
            'show_analytics' => 1,
            'show_server_info' => 1,
            'show_blog_stats' => 1,
            'refresh_interval' => 300, // 5 minutes
            'analytics_source' => 'mock' // mock or google_analytics
        ));
        
        // Create database table for analytics data (mock data)
        $this->create_analytics_table();
        
        // Insert sample data
        $this->insert_sample_data();
    }
    
    /**
     * Plugin deactivation
     */
    public function deactivate() {
        // Clean up if needed
    }
    
    /**
     * Create analytics table
     */
    private function create_analytics_table() {
        global $wpdb;
        
        $table_name = $wpdb->prefix . 'smart_dashboard_analytics';
        
        $charset_collate = $wpdb->get_charset_collate();
        
        $sql = "CREATE TABLE $table_name (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            date date NOT NULL,
            page_views int(11) NOT NULL DEFAULT 0,
            unique_visitors int(11) NOT NULL DEFAULT 0,
            bounce_rate decimal(5,2) NOT NULL DEFAULT 0.00,
            avg_session_duration int(11) NOT NULL DEFAULT 0,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            UNIQUE KEY date (date)
        ) $charset_collate;";
        
        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql);
    }
    
    /**
     * Insert sample analytics data
     */
    private function insert_sample_data() {
        global $wpdb;
        
        $table_name = $wpdb->prefix . 'smart_dashboard_analytics';
        
        // Check if data already exists
        $existing = $wpdb->get_var("SELECT COUNT(*) FROM $table_name");
        if ($existing > 0) {
            return;
        }
        
        // Insert sample data for the last 30 days
        for ($i = 29; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-$i days"));
            $page_views = rand(50, 500);
            $unique_visitors = rand(30, $page_views);
            $bounce_rate = rand(20, 80) + (rand(0, 99) / 100);
            $avg_session = rand(60, 300);
            
            $wpdb->insert(
                $table_name,
                array(
                    'date' => $date,
                    'page_views' => $page_views,
                    'unique_visitors' => $unique_visitors,
                    'bounce_rate' => $bounce_rate,
                    'avg_session_duration' => $avg_session
                ),
                array('%s', '%d', '%d', '%f', '%d')
            );
        }
    }
}

// Initialize the plugin
WP_Smart_Dashboard::get_instance();
