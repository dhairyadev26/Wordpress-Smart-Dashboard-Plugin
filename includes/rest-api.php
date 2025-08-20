<?php
/**
 * REST API Endpoints
 * 
 * @package WPSmartDashboard
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

class WP_Smart_Dashboard_REST_API {
    
    /**
     * API namespace
     */
    private $namespace = 'smartdash/v1';
    
    /**
     * Constructor
     */
    public function __construct() {
        add_action('rest_api_init', array($this, 'register_routes'));
    }
    
    /**
     * Register REST API routes
     */
    public function register_routes() {
        // Get all stats
        register_rest_route($this->namespace, '/stats', array(
            'methods' => 'GET',
            'callback' => array($this, 'get_all_stats'),
            'permission_callback' => array($this, 'check_permissions'),
            'args' => array(
                'days' => array(
                    'default' => 30,
                    'sanitize_callback' => 'absint',
                    'validate_callback' => function($param) {
                        return is_numeric($param) && $param > 0 && $param <= 365;
                    }
                )
            )
        ));
        
        // Get blog stats only
        register_rest_route($this->namespace, '/blog-stats', array(
            'methods' => 'GET',
            'callback' => array($this, 'get_blog_stats'),
            'permission_callback' => array($this, 'check_permissions')
        ));
        
        // Get analytics data only
        register_rest_route($this->namespace, '/analytics', array(
            'methods' => 'GET',
            'callback' => array($this, 'get_analytics'),
            'permission_callback' => array($this, 'check_permissions'),
            'args' => array(
                'days' => array(
                    'default' => 30,
                    'sanitize_callback' => 'absint',
                    'validate_callback' => function($param) {
                        return is_numeric($param) && $param > 0 && $param <= 365;
                    }
                )
            )
        ));
        
        // Get server health only
        register_rest_route($this->namespace, '/server-health', array(
            'methods' => 'GET',
            'callback' => array($this, 'get_server_health'),
            'permission_callback' => array($this, 'check_permissions')
        ));
        
        // Get posts per month for charts
        register_rest_route($this->namespace, '/posts-chart', array(
            'methods' => 'GET',
            'callback' => array($this, 'get_posts_chart_data'),
            'permission_callback' => array($this, 'check_permissions'),
            'args' => array(
                'months' => array(
                    'default' => 12,
                    'sanitize_callback' => 'absint',
                    'validate_callback' => function($param) {
                        return is_numeric($param) && $param > 0 && $param <= 24;
                    }
                )
            )
        ));
        
        // Refresh analytics data (for mock data)
        register_rest_route($this->namespace, '/refresh-analytics', array(
            'methods' => 'POST',
            'callback' => array($this, 'refresh_analytics_data'),
            'permission_callback' => array($this, 'check_permissions')
        ));
    }
    
    /**
     * Check user permissions
     */
    public function check_permissions() {
        return current_user_can('manage_options');
    }
    
    /**
     * Get all statistics
     */
    public function get_all_stats($request) {
        $days = $request->get_param('days');
        
        try {
            $response = array(
                'blog_stats' => WP_Smart_Dashboard_Stats::get_blog_stats(),
                'analytics' => WP_Smart_Dashboard_Stats::get_analytics_data($days),
                'server_health' => WP_Smart_Dashboard_Stats::get_server_health(),
                'posts_chart' => WP_Smart_Dashboard_Stats::get_posts_per_month(12),
                'timestamp' => current_time('timestamp'),
                'success' => true
            );
            
            return rest_ensure_response($response);
            
        } catch (Exception $e) {
            return new WP_Error(
                'stats_error',
                __('Error retrieving statistics: ', 'wp-smart-dashboard') . $e->getMessage(),
                array('status' => 500)
            );
        }
    }
    
    /**
     * Get blog statistics
     */
    public function get_blog_stats($request) {
        try {
            $response = array(
                'data' => WP_Smart_Dashboard_Stats::get_blog_stats(),
                'timestamp' => current_time('timestamp'),
                'success' => true
            );
            
            return rest_ensure_response($response);
            
        } catch (Exception $e) {
            return new WP_Error(
                'blog_stats_error',
                __('Error retrieving blog statistics: ', 'wp-smart-dashboard') . $e->getMessage(),
                array('status' => 500)
            );
        }
    }
    
    /**
     * Get analytics data
     */
    public function get_analytics($request) {
        $days = $request->get_param('days');
        
        try {
            $response = array(
                'data' => WP_Smart_Dashboard_Stats::get_analytics_data($days),
                'timestamp' => current_time('timestamp'),
                'success' => true
            );
            
            return rest_ensure_response($response);
            
        } catch (Exception $e) {
            return new WP_Error(
                'analytics_error',
                __('Error retrieving analytics data: ', 'wp-smart-dashboard') . $e->getMessage(),
                array('status' => 500)
            );
        }
    }
    
    /**
     * Get server health
     */
    public function get_server_health($request) {
        try {
            $response = array(
                'data' => WP_Smart_Dashboard_Stats::get_server_health(),
                'timestamp' => current_time('timestamp'),
                'success' => true
            );
            
            return rest_ensure_response($response);
            
        } catch (Exception $e) {
            return new WP_Error(
                'server_health_error',
                __('Error retrieving server health: ', 'wp-smart-dashboard') . $e->getMessage(),
                array('status' => 500)
            );
        }
    }
    
    /**
     * Get posts chart data
     */
    public function get_posts_chart_data($request) {
        $months = $request->get_param('months');
        
        try {
            $response = array(
                'data' => WP_Smart_Dashboard_Stats::get_posts_per_month($months),
                'timestamp' => current_time('timestamp'),
                'success' => true
            );
            
            return rest_ensure_response($response);
            
        } catch (Exception $e) {
            return new WP_Error(
                'posts_chart_error',
                __('Error retrieving posts chart data: ', 'wp-smart-dashboard') . $e->getMessage(),
                array('status' => 500)
            );
        }
    }
    
    /**
     * Refresh analytics data (adds new mock data)
     */
    public function refresh_analytics_data($request) {
        try {
            global $wpdb;
            
            $table_name = $wpdb->prefix . 'smart_dashboard_analytics';
            $today = date('Y-m-d');
            
            // Check if today's data already exists
            $existing = $wpdb->get_var($wpdb->prepare(
                "SELECT COUNT(*) FROM $table_name WHERE date = %s",
                $today
            ));
            
            if ($existing == 0) {
                // Insert today's data
                $page_views = rand(50, 500);
                $unique_visitors = rand(30, $page_views);
                $bounce_rate = rand(20, 80) + (rand(0, 99) / 100);
                $avg_session = rand(60, 300);
                
                $wpdb->insert(
                    $table_name,
                    array(
                        'date' => $today,
                        'page_views' => $page_views,
                        'unique_visitors' => $unique_visitors,
                        'bounce_rate' => $bounce_rate,
                        'avg_session_duration' => $avg_session
                    ),
                    array('%s', '%d', '%d', '%f', '%d')
                );
            }
            
            $response = array(
                'message' => __('Analytics data refreshed successfully', 'wp-smart-dashboard'),
                'timestamp' => current_time('timestamp'),
                'success' => true
            );
            
            return rest_ensure_response($response);
            
        } catch (Exception $e) {
            return new WP_Error(
                'refresh_error',
                __('Error refreshing analytics data: ', 'wp-smart-dashboard') . $e->getMessage(),
                array('status' => 500)
            );
        }
    }
}
