# Contributing to WP Smart Dashboard

Thank you for your interest in contributing to WP Smart Dashboard! This document provides guidelines and information for contributors.

## 🤝 Ways to Contribute

### 🐛 Bug Reports
- Use the [GitHub Issues](https://github.com/dhairyadev26/Wordpress-Smart-Dashboard-Plugin/issues) page
- Search existing issues before creating a new one
- Include detailed steps to reproduce the bug
- Provide WordPress version, PHP version, and browser information

### 💡 Feature Requests
- Open a new issue with the "enhancement" label
- Describe the feature in detail with use cases
- Explain why this feature would be valuable

### 📝 Documentation
- Help improve README, code comments, or API docs
- Fix typos and grammar issues
- Add examples and tutorials

### 🔧 Code Contributions
- Fork the repository
- Create a feature branch from `develop`
- Follow our coding standards
- Submit a pull request

## 🛠 Development Setup

### Prerequisites
- WordPress development environment (Local by Flywheel, XAMPP, etc.)
- PHP 7.4 or higher
- Node.js 14+ (for development tools)
- Composer (for PHP dependencies)

### Local Setup
```bash
# Clone your fork
git clone https://github.com/dhairyadev26/Wordpress-Smart-Dashboard-Plugin.git
cd Wordpress-Smart-Dashboard-Plugin

# Install dependencies
composer install
npm install

# Set up WordPress environment
# Copy plugin to your local WordPress plugins directory
cp -r . /path/to/wordpress/wp-content/plugins/wp-smart-dashboard/
```

### Development Workflow
1. **Create a branch** for your feature/fix
   ```bash
   git checkout -b feature/your-feature-name
   ```

2. **Make your changes** following our coding standards

3. **Test thoroughly**
   - Test on different WordPress versions
   - Check all plugin features work correctly
   - Verify no PHP errors or warnings

4. **Commit your changes**
   ```bash
   git commit -m "Add: Brief description of your changes"
   ```

5. **Push and create PR**
   ```bash
   git push origin feature/your-feature-name
   ```

## 📋 Coding Standards

### PHP Standards
- Follow [WordPress PHP Coding Standards](https://developer.wordpress.org/coding-standards/wordpress-coding-standards/php/)
- Use PSR-4 autoloading for classes
- Add DocBlocks for all functions and classes
- Use meaningful variable and function names

```php
/**
 * Get blog statistics
 * 
 * @since 1.0.0
 * @return array Array of blog statistics
 */
public function get_blog_stats() {
    // Implementation
}
```

### JavaScript Standards
- Follow [WordPress JavaScript Coding Standards](https://developer.wordpress.org/coding-standards/wordpress-coding-standards/javascript/)
- Use ES6+ features where appropriate
- Add JSDoc comments for functions

```javascript
/**
 * Load dashboard data from REST API
 * 
 * @param {boolean} showLoading Whether to show loading indicator
 * @returns {Promise} Promise that resolves with dashboard data
 */
loadDashboardData(showLoading = true) {
    // Implementation
}
```

### CSS Standards
- Follow [WordPress CSS Coding Standards](https://developer.wordpress.org/coding-standards/wordpress-coding-standards/css/)
- Use BEM methodology for class naming
- Mobile-first responsive design

```css
/* Block */
.wp-smart-dashboard-widget { }

/* Element */
.wp-smart-dashboard-widget__header { }

/* Modifier */
.wp-smart-dashboard-widget--collapsed { }
```

### Database Standards
- Use WordPress database functions (`$wpdb`)
- Sanitize all inputs
- Use prepared statements for queries
- Follow WordPress table naming conventions

## 🧪 Testing Guidelines

### Manual Testing
- Test on WordPress 5.0+ and latest version
- Test with different PHP versions (7.4, 8.0, 8.1)
- Test plugin activation/deactivation
- Test all dashboard features and settings

### Test Cases
1. **Plugin Installation**
   - Clean installation on fresh WordPress
   - Database table creation
   - Sample data insertion

2. **Dashboard Widget**
   - Widget appears after activation
   - All sections display correctly
   - Charts render properly
   - Responsive design works

3. **Settings Page**
   - All options save correctly
   - Settings validation works
   - API test functionality

4. **REST API**
   - All endpoints return correct data
   - Authentication works properly
   - Error handling for invalid requests

### Browser Testing
- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)

## 📝 Pull Request Process

### Before Submitting
- [ ] Code follows WordPress coding standards
- [ ] All new functions have DocBlocks
- [ ] No PHP errors or warnings
- [ ] Features work as expected
- [ ] Documentation updated if needed

### PR Description Template
```markdown
## Description
Brief description of what this PR does.

## Type of Change
- [ ] Bug fix
- [ ] New feature
- [ ] Breaking change
- [ ] Documentation update

## Testing
- [ ] Manual testing performed
- [ ] No PHP errors
- [ ] WordPress compatibility tested

## Screenshots (if applicable)

## Checklist
- [ ] Code follows WordPress standards
- [ ] Self-review completed
- [ ] Documentation updated
```

### Review Process
1. **Automated checks** run on all PRs
2. **Manual review** by maintainers
3. **Testing** on different environments
4. **Approval** and merge to develop branch

## 🏷 Release Process

### Version Numbering
- Follow [Semantic Versioning](https://semver.org/)
- Format: `MAJOR.MINOR.PATCH`
- Example: `1.2.3`

### Release Types
- **Major**: Breaking changes, new architecture
- **Minor**: New features, enhancements
- **Patch**: Bug fixes, small improvements

### Release Checklist
- [ ] Update version number in main plugin file
- [ ] Update CHANGELOG.md
- [ ] Test on multiple WordPress versions
- [ ] Create GitHub release with notes
- [ ] Update WordPress.org repository (if applicable)

## 📞 Getting Help

### Communication Channels
- **GitHub Issues**: Bug reports and feature requests
- **GitHub Discussions**: General questions and ideas
- **Repository**: https://github.com/dhairyadev26/Wordpress-Smart-Dashboard-Plugin

### Documentation
- **README.md**: Main project documentation
- **API.md**: REST API documentation
- **CUSTOMIZATION.md**: Extension and customization guide

## 🏆 Recognition

Contributors will be:
- Added to the CONTRIBUTORS.md file
- Mentioned in release notes
- Featured in the plugin credits

## 📄 License

By contributing to WP Smart Dashboard, you agree that your contributions will be licensed under the GPL v2 or later license.

---

Thank you for helping make WP Smart Dashboard better! 🚀
