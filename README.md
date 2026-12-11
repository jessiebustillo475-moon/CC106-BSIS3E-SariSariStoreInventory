# Sari-Sari Store Inventory System

A web-based inventory and sales management system developed by Group 4 for the CC106 course using Laravel 13.

The system is designed to help sari-sari store vendors manage products, categories, stock movements, and customer orders. It also provides consumers with a way to browse available products, place orders, and monitor their order status.

## Project Features

### Vendor Features
- Manage products and product categories.
- Monitor product quantities and inventory.
- Record stock-in and stock-out transactions.
- View inventory information and low-stock alerts.
- View and manage customer orders.
- Confirm, fulfill, or cancel customer orders.
- View sales and order information.

### Consumer Features
- Browse available products.
- Place product orders.
- View personal order history.
- View order details and order status.

## User Roles

The system has two user roles:

**1. Vendor** – Responsible for managing products, categories, inventory movements, and customer orders.

**2. Consumer** – Can browse available products, place orders, and view personal order information.

## Technologies Used

- Laravel 13
- PHP 8.3 or higher
- MySQL
- HTML, CSS, and JavaScript
- Tailwind CSS
- Vite
- Node.js and npm
- Composer

## Database Structure

The system uses the following main database tables:

1. **users** – Stores user account information and roles.
2. **categories** – Stores product categories.
3. **products** – Stores product information, prices, and available quantities.
4. **orders** – Stores customer orders and their statuses.
5. **order_items** – Stores the products and quantities included in each order.
6. **stock_movements** – Records stock-in and stock-out transactions.

## Order Workflow

The system follows this order process:

1. A consumer places an order.
2. The order receives a Placed status.
3. The system deducts the ordered quantities from available inventory.
4. The vendor confirms the order.
5. The vendor fulfills or cancels the order.
6. If the order is cancelled, the deducted stock is restored and recorded as a stock-in movement.

## System Requirements

- Windows or another supported operating system
- PHP 8.3 or higher
- Composer
- MySQL
- Node.js and npm
- Visual Studio Code (recommended)
- XAMPP or another MySQL server
- Laravel Herd (recommended for the development environment used by this project)

## Installation and Setup

### 1. Clone the Repository

Open PowerShell and navigate to your preferred development directory.

Clone the project:

```powershell
git clone https://github.com/jessiebustillo475-moon/CC106-BSIS3E-SariSariStoreInventory.git
```

Navigate into the project folder:

```powershell
cd sari-sari-inventory
```

### 2. Install PHP Dependencies

```powershell
composer install
```

### 3. Configure the Environment

Create your local environment file:

```powershell
Copy-Item .env.example .env
```

Generate the application key:

```powershell
& "$env:USERPROFILE\.config\herd\bin\php.bat" artisan key:generate
```

### 4. Create the MySQL Database

Start MySQL using XAMPP or your preferred MySQL server.

Create a database named:

```text
sari_sari_inventory
```

### 5. Configure the Database Connection

Open the `.env` file and update the database settings:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sari_sari_inventory
DB_USERNAME=root
DB_PASSWORD=
```

If your MySQL account uses a password, enter it in `DB_PASSWORD`.

### 6. Run Database Migrations

```powershell
& "$env:USERPROFILE\.config\herd\bin\php.bat" artisan migrate
```

### 7. Install Frontend Dependencies

```powershell
npm install
```

Build the frontend assets:

```powershell
npm run build
```

### 8. Start the Development Server

```powershell
& "$env:USERPROFILE\.config\herd\bin\php.bat" artisan serve
```

Open your browser and visit:

```text
http://127.0.0.1:8000
```

## Creating User Accounts

Users can register through the system's registration page.

Newly registered accounts are assigned the Consumer role by default.

To assign Vendor access to an existing account, open Laravel Tinker:

```powershell
& "$env:USERPROFILE\.config\herd\bin\php.bat" artisan tinker
```

Then execute:

```php
App\Models\User::where('email', 'your-email@example.com')->update(['role' => 'vendor']);
```

Replace the example email with the email address of the account you want to assign as a Vendor.

## Running Automated Tests

To run the automated test suite, execute:

```powershell
& "$env:USERPROFILE\.config\herd\bin\php.bat" artisan test
```

## Project Screenshots

### Login and Dashboards
![Login Page](screenshots/screenshot-01.png)
![Consumer Dashboard](screenshots/screenshot-02.png)
![Vendor Dashboard](screenshots/screenshot-06.png)

### Products and Categories
![Product List](screenshots/screenshot-03.png)
![Category Management](screenshots/screenshot-07.png)

### Orders
![Place Order](screenshots/screenshot-04.png)
![My Orders](screenshots/screenshot-05.png)

### Additional System Screenshots

![Screenshot 08](screenshots/screenshot-08.png)
![Screenshot 09](screenshots/screenshot-09.png)
![Screenshot 10](screenshots/screenshot-10.png)
![Screenshot 11](screenshots/screenshot-11.png)
![Screenshot 12](screenshots/screenshot-12.png)
![Screenshot 13](screenshots/screenshot-13.png)
![Screenshot 14](screenshots/screenshot-14.png)
![Screenshot 15](screenshots/screenshot-15.png)
## Project Backup

A separate project backup was prepared for safekeeping. It includes:

- `sari-sari-inventory-project.zip` – Project source code backup.
- `sari_sari_inventory.sql` – MySQL database backup.

These backup files are stored separately from the GitHub repository.

## Group Members

1. Jessie SJ. Bustillo
2. Silverio Zafe Jr.
3. Richard Obre
4. Rena Tejerero

## Project Information

- **Program/Year/Block:** BSIS-3E
- **Course:** CC106
- **Group:** Group 4
- **Project Title:** Sari-Sari Store Inventory System
- **Framework:** Laravel 13
- **Database:** MySQL
- **Repository:** https://github.com/jessiebustillo475-moon/CC106-BSIS3E-SariSariStoreInventory