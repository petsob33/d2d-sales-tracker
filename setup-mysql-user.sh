#!/bin/bash
# Create MySQL user for D2D Sales Tracker application

echo "Creating MySQL user for D2D Sales Tracker..."
echo ""

sudo mysql << 'SQL'
CREATE USER IF NOT EXISTS 'd2d_app'@'localhost' IDENTIFIED BY 'd2d_password_123';
GRANT ALL PRIVILEGES ON d2d_sales_tracker.* TO 'd2d_app'@'localhost';
FLUSH PRIVILEGES;
SELECT 'User d2d_app created successfully' AS status;
SQL

if [ $? -eq 0 ]; then
    echo ""
    echo "✓ MySQL user created successfully!"
    echo ""
    echo "Database credentials configured in config/config.php:"
    echo "  User: d2d_app"
    echo "  Password: d2d_password_123"
    echo ""
    echo "You can now test the connection with: php setup-db.php"
else
    echo ""
    echo "✗ Failed to create MySQL user"
    exit 1
fi
