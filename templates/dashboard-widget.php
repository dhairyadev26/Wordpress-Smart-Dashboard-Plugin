<?php
/**
 * Dashboard Widget Template
 * 
 * @package WPSmartDashboard
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

$settings = WP_Smart_Dashboard_Settings::get_settings();
?>

<div id="wp-smart-dashboard-widget" class="wp-smart-dashboard-container">
    <!-- Loading State -->
    <div id="wp-smart-dashboard-loading" class="wp-smart-dashboard-loading">
        <div class="spinner is-active"></div>
        <p><?php _e('Loading dashboard data...', 'wp-smart-dashboard'); ?></p>
    </div>
    
    <!-- Error State -->
    <div id="wp-smart-dashboard-error" class="wp-smart-dashboard-error" style="display: none;">
        <div class="notice notice-error">
            <p><?php _e('Error loading dashboard data. Please try again.', 'wp-smart-dashboard'); ?></p>
            <button type="button" class="button" id="wp-smart-dashboard-retry">
                <?php _e('Retry', 'wp-smart-dashboard'); ?>
            </button>
        </div>
    </div>
    
    <!-- Main Content -->
    <div id="wp-smart-dashboard-content" class="wp-smart-dashboard-content" style="display: none;">
        
        <?php if ($settings['show_analytics']): ?>
        <!-- Analytics Section -->
        <div class="wp-smart-dashboard-section" id="analytics-section">
            <h3 class="wp-smart-dashboard-section-title">
                <span class="dashicons dashicons-chart-area"></span>
                <?php _e('Website Analytics', 'wp-smart-dashboard'); ?>
                <small class="wp-smart-dashboard-period">(Last 30 days)</small>
            </h3>
            
            <div class="wp-smart-dashboard-stats-grid">
                <div class="wp-smart-dashboard-stat-card">
                    <div class="stat-value" id="total-page-views">-</div>
                    <div class="stat-label"><?php _e('Page Views', 'wp-smart-dashboard'); ?></div>
                </div>
                
                <div class="wp-smart-dashboard-stat-card">
                    <div class="stat-value" id="unique-visitors">-</div>
                    <div class="stat-label"><?php _e('Unique Visitors', 'wp-smart-dashboard'); ?></div>
                </div>
                
                <div class="wp-smart-dashboard-stat-card">
                    <div class="stat-value" id="bounce-rate">-</div>
                    <div class="stat-label"><?php _e('Bounce Rate', 'wp-smart-dashboard'); ?></div>
                </div>
                
                <div class="wp-smart-dashboard-stat-card">
                    <div class="stat-value" id="avg-session">-</div>
                    <div class="stat-label"><?php _e('Avg. Session', 'wp-smart-dashboard'); ?></div>
                </div>
            </div>
            
            <!-- Chart Container -->
            <div class="wp-smart-dashboard-chart-container">
                <canvas id="analytics-chart" width="400" height="200"></canvas>
            </div>
        </div>
        <?php endif; ?>
        
        <?php if ($settings['show_blog_stats']): ?>
        <!-- Blog Stats Section -->
        <div class="wp-smart-dashboard-section" id="blog-stats-section">
            <h3 class="wp-smart-dashboard-section-title">
                <span class="dashicons dashicons-admin-post"></span>
                <?php _e('Blog Statistics', 'wp-smart-dashboard'); ?>
            </h3>
            
            <div class="wp-smart-dashboard-stats-grid">
                <div class="wp-smart-dashboard-stat-card">
                    <div class="stat-value" id="total-posts">-</div>
                    <div class="stat-label"><?php _e('Published Posts', 'wp-smart-dashboard'); ?></div>
                </div>
                
                <div class="wp-smart-dashboard-stat-card">
                    <div class="stat-value" id="draft-posts">-</div>
                    <div class="stat-label"><?php _e('Draft Posts', 'wp-smart-dashboard'); ?></div>
                </div>
                
                <div class="wp-smart-dashboard-stat-card">
                    <div class="stat-value" id="total-comments">-</div>
                    <div class="stat-label"><?php _e('Comments', 'wp-smart-dashboard'); ?></div>
                </div>
                
                <div class="wp-smart-dashboard-stat-card">
                    <div class="stat-value" id="total-users">-</div>
                    <div class="stat-label"><?php _e('Users', 'wp-smart-dashboard'); ?></div>
                </div>
            </div>
            
            <!-- Recent Activity -->
            <div class="wp-smart-dashboard-recent-activity">
                <div class="recent-posts">
                    <h4><?php _e('Recent Posts', 'wp-smart-dashboard'); ?></h4>
                    <ul id="recent-posts-list">
                        <li><?php _e('Loading...', 'wp-smart-dashboard'); ?></li>
                    </ul>
                </div>
                
                <div class="recent-comments">
                    <h4><?php _e('Recent Comments', 'wp-smart-dashboard'); ?></h4>
                    <ul id="recent-comments-list">
                        <li><?php _e('Loading...', 'wp-smart-dashboard'); ?></li>
                    </ul>
                </div>
            </div>
            
            <!-- Posts Chart -->
            <div class="wp-smart-dashboard-chart-container">
                <h4><?php _e('Posts per Month', 'wp-smart-dashboard'); ?></h4>
                <canvas id="posts-chart" width="400" height="200"></canvas>
            </div>
        </div>
        <?php endif; ?>
        
        <?php if ($settings['show_server_info']): ?>
        <!-- Server Health Section -->
        <div class="wp-smart-dashboard-section" id="server-health-section">
            <h3 class="wp-smart-dashboard-section-title">
                <span class="dashicons dashicons-performance"></span>
                <?php _e('Server Health', 'wp-smart-dashboard'); ?>
            </h3>
            
            <div class="wp-smart-dashboard-server-info">
                <div class="server-info-grid">
                    <div class="server-info-item">
                        <label><?php _e('PHP Version:', 'wp-smart-dashboard'); ?></label>
                        <span id="php-version">-</span>
                    </div>
                    
                    <div class="server-info-item">
                        <label><?php _e('WordPress Version:', 'wp-smart-dashboard'); ?></label>
                        <span id="wp-version">-</span>
                    </div>
                    
                    <div class="server-info-item">
                        <label><?php _e('MySQL Version:', 'wp-smart-dashboard'); ?></label>
                        <span id="mysql-version">-</span>
                    </div>
                    
                    <div class="server-info-item">
                        <label><?php _e('Memory Limit:', 'wp-smart-dashboard'); ?></label>
                        <span id="memory-limit">-</span>
                    </div>
                    
                    <div class="server-info-item">
                        <label><?php _e('Memory Usage:', 'wp-smart-dashboard'); ?></label>
                        <span id="memory-usage">-</span>
                    </div>
                    
                    <div class="server-info-item" id="disk-space-item">
                        <label><?php _e('Disk Usage:', 'wp-smart-dashboard'); ?></label>
                        <span id="disk-usage">-</span>
                    </div>
                </div>
                
                <!-- Health Issues -->
                <div id="health-issues" class="health-issues" style="display: none;">
                    <h4><?php _e('Health Issues & Recommendations', 'wp-smart-dashboard'); ?></h4>
                    <ul id="health-issues-list"></ul>
                </div>
            </div>
        </div>
        <?php endif; ?>
        
        <!-- Footer -->
        <div class="wp-smart-dashboard-footer">
            <div class="last-updated">
                <small>
                    <?php _e('Last updated:', 'wp-smart-dashboard'); ?> 
                    <span id="last-updated-time">-</span>
                </small>
            </div>
            
            <div class="dashboard-actions">
                <button type="button" class="button" id="refresh-dashboard">
                    <span class="dashicons dashicons-update"></span>
                    <?php _e('Refresh', 'wp-smart-dashboard'); ?>
                </button>
                
                <a href="<?php echo admin_url('options-general.php?page=wp-smart-dashboard'); ?>" class="button">
                    <span class="dashicons dashicons-admin-generic"></span>
                    <?php _e('Settings', 'wp-smart-dashboard'); ?>
                </a>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
// Initialize dashboard when DOM is ready
jQuery(document).ready(function($) {
    if (typeof wpSmartDashboard !== 'undefined') {
        wpSmartDashboard.init();
    }
});
</script>
