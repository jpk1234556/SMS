-- Scholarship Management System Database Schema
-- Unified schema containing all necessary tables and relationships

-- Users table (for authentication with role-based access)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'sponsor') NOT NULL,
    sponsor_id INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (sponsor_id) REFERENCES sponsors(id) ON DELETE SET NULL
);

-- Students table
CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id VARCHAR(20) UNIQUE NOT NULL,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    date_of_birth DATE NOT NULL,
    gender ENUM('Male', 'Female', 'Other') NOT NULL,
    email VARCHAR(100),
    phone VARCHAR(20),
    address TEXT,
    enrollment_date DATE NOT NULL,
    status ENUM('Active', 'Inactive', 'Graduated') DEFAULT 'Active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Sponsors table
CREATE TABLE sponsors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sponsor_name VARCHAR(100) NOT NULL,
    contact_person VARCHAR(100),
    email VARCHAR(100),
    phone VARCHAR(20),
    address TEXT,
    sponsorship_amount DECIMAL(10, 2),
    start_date DATE,
    end_date DATE,
    status ENUM('Active', 'Inactive') DEFAULT 'Active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Guardians table
CREATE TABLE guardians (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    relationship ENUM('Father', 'Mother', 'Guardian', 'Other') NOT NULL,
    email VARCHAR(100),
    phone VARCHAR(20),
    address TEXT,
    occupation VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
);

-- Education Progress Tracking table
CREATE TABLE education_progress (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    academic_year VARCHAR(20) NOT NULL,
    semester ENUM('1', '2') NOT NULL,
    grade_level VARCHAR(20) NOT NULL,
    school_name VARCHAR(100),
    gpa DECIMAL(3, 2),
    courses TEXT,
    achievements TEXT,
    challenges TEXT,
    attendance_rate DECIMAL(5, 2),
    comments TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
);

-- Student-Sponsor relationship table (many-to-many)
CREATE TABLE student_sponsor (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    sponsor_id INT NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE,
    amount DECIMAL(10, 2),
    status ENUM('Active', 'Inactive', 'Completed') DEFAULT 'Active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (sponsor_id) REFERENCES sponsors(id) ON DELETE CASCADE
);

-- Insert default admin user (password: admin)
INSERT INTO users (username, password, role) VALUES 
('admin', '$2y$10$X9h.JQ9gf/YmqBK39s9ute/QmIc1dJAn4vTfu26r5W7FZgN6evpQK', 'admin');

-- Insert default sponsor user (password: sponsor)
INSERT INTO users (username, password, role, sponsor_id) VALUES 
('sponsor', '$2y$10$Bfj3m2aJ5u8v6R9p0nHqyOy8W7Z4c1V2E3F4G5H6I7J8K9L0M1N2O', 'sponsor', 1);

-- Indexes for better performance
CREATE INDEX idx_students_student_id ON students(student_id);
CREATE INDEX idx_students_status ON students(status);
CREATE INDEX idx_sponsors_status ON sponsors(status);
CREATE INDEX idx_progress_student_id ON education_progress(student_id);
CREATE INDEX idx_progress_academic_year ON education_progress(academic_year);
CREATE INDEX idx_student_sponsor_student_id ON student_sponsor(student_id);
CREATE INDEX idx_student_sponsor_sponsor_id ON student_sponsor(sponsor_id);