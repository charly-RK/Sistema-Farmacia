# Sistema-Farmacia

A web-based pharmacy management and e-commerce system built with PHP and MySQL. It provides user authentication, catalog management, shopping cart, transactional inventory reduction, and automated PDF reporting.

## Features

- **Authentication & RBAC**: Secure login and registration with BCRYPT password hashing and role validation (`administrador` and `usuario`).
- **Product Catalog & Cart**: Dynamic browsing by category with real-time stock limits and client-side cart synchronization.
- **Inventory & Transactional Purchases**: Supports multiple payment flows (cash on delivery and credit card) with atomic transaction locks (`FOR UPDATE`) to prevent inventory over-allocation.
- **Order History**: Personalized customer purchase history detailing items purchased and order timestamps.
- **PDF Reporting Engine**: Generates downloadable PDF reports powered by FPDF (Low Stock Alerts, Best Selling Products, Customer Purchases, High Stock Items, and Registered Users).
- **Administrative Portal**: Comprehensive CRUD operations for managing product catalogs, stock availability, and user data.

## Requirements

- PHP 7.4 or higher with `mysqli`, `json`, and `mbstring` extensions enabled.
- MySQL 5.7+ or MariaDB 10.3+.
- Web server (Apache, Nginx, or PHP built-in development server).

## Installation & Setup

### 1. Clone Repository
```bash
git clone https://github.com/charly-RK/Sistema-Farmacia.git
cd Sistema-Farmacia
```

### 2. Configure Environment
Copy the example environment configuration file:
```bash
cp .env.example .env
```
Update `.env` with your local database credentials if different from default:
```ini
DB_HOST=localhost
DB_PORT=3306
DB_NAME=farmacia
DB_USER=root
DB_PASS=
```

### 3. Initialize Database
Execute the database schema script located in `BaseDatos/schema.sql` via MySQL CLI or phpMyAdmin:
```bash
mysql -u root -p < BaseDatos/schema.sql
```

### 4. Run Application
Using the PHP built-in web server:
```bash
php -S localhost:8000
```
Then navigate to `http://localhost:8000` in your web browser.

## Default Credentials

The schema script seeds the following initial accounts (password for both is `password123`):

| Role          | Username  | Email                   | Password     |
|---------------|-----------|-------------------------|--------------|
| Administrator | `admin`   | `admin@farmacia.local`  | `password123`|
| Customer      | `cliente` | `cliente@farmacia.local`| `password123`|

## Architecture & Documentation

Comprehensive architectural specifications and data flow documentation are available in [docs/architecture.md](docs/architecture.md).

## Project Structure

- `BaseDatos/`: SQL DDL schemas and seed scripts.
- `Config/`: Database connection and session middleware.
- `Controlador/`: Action router dispatcher.
- `docs/`: Technical architecture documentation.
- `Fpdf/`: PDF rendering library.
- `imagen/`: Uploaded product images.
- `img/`: Static interface assets and logos.
- `Modelo/`: Business logic, transaction handlers, and report generators.
- `Vista/`: User interface views and templates.
