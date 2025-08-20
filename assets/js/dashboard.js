/**
 * WP Smart Dashboard - JavaScript
 * 
 * @package WPSmartDashboard
 */

(function($) {
    'use strict';
    
    // Main dashboard object
    window.wpSmartDashboard = {
        
        // Configuration
        config: {
            refreshInterval: 300000, // 5 minutes default
            charts: {},
            refreshTimer: null
        },
        
        // Initialize the dashboard
        init: function() {
            this.bindEvents();
            this.loadDashboardData();
            this.startAutoRefresh();
        },
        
        // Bind event handlers
        bindEvents: function() {
            var self = this;
            
            // Refresh button
            $(document).on('click', '#refresh-dashboard', function(e) {
                e.preventDefault();
                self.loadDashboardData(true);
            });
            
            // Retry button
            $(document).on('click', '#wp-smart-dashboard-retry', function(e) {
                e.preventDefault();
                self.loadDashboardData();
            });
            
            // Auto-refresh on settings change
            $(document).on('change', 'input[name*="refresh_interval"]', function() {
                var interval = parseInt($(this).val()) * 1000;
                self.config.refreshInterval = interval;
                self.startAutoRefresh();
            });
        },
        
        // Load all dashboard data
        loadDashboardData: function(showLoading) {
            var self = this;
            
            if (showLoading !== false) {
                self.showLoading();
            }
            
            // Make API request
            $.ajax({
                url: wpSmartDashboard.rest_url + 'stats',
                method: 'GET',
                beforeSend: function(xhr) {
                    xhr.setRequestHeader('X-WP-Nonce', wpSmartDashboard.nonce);
                },
                timeout: 30000
            })
            .done(function(response) {
                if (response.success) {
                    self.updateDashboard(response);
                    self.hideLoading();
                    self.hideError();
                } else {
                    self.showError('Invalid response format');
                }
            })
            .fail(function(xhr, status, error) {
                console.error('Dashboard API Error:', status, error);
                self.showError('Failed to load dashboard data: ' + error);
            });
        },
        
        // Update dashboard with new data
        updateDashboard: function(data) {
            var self = this;
            
            // Update analytics
            if (data.analytics) {
                self.updateAnalytics(data.analytics);
                self.updateAnalyticsChart(data.analytics);
            }
            
            // Update blog stats
            if (data.blog_stats) {
                self.updateBlogStats(data.blog_stats);
            }
            
            // Update server health
            if (data.server_health) {
                self.updateServerHealth(data.server_health);
            }
            
            // Update posts chart
            if (data.posts_chart) {
                self.updatePostsChart(data.posts_chart);
            }
            
            // Update last updated time
            self.updateLastUpdated(data.timestamp);
        },
        
        // Update analytics section
        updateAnalytics: function(analytics) {
            // Update stat cards
            $('#total-page-views').text(this.formatNumber(analytics.total_page_views));
            $('#unique-visitors').text(this.formatNumber(analytics.total_unique_visitors));
            $('#bounce-rate').text(analytics.avg_bounce_rate + '%');
            $('#avg-session').text(this.formatDuration(analytics.avg_session_duration));
        },
        
        // Update analytics chart
        updateAnalyticsChart: function(analytics) {
            var ctx = document.getElementById('analytics-chart');
            if (!ctx || !analytics.daily_data) return;
            
            // Destroy existing chart
            if (this.config.charts.analytics) {
                this.config.charts.analytics.destroy();
            }
            
            // Prepare data
            var labels = [];
            var pageViews = [];
            var visitors = [];
            
            analytics.daily_data.forEach(function(day) {
                labels.push(moment(day.date).format('MMM DD'));
                pageViews.push(day.page_views);
                visitors.push(day.unique_visitors);
            });
            
            // Create new chart
            this.config.charts.analytics = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Page Views',
                        data: pageViews,
                        borderColor: '#2271b1',
                        backgroundColor: 'rgba(34, 113, 177, 0.1)',
                        tension: 0.4,
                        fill: true
                    }, {
                        label: 'Unique Visitors',
                        data: visitors,
                        borderColor: '#d63638',
                        backgroundColor: 'rgba(214, 54, 56, 0.1)',
                        tension: 0.4,
                        fill: false
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'top',
                            labels: {
                                usePointStyle: true,
                                padding: 20
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: 'rgba(0,0,0,0.1)'
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    },
                    interaction: {
                        intersect: false,
                        mode: 'index'
                    }
                }
            });
        },
        
        // Update blog stats section
        updateBlogStats: function(stats) {
            $('#total-posts').text(this.formatNumber(stats.total_posts));
            $('#draft-posts').text(this.formatNumber(stats.draft_posts));
            $('#total-comments').text(this.formatNumber(stats.total_comments));
            $('#total-users').text(this.formatNumber(stats.total_users));
            
            // Update recent posts
            this.updateRecentPosts(stats.recent_posts);
            
            // Update recent comments
            this.updateRecentComments(stats.recent_comments);
        },
        
        // Update recent posts list
        updateRecentPosts: function(posts) {
            var $list = $('#recent-posts-list');
            $list.empty();
            
            if (posts && posts.length > 0) {
                posts.forEach(function(post) {
                    var $item = $('<li></li>');
                    var $link = $('<a></a>')
                        .attr('href', post.url)
                        .attr('target', '_blank')
                        .text(post.title);
                    
                    var $meta = $('<div class="recent-activity-meta"></div>')
                        .text('by ' + post.author + ' on ' + moment(post.date).format('MMM DD, YYYY'));
                    
                    $item.append($link).append($meta);
                    $list.append($item);
                });
            } else {
                $list.append('<li>No recent posts found</li>');
            }
        },
        
        // Update recent comments list
        updateRecentComments: function(comments) {
            var $list = $('#recent-comments-list');
            $list.empty();
            
            if (comments && comments.length > 0) {
                comments.forEach(function(comment) {
                    var $item = $('<li></li>');
                    var $content = $('<div></div>').text(comment.content);
                    var $meta = $('<div class="recent-activity-meta"></div>')
                        .html('by <strong>' + comment.author + '</strong> on <a href="' + comment.post_url + '" target="_blank">' + comment.post_title + '</a>');
                    
                    $item.append($content).append($meta);
                    $list.append($item);
                });
            } else {
                $list.append('<li>No recent comments found</li>');
            }
        },
        
        // Update posts chart
        updatePostsChart: function(data) {
            var ctx = document.getElementById('posts-chart');
            if (!ctx || !data) return;
            
            // Destroy existing chart
            if (this.config.charts.posts) {
                this.config.charts.posts.destroy();
            }
            
            // Prepare data
            var labels = [];
            var postCounts = [];
            
            data.forEach(function(item) {
                labels.push(moment(item.month + '-01').format('MMM YYYY'));
                postCounts.push(item.posts);
            });
            
            // Create new chart
            this.config.charts.posts = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Posts Published',
                        data: postCounts,
                        backgroundColor: 'rgba(34, 113, 177, 0.8)',
                        borderColor: '#2271b1',
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1
                            },
                            grid: {
                                color: 'rgba(0,0,0,0.1)'
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });
        },
        
        // Update server health section
        updateServerHealth: function(health) {
            $('#php-version').text(health.php_version);
            $('#wp-version').text(health.wp_version);
            $('#mysql-version').text(health.mysql_version);
            $('#memory-limit').text(health.php_memory_limit);
            $('#memory-usage').text(health.memory_usage);
            
            // Update disk usage if available
            if (health.disk_total && health.disk_free) {
                $('#disk-usage').text(health.disk_used_percentage + '% (' + health.disk_free + ' free)');
                $('#disk-space-item').show();
            } else {
                $('#disk-space-item').hide();
            }
            
            // Update health issues
            this.updateHealthIssues(health.issues);
        },
        
        // Update health issues
        updateHealthIssues: function(issues) {
            var $container = $('#health-issues');
            var $list = $('#health-issues-list');
            
            $list.empty();
            
            if (issues && issues.length > 0) {
                issues.forEach(function(issue) {
                    var $item = $('<li></li>')
                        .addClass(issue.type)
                        .text(issue.message);
                    $list.append($item);
                });
                $container.show();
            } else {
                $container.hide();
            }
        },
        
        // Update last updated time
        updateLastUpdated: function(timestamp) {
            if (timestamp) {
                var date = new Date(timestamp * 1000);
                $('#last-updated-time').text(moment(date).format('MMM DD, YYYY [at] HH:mm'));
            }
        },
        
        // Show loading state
        showLoading: function() {
            $('#wp-smart-dashboard-loading').show();
            $('#wp-smart-dashboard-content').hide();
            $('#wp-smart-dashboard-error').hide();
        },
        
        // Hide loading state and show content
        hideLoading: function() {
            $('#wp-smart-dashboard-loading').hide();
            $('#wp-smart-dashboard-content').show();
        },
        
        // Show error state
        showError: function(message) {
            $('#wp-smart-dashboard-loading').hide();
            $('#wp-smart-dashboard-content').hide();
            $('#wp-smart-dashboard-error').show();
            
            if (message) {
                $('#wp-smart-dashboard-error .notice p').text(message);
            }
        },
        
        // Hide error state
        hideError: function() {
            $('#wp-smart-dashboard-error').hide();
        },
        
        // Start auto-refresh timer
        startAutoRefresh: function() {
            var self = this;
            
            // Clear existing timer
            if (this.config.refreshTimer) {
                clearInterval(this.config.refreshTimer);
            }
            
            // Set new timer
            this.config.refreshTimer = setInterval(function() {
                self.loadDashboardData(false);
            }, this.config.refreshInterval);
        },
        
        // Stop auto-refresh timer
        stopAutoRefresh: function() {
            if (this.config.refreshTimer) {
                clearInterval(this.config.refreshTimer);
                this.config.refreshTimer = null;
            }
        },
        
        // Utility function to format numbers
        formatNumber: function(num) {
            if (num >= 1000000) {
                return (num / 1000000).toFixed(1) + 'M';
            } else if (num >= 1000) {
                return (num / 1000).toFixed(1) + 'K';
            }
            return num.toString();
        },
        
        // Utility function to format duration
        formatDuration: function(seconds) {
            var minutes = Math.floor(seconds / 60);
            var remainingSeconds = seconds % 60;
            
            if (minutes > 0) {
                return minutes + 'm ' + remainingSeconds + 's';
            }
            return seconds + 's';
        }
    };
    
    // Fallback for moment.js if not available
    if (typeof moment === 'undefined') {
        window.moment = function(date) {
            var d = new Date(date);
            return {
                format: function(format) {
                    // Simple format fallback
                    if (format === 'MMM DD') {
                        return d.toLocaleDateString('en-US', { month: 'short', day: '2-digit' });
                    } else if (format === 'MMM YYYY') {
                        return d.toLocaleDateString('en-US', { month: 'short', year: 'numeric' });
                    } else if (format === 'MMM DD, YYYY [at] HH:mm') {
                        return d.toLocaleDateString('en-US', { 
                            month: 'short', 
                            day: '2-digit', 
                            year: 'numeric' 
                        }) + ' at ' + d.toLocaleTimeString('en-US', { 
                            hour: '2-digit', 
                            minute: '2-digit', 
                            hour12: false 
                        });
                    }
                    return d.toLocaleDateString();
                }
            };
        };
    }
    
})(jQuery);
