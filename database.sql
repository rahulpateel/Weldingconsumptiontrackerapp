-- ============================================================
-- Welding Rod Consumption Tracker
-- Database Schema
-- ============================================================

CREATE DATABASE IF NOT EXISTS welding_tracker CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE welding_tracker;

-- Roles
CREATE TABLE IF NOT EXISTS roles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Users
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role_id INT NOT NULL,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (role_id) REFERENCES roles(id)
);

-- Welding Machines
CREATE TABLE IF NOT EXISTS welding_machines (
    id INT AUTO_INCREMENT PRIMARY KEY,
    number VARCHAR(50) NOT NULL,
    name VARCHAR(100) NOT NULL,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Shifts
CREATE TABLE IF NOT EXISTS shifts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Welders
CREATE TABLE IF NOT EXISTS welders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    code VARCHAR(50) NOT NULL UNIQUE,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Welding Rod Grades
CREATE TABLE IF NOT EXISTS rod_grades (
    id INT AUTO_INCREMENT PRIMARY KEY,
    grade VARCHAR(100) NOT NULL,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Welding Consumption Records
CREATE TABLE IF NOT EXISTS welding_consumption (
    id INT AUTO_INCREMENT PRIMARY KEY,
    welder_id INT NOT NULL,
    weld_datetime DATETIME NOT NULL,
    shift_id INT NOT NULL,
    heat_no VARCHAR(100) NOT NULL,
    casting_item_desc TEXT NOT NULL,
    rod_grade_id INT NOT NULL,
    machine_id INT NOT NULL,
    rod_consumption_kg DECIMAL(10,3) NOT NULL,
    created_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (welder_id) REFERENCES welders(id),
    FOREIGN KEY (shift_id) REFERENCES shifts(id),
    FOREIGN KEY (rod_grade_id) REFERENCES rod_grades(id),
    FOREIGN KEY (machine_id) REFERENCES welding_machines(id),
    FOREIGN KEY (created_by) REFERENCES users(id)
);

-- ============================================================
-- Seed Data
-- ============================================================

INSERT INTO roles (name) VALUES ('Admin'), ('Supervisor'), ('Viewer');

-- Default admin user: admin / admin123
INSERT INTO users (username, password, role_id) VALUES
('admin', MD5('admin123'), 1),
('supervisor1', MD5('super123'), 2);

INSERT INTO welding_machines (number, name) VALUES
('WM2121', 'Welder Machine A'),
('WM2122', 'Welder Machine B'),
('WM2123', 'Welder Machine C');

INSERT INTO shifts (name) VALUES
('Morning (6AM-2PM)'),
('Afternoon (2PM-10PM)'),
('Night (10PM-6AM)');

INSERT INTO welders (name, code) VALUES
('Rajesh Kumar', 'WLD001'),
('Suresh Patel', 'WLD002'),
('Mohan Singh', 'WLD003'),
('Ramesh Yadav', 'WLD004');

INSERT INTO rod_grades (grade) VALUES
('E6013'),
('E7018'),
('E308L-16'),
('E316L-16'),
('E7016');
