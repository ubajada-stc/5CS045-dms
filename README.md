# DMS - Delivery Management System

A web-based delivery management system for managing orders, drivers, customers, and dispatchers.

## Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Composer
- Node.js & npm (for Tailwind CSS)

## Installation

# Install dependencies

composer install
npm install


# Create database schema
database/schema.sql

# Run migrations
database/migrations/create_warehouse_settings_table.sql
database/migrations/add_scheduled_delivery_time.sql
database/migrations/fix_coordinates_nullable.sql
database/migrations/create_missing_driver_profiles.sql
database/migrations/create_database_user.sql

**Note:** Update the password in `create_database_user.sql` before running.

# Configure Environment

Copy `.env.example` to `.env` (or create `.env`) and update:

DB_HOST=localhost
DB_PORT=3306
DB_NAME=dms
DB_USER=dmsapp
DB_PASS=your_password_here

APP_ENV=development
APP_URL=http://localhost

GOOGLE_MAPS_API_KEY=your_api_key
RECAPTCHA_SITE_KEY=your_site_key
RECAPTCHA_SECRET_KEY=your_secret_key

# Usage

Access the application at: `http://localhost/dms`

# Default Roles
- **Customer**: Place and track orders
- **Driver**: View and manage assigned deliveries
- **Dispatcher**: Manage orders, drivers, and customers


