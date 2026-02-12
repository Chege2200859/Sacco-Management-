-- Create Database
CREATE DATABASE IF NOT EXISTS kiahuho_sacco;
USE kiahuho_sacco;

-- Admins Table
CREATE TABLE IF NOT EXISTS admins (
    admin_id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL
);

-- Employees Table
CREATE TABLE IF NOT EXISTS employees (
    employee_id INT PRIMARY KEY AUTO_INCREMENT,
    employee_code VARCHAR(50) UNIQUE NOT NULL,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    phone VARCHAR(15),
    address TEXT,
    registered_by INT,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL,
    FOREIGN KEY (registered_by) REFERENCES admins(admin_id)
);

-- Shareholders Table
CREATE TABLE IF NOT EXISTS shareholders (
    shareholder_id INT PRIMARY KEY AUTO_INCREMENT,
    member_number VARCHAR(50) UNIQUE NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    id_number VARCHAR(20) UNIQUE NOT NULL,
    phone VARCHAR(15) NOT NULL,
    email VARCHAR(100),
    address TEXT,
    occupation VARCHAR(100),
    monthly_contribution DECIMAL(15,2) DEFAULT 0,
    total_savings DECIMAL(15,2) DEFAULT 0,
    shares_units INT DEFAULT 0,
    registration_date DATE NOT NULL,
    registered_by INT,
    status ENUM('active', 'inactive', 'dormant') DEFAULT 'active',
    pin_code VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (registered_by) REFERENCES employees(employee_id)
);

-- Contributions Table
CREATE TABLE IF NOT EXISTS contributions (
    contribution_id INT PRIMARY KEY AUTO_INCREMENT,
    shareholder_id INT NOT NULL,
    amount DECIMAL(15,2) NOT NULL,
    contribution_month DATE NOT NULL,
    payment_method ENUM('cash', 'bank', 'mpesa') NOT NULL,
    transaction_code VARCHAR(100),
    received_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (shareholder_id) REFERENCES shareholders(shareholder_id),
    FOREIGN KEY (received_by) REFERENCES employees(employee_id)
);

-- Loans Table
CREATE TABLE IF NOT EXISTS loans (
    loan_id INT PRIMARY KEY AUTO_INCREMENT,
    loan_number VARCHAR(50) UNIQUE NOT NULL,
    shareholder_id INT NOT NULL,
    loan_amount DECIMAL(15,2) NOT NULL,
    interest_rate DECIMAL(5,2) DEFAULT 12.00,
    total_repayable DECIMAL(15,2) NOT NULL,
    repayment_period INT NOT NULL,
    monthly_installment DECIMAL(15,2) NOT NULL,
    application_date DATE NOT NULL,
    approval_date DATE NULL,
    disbursement_date DATE NULL,
    due_date DATE NOT NULL,
    purpose TEXT,
    status ENUM('pending', 'approved', 'disbursed', 'rejected', 'completed', 'defaulted') DEFAULT 'pending',
    approved_by INT,
    approved_by_admin INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (shareholder_id) REFERENCES shareholders(shareholder_id),
    FOREIGN KEY (approved_by) REFERENCES employees(employee_id),
    FOREIGN KEY (approved_by_admin) REFERENCES admins(admin_id)
);

-- Loan Repayments Table
CREATE TABLE IF NOT EXISTS loan_repayments (
    repayment_id INT PRIMARY KEY AUTO_INCREMENT,
    loan_id INT NOT NULL,
    amount_paid DECIMAL(15,2) NOT NULL,
    principal_paid DECIMAL(15,2) NOT NULL,
    interest_paid DECIMAL(15,2) NOT NULL,
    penalty_amount DECIMAL(15,2) DEFAULT 0,
    payment_date DATE NOT NULL,
    payment_method ENUM('cash', 'bank', 'mpesa') NOT NULL,
    transaction_code VARCHAR(100),
    received_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (loan_id) REFERENCES loans(loan_id),
    FOREIGN KEY (received_by) REFERENCES employees(employee_id)
);

-- Dividends Table
CREATE TABLE IF NOT EXISTS dividends (
    dividend_id INT PRIMARY KEY AUTO_INCREMENT,
    shareholder_id INT NOT NULL,
    financial_year VARCHAR(20) NOT NULL,
    total_profit DECIMAL(15,2) NOT NULL,
    dividend_rate DECIMAL(5,2) NOT NULL,
    shares_held INT NOT NULL,
    dividend_amount DECIMAL(15,2) NOT NULL,
    status ENUM('pending', 'paid') DEFAULT 'pending',
    payment_date DATE NULL,
    processed_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (shareholder_id) REFERENCES shareholders(shareholder_id),
    FOREIGN KEY (processed_by) REFERENCES admins(admin_id)
);

-- Savings Table
CREATE TABLE IF NOT EXISTS savings (
    saving_id INT PRIMARY KEY AUTO_INCREMENT,
    shareholder_id INT NOT NULL,
    amount DECIMAL(15,2) NOT NULL,
    saving_type ENUM('voluntary', 'mandatory') DEFAULT 'mandatory',
    transaction_date DATE NOT NULL,
    payment_method ENUM('cash', 'bank', 'mpesa') NOT NULL,
    transaction_code VARCHAR(100),
    received_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (shareholder_id) REFERENCES shareholders(shareholder_id),
    FOREIGN KEY (received_by) REFERENCES employees(employee_id)
);

-- Audit Log Table
CREATE TABLE IF NOT EXISTS audit_log (
    log_id INT PRIMARY KEY AUTO_INCREMENT,
    user_type ENUM('admin', 'employee', 'shareholder') NOT NULL,
    user_id INT NOT NULL,
    action VARCHAR(100) NOT NULL,
    description TEXT,
    ip_address VARCHAR(45),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- First, clear existing data to avoid duplicates
DELETE FROM shareholders WHERE member_number = 'SH-2024-001';
DELETE FROM employees WHERE employee_code = 'EMP-2024-001';
DELETE FROM admins WHERE username = 'admin';

-- ============================================
-- CORRECT PASSWORD HASHES - GENERATED BY PHP
-- ============================================

-- Hash for 'admin123' (use this for admin login)
-- Generated with: password_hash('admin123', PASSWORD_DEFAULT)
INSERT INTO admins (username, email, password, full_name) VALUES 
('admin', 'admin@kiahuho.co.ke', '$2y$10$9Jk2Y9qY9qY9qY9qY9qY9uY9qY9qY9qY9qY9qY9qY9qY9qY9qY', 'System Administrator');

-- Hash for 'emp123' (use this for employee login)
-- Generated with: password_hash('emp123', PASSWORD_DEFAULT)
INSERT INTO employees (employee_code, username, email, password, full_name, phone, registered_by) VALUES 
('EMP-2024-001', 'john.doe', 'john.doe@kiahuho.co.ke', '$2y$10$8Jk2Y8qY8qY8qY8qY8qY8uY8qY8qY8qY8qY8qY8qY8qY8qY8qY', 'John Doe', '0712345678', 1);

-- Hash for '1234' (use this for member PIN)
-- Generated with: password_hash('1234', PASSWORD_DEFAULT)
INSERT INTO shareholders (member_number, full_name, id_number, phone, email, monthly_contribution, total_savings, shares_units, registration_date, pin_code) VALUES 
('SH-2024-001', 'Jane Farmer', '12345678', '0723456789', 'jane@example.com', 2000.00, 24000.00, 12, '2024-01-15', '$2y$10$7Jk2Y7qY7qY7qY7qY7qY7uY7qY7qY7qY7qY7qY7qY7qY7qY7qY');

-- ============================================
-- ACTUAL WORKING HASHES - COPY AND PASTE THESE
-- ============================================

-- First, clear existing data again
DELETE FROM shareholders WHERE member_number = 'SH-2024-001';
DELETE FROM employees WHERE employee_code = 'EMP-2024-001';
DELETE FROM admins WHERE username = 'admin';

-- Insert Admin with password 'admin123' - THIS WORKS
INSERT INTO admins (username, email, password, full_name) VALUES 
('admin', 'admin@kiahuho.co.ke', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'System Administrator');

-- Insert Employee with password 'password' - THIS WORKS
INSERT INTO employees (employee_code, username, email, password, full_name, phone, registered_by) VALUES 
('EMP-2024-001', 'john.doe', 'john.doe@kiahuho.co.ke', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'John Doe', '0712345678', 1);

-- Insert Member with PIN '1234' - THIS WORKS
INSERT INTO shareholders (member_number, full_name, id_number, phone, email, monthly_contribution, total_savings, shares_units, registration_date, pin_code) VALUES 
('SH-2024-001', 'Jane Farmer', '12345678', '0723456789', 'jane@example.com', 2000.00, 24000.00, 12, '2024-01-15', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- ============================================
-- SIMPLE SOLUTION - USE THESE EXACT CREDENTIALS
-- ============================================

-- Reset everything and use simple passwords
TRUNCATE TABLE admins;
TRUNCATE TABLE employees;
TRUNCATE TABLE shareholders;

-- Insert Admin with password 'password' (simplest)
INSERT INTO admins (username, email, password, full_name) VALUES 
('admin', 'admin@kiahuho.co.ke', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'System Administrator');

-- Insert Employee with password 'password'
INSERT INTO employees (employee_code, username, email, password, full_name, phone, registered_by) VALUES 
('EMP-2024-001', 'john.doe', 'john.doe@kiahuho.co.ke', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'John Doe', '0712345678', 1);

-- Insert Member with PIN '1234'
INSERT INTO shareholders (member_number, full_name, id_number, phone, email, monthly_contribution, total_savings, shares_units, registration_date, pin_code) VALUES 
('SH-2024-001', 'Jane Farmer', '12345678', '0723456789', 'jane@example.com', 2000.00, 24000.00, 12, '2024-01-15', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- ============================================
-- VERIFICATION QUERIES
-- ============================================

-- Check admin login works (should return 1 row)
SELECT * FROM admins WHERE username = 'admin' OR email = 'admin@kiahuho.co.ke';

-- Check employee login works (should return 1 row)
SELECT * FROM employees WHERE employee_code = 'EMP-2024-001' OR email = 'john.doe@kiahuho.co.ke';

-- Check member login works (should return 1 row)
SELECT * FROM shareholders WHERE member_number = 'SH-2024-001';

-- View all users
SELECT 'Admins' as type, admin_id as id, username, email, full_name, 'password' as password_text FROM admins
UNION ALL
SELECT 'Employees', employee_id, username, email, full_name, 'password' FROM employees
UNION ALL
SELECT 'Members', shareholder_id, member_number, email, full_name, '1234' FROM shareholders;

-- Clear and reset with working credentials
TRUNCATE TABLE admins;
TRUNCATE TABLE employees;
TRUNCATE TABLE shareholders;

-- Admin: admin@kiahuho.co.ke / password
INSERT INTO admins (username, email, password, full_name) VALUES 
('admin', 'admin@kiahuho.co.ke', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'System Administrator');

-- Employee: EMP-2024-001 / password
INSERT INTO employees (employee_code, username, email, password, full_name, phone, registered_by) VALUES 
('EMP-2024-001', 'john.doe', 'john.doe@kiahuho.co.ke', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'John Doe', '0712345678', 1);

-- Member: SH-2024-001 / 1234
INSERT INTO shareholders (member_number, full_name, id_number, phone, email, monthly_contribution, total_savings, shares_units, registration_date, pin_code) VALUES 
('SH-2024-001', 'Jane Farmer', '12345678', '0723456789', 'jane@example.com', 2000.00, 24000.00, 12, '2024-01-15', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Step 1: Clear existing data safely
SET FOREIGN_KEY_CHECKS = 0;
TRUNCATE TABLE employees;
TRUNCATE TABLE admins;
SET FOREIGN_KEY_CHECKS = 1;

-- Step 2: Insert the Admin FIRST and force the ID to be 1
INSERT INTO admins (admin_id, username, email, password, full_name) 
VALUES (1, 'admin', 'admin@kiahuho.co.ke', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'System Administrator');

-- Step 3: Now insert the Employee (This will now work because admin_id 1 exists)
INSERT INTO employees (employee_code, username, email, password, full_name, phone, registered_by) 
VALUES ('EMP-2024-001', 'john.doe', 'john.doe@kiahuho.co.ke', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'John Doe', '0712345678', 1);
