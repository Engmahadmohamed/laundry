# Laundry Management System

Web Application Dev - PHP & MySQL.
Jamhuriya University of Science & Technology
Class: CA236
Group: 5

## Project description

A small system for a laundry shop. Staff record customers and orders, follow each order
(Received, Washing, Ready, Delivered) and see which orders are paid. The admin also manages
services, users and the system settings. All data is read from the database.
we used Claude Ai for workflow only .

It is built with PHP, MySQL, HTML and one CSS file. It does not use a framework or JavaScript.

## Group members
##Name:                                 ##ID:
1: Dahir Hussein Hassan       		C1230264
2: Mahad Mohamed Abdikarim    		C1230300
3: Abdirahman Ismail Mohamed  		C1230265
4: Abdiwali Ali Hared         		C1230840
1. 
## How to run

1. Copy this folder to `C:\xampp\htdocs\laundry`.
2. Start Apache and MySQL in the XAMPP Control Panel.
3. Open http://localhost/phpmyadmin, click Import, and choose `database/laundry_db.sql`.
4. Open http://localhost/laundry

| User type | Username | Password  |
|-----------|----------|-----------|
| Admin     | admin    | Admin@123 |
| Staff     | staff    | Staff@123 |

These accounts, customers and orders are sample data.

## Where each requirement is

| Requirement | File |
|---|---|
| 1. Home page | `index.php` |
| 2. External style sheet | `css/style.css` |
| 3. Database connection | `config/connection.php` |
| 4. User registration | `register.php`, `includes/user_fields.php`, `includes/user_functions.php` |
| 5. Dashboard: insert, update, delete | `dashboard/` |
| 6. Login, remember me, forgot password | `login.php`, `forgot_password.php` |
| 7. Logout | `logout.php`, `end_session()` in `includes/functions.php` |
| 8. Session expires after 5 minutes | `includes/auth.php`, `session_expired.php` |

## Database tables

`users`, `customers`, `services`, `orders`, `settings`

Each order belongs to one customer and one service (foreign keys).
