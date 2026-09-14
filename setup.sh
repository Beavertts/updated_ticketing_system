#!/bin/bash
# Database Verification and Setup Script
# Run this after pulling the latest code to ensure all tables exist

cd "$(dirname "$0")"

echo "================================"
echo "Database Setup & Verification"
echo "================================"
echo ""

# Check if we have PHP available
if ! command -v php &> /dev/null; then
    echo "ERROR: PHP is not installed or not in PATH"
    exit 1
fi

echo "Starting database setup..."
echo ""

# Run the setup script
php database/setup-database.php

echo ""
echo "================================"
echo "Setup Complete!"
echo "================================"
echo ""
echo "Your department assignment system is ready."
echo "Visit: http://localhost/ticketing_system/public/admin/departments"
echo ""
