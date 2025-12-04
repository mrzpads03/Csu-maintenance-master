-- =====================================================
--  CSU MAINTENANCE MANAGEMENT SYSTEM - FULL DATABASE
-- =====================================================

DROP DATABASE IF EXISTS csu_maintenance;
CREATE DATABASE csu_maintenance CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE csu_maintenance;

-- =====================================================
-- USERS TABLE
-- =====================================================

DROP TABLE IF EXISTS users;
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  username VARCHAR(120) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','lead_maintenance','technician') NOT NULL,
  phone VARCHAR(40) DEFAULT NULL,
  skills VARCHAR(255) DEFAULT NULL,
  assigned_building VARCHAR(120) DEFAULT NULL,
  assigned_floor VARCHAR(40) DEFAULT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

ALTER TABLE users AUTO_INCREMENT = 1001;

INSERT INTO users (name, username, password, role, skills) VALUES
('Bob Admin', 'bobadmin', MD5('password'), 'admin', 'System Administration'),
('Lead Maintenance', 'leadmaint', MD5('password'), 'lead_maintenance', 'Supervision'),
('Charlie Technician', 'charlietech', MD5('password'), 'technician', 'Electrical'),
('David Technician', 'davidtech', MD5('password'), 'technician', 'HVAC'),
('Eve Technician', 'evetech', MD5('password'), 'technician', 'Electronics');

-- =====================================================
-- ROOMS TABLE (BUILDING A & B ONLY, FLOORS 1–4)
-- =====================================================

DROP TABLE IF EXISTS rooms;
CREATE TABLE rooms (
    id INT AUTO_INCREMENT PRIMARY KEY,
    building VARCHAR(120) NOT NULL,
    floor VARCHAR(40) NOT NULL,
    room_name VARCHAR(120) NOT NULL,
    purpose VARCHAR(255)
);

TRUNCATE TABLE rooms;

INSERT INTO rooms (building, floor, room_name, purpose) VALUES
-- 1ST FLOOR
('Building A', '1st', 'Classroom 101', 'Lecture Room'),
('Building B', '1st', 'Classroom 102', 'Lecture Room'),

-- 2ND FLOOR
('Building A', '2nd', 'Classroom 201', 'Lecture Room'),
('Building B', '2nd', 'Classroom 202', 'Lecture Room'),

-- 3RD FLOOR
('Building A', '3rd', 'Classroom 301', 'Lecture Room'),
('Building B', '3rd', 'Classroom 302', 'Lecture Room'),

-- 4TH FLOOR
('Building A', '4th', 'Library', 'Reading Area'),
('Building B', '4th', 'Room 401', 'Lecture Room');

-- =====================================================
-- EQUIPMENTS TABLE
-- =====================================================

DROP TABLE IF EXISTS equipments;
CREATE TABLE equipments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    room_id INT NOT NULL,
    name VARCHAR(150) NOT NULL,
    qty INT DEFAULT 1,
    category VARCHAR(100),
    FOREIGN KEY (room_id) REFERENCES rooms(id) ON DELETE CASCADE
);

TRUNCATE TABLE equipments;

-- ROOM ID REFERENCE:
-- 1 = Classroom 101
-- 2 = Classroom 102
-- 3 = Classroom 201
-- 4 = Classroom 202
-- 5 = Classroom 301
-- 6 = Classroom 302
-- 7 = Library
-- 8 = Room 401

-- =====================================================
-- CLASSROOM EQUIPMENT TEMPLATE
-- =====================================================

-- Classroom 101
INSERT INTO equipments (room_id, name, qty, category) VALUES
(1, 'Air Conditioner', 1, 'HVAC'),
(1, 'LED Television', 1, 'A/V'),
(1, 'Ceiling Fan', 2, 'Appliance'),
(1, 'LED Light Bulb', 10, 'Electrical'),
(1, 'Whiteboard', 1, 'Furniture'),
(1, 'Student Armchair', 40, 'Furniture'),
(1, 'Teacher Desk', 1, 'Furniture'),
(1, 'Teacher Chair', 1, 'Furniture');

-- Classroom 102
INSERT INTO equipments (room_id, name, qty, category) VALUES
(2, 'Air Conditioner', 1, 'HVAC'),
(2, 'LED Television', 1, 'A/V'),
(2, 'Ceiling Fan', 2, 'Appliance'),
(2, 'LED Light Bulb', 10, 'Electrical'),
(2, 'Whiteboard', 1, 'Furniture'),
(2, 'Student Armchair', 40, 'Furniture'),
(2, 'Teacher Desk', 1, 'Furniture'),
(2, 'Teacher Chair', 1, 'Furniture');

-- Classroom 201
INSERT INTO equipments (room_id, name, qty, category) VALUES
(3, 'Air Conditioner', 1, 'HVAC'),
(3, 'LED Television', 1, 'A/V'),
(3, 'Ceiling Fan', 2, 'Appliance'),
(3, 'LED Light Bulb', 10, 'Electrical'),
(3, 'Whiteboard', 1, 'Furniture'),
(3, 'Student Armchair', 40, 'Furniture'),
(3, 'Teacher Desk', 1, 'Furniture'),
(3, 'Teacher Chair', 1, 'Furniture');

-- Classroom 202
INSERT INTO equipments (room_id, name, qty, category) VALUES
(4, 'Air Conditioner', 1, 'HVAC'),
(4, 'LED Television', 1, 'A/V'),
(4, 'Ceiling Fan', 2, 'Appliance'),
(4, 'LED Light Bulb', 10, 'Electrical'),
(4, 'Whiteboard', 1, 'Furniture'),
(4, 'Student Armchair', 40, 'Furniture'),
(4, 'Teacher Desk', 1, 'Furniture'),
(4, 'Teacher Chair', 1, 'Furniture');

-- Classroom 301
INSERT INTO equipments (room_id, name, qty, category) VALUES
(5, 'Air Conditioner', 1, 'HVAC'),
(5, 'LED Television', 1, 'A/V'),
(5, 'Ceiling Fan', 2, 'Appliance'),
(5, 'LED Light Bulb', 10, 'Electrical'),
(5, 'Whiteboard', 1, 'Furniture'),
(5, 'Student Armchair', 40, 'Furniture'),
(5, 'Teacher Desk', 1, 'Furniture'),
(5, 'Teacher Chair', 1, 'Furniture');

-- Classroom 302
INSERT INTO equipments (room_id, name, qty, category) VALUES
(6, 'Air Conditioner', 1, 'HVAC'),
(6, 'LED Television', 1, 'A/V'),
(6, 'Ceiling Fan', 2, 'Appliance'),
(6, 'LED Light Bulb', 10, 'Electrical'),
(6, 'Whiteboard', 1, 'Furniture'),
(6, 'Student Armchair', 40, 'Furniture'),
(6, 'Teacher Desk', 1, 'Furniture'),
(6, 'Teacher Chair', 1, 'Furniture');

-- =====================================================
-- LIBRARY (UNIQUE EQUIPMENT)
-- =====================================================

INSERT INTO equipments (room_id, name, qty, category) VALUES
(7, 'Bookshelf', 20, 'Furniture'),
(7, 'Computer', 10, 'IT'),
(7, 'Study Table', 15, 'Furniture'),
(7, 'Reading Chair', 30, 'Furniture'),
(7, 'LED Light Bulb', 15, 'Electrical'),
(7, 'Ceiling Fan', 4, 'Appliance');

-- =====================================================
-- ROOM 401
-- =====================================================

INSERT INTO equipments (room_id, name, qty, category) VALUES
(8, 'Air Conditioner', 1, 'HVAC'),
(8, 'LED Television', 1, 'A/V'),
(8, 'Ceiling Fan', 2, 'Appliance'),
(8, 'LED Light Bulb', 10, 'Electrical'),
(8, 'Whiteboard', 1, 'Furniture'),
(8, 'Student Armchair', 40, 'Furniture'),
(8, 'Teacher Desk', 1, 'Furniture'),
(8, 'Teacher Chair', 1, 'Furniture');

-- =====================================================
-- TASKS TABLE
-- =====================================================

DROP TABLE IF EXISTS tasks;
CREATE TABLE tasks (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  description TEXT,
  category ENUM('Maintenance','Technician') DEFAULT 'Maintenance',
  building VARCHAR(120),
  floor VARCHAR(40),
  room VARCHAR(80),
  asset VARCHAR(120),
  assigned_to INT DEFAULT NULL,
  assigned_by INT DEFAULT NULL,
  status ENUM('Pending','In Progress','Needs Verification','Verified') DEFAULT 'Pending',
  details TEXT,
  started_date DATE DEFAULT NULL,
  completed_date DATE DEFAULT NULL,
  verification_notes TEXT,
  verified_by INT DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (assigned_to) REFERENCES users(id),
  FOREIGN KEY (assigned_by) REFERENCES users(id),
  FOREIGN KEY (verified_by) REFERENCES users(id)
);

-- =====================================================
-- TASK REPORTS TABLE
-- =====================================================

DROP TABLE IF EXISTS task_reports;
CREATE TABLE task_reports (
  id INT AUTO_INCREMENT PRIMARY KEY,
  task_id INT NOT NULL,
  user_id INT NOT NULL,
  report_text TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  verification_notes TEXT NULL,
  verified_at TIMESTAMP NULL,

  FOREIGN KEY (task_id) REFERENCES tasks(id) ON DELETE CASCADE,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
