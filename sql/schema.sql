-- =====================================================================
-- Campus Hub Database Schema (Section 20 & Capstone Section 21)
-- =====================================================================

CREATE DATABASE IF NOT EXISTS campushub CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE campushub;

-- 1. Users Table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    enrollment VARCHAR(20) NOT NULL UNIQUE,
    branch VARCHAR(10) NOT NULL,
    semester TINYINT NOT NULL,
    role ENUM('student', 'faculty', 'admin') NOT NULL DEFAULT 'student',
    password_hash VARCHAR(255) NOT NULL,
    attendance TINYINT NOT NULL DEFAULT 78,
    backlogs TINYINT NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2. Marks Table
CREATE TABLE IF NOT EXISTS marks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    subject VARCHAR(100) NOT NULL,
    marks INT NOT NULL,
    max_marks INT NOT NULL DEFAULT 100,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 3. Documents Table
CREATE TABLE IF NOT EXISTS documents (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    original_name VARCHAR(255) NOT NULL,
    stored_name VARCHAR(64) NOT NULL,
    file_size INT NOT NULL DEFAULT 0,
    file_type VARCHAR(50) NOT NULL DEFAULT '',
    uploaded_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 4. Password Resets Table (Exercise 20.5)
CREATE TABLE IF NOT EXISTS password_resets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    token_hash VARCHAR(64) NOT NULL,
    expires_at DATETIME NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 5. Notices Table (Section 9, 11, 13, 21)
CREATE TABLE IF NOT EXISTS notices (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    body TEXT NOT NULL,
    posted_by VARCHAR(100) NOT NULL DEFAULT 'Administration',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Application Database User Setup
-- ---------------------------------------------------------------------
-- Execute these in phpMyAdmin or MySQL console:
CREATE USER IF NOT EXISTS 'campushub_app'@'localhost' IDENTIFIED BY 'ChangeThis#2026';
GRANT SELECT, INSERT, UPDATE, DELETE ON campushub.* TO 'campushub_app'@'localhost';
FLUSH PRIVILEGES;

-- ---------------------------------------------------------------------
-- Seed Demo Accounts (Passwords hashed with PASSWORD_DEFAULT / BCRYPT)
-- ---------------------------------------------------------------------
-- Default Passwords:
-- Student: asha@campus.edu  / Student@123
-- Faculty: faculty@campus.edu / Faculty@123
-- Admin:   admin@campus.edu   / Admin@123

INSERT INTO users (id, name, email, enrollment, branch, semester, role, password_hash, attendance, backlogs)
VALUES 
(1, 'Asha Verma', 'asha@campus.edu', 'CH2201042', 'CSE', 5, 'student', '$2y$12$gf9BLJsfZ69in/ppg6NWMOVhBbiB08vp2JpS7em0IVBqbmFTGI2im', 76, 0),
(2, 'Prof. Ramesh Sharma', 'faculty@campus.edu', 'FC2021001', 'CSE', 1, 'faculty', '$2y$12$05hMlWeoljvsq7QMWaioB.jVnHN1HPyPNRL5DoaogUra7EE5YAHK6', 100, 0),
(3, 'System Administrator', 'admin@campus.edu', 'AD2020001', 'CSE', 1, 'admin', '$2y$12$Zpy/h6CbrEncDrP4mbNMjOF0xcpds7BohWT2V2JuNlO4/oZw0lPga', 100, 0)
ON DUPLICATE KEY UPDATE name=VALUES(name);

-- Demo Marks for Asha Verma
INSERT INTO marks (user_id, subject, marks, max_marks) VALUES
(1, 'Database Management Systems (DBMS)', 78, 100),
(1, 'Operating Systems (OS)', 85, 100),
(1, 'Computer Networks (CN)', 69, 100),
(1, 'Software Engineering (SE)', 91, 100);

-- Demo Notices
INSERT INTO notices (title, body, posted_by, created_at) VALUES
('Mid-term Examination Timetable', 'Exams commence on Monday next week. Please carry your student ID card.', 'Dean Academics', '2026-11-01 10:00:00'),
('Campus Placement Drive - TechCorp', 'Registrations are open for 5th semester students with CGPA >= 6.0 and no active backlogs.', 'Training & Placement Cell', '2026-11-03 14:30:00'),
('Document Verification Notice', 'All enrolled students must upload verified copies of marksheets and ID proofs to Campus Hub.', 'Registrar Office', '2026-11-05 09:15:00'),
('Annual Cultural Fest Auditions', 'Auditions for drama, music, and dance clubs will begin this Friday in the Main Auditorium.', 'Student Council', '2026-11-08 16:00:00');
