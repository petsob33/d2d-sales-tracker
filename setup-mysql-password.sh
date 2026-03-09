#!/bin/bash
# MySQL Setup Script for D2D Sales Tracker (with password prompt)

echo "D2D Sales Tracker - MySQL Setup"
echo "================================"
echo ""

# Check if MySQL/MariaDB is running
echo "Checking MySQL/MariaDB status..."
if systemctl is-active --quiet mariadb || systemctl is-active --quiet mysql; then
    echo "✓ MySQL/MariaDB is running"
else
    echo "✗ MySQL/MariaDB is not running"
    echo "Please start it with: sudo systemctl start mariadb"
    exit 1
fi

# Prompt for MySQL root password
echo ""
echo "Enter MySQL root password (press Enter if using socket authentication):"
read -s MYSQL_PASS

if [ -z "$MYSQL_PASS" ]; then
    # Try socket authentication (requires sudo)
    MYSQL_CMD="sudo mysql"
else
    MYSQL_CMD="mysql -u root -p$MYSQL_PASS"
fi

# Create database
echo ""
echo "Creating database..."
$MYSQL_CMD <<EOF
CREATE DATABASE IF NOT EXISTS d2d_sales_tracker CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
EOF

if [ $? -eq 0 ]; then
    echo "✓ Database created successfully"
else
    echo "✗ Failed to create database"
    echo "Trying with sudo mysql (socket authentication)..."
    sudo mysql <<EOF
CREATE DATABASE IF NOT EXISTS d2d_sales_tracker CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
EOF
    if [ $? -ne 0 ]; then
        echo "✗ Failed to create database. Please check your MySQL credentials."
        exit 1
    fi
    echo "✓ Database created successfully (using sudo)"
    MYSQL_CMD="sudo mysql"
fi

# Import schema
echo "Importing schema..."
$MYSQL_CMD d2d_sales_tracker < sql/schema.sql

if [ $? -eq 0 ]; then
    echo "✓ Schema imported successfully"
else
    echo "✗ Failed to import schema"
    exit 1
fi

echo ""
echo "Setup complete!"
echo ""
echo "Default login credentials:"
echo "  Email: admin@example.com"
echo "  Password: admin123"
echo ""
echo "⚠️  IMPORTANT: Change the default password after first login!"
echo ""
echo "Access the application at: http://localhost:8000"
