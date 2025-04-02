# Business System Documentation

## Overview

This business system is built using the **Laravel framework** and **PHP 7.4.33**, designed to streamline core business processes. The system features modules for managing **Inventory**, **Purchases**, **Collections**, and **Payables**, providing a centralized platform to optimize business operations.

## Core Functionalities

### 1. **Inventory Management**

The **Inventory Management** module enables businesses to track and manage their stock levels in real time. Key features include:

- **Real-time Inventory Tracking**: Monitor stock levels, view current quantities, and receive alerts for low stock levels.
- **Stock Adjustments**: Admin users can manually adjust stock levels for discrepancies or corrections.
- **Product Details Management**: Store detailed information about each product, such as SKU, price, description, and vendor.
- **Inventory Reporting**: Generate inventory reports showing stock movements, sales trends, and low-stock alerts.
- **Barcode Scanning**: Support for barcode scanning to quickly update inventory records.

### 2. **Purchase Management**

The **Purchase Management** module allows businesses to record and manage their purchases efficiently. Features include:

- **Vendor Management**: Maintain a list of vendors, including contact details, terms, and purchase history.
- **Purchase Orders**: Create and manage purchase orders, track the status of orders, and receive notifications when items are delivered.
- **Order Processing**: Record purchases and update inventory levels automatically upon receiving items.
- **Invoice Tracking**: Link purchase orders to invoices and track payments due or made.
- **Purchase Reporting**: Generate reports on purchase activity, supplier performance, and spending trends.

### 3. **Collection Management**

The **Collection Management** module helps businesses manage customer collections, monitor outstanding payments, and automate reminders. Key functionalities include:

- **Customer Management**: Manage customer information, including contact details, credit limits, and past transactions.
- **Outstanding Balances**: Track customer balances and payments due for specific invoices.
- **Automated Notifications**: Send automated reminders for upcoming or overdue payments via email or SMS.
- **Payment History**: Record customer payments and update outstanding balances in real time.
- **Reporting**: Generate collection reports to analyze outstanding balances, payment trends, and collection performance.

### 4. **Payable Management**

The **Payable Management** module helps businesses manage their liabilities and track payments due to vendors and service providers. Features include:

- **Vendor Payables**: Manage payments due to vendors, track amounts owed, and record payments.
- **Payment Reminders**: Set up payment reminders to ensure timely payments and avoid late fees.
- **Invoice Reconciliation**: Match invoices to payments and update payable records automatically.
- **Payment History**: Record and track all payments made to vendors.
- **Payable Reporting**: Generate reports on liabilities, overdue payments, and payment history.

## Installation & Setup

### Prerequisites

- **PHP**: 7.4.33
- **Composer**: Latest version
- **Database**: MySQL 5.7+ or MariaDB
- **Web Server**: Apache or NGINX

### Steps to Set Up

1. **Clone the Repository**

   ```bash
   git clone https://github.com/your-repo/business-system.git
   cd business-system

   ```

2. **Install Dependencies**

   ```bash
   composer install

   ```

3. **Create and Configure the .env File Copy the example environment file and update the database settings.**

   ```bash
   cp .env.example .env
   ```

   Modify the .env file with your database credentials, email settings, and other environment-specific configurations.

4. **Generate Application Key Laravel requires an application key to secure user sessions and other encrypted data.**

   ```bash
   php artisan key:generate
   ```

5. **Run Database Migrations Apply the database migrations to create necessary tables.**

   ```bash
   php artisan migrate --seed
   ```

6. **Serve the Application Start the Laravel development server:**

   ```bash
   php artisan serve
   ```

7. **Access the System Open your browser and navigate to http://localhost:8000 to access the application.**

# Admin Panel Usage Guide

## Accessing the Admin Panel

- **Login**: Use the default admin credentials (as defined during seeding or registration) to access the admin panel.

## Dashboard Overview

- The dashboard provides a comprehensive overview of:
  - Inventory levels
  - Outstanding payables
  - Recent purchases

## Inventory Management

- **Navigation**: Access the Inventory menu to:
  - Add new inventory records
  - Update existing records
  - View inventory levels
- **Barcode Scanner Feature**: Utilize the barcode scanner to quickly update product stock levels.

## Purchase Management

- **Navigation**: Go to Purchases to:
  - Create new purchase orders
  - Manage vendors
  - Track incoming stock
- **Purchase Recording**: Record purchases and link them to invoices for streamlined payable tracking.

## Collection Management

- **Access**: Navigate to Collections to:
  - View customer balances
  - Send reminders
  - Track payments
- **Automated Notifications**: Set up notifications for overdue payments to ensure timely collections.

## Payable Management

- **Navigation**: Head to Payables to:
  - Manage vendor payments
  - Track liabilities
  - Generate payment reports

## Troubleshooting Guide

### Common Issues and Solutions

#### Database Connection Failed

- **Solution**: Verify that the database settings in `.env` are correct and the database server is running.

#### Class 'App\Models\...' not found

- **Solution**: Run `composer dump-autoload` to regenerate the autoloader.

#### Asset Compilation Errors

- **Solution**: Run `npm install` and `npm run dev` to compile assets.

#### Permission Denied

- **Solution**: Ensure the `storage` and `bootstrap/cache` directories have appropriate write permissions:
  ```bash
  chmod -R 775 storage bootstrap/cache
  ```

## Dependencies

- **Laravel**: 7.x (the system is built on Laravel 7.x)
- **PHP**: 7.4.33
- **Composer**: Latest version for dependency management
- **MySQL**: 5.7+ (or MariaDB)
- **Redis**: Optional, for caching purposes
- **Node.js**: Required for asset management (if applicable)
- **NPM**: For compiling front-end assets (Vue.js or other libraries)

## License

- This project is licensed under the MIT License.
