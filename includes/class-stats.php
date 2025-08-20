<?php
/**
 * Stats Collection Class
 * 
 * @package WPSmartDashboard
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

class WP_Smart_Dashboard_Stats {
    
    /**
     * Get blog statistics
     */
    public static function get_blog_stats() {
        $stats = array();
        
        // Get post counts
        $post_counts = wp_count_posts('post');
        $stats['total_posts'] = $post_counts->publish;
        $stats['draft_posts'] = $post_counts->draft;
        $stats['pending_posts'] = $post_counts->pending;
        
        // Get page counts
        $page_counts = wp_count_posts('page');
        $stats['total_pages'] = $page_counts->publish;
        
        // Get comment counts
        $comment_counts = wp_count_comments();
        $stats['total_comments'] = $comment_counts->approved;
        $stats['pending_comments'] = $comment_counts->moderated;
        $stats['spam_comments'] = $comment_counts->spam;
        
        // Get user counts
        $stats['total_users'] = count_users()['total_users'];
        
        // Get media counts
        $media_counts = wp_count_posts('attachment');
        $stats['total_media'] = $media_counts->inherit;
        
        // Get recent activity
        $stats['recent_posts'] = self::get_recent_posts();
        $stats['recent_comments'] = self::get_recent_comments();
        
        return $stats;
    }
    
    /**
     * Get server health information
     */
    public static function get_server_health() {
        $health = array();
        
        // PHP Information
        $health['php_version'] = phpversion();
        $health['php_memory_limit'] = ini_get('memory_limit');
        $health['php_max_execution_time'] = ini_get('max_execution_time');
        $health['php_post_max_size'] = ini_get('post_max_size');
        $health['php_upload_max_filesize'] = ini_get('upload_max_filesize');
        
        // WordPress Information
        global $wp_version;
        $health['wp_version'] = $wp_version;
        $health['wp_multisite'] = is_multisite();
        $health['wp_debug'] = defined('WP_DEBUG') && WP_DEBUG;
        
        // Database Information
        global $wpdb;
        $health['mysql_version'] = $wpdb->db_version();
        
        // Disk space (if available)
        if (function_exists('disk_free_space') && function_exists('disk_total_space')) {
            $bytes_free = disk_free_space(ABSPATH);
            $bytes_total = disk_total_space(ABSPATH);
            
            if ($bytes_free !== false && $bytes_total !== false) {
                $health['disk_free'] = self::format_bytes($bytes_free);
                $health['disk_total'] = self::format_bytes($bytes_total);
                $health['disk_used_percentage'] = round((($bytes_total - $bytes_free) / $bytes_total) * 100, 2);
            }
        }
        
        // Memory usage
        $health['memory_usage'] = self::format_bytes(memory_get_usage(true));
        $health['memory_peak'] = self::format_bytes(memory_get_peak_usage(true));
        
        // Check for common issues
        $health['issues'] = self::check_common_issues();
        
        return $health;
    }
    
    /**
     * Get analytics data (mock or real)
     */
    public static function get_analytics_data($days = 30) {
        $settings = get_option('wp_smart_dashboard_settings', array());
        $source = isset($settings['analytics_source']) ? $settings['analytics_source'] : 'mock';
        
        if ($source === 'google_analytics') {
            return self::get_google_analytics_data($days);
        } else {
            return self::get_mock_analytics_data($days);
        }
    }
    
    /**
     * Get mock analytics data from database
     */
    private static function get_mock_analytics_data($days = 30) {
        global $wpdb;
        
        $table_name = $wpdb->prefix . 'smart_dashboard_analytics';
        $start_date = date('Y-m-d', strtotime("-$days days"));
        
        $results = $wpdb->get_results($wpdb->prepare(
            "SELECT * FROM $table_name WHERE date >= %s ORDER BY date ASC",
            $start_date
        ));
        
        $analytics = array(
            'total_page_views' => 0,
            'total_unique_visitors' => 0,
            'avg_bounce_rate' => 0,
            'avg_session_duration' => 0,
            'daily_data' => array()
        );
        
        $total_bounce_rate = 0;
        $total_session_duration = 0;
        $count = 0;
        
        foreach ($results as $row) {
            $analytics['total_page_views'] += $row->page_views;
            $analytics['total_unique_visitors'] += $row->unique_visitors;
            $total_bounce_rate += $row->bounce_rate;
            $total_session_duration += $row->avg_session_duration;
            $count++;
            
            $analytics['daily_data'][] = array(
                'date' => $row->date,
                'page_views' => $row->page_views,
                'unique_visitors' => $row->unique_visitors,
                'bounce_rate' => $row->bounce_rate,
                'avg_session_duration' => $row->avg_session_duration
            );
        }
        
        if ($count > 0) {
            $analytics['avg_bounce_rate'] = round($total_bounce_rate / $count, 2);
            $analytics['avg_session_duration'] = round($total_session_duration / $count);
        }
        
        return $analytics;
    }
    
    /**
     * Get Google Analytics data (placeholder for real implementation)
     */
    private static function get_google_analytics_data($days = 30) {
        // This would implement real Google Analytics API integration
        // For now, return mock data
        return self::get_mock_analytics_data($days);
    }
    
    /**
     * Get posts per month for charts
     */
    public static function get_posts_per_month($months = 12) {
        global $wpdb;
        
        $results = $wpdb->get_results($wpdb->prepare(
            "SELECT 
                DATE_FORMAT(post_date, '%%Y-%%m') as month,
                COUNT(*) as post_count
            FROM {$wpdb->posts} 
            WHERE post_status = 'publish' 
                AND post_type = 'post'
                AND post_date >= DATE_SUB(CURDATE(), INTERVAL %d MONTH)
            GROUP BY DATE_FORMAT(post_date, '%%Y-%%m')
            ORDER BY month ASC",
            $months
        ));
        
        $data = array();
        foreach ($results as $row) {
            $data[] = array(
                'month' => $row->month,
                'posts' => (int) $row->post_count
            );
        }
        
        return $data;
    }
    
    /**
     * Get recent posts
     */
    private static function get_recent_posts($limit = 5) {
        $posts = get_posts(array(
            'numberposts' => $limit,
            'post_status' => 'publish',
            'orderby' => 'post_date',
            'order' => 'DESC'
        ));
        
        $recent_posts = array();
        foreach ($posts as $post) {
            $recent_posts[] = array(
                'id' => $post->ID,
                'title' => $post->post_title,
                'date' => $post->post_date,
                'author' => get_the_author_meta('display_name', $post->post_author),
                'url' => get_permalink($post->ID)
            );
        }
        
        return $recent_posts;
    }
    
    /**
     * Get recent comments
     */
    private static function get_recent_comments($limit = 5) {
        $comments = get_comments(array(
            'number' => $limit,
            'status' => 'approve',
            'orderby' => 'comment_date',
            'order' => 'DESC'
        ));
        
        $recent_comments = array();
        foreach ($comments as $comment) {
            $recent_comments[] = array(
                'id' => $comment->comment_ID,
                'author' => $comment->comment_author,
                'content' => wp_trim_words($comment->comment_content, 20),
                'date' => $comment->comment_date,
                'post_title' => get_the_title($comment->comment_post_ID),
                'post_url' => get_permalink($comment->comment_post_ID)
            );
        }
        
        return $recent_comments;
    }
    
    /**
     * Check for common WordPress issues
     */
    private static function check_common_issues() {
        $issues = array();
        
        // Check PHP version
        if (version_compare(phpversion(), '7.4', '<')) {
            $issues[] = array(
                'type' => 'warning',
                'message' => __('PHP version is outdated. Consider upgrading for better performance and security.', 'wp-smart-dashboard')
            );
        }
        
        // Check WordPress version
        global $wp_version;
        $latest_version = get_transient('wp_smart_dashboard_latest_wp_version');
        if (!$latest_version) {
            $response = wp_remote_get('https://api.wordpress.org/core/version-check/1.7/');
            if (!is_wp_error($response)) {
                $body = wp_remote_retrieve_body($response);
                $data = json_decode($body, true);
                if (isset($data['offers'][0]['version'])) {
                    $latest_version = $data['offers'][0]['version'];
                    set_transient('wp_smart_dashboard_latest_wp_version', $latest_version, DAY_IN_SECONDS);
                }
            }
        }
        
        if ($latest_version && version_compare($wp_version, $latest_version, '<')) {
            $issues[] = array(
                'type' => 'warning',
                'message' => sprintf(__('WordPress version %s is available (current: %s).', 'wp-smart-dashboard'), $latest_version, $wp_version)
            );
        }
        
        // Check memory limit
        $memory_limit = wp_convert_hr_to_bytes(ini_get('memory_limit'));
        if ($memory_limit < wp_convert_hr_to_bytes('256M')) {
            $issues[] = array(
                'type' => 'info',
                'message' => __('Consider increasing PHP memory limit to 256M or higher for better performance.', 'wp-smart-dashboard')
            );
        }
        
        // Check for debug mode in production
        if (defined('WP_DEBUG') && WP_DEBUG && !defined('WP_DEBUG_LOG')) {
            $issues[] = array(
                'type' => 'warning',
                'message' => __('Debug mode is enabled. Consider disabling in production.', 'wp-smart-dashboard')
            );
        }
        
        return $issues;
    }
    
    /**
     * Format bytes to human readable format
     */
    private static function format_bytes($bytes, $precision = 2) {
        $units = array('B', 'KB', 'MB', 'GB', 'TB');
        
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, $precision) . ' ' . $units[$i];
    }
}
