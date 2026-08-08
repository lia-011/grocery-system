<div align="center">

<img src="webroot/img/logo.png" alt="Farmé Grocery Market System Logo" width="180">

# Farmé Grocery Market System

### Web-Based Grocery E-Commerce & Store Management Platform

A complete university portfolio project built with **CakePHP 5.2, PHP, MySQL, JavaScript, HTML, and CSS** to support online grocery shopping, customer order management, administrative operations, and business dashboard analytics.

![PHP](https://img.shields.io/badge/PHP-8.1%2B-777BB4?logo=php&logoColor=white)
![CakePHP](https://img.shields.io/badge/CakePHP-5.2-D33C43?logo=cakephp&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-Database-4479A1?logo=mysql&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-ES6-F7DF1E?logo=javascript&logoColor=black)
![CSS3](https://img.shields.io/badge/CSS3-Responsive_UI-1572B6?logo=css3&logoColor=white)
![Architecture](https://img.shields.io/badge/Architecture-MVC-2E8B57)

</div>

---

## Table of Contents

- [Project Overview](#project-overview)
- [Project Objectives](#project-objectives)
- [System Users](#system-users)
- [Main Features](#main-features)
- [Customer Module](#customer-module)
- [Administrator Module](#administrator-module)
- [Dashboard & Business Analytics](#dashboard--business-analytics)
- [Order Processing Workflow](#order-processing-workflow)
- [System Architecture](#system-architecture)
- [Database Design](#database-design)
- [Technology Stack](#technology-stack)
- [Security & Data Validation](#security--data-validation)
- [User Interface Features](#user-interface-features)
- [Project Structure](#project-structure)
- [Main Routes](#main-routes)
- [Installation & Setup](#installation--setup)
- [Database Setup](#database-setup)
- [Creating an Administrator Account](#creating-an-administrator-account)
- [How to Use the System](#how-to-use-the-system)
- [Development & Quality Tooling](#development--quality-tooling)
- [Information Systems Management Skills Demonstrated](#information-systems-management-skills-demonstrated)
- [Project Team](#project-team)

---

## Project Overview

**Farmé Grocery Market System** is a web-based grocery e-commerce and management system designed to connect customer shopping activities with store administration in one centralized platform.

The customer side allows registered users to browse grocery products, explore categories, search and filter products, manage an interactive shopping cart, complete checkout, choose a payment method, place orders, review previous purchases, and generate a receipt.

The administrator side provides centralized management of products, categories, customers, and orders. It also transforms transactional data into useful management information through dashboard KPIs and visual analytics such as daily order trends, category performance, revenue, and top-selling products.

From an **Information Systems Management** perspective, the project demonstrates how a transactional information system can combine:

- customer-facing e-commerce processes;
- centralized relational data management;
- role-based information access;
- CRUD administration;
- order processing workflows;
- operational reporting;
- management dashboards;
- data visualization; and
- user-friendly web interaction.

---

## Project Objectives

The system was developed to:

1. Provide customers with a convenient online grocery shopping experience.
2. Organize grocery products into manageable categories.
3. Support product searching and price-based filtering.
4. Provide an interactive shopping cart and checkout workflow.
5. Record customer orders and individual order items in a relational database.
6. Allow customers to review their own order history.
7. Allow administrators to manage products, categories, users, and orders.
8. Support order status tracking from purchase to completion.
9. Provide administrators with business performance indicators and visual analytics.
10. Demonstrate the integration of information systems concepts, database management, web application development, and management reporting.

---

## System Users

The application supports two main user roles.

| Role | Role Value | Main Access |
|---|---:|---|
| **Customer / User** | `0` | Registration, login, shopping, search, category browsing, cart, checkout, order placement, receipts, and personal order history |
| **Administrator** | `1` | Dashboard, product management, category management, order management, user management, search, analytics, and order status control |

User identity information is stored in the session after successful authentication.

---

## Main Features

### Customer-Facing Features

- User registration
- Secure user login and logout
- Grocery product catalogue
- Category-based product browsing
- Product keyword search
- Minimum and maximum price filtering
- Live product search suggestions
- Featured promotional image slider
- Interactive floating shopping cart
- Add products to cart
- Increase or decrease item quantities
- Automatic cart total calculation
- Checkout order summary
- Payment method selection
- Order placement
- Personal order history
- Order status display
- Order success confirmation
- Printable receipt
- Order barcode generation
- Responsive customer interface
- About and project team page

### Administrative Features

- Admin dashboard
- Total users KPI
- Total products KPI
- Total orders KPI
- Today's order count
- Today's revenue
- Current-month order count
- Recent orders overview
- Search across users, products, and orders
- Product CRUD management
- Category CRUD management
- User listing and profile viewing
- User deletion
- Complete order listing
- Order detail viewing
- Order status updating
- Orders-by-category analytics
- Seven-day order trend analytics
- Top-selling products analytics

---

# Customer Module

## 1. Registration

New customers can create an account using:

- username;
- password;
- phone number; and
- address.

The system automatically assigns a standard customer role during registration and stores the account creation date.

Username uniqueness is validated before a user record is saved.

---

## 2. Authentication

The login process validates the submitted username and password against the user database.

After successful authentication, the session stores:

```text
user_id
username
role
```

Customers are redirected to the shop, while administrator accounts are directed to the admin dashboard.

Passwords are stored using PHP password hashing and checked using `password_verify()`.

---

## 3. Grocery Catalogue

The shop retrieves product and category information from the database and presents it through a card-based interface.

Each product can contain:

- product name;
- category;
- price;
- stock quantity;
- unit;
- description; and
- product image.

Product images are loaded from:

```text
webroot/img/products/
```

Category images are loaded from:

```text
webroot/img/categories/
```

---

## 4. Category Browsing

Customers can browse the available grocery categories and select **See All** to open a dedicated category page.

The system then retrieves products whose `category_id` belongs to the selected category.

This provides a structured product discovery process and connects the category and product records through the database relationship.

---

## 5. Product Search

The shop provides two search mechanisms.

### Standard Search

Customers can search the complete catalogue using a product name.

The backend applies a product-name query similar to:

```text
product_name LIKE %search term%
```

### Live Search

When the customer types into the navigation search field, the application performs an asynchronous product search and returns matching product cards without requiring the entire page to reload.

The live search starts after the customer enters at least two characters.

---

## 6. Price Filtering

The shop also supports:

- minimum price; and
- maximum price.

Customers can therefore combine a product keyword with a selected price range.

---

## 7. Interactive Shopping Cart

Products can be added directly from product cards.

The floating cart automatically displays:

- product image;
- product name;
- unit price;
- selected quantity; and
- running total.

Customers can increase or decrease quantities using the `+` and `-` controls.

If an item's quantity is reduced below one, the item is removed from the cart.

The cart panel is designed as a floating interface and its position can be retained through browser local storage.

---

## 8. Checkout

The checkout screen displays a full order summary containing:

- product images;
- product names;
- quantities;
- unit prices;
- item subtotals; and
- total order amount.

Customers must select a payment method before placing the order.

Supported payment-method selections are:

- **E-Wallet**
- **Online Banking**
- **Card**

The selected method is recorded with the order.

---

## 9. Order Placement

When an authenticated customer confirms checkout, the system creates:

1. one record in the `orders` table; and
2. one `order_items` record for every product included in the purchase.

New orders begin with the status:

```text
Pending
```

Each order records:

- customer;
- order date;
- total amount;
- payment method; and
- order status.

Each order item records:

- order;
- product;
- quantity;
- unit price; and
- subtotal.

---

## 10. My Orders

Authenticated customers can access their own order history.

The page displays:

- order number;
- order date and time;
- current status;
- products purchased;
- quantity of each product;
- unit price; and
- calculated total.

The query is filtered using the logged-in user's `user_id`, ensuring the page is focused on that customer's transactions.

---

## 11. Receipt

After an order is placed, Farmé generates an order confirmation and receipt containing:

- Farmé branding;
- receipt number;
- order date and time;
- payment method;
- purchased items;
- quantities;
- unit prices;
- item subtotals;
- final total; and
- generated CODE128 order barcode.

The receipt can be opened in a print-friendly window for printing or saving through the browser's print functionality.

---

# Administrator Module

The administrator interface uses a dedicated dashboard layout with sidebar navigation.

The main administration areas are:

```text
Dashboard
Products
Categories
Orders
Users
Logout
```

---

## Product Management

Administrators can manage the grocery catalogue through product records.

### Product Information

A product contains:

| Field | Purpose |
|---|---|
| `product_id` | Unique product identifier |
| `category_id` | Links the product to a category |
| `product_name` | Grocery product name |
| `price` | Selling price |
| `stock_quantity` | Available quantity |
| `unit` | Product measurement/unit |
| `description` | Product description |
| `image` | Product image filename |

### Product Operations

Administrators can:

- view the product list;
- add a new product;
- select a product category;
- enter product price and stock;
- define a unit;
- write a product description;
- upload a product image;
- preview the selected image before saving;
- edit existing product information; and
- delete products.

Uploaded filenames are timestamped before being saved to the product image directory.

---

## Category Management

Categories are used to organize products for customer browsing.

Each category contains:

- category ID;
- category name;
- description; and
- category image.

Administrators can:

- list categories;
- add categories;
- upload category images;
- preview images before saving;
- edit category information; and
- delete categories.

The system defines a **one-to-many relationship** between categories and products.

---

## User Management

The administrator user-management interface provides centralized access to registered accounts.

The user list displays:

- user ID;
- username;
- role;
- account creation date; and
- available administrative actions.

The detailed user view displays:

- username;
- phone;
- address;
- role;
- joined date; and
- account status information.

Administrators can view user profiles and remove user accounts through the management interface.

---

## Order Management

The order-management module presents customer orders in descending date order.

The order list displays:

- customer;
- order date;
- total;
- payment method;
- status; and
- view action.

Opening an order provides:

- order ID;
- customer username;
- date;
- payment method;
- status;
- total amount; and
- full ordered-item details.

Administrators can move an order through the operational status workflow:

```text
Pending → Paid → Shipped → Completed
```

This allows the management interface to act as an order-processing control centre.

---

# Dashboard & Business Analytics

The administrator dashboard converts transaction records into management information.

## KPI Cards

The dashboard displays:

- **Total Users**
- **Total Products**
- **Total Orders**

It also calculates:

- **Today's Orders**
- **Revenue Today**
- **Total Orders This Month**

---

## Recent Orders

The dashboard retrieves the five most recent orders and displays:

- order ID;
- user;
- date;
- total amount; and
- status.

A link provides direct access to the complete order-management page.

---

## Orders by Category

Order-item records are joined with products and categories to calculate category-level order activity.

The result is visualized as a **Chart.js pie chart**.

This helps administrators understand which grocery categories contribute to customer orders.

---

## Orders Per Day

The application calculates order counts for the previous seven days.

The data is displayed as an animated **line chart**, allowing administrators to observe short-term transaction trends.

---

## Top-Selling Products

The system aggregates order-item quantities by product and selects the five products with the highest quantities sold.

The result is displayed as a horizontal **bar chart**.

---

## Dashboard Search

The administrator dashboard includes an asynchronous search function.

Administrators can search across:

- users;
- products;
- orders; or
- all supported records.

Searchable information includes:

- usernames;
- product names;
- order IDs; and
- customer usernames associated with orders.

The search response is returned through an AJAX view and displayed directly on the dashboard.

---

# Order Processing Workflow

```mermaid
flowchart LR
    A[Customer Registration / Login] --> B[Browse Products]
    B --> C[Search / Filter / Category]
    C --> D[Add Products to Cart]
    D --> E[Adjust Quantities]
    E --> F[Checkout]
    F --> G[Select Payment Method]
    G --> H[Place Order]
    H --> I[(Orders)]
    H --> J[(Order Items)]
    I --> K[Order Confirmation]
    J --> K
    K --> L[Printable Receipt + Barcode]
    I --> M[My Orders]
    I --> N[Admin Order Management]
    N --> O[Pending]
    O --> P[Paid]
    P --> Q[Shipped]
    Q --> R[Completed]
```

---

# System Architecture

Farmé follows the **Model-View-Controller (MVC)** architecture provided by CakePHP.

```mermaid
flowchart TB
    U[Customer Browser] --> V[Views / Templates]
    A[Administrator Browser] --> V

    V --> C[Controllers]

    C --> M[ORM Table Classes / Entities]
    M --> DB[(MySQL Database)]

    C --> S[Session & Request Handling]
    C --> F[Flash Messages]
    C --> CSRF[CSRF Middleware]

    V --> JS[JavaScript Interaction]
    V --> CSS[CSS Interface]
    V --> IMG[Product / Category / Brand Assets]

    C --> ANALYTICS[Dashboard Aggregation]
    ANALYTICS --> CHARTS[Chart.js Visualizations]
```

### MVC Responsibilities

| Layer | Responsibility |
|---|---|
| **Model** | Database relationships, entity data, validation, and persistence |
| **View** | Customer pages, administrator pages, forms, tables, product cards, dashboard, and receipt |
| **Controller** | Authentication flow, CRUD actions, search, cart checkout, order placement, status updates, and dashboard data preparation |

---

# Database Design

The main transactional database is built around five core business tables:

- `users`
- `categories`
- `products`
- `orders`
- `order_items`

## Entity Relationship Diagram

```mermaid
erDiagram
    USERS ||--o{ ORDERS : places
    CATEGORIES ||--o{ PRODUCTS : contains
    ORDERS ||--|{ ORDER_ITEMS : includes
    PRODUCTS ||--o{ ORDER_ITEMS : appears_in

    USERS {
        int user_id PK
        varchar username
        varchar password
        int role
        varchar phone
        text address
        datetime created_at
    }

    CATEGORIES {
        int category_id PK
        varchar category_name
        text description
        varchar image
    }

    PRODUCTS {
        int product_id PK
        int category_id FK
        varchar product_name
        decimal price
        int stock_quantity
        varchar unit
        text description
        varchar image
    }

    ORDERS {
        int order_id PK
        int user_id FK
        datetime order_date
        decimal total_amount
        varchar payment_method
        varchar status
    }

    ORDER_ITEMS {
        int order_item_id PK
        int order_id FK
        int product_id FK
        int quantity
        decimal price
        decimal subtotal
    }
```

## Relationship Summary

| Relationship | Type |
|---|---|
| User → Orders | One-to-Many |
| Category → Products | One-to-Many |
| Order → Order Items | One-to-Many |
| Product → Order Items | One-to-Many |

These relationships allow the application to connect a customer's order to its individual products while retaining category and customer information for reporting and analytics.

---

# Technology Stack

## Backend

| Technology | Usage |
|---|---|
| **PHP 8.1+** | Server-side application logic |
| **CakePHP 5.2** | MVC framework, routing, ORM, helpers, validation, middleware |
| **CakePHP ORM** | Database access and entity relationships |
| **MySQL / MariaDB** | Relational database |
| **Composer** | PHP dependency management |

## Frontend

| Technology | Usage |
|---|---|
| **HTML5** | Page structure |
| **CSS3** | Application styling and responsive layouts |
| **JavaScript** | Cart interaction, live search, image preview, sliders, receipt behavior |
| **jQuery 3.6** | AJAX dashboard search |
| **Chart.js** | Dashboard pie, line, and bar charts |
| **Font Awesome** | Dashboard icons |
| **Google Fonts – Poppins** | Main interface typography |
| **JsBarcode** | CODE128 receipt barcode generation |
| **jsPDF** | Client-side receipt/PDF support |

## Development Tooling

| Tool | Purpose |
|---|---|
| **PHPUnit** | Application test suite |
| **CakePHP CodeSniffer** | Coding-standard checks |
| **PHPStan** | Static analysis |
| **Psalm** | Additional static-analysis configuration |
| **GitHub Actions** | Continuous-integration workflow |
| **Dependabot** | Composer and GitHub Actions dependency update monitoring |

---

# Security & Data Validation

The application includes several important security and validation practices.

## Password Security

Passwords are transformed using:

```php
password_hash($password, PASSWORD_DEFAULT)
```

Login verification uses:

```php
password_verify($password, $user->password)
```

The password property is also hidden from serialized user output.

---

## CSRF Protection

CakePHP's `CsrfProtectionMiddleware` is enabled for web requests.

The shopping-cart checkout POST request includes the active CSRF token before submission.

---

## Role-Based Session Handling

Authentication data is stored in the session:

```text
Auth.user_id
Auth.username
Auth.role
```

The administrator dashboard validates the administrator role before displaying management information.

Administrative user pages also check the session role before allowing access.

---

## Request Method Restrictions

Sensitive actions use request-method restrictions such as:

```text
POST
DELETE
PATCH
PUT
```

Examples include order placement and record deletion.

---

## Input Validation

CakePHP validators are used for important data fields.

Examples include:

### User Validation

- username required;
- username maximum length;
- unique username;
- password required;
- role required;
- numeric phone validation;
- address required.

### Product Validation

- product name required;
- price required;
- stock quantity required;
- unit required;
- description required.

### Category Validation

- category name required;
- description supported;
- image filename supported.

### Order Validation

- user ID required;
- total amount required;
- order date required.

### Order Item Validation

- order ID;
- product ID;
- quantity;
- subtotal.

---

## Output Escaping

CakePHP's `h()` helper is used throughout customer and administrative templates to safely escape database-driven output before rendering it in HTML.

---

# User Interface Features

Farmé uses a custom green grocery-themed visual identity and dedicated layouts for different parts of the system.

## Home Page

The landing page introduces the Farmé brand and provides access to:

- Shop
- About Us
- My Orders
- Register
- Login

---

## Featured Product Slider

The shop includes a three-image promotional slider with:

- automatic slide movement;
- previous button; and
- next button.

The slider changes automatically every five seconds.

---

## Product Cards

Product cards display:

- image;
- product name;
- price; and
- Add to Cart action.

---

## Image Preview

Product and category administration forms use the JavaScript `FileReader` API to show the selected image immediately before the record is saved.

---

## Authentication Interface

Login and registration use a dedicated authentication layout.

The registration interface includes numeric-only phone input assistance through JavaScript.

---

## Responsive Design

Responsive CSS rules are included for areas such as:

- authentication pages;
- order-history cards;
- product views; and
- standard CakePHP layout elements.

---

# Project Structure

```text
grocery-market-system/
│
├── .github/
│   ├── workflows/
│   │   ├── ci.yml
│   │   └── stale.yml
│   └── dependabot.yml
│
├── config/
│   ├── app.php
│   ├── app_local.example.php
│   ├── bootstrap.php
│   ├── plugins.php
│   ├── routes.php
│   └── schema/
│
├── plugins/
│   └── authentication/
│
├── src/
│   ├── Controller/
│   │   ├── AdminController.php
│   │   ├── AppController.php
│   │   ├── CartController.php
│   │   ├── CategoriesController.php
│   │   ├── OrdersController.php
│   │   ├── PagesController.php
│   │   ├── ProductsController.php
│   │   ├── ShopController.php
│   │   └── UsersController.php
│   │
│   ├── Model/
│   │   ├── Entity/
│   │   └── Table/
│   │
│   └── View/
│
├── templates/
│   ├── Admin/
│   ├── Cart/
│   ├── Categories/
│   ├── Orders/
│   ├── Pages/
│   ├── Products/
│   ├── Shop/
│   ├── Users/
│   ├── element/
│   └── layout/
│
├── tests/
│   ├── Fixture/
│   └── TestCase/
│
├── webroot/
│   ├── css/
│   ├── font/
│   ├── img/
│   │   ├── categories/
│   │   └── products/
│   ├── js/
│   └── index.php
│
├── composer.json
├── phpunit.xml.dist
├── phpcs.xml
├── phpstan.neon
├── psalm.xml
└── README.md
```

---

# Main Routes

CakePHP's `DashedRoute` and fallback routing are used throughout the application.

| Route | Purpose |
|---|---|
| `/` | Farmé landing page |
| `/users/register` | Customer registration |
| `/users/login` | Login |
| `/users/logout` | Logout |
| `/shop` | Main grocery catalogue |
| `/shop/category/{id}` | Category product page |
| `/shop/search` | Live product search response |
| `/cart/checkout` | Checkout summary |
| `/orders/place` | Save customer order |
| `/orders/my-orders` | Logged-in customer's order history |
| `/orders/success/{id}` | Order success and receipt |
| `/admin` | Administrator dashboard |
| `/products` | Product management |
| `/categories` | Category management |
| `/orders` | Order management |
| `/users` | User management |

---

# Installation & Setup

## Requirements

Before installing the project, prepare:

- **PHP 8.1 or newer**
- **Composer**
- **MySQL or MariaDB**
- **Apache**
- PHP extensions required by CakePHP, including:
  - `intl`
  - `mbstring`
  - `pdo_mysql`
- A local development environment such as **XAMPP**

---

## 1. Clone the Repository

For XAMPP on Windows, open a terminal inside:

```text
C:\xampp\htdocs
```

Then run:

```bash
git clone <YOUR-GITHUB-REPOSITORY-URL> grocery-market-system
cd grocery-market-system
```

---

## 2. Install PHP Dependencies

Run:

```bash
composer install
```

Composer installs the CakePHP framework and the project's required packages.

---

## 3. Prepare Local Configuration

If `config/app_local.php` has not been generated, copy the example:

### Windows

```bash
copy config\app_local.example.php config\app_local.php
```

### macOS / Linux

```bash
cp config/app_local.example.php config/app_local.php
```

Configure the default datasource for your local MySQL environment.

Example XAMPP configuration:

```php
'Datasources' => [
    'default' => [
        'host' => 'localhost',
        'username' => 'root',
        'password' => '',
        'database' => 'grocery_market',
    ],
],
```

Keep environment-specific credentials inside `config/app_local.php`.

---

## 4. Create the Database

Create a MySQL database named:

```sql
CREATE DATABASE grocery_market
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;
```

Select it before creating the system tables.

---

# Database Setup

The following schema represents the core transactional structure used by Farmé.

```sql
USE grocery_market;

CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role TINYINT NOT NULL DEFAULT 0,
    phone VARCHAR(20) NOT NULL,
    address TEXT NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    active TINYINT(1) NOT NULL DEFAULT 1
);

CREATE TABLE categories (
    category_id INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(100) NOT NULL,
    description TEXT NULL,
    image VARCHAR(255) NULL
);

CREATE TABLE products (
    product_id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NULL,
    product_name VARCHAR(100) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    stock_quantity INT NOT NULL DEFAULT 0,
    unit VARCHAR(20) NOT NULL,
    description TEXT NOT NULL,
    image VARCHAR(255) NULL,
    CONSTRAINT fk_products_category
        FOREIGN KEY (category_id)
        REFERENCES categories(category_id)
        ON UPDATE CASCADE
        ON DELETE SET NULL
);

CREATE TABLE orders (
    order_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    order_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    total_amount DECIMAL(10,2) NOT NULL,
    payment_method VARCHAR(50) NOT NULL,
    status VARCHAR(30) NOT NULL DEFAULT 'Pending',
    CONSTRAINT fk_orders_user
        FOREIGN KEY (user_id)
        REFERENCES users(user_id)
        ON UPDATE CASCADE
        ON DELETE CASCADE
);

CREATE TABLE order_items (
    order_item_id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    subtotal DECIMAL(10,2) NOT NULL,
    CONSTRAINT fk_order_items_order
        FOREIGN KEY (order_id)
        REFERENCES orders(order_id)
        ON UPDATE CASCADE
        ON DELETE CASCADE,
    CONSTRAINT fk_order_items_product
        FOREIGN KEY (product_id)
        REFERENCES products(product_id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
);
```

---

## 5. Start Apache and MySQL

Using XAMPP:

1. Start **Apache**.
2. Start **MySQL**.
3. Ensure the project folder is named:

```text
grocery-market-system
```

inside:

```text
C:\xampp\htdocs\
```

---

## 6. Open the Application

Visit:

```text
http://localhost/grocery-market-system/
```

---

# Creating an Administrator Account

Normal registration creates a customer account with role `0`.

To create an administrator:

1. Register an account normally through the Farmé registration page.
2. Open the `users` table in phpMyAdmin or MySQL.
3. Change the selected account's role from `0` to `1`.

Example:

```sql
UPDATE users
SET role = 1
WHERE username = 'admin';
```

The role values are:

```text
0 = Customer
1 = Administrator
```

After logging in with an administrator account, the system redirects to:

```text
/admin
```

---

# How to Use the System

## Customer Workflow

1. Open the Farmé home page.
2. Select **Register**.
3. Create a customer account.
4. Log in.
5. Open **Shop**.
6. Browse all products or select a category.
7. Search by product name when required.
8. Apply minimum and maximum price filters when required.
9. Add products to the floating cart.
10. Adjust item quantities.
11. Select **Checkout**.
12. Review the order summary.
13. Select E-Wallet, Online Banking, or Card.
14. Place the order.
15. View the successful-order confirmation.
16. Print or save the receipt.
17. Open **My Orders** to review previous orders and their statuses.

---

## Administrator Workflow

1. Log in using an account with role `1`.
2. Open the **Admin Dashboard**.
3. Review the user, product, and order KPI cards.
4. Review today's orders, revenue, and monthly order count.
5. Examine category, daily-order, and top-product charts.
6. Use dashboard search to locate users, products, or orders.
7. Open **Products** to add, edit, or delete grocery products.
8. Open **Categories** to maintain the product-category structure.
9. Open **Orders** to review customer purchases.
10. Open an order to view individual items and update its status.
11. Open **Users** to review registered customer accounts.
12. Log out when administration tasks are complete.

---

# Development & Quality Tooling

The repository contains configuration for several software-development quality practices.

## PHPUnit

The test directory includes:

- application tests;
- controller test cases;
- table/model test cases; and
- database fixtures.

Run the test suite with:

```bash
composer test
```

or:

```bash
vendor/bin/phpunit
```

---

## CakePHP CodeSniffer

Coding-standard configuration is provided through:

```text
phpcs.xml
```

Run:

```bash
composer cs-check
```

Automatic formatting support is available through:

```bash
composer cs-fix
```

---

## PHPStan

Static analysis is configured at **level 8** through:

```text
phpstan.neon
```

---

## Psalm

Additional PHP static-analysis configuration is included in:

```text
psalm.xml
```

---

## GitHub Actions

The repository contains a CI workflow that supports:

- Composer installation;
- PHPUnit execution;
- PHP CodeSniffer; and
- PHPStan static analysis.

---

## Dependabot

Dependabot configuration monitors:

- Composer packages; and
- GitHub Actions dependencies.

---

# Information Systems Management Skills Demonstrated

This project is particularly relevant to an **Information Systems Management** portfolio because it demonstrates both technical implementation and information-management concepts.

### Systems Analysis & Design

- Identification of customer and administrator roles
- Separation of customer and management workflows
- Transaction-process design
- MVC application architecture
- Business-rule implementation

### Database Management

- Relational database structure
- Primary and foreign keys
- One-to-many relationships
- ORM associations
- Transactional order and order-item records
- Data validation and integrity

### E-Commerce Information Systems

- Product catalogue
- Category navigation
- Shopping cart
- Checkout
- Payment-method recording
- Order processing
- Customer order history
- Receipt generation

### Management Information Systems

- Operational KPI dashboard
- Revenue reporting
- Order trend analysis
- Category analysis
- Product sales ranking
- Recent transaction monitoring
- Administrative search

### User Experience & Interface Design

- Separate customer and administrator layouts
- Responsive web styling
- Visual product browsing
- Live search
- Interactive cart
- Image preview
- Featured slider
- Status badges
- Dashboard charts

### Information Security

- Password hashing
- Session-based authentication
- Role-based access handling
- CSRF middleware
- Input validation
- Output escaping
- HTTP method restrictions

### Software Project Practices

- Git repository structure
- Composer dependency management
- Automated test configuration
- Static-analysis tooling
- Coding standards
- Continuous integration
- Dependency monitoring

---

# Project Team

The Farmé Grocery Market System was developed as a university team project.

| Team Member | Project Role |
|---|---|
| **Syazwan Aqim** | System Developer |
| **Nuratiqah Tasnim Binti Eswadi** | Project Coordinator |
| **Nur Fatin Alyaa Binti Mohd Zamri** | Database Developer |
| **Nur Anis Sabrina Binti Manhairi** | Documentation & Testing |

---

<div align="center">

### Farmé Grocery Market System

**Fresh groceries, customer convenience, and store-management information in one integrated platform.**

Built as an **Information Systems Management student portfolio project** using CakePHP, PHP, MySQL, JavaScript, and CSS.

</div>
