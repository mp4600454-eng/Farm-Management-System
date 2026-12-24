# Farm Management System

A web-based Farm Management System developed using PHP and MySQL.

## Technologies Used
- PHP
- MySQL
- HTML
- CSS
- JavaScript
- Bootstrap
- XAMPP

## Main Features

### Customer
- Customer signup and login
- View available agricultural products
- Place product orders
- Track order status
- View order history
- View profile

### Farmer
- Farmer signup and login
- Manage agricultural products
- Add, edit and delete products
- Manage farmer registration details
- View customer orders
- Update order status

### Admin
- Admin login
- Admin dashboard
- Manage farmers and products
- View all orders
- Update order status
- View system records

## Installation

1. Install XAMPP.
2. Copy the `farm-management-php` folder into `C:\xampp\htdocs`.
3. Start Apache and MySQL from XAMPP.
4. Create a MySQL database named `farmers`.
5. Import `farm-management-php/database/schema.sql` using phpMyAdmin.
6. Copy `farm-management-php/includes/db.example.php` to `farm-management-php/includes/db.php`.
7. Update the database username and password in `farm-management-php/includes/db.php`.
8. Open http://localhost/farm-management-php/ in your browser.

## Security

- Actual database credentials are not included in this repository.
- Configure your own local database connection.
- Passwords are handled using PHP password hashing.

## Project Type
B.Tech DBMS Mini Project

## Project Structure

```text
Farm-Management-System/
+-- farm-management-php/
    +-- assets/
    ¦   +-- css/
    ¦   +-- js/
    ¦   +-- images/
    ¦   +-- vendor/
    +-- crops/
    +-- database/
    ¦   +-- schema.sql
    +-- farmers/
    +-- images/
    ¦   +-- bg.jpg
    +-- includes/
    ¦   +-- db.example.php
    +-- products/
    +-- reports/
    +-- index.php
    +-- login.php
    +-- signup.php
    +-- register.php
    +-- admin_dashboard.php
    +-- farmer_dashboard.php
    +-- customer_dashboard.php
```
