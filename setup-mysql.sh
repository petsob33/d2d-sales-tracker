#!/bin/bash
# MySQL Setup Script for D2D Sales Tracker

echo "D2D Sales Tracker - MySQL Setup"
echo "================================"
echo ""

# Check if MySQL/MariaDB is running
echo "Checking MySQL/MariaDB status..."
if systemctl is-active --quiet mariadb || systemctl is-active --quiet mysql; then
    echo "✓ MySQL/MariaDB is already running"
else
    echo "Starting MySQL/MariaDB service..."
    sudo systemctl start mariadb 2>/dev/null || sudo systemctl start mysql 2>/dev/null || {
        echo "Warning: Could not start MySQL service automatically."
        echo "Please start it manually with: sudo systemctl start mariadb"
        exit 1
    }
    sleep 2
fi

# Create database
echo "Creating database..."
sudo mysql <<EOF
CREATE DATABASE IF NOT EXISTS d2d_sales_tracker CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
EOF

if [ $? -eq 0 ]; then
    echo "✓ Database created successfully"
else
    echo "✗ Failed to create database"
    exit 1
fi

# Import schema
echo "Importing schema..."
sudo mysql d2d_sales_tracker < sql/schema.sql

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
