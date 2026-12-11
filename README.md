# Sari-Sari Store Inventory System

A web-based inventory and sales management system developed for CC106 by Group 4.

The system helps a sari-sari store manage products, categories, inventory movements, and customer orders.

## Technologies Used

- Laravel 13
- PHP 8.3 or higher
- MySQL
- HTML, CSS, JavaScript
- Tailwind CSS
- Vite
- Node.js and npm
- Composer

## User Roles

### 1. Vendor
- Manage products.
- Manage product categories.
- Record stock-in and stock-out movements.
- View inventory and low-stock information.
- View customer orders.
- Confirm, fulfill, or cancel orders.
- View sales and order information.

### 2. Consumer
- Browse available products.
- Place orders.
- View personal order history.
- View order details and status.

## Main Database Tables

1. users - Stores user account information and roles.
2. categories - Stores product categories.
3. products - Stores product information and available quantities.
4. orders - Stores customer orders and their statuses.
5. order_items - Stores the products and quantities included in each order.
6. stock_movements - Records stock-in and stock-out transactions.

## Order Workflow

1. Consumer places an order.
2. The order receives a Placed status.
3. Vendor confirms the order.
4. Vendor fulfills or cancels the order.
5. Inventory is deducted when an order is placed.
6. Inventory is restored if an order is cancelled.

## System Requirements

- Windows computer
- PHP 8.3 or higher
- Composer
- MySQL
- Node.js and npm
- Visual Studio Code (recommended)
- XAMPP or another MySQL server

## Installation Guide

### 1. Install the required software

Install PHP, Composer, MySQL, Node.js, and npm.

For the development environment used by this project, PHP 8.4 through Laravel Herd is recommended.

### 2. Extract the project

Extract the project ZIP file into your local development folder.

Example:

`C:\xampp\htdocs\sari-sari-inventory`

### 3. Install PHP dependencies

Open PowerShell in the project directory and run:

```powershell
composer install
```

### 4. Configure the environment

Create the environment file:

```powershell
Copy-Item .env.example .env
```

Generate the application key:

```powershell
& "$env:USERPROFILE\.config\herd\bin\php.bat" artisan key:generate
```

### 5. Create the MySQL database

Start MySQL using XAMPP.

Create a database named:

`sari_sari_inventory`

### 6. Configure the database connection

Open the `.env` file and configure these values:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sari_sari_inventory
DB_USERNAME=root
DB_PASSWORD=
```

If your MySQL account has a password, enter it in DB_PASSWORD.

### 7. Run database migrations

```powershell
& "$env:USERPROFILE\.config\herd\bin\php.bat" artisan migrate
```

### 8. Install frontend dependencies

```powershell
npm install
```

Build the frontend assets:

```powershell
npm run build
```

### 9. Start the Laravel development server

```powershell
& "$env:USERPROFILE\.config\herd\bin\php.bat" artisan serve
```

Open the application in your browser:

`http://127.0.0.1:8000`

## Creating User Accounts

Register an account through the registration page.

Newly registered accounts use the Consumer role by default.

To assign Vendor access to an account, use Laravel Tinker:

```powershell
& "$env:USERPROFILE\.config\herd\bin\php.bat" artisan tinker
```

Then execute:

```php
App\Models\User::where('email', 'your-email@example.com')->update(['role' => 'vendor']);
```

Replace the example email with the registered account's email address.

## Running Automated Tests

Run the automated test suite:

```powershell
& "$env:USERPROFILE\.config\herd\bin\php.bat" artisan test
```

## Project Backup

The project backup contains:

- sari-sari-inventory-project.zip - Project source code.
- sari_sari_inventory.sql - MySQL database backup.

Keep both files in a safe location.

## Project Information

Course: CC106

Group: Group 4

Project: Sari-Sari Store Inventory System

Framework: Laravel 13

Database: MySQL
