# D2D Sales Tracker

A web application for tracking door-to-door sales performance. Built with PHP, MySQL, and vanilla JavaScript. Optimized for mobile use during field work.

## Features

- **Door Tracking**: Log every door visit with results, scenarios, objections, and notes
- **Statistics**: Track doors, conversations, sales, and conversion rates
- **Goals System**: Set daily, weekly, and monthly goals
- **Progress Bars**: Visual progress indicators for goals
- **Revenue Tracking**: Track commission and revenue estimates
- **Milestones**: Achievement badges for reaching targets
- **Advanced Analytics**: Charts and trends with Chart.js
- **Scenario & Objection Management**: Customize interaction scenarios and objections
- **Mobile-First Design**: Optimized for mobile field work

## Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache web server with mod_rewrite enabled
- Modern web browser

## Installation

1. **Clone or download** this repository to your web server directory

2. **Create the database**:
   ```sql
   CREATE DATABASE d2d_sales_tracker CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

3. **Import the schema**:
   ```bash
   mysql -u your_username -p d2d_sales_tracker < sql/schema.sql
   ```

4. **Configure database connection**:
   - Copy `config/config.example.php` to `config/config.php`
   - Update database credentials in `config/config.php`:
     ```php
     define('DB_HOST', 'localhost');
     define('DB_NAME', 'd2d_sales_tracker');
     define('DB_USER', 'your_username');
     define('DB_PASS', 'your_password');
     ```

5. **Set up web server**:
   - Ensure `.htaccess` is enabled
   - Point document root to the project directory
   - Ensure PHP sessions are working

6. **Set file permissions** (if needed):
   ```bash
   chmod 644 config/config.php
   ```

## Default Login

After installation, you can log in with:
- **Email**: admin@example.com
- **Password**: admin123

**⚠️ IMPORTANT**: Change the default password immediately after first login!

To change the password, update it directly in the database:
```sql
UPDATE users SET password_hash = PASSWORD('your_new_password') WHERE email = 'admin@example.com';
```

Or use PHP's `password_hash()` function:
```php
echo password_hash('your_new_password', PASSWORD_DEFAULT);
```

## Usage

### Logging Door Visits

1. Navigate to "Add Door" from the dashboard
2. Select a result using quick buttons (one-tap selection)
3. Fill in optional details (door number, scenario, objection, notes)
4. For sales, enter commission value
5. Save the visit

### Setting Goals

1. Go to "Goals" page
2. Click "Add Goal"
3. Select goal type (doors, conversations, sales, revenue)
4. Select period (daily, weekly, monthly)
5. Enter target value
6. Save

### Viewing Statistics

- **Dashboard**: Today's stats and recent door visits
- **Statistics**: Detailed analytics with charts and trends
- **Week Comparison**: Compare this week vs last week

### Managing Scenarios & Objections

- Go to "Scenarios" or "Objections" pages
- Add, edit, or delete custom scenarios/objections
- View usage statistics for objections

## File Structure

```
prodej/
├── api/                 # PHP API endpoints
├── assets/
│   ├── css/            # Stylesheets
│   ├── js/             # JavaScript files
│   └── lib/            # Third-party libraries
├── config/             # Configuration files
├── includes/           # PHP includes (header, footer, auth)
├── sql/                # Database schema
├── index.php           # Dashboard
├── door-logger.php     # Door logging interface
├── statistics.php      # Statistics page
├── goals.php           # Goals management
├── milestones.php      # Milestones page
├── scenarios.php       # Scenario management
├── objections.php      # Objection management
├── settings.php        # Settings page
├── login.php           # Login page
└── .htaccess          # Apache configuration
```

## API Endpoints

All API endpoints are in `/api/` directory:

- `auth.php` - Authentication (login, logout, check)
- `doors.php` - Door CRUD operations
- `statistics.php` - Statistics calculations
- `goals.php` - Goals management
- `revenue.php` - Revenue calculations
- `sales.php` - Sales records
- `milestones.php` - Milestone tracking
- `scenarios.php` - Scenario CRUD
- `objections.php` - Objection CRUD

## Security Notes

- Uses PDO prepared statements to prevent SQL injection
- Password hashing with `password_hash()`
- Session-based authentication
- XSS prevention with `htmlspecialchars()`
- CSRF protection recommended for production

## Hosting Compatibility

This application is designed to work on:
- Shared hosting (cPanel, Plesk, etc.)
- Free hosting (InfinityFree, 000webhost, etc.)
- VPS/dedicated servers
- Local development environments (XAMPP, WAMP, MAMP)

## Browser Support

- Chrome/Edge (latest)
- Firefox (latest)
- Safari (latest)
- Mobile browsers (iOS Safari, Chrome Mobile)

## Troubleshooting

### Database Connection Error
- Check `config/config.php` credentials
- Verify database exists
- Check MySQL user permissions

### 404 Errors
- Ensure `.htaccess` is enabled
- Check mod_rewrite is enabled
- Verify file paths are correct

### Session Issues
- Check PHP session configuration
- Verify session directory is writable
- Check cookie settings

### Charts Not Displaying
- Verify Chart.js CDN is accessible
- Check browser console for errors
- Ensure JavaScript is enabled

## License

This project is provided as-is for personal or commercial use.

## Support

For issues or questions, please check the code comments or create an issue in the repository.

## Future Enhancements

Possible future features:
- GPS heatmap of sales
- Gamification leaderboard
- Team tracking
- AI sales analysis
- CSV export
- Email reports
