# Quick Start Guide

## Current Status

✅ **PHP Development Server**: Running at http://localhost:8000  
❌ **MySQL Database**: Needs to be started and configured

## To Complete Setup:

### Option 1: Automated Setup (Recommended)

Run the setup script (will prompt for sudo password):

```bash
./setup-mysql.sh
```

### Option 2: Manual Setup

1. **Start MySQL/MariaDB service:**
   ```bash
   sudo systemctl start mariadb
   # or
   sudo systemctl start mysql
   ```

2. **Create the database:**
   ```bash
   mysql -u root -p -e "CREATE DATABASE IF NOT EXISTS d2d_sales_tracker CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
   ```

3. **Import the schema:**
   ```bash
   mysql -u root -p d2d_sales_tracker < sql/schema.sql
   ```

4. **Verify setup:**
   ```bash
   php setup-db.php
   ```

### Option 3: If MySQL root requires password

If your MySQL root user has a password, update `config/config.php`:

```php
define('DB_PASS', 'your_mysql_password');
```

## Access the Application

Once MySQL is set up:

- **URL**: http://localhost:8000
- **Login Page**: http://localhost:8000/login.php
- **Default Credentials**:
  - Email: `admin@example.com`
  - Password: `admin123`

⚠️ **IMPORTANT**: Change the default password after first login!

## Verify Everything Works

1. Open http://localhost:8000/login.php in your browser
2. Login with default credentials
3. You should see the dashboard

## Troubleshooting

**Can't connect to database:**
- Make sure MySQL/MariaDB is running: `sudo systemctl status mariadb`
- Check database credentials in `config/config.php`
- Verify database exists: `mysql -u root -p -e "SHOW DATABASES;"`

**Port 8000 already in use:**
- The PHP server is already running
- Access it at http://localhost:8000
- To stop it: Find the process with `ps aux | grep "php -S"` and kill it

**Permission errors:**
- Make sure `config/config.php` is readable
- Check file permissions: `chmod 644 config/config.php`
