CREATE DATABASE IF NOT EXISTS electricity_db;
USE electricity_db;

-- Remove old tables first, so this file can be imported again
DROP TABLE IF EXISTS bills;
DROP TABLE IF EXISTS customers;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS pages;
DROP TABLE IF EXISTS settings;

-- 1. People who can log in
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    sex ENUM('male', 'female') NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    picture VARCHAR(100) NOT NULL DEFAULT 'default.svg',
    user_type ENUM('admin', 'user') NOT NULL DEFAULT 'user',
    status ENUM('active', 'not active') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. The meter of each customer
CREATE TABLE customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL UNIQUE,
    meter_no VARCHAR(30) NOT NULL UNIQUE,
    address VARCHAR(150) NOT NULL,
    last_reading INT NOT NULL DEFAULT 0,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- 3. One bill per customer per month
CREATE TABLE bills (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    bill_month INT NOT NULL,
    bill_year INT NOT NULL,
    previous_reading INT NOT NULL,
    current_reading INT NOT NULL,
    units INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    status ENUM('unpaid', 'paid') NOT NULL DEFAULT 'unpaid',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE (customer_id, bill_year, bill_month),
    FOREIGN KEY (customer_id) REFERENCES customers(id)
);

-- 4. Text of the public website
CREATE TABLE pages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    content TEXT NOT NULL,
    place ENUM('menu', 'sidebar') NOT NULL DEFAULT 'menu'
);

-- 5. Website settings (only one row)
CREATE TABLE settings (
    id INT PRIMARY KEY,
    site_name VARCHAR(100) NOT NULL,
    footer_text VARCHAR(200) NOT NULL,
    price DECIMAL(10,2) NOT NULL
);

-- First admin account (username: admin, password: admin123)
INSERT INTO users (first_name, last_name, sex, username, password, phone, email, user_type)
VALUES ('System', 'Admin', 'male', 'admin', PASSWORD('admin123'), '0610000000', 'admin@example.com', 'admin');

INSERT INTO settings (id, site_name, footer_text, price)
VALUES (1, 'Electricity Bill System', 'Electricity Bill System - CA23s, Jamhuriya University', 1.50);

INSERT INTO pages (title, content, place) VALUES
('Home', 'Welcome to the Electricity Bill System.\n\nCustomers can create an account, log in and see their electricity bill for every month. The admin records the meter readings and the system calculates each bill.', 'menu'),
('About', 'This system manages monthly electricity bills. It keeps the customers, their meters, their readings and their bills in one database.', 'menu'),
('Contact', 'To get help with your account or your bill, please visit our office.', 'menu'),
('How is my bill calculated?', 'Units = current reading - previous reading\nTotal = units x price per unit\n\nExample: 1350 - 1200 = 150 units. With a price of 1.50, the total is 225.00.', 'sidebar'),
('How do I see my bills?', '1. Create an account.\n2. The admin adds your meter number.\n3. Log in and open your dashboard.', 'sidebar');
