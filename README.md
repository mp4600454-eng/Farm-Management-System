# Farm Management System

A web-based Farm Management System developed using PHP and MySQL to support farmer management, agricultural product listing, and customer order processing.

## Project Overview

The Farm Management System provides a centralized web application for managing agricultural products and interactions between farmers and customers.

The application supports three user roles: Admin, Farmer, and Customer. Each role has its own dashboard and role-specific navigation.

## Project Objectives

- Provide a digital platform for agricultural product management.
- Enable farmers to list and manage agricultural products.
- Allow customers to browse products and place orders.
- Support order tracking and status management.
- Maintain farmer registration details and activity records.
- Organize application data using a MySQL database.

## Technologies Used

| Technology | Purpose |
|---|---|
| PHP | Server-side application logic |
| MySQL | Relational database management |
| HTML5 | Web page structure |
| CSS3 | Styling and layout |
| JavaScript | Client-side interactions |
| Bootstrap | Responsive UI components |
| jQuery | JavaScript utilities |
| XAMPP | Local development environment |

## System Architecture

The application follows a PHP-based web architecture.

1. Users access the application through a web browser.
2. PHP handles requests, authentication, and application logic.
3. MySQL stores user, farmer, product, and order information.
4. Role-based navigation provides different interfaces for Admin, Farmer, and Customer.

## User Roles and Modules

### Admin

- Access the admin dashboard.
- Manage farmer registration details.
- Manage farming categories.
- View and manage agricultural products.
- View customer orders.
- Update order statuses.
- View system activity records.

### Farmer

- Access the farmer dashboard.
- Manage farming and registration details.
- Add, edit, and delete agricultural products.
- View customer orders.
- Update order statuses.
- View available system records.

### Customer

- Access the customer dashboard.
- Browse agricultural products.
- Place product orders.
- View personal orders and order history.
- Track order status.
- Manage profile information.

## Main Functionalities

### Authentication and Session Management
- User signup and login.
- Password hashing during signup using PHP `password_hash()`.
- Password verification using `password_verify()`.
- Session-based user state management.
- Role-based dashboard redirection.

### Product Management
- Add agricultural products.
- Edit product information.
- Delete products.
- Display available products.

### Order Management
- Place customer orders.
- Store customer and product details.
- Maintain order quantity and total price.
- Track order status: Pending, Accepted, Delivered, and Cancelled.

### Farmer Registration and Activity Tracking
- Store farmer registration information.
- Maintain farming category information.
- Record farmer insertion, updation, and deletion activities using MySQL triggers.

## Database Design

Database name: `farmers`

The project uses six main tables.

| Table | Description |
|---|---|
| `user` | Stores user accounts, email, password hash, and role |
| `farming` | Stores farming categories |
| `addagroproducts` | Stores agricultural product details |
| `register` | Stores farmer registration information |
| `trig` | Stores farmer activity records |
| `orders` | Stores customer order and status information |

### Database Triggers

Three triggers are defined on the `register` table:

- `insertion` – Records farmer insertion.
- `updation` – Records farmer updates.
- `deletion` – Records farmer deletion.

These triggers insert activity details into the `trig` table.

## Project Structure

```text
Farm-Management-System/
└── farm-management-php/
    ├── assets/
    │   ├── css/
    │   ├── images/
    │   ├── js/
    │   └── vendor/
    ├── crops/
    ├── database/
    │   └── schema.sql
    ├── farmers/
    ├── images/
    │   └── bg.jpg
    ├── includes/
    │   └── db.example.php
    ├── products/
    ├── reports/
    ├── about.php
    ├── add_product.php
    ├── admin_dashboard.php
    ├── admin_orders.php
    ├── customer_dashboard.php
    ├── farmer_dashboard.php
    ├── farmer_orders.php
    ├── login.php
    ├── logout.php
    ├── my_orders.php
    ├── place_order.php
    ├── products.php
    ├── profile.php
    ├── register.php
    ├── signup.php
    └── update_order_status.php
```

The application also contains supporting PHP content files and operations for managing farmers, products, orders, and records.

## Installation and Setup

### Prerequisites

- Windows
- XAMPP
- PHP
- MySQL
- Web browser

### Steps

1. Install and open XAMPP.
2. Start Apache and MySQL.
3. Clone or download this repository.
4. Copy the `farm-management-php` folder into `C:\xampp\htdocs`.
5. Open phpMyAdmin at `http://localhost/phpmyadmin`.
6. Import `farm-management-php/database/schema.sql`.
7. Copy `includes/db.example.php` to `includes/db.php`.
8. Configure your local MySQL username and password in `includes/db.php`.
9. Open the application in your browser:

   `http://localhost/farm-management-php/`

## Security Considerations

- Database credentials are maintained in a local configuration file.
- The actual `db.php` configuration file is excluded from version control.
- Passwords are hashed using PHP's password hashing functionality.
- Login uses prepared statements for the user lookup.
- Session IDs are regenerated after successful login.

## Application Screenshots

### Home Page
![Home Page](screenshots/home.webp)

### Sign Up Page
![Sign Up Page](screenshots/signup.webp)

### Farmer Dashboard
![Farmer Dashboard](screenshots/farmer-dashboard.webp)

### Customer Dashboard
![Customer Dashboard](screenshots/customer-dashboard.webp)

### Admin Dashboard
![Admin Dashboard](screenshots/admin-dashboard.webp)

## Project Information

**Project:** Farm Management System  
**Category:** B.Tech DBMS Mini Project  
**Backend:** PHP  
**Database:** MySQL  
**Development Environment:** XAMPP

