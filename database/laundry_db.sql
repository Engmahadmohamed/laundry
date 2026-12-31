-- Laundry Management System - database file
-- Import this file in phpMyAdmin (Import tab). It creates the database itself.

CREATE DATABASE IF NOT EXISTS laundry_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE laundry_db;

-- 1. People who can log in to the dashboard
CREATE TABLE users (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    first_name      VARCHAR(50)  NOT NULL,
    last_name       VARCHAR(50)  NOT NULL,
    sex             ENUM('Male','Female') NOT NULL,
    username        VARCHAR(30)  NOT NULL UNIQUE,
    password        VARCHAR(255) NOT NULL,              -- hashed, never plain text
    phone           VARCHAR(20)  NOT NULL,
    email           VARCHAR(100) NOT NULL UNIQUE,
    picture         VARCHAR(100) NOT NULL DEFAULT '',   -- file name inside /uploads
    user_type       ENUM('Admin','Staff') NOT NULL DEFAULT 'Staff',
    status          ENUM('Active','Not Active') NOT NULL DEFAULT 'Not Active',
    reset_requested TINYINT(1)   NOT NULL DEFAULT 0,    -- 1 = user forgot the password
    created_at      TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2. Laundry customers
CREATE TABLE customers (
    id      INT AUTO_INCREMENT PRIMARY KEY,
    name    VARCHAR(100) NOT NULL,
    phone   VARCHAR(20)  NOT NULL,
    address VARCHAR(150) NOT NULL DEFAULT ''
) ENGINE=InnoDB;

-- 3. Services and their prices
CREATE TABLE services (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(60)  NOT NULL,
    description VARCHAR(200) NOT NULL DEFAULT '',
    price       DECIMAL(8,2) NOT NULL,
    unit        ENUM('kg','piece') NOT NULL DEFAULT 'kg'
) ENGINE=InnoDB;

-- 4. Orders: one customer + one service
CREATE TABLE orders (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    service_id  INT NOT NULL,
    quantity    DECIMAL(8,2)  NOT NULL,
    unit_price  DECIMAL(8,2)  NOT NULL,                 -- price on the day of the order
    total       DECIMAL(12,2) NOT NULL,                 -- quantity x unit_price
    order_date  DATE NOT NULL,
    pickup_date DATE NOT NULL,
    status      ENUM('Received','Washing','Ready','Delivered') NOT NULL DEFAULT 'Received',
    payment     ENUM('Unpaid','Paid') NOT NULL DEFAULT 'Unpaid',
    collected_date DATE NULL,                           -- the day the customer took the clothes
    FOREIGN KEY (customer_id) REFERENCES customers(id),
    FOREIGN KEY (service_id)  REFERENCES services(id)
) ENGINE=InnoDB;

-- 5. General system information (only one row)
CREATE TABLE settings (
    id        INT PRIMARY KEY,
    site_name VARCHAR(60)  NOT NULL,
    tagline   VARCHAR(150) NOT NULL,
    welcome   VARCHAR(500) NOT NULL,
    footer    VARCHAR(150) NOT NULL
) ENGINE=InnoDB;

-- ---------------- Sample data ----------------

-- admin / Admin@123     staff / Staff@123
INSERT INTO users (first_name, last_name, sex, username, password, phone, email, user_type, status) VALUES
('System', 'Admin', 'Male',   'admin', '$2y$10$IU6dCb/o8RXVfDUjtCWRH.svDaAPcqVbgAvTlSM/LP6YtJiY.j72W', '610000001', 'admin@example.com', 'Admin', 'Active'),
('Sample', 'Staff', 'Female', 'staff', '$2y$10$txL7EklMXVhKZXOgfCxAbONL8W2bVfncjdFTKrK5/1zQwJuZ27i7a', '610000002', 'staff@example.com', 'Staff', 'Active');

INSERT INTO customers (name, phone, address) VALUES
('Ahmed Ali',    '610000011', 'Hodan'),
('Fadumo Hassan', '610000012', 'Wadajir'),
('Yusuf Omar',   '610000013', 'Hamar Weyne');

INSERT INTO services (name, description, price, unit) VALUES
('Wash and fold', 'Everyday clothes washed, dried and folded.', 1.50, 'kg'),
('Wash and iron', 'Clothes washed, dried and ironed.', 2.50, 'kg'),
('Dry cleaning',  'For suits, dresses and delicate fabric.', 5.00, 'piece'),
('Blankets',      'Blankets and heavy bedding.', 4.00, 'piece');

INSERT INTO orders (customer_id, service_id, quantity, unit_price, total, order_date, pickup_date, status, payment, collected_date) VALUES
(1, 1, 6, 1.50,  9.00, DATE_SUB(CURDATE(), INTERVAL 3 DAY), DATE_SUB(CURDATE(), INTERVAL 1 DAY), 'Delivered', 'Paid', DATE_SUB(CURDATE(), INTERVAL 1 DAY)),
(2, 3, 2, 5.00, 10.00, DATE_SUB(CURDATE(), INTERVAL 1 DAY), CURDATE(), 'Ready', 'Paid', NULL),
(3, 2, 4, 2.50, 10.00, CURDATE(), DATE_ADD(CURDATE(), INTERVAL 2 DAY), 'Washing', 'Unpaid', NULL);

INSERT INTO settings VALUES
(1, 'Laundry Management System', 'Clean clothes, ready on time', 'We wash, dry, iron and fold your clothes. Bring them to our shop and collect them on the pickup date.', 'Laundry Management System - CA23s PHP and MySQL project');
