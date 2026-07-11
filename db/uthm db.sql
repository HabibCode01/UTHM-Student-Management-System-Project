-- Create database
CREATE DATABASE IF NOT EXISTS uthm_db;
USE uthm_db;

-- Users table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    user_type ENUM('admin', 'student', 'applicant') DEFAULT 'applicant',
    student_id VARCHAR(20) DEFAULT NULL,
    current_semester INT DEFAULT NULL,
    total_credits INT DEFAULT 0,
    cgpa DECIMAL(3,2) DEFAULT 0.00,
    phone VARCHAR(20) DEFAULT NULL,
    address TEXT DEFAULT NULL,
    program VARCHAR(100) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Programs table
CREATE TABLE programs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    faculty VARCHAR(100) NOT NULL,
    duration VARCHAR(50) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Departments table
CREATE TABLE departments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    faculty VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Courses table (with department_id foreign key)
CREATE TABLE courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(20) NOT NULL UNIQUE,
    title VARCHAR(100) NOT NULL,
    faculty VARCHAR(100) NOT NULL,
    department_id INT DEFAULT NULL,
    duration VARCHAR(50) NOT NULL,
    description TEXT,
    credits INT NOT NULL,
    semester INT NOT NULL,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (department_id) REFERENCES departments(id)
);

-- Applications table
CREATE TABLE applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    program_id INT NOT NULL,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    application_type ENUM('undergraduate', 'postgraduate') DEFAULT 'undergraduate',
    applied_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    reviewed_at DATETIME DEFAULT NULL,
    decided_at DATETIME DEFAULT NULL,
    notes TEXT DEFAULT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (program_id) REFERENCES programs(id) ON DELETE CASCADE
);

-- Enrollments table
CREATE TABLE enrollments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    course_id INT NOT NULL,
    semester INT NOT NULL,
    credits INT NOT NULL,
    grade VARCHAR(2) DEFAULT NULL,
    enrollment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
);

-- Events table
CREATE TABLE events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    event_date DATE NOT NULL,
    start_time TIME DEFAULT NULL,
    end_time TIME DEFAULT NULL,
    location VARCHAR(100) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- News table
CREATE TABLE news (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    content TEXT NOT NULL,
    image VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Research table
CREATE TABLE research (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    date DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Fees table
CREATE TABLE fees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    description VARCHAR(255) NOT NULL,
    semester INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    due_date DATE NOT NULL,
    status ENUM('unpaid', 'paid') DEFAULT 'unpaid',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Academic calendar table
CREATE TABLE academic_calendar (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    type ENUM('holiday', 'exam', 'event', 'lecture') NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE DEFAULT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Payment methods table
CREATE TABLE payment_methods (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    description TEXT,
    is_active BOOLEAN DEFAULT TRUE
);

-- Payment transactions table
CREATE TABLE payment_transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    payment_method_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    transaction_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('pending', 'completed', 'failed') DEFAULT 'pending',
    reference_number VARCHAR(50) UNIQUE,
    fee_ids TEXT,
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (payment_method_id) REFERENCES payment_methods(id) ON DELETE SET NULL
);

-- Payment receipts table
CREATE TABLE payment_receipts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    transaction_id INT NOT NULL,
    file_path VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (transaction_id) REFERENCES payment_transactions(id) ON DELETE CASCADE
);

-- Insert sample data

-- Users
INSERT INTO users (first_name, last_name, email, password, user_type, student_id, current_semester, total_credits, cgpa, phone, address, program) 
VALUES 
('Admin', 'User', 'admin@uthm.edu.my', 'admin123', 'admin', NULL, NULL, 0, 0.00, '012-3456789', 'Admin Office, Main Building', NULL),
('Ahmad', 'Bin Ismail', 'ahmad@student.uthm.edu.my', 'student123', 'student', 'STD20230001', 3, 45, 3.65, '011-12345678', 'KK1, Residential College', 'Computer Science'),
('Siti', 'Binti Abdullah', 'siti@applicant.uthm.edu.my', 'applicant123', 'applicant', NULL, NULL, 0, 0.00, '019-8765432', 'No 123, Jalan UTHM, Batu Pahat', NULL);

-- Departments
INSERT INTO departments (name, faculty) VALUES
('Computer Science', 'Faculty of Technology'),
('Mechanical Engineering', 'Faculty of Engineering'),
('Business Administration', 'Faculty of Management');

-- Programs
INSERT INTO programs (name, faculty, duration, description) 
VALUES 
('Bachelor of Mechanical Engineering', 'Faculty of Engineering', '4 years', 'Comprehensive engineering programme covering mechanical systems design and analysis.'),
('Bachelor of Computer Science', 'Faculty of Technology', '3 years', 'Programme focusing on software development and computer systems.'),
('Bachelor of Business Management', 'Faculty of Management', '3 years', 'Programme covering business administration and management principles.'),
('Master of Engineering', 'Faculty of Engineering', '2 years', 'Advanced engineering programme with research focus.');

-- Courses
INSERT INTO courses (code, title, faculty, department_id, duration, description, credits, semester, status)
VALUES
('CSC101', 'Introduction to Programming', 'Faculty of Technology', 1, '1 semester', 'Fundamentals of programming concepts and techniques', 3, 1, 'active'),
('MAT101', 'Calculus I', 'Faculty of Science', 1, '1 semester', 'Introduction to differential and integral calculus', 4, 1, 'active'),
('ENG101', 'Engineering Mechanics', 'Faculty of Engineering', 2, '1 semester', 'Study of forces and their effects on engineering structures', 4, 1, 'active'),
('CSC201', 'Database Systems', 'Faculty of Technology', 1, '1 semester', 'Design and implementation of database systems', 3, 2, 'active'),
('MGT101', 'Business Ethics', 'Faculty of Management', 3, '1 semester', 'Ethical decision making in business environments', 3, 2, 'active');

-- Applications
INSERT INTO applications (user_id, program_id, status, application_type, applied_at, reviewed_at, decided_at, notes)
VALUES
(3, 2, 'pending', 'undergraduate', '2023-10-01 09:15:00', '2023-10-05 14:30:00', NULL, 'Strong academic background but missing English test results'),
(2, 1, 'approved', 'undergraduate', '2023-01-15 10:30:00', '2023-01-20 11:45:00', '2023-01-25 16:20:00', 'Excellent application with all required documents');

-- Enrollments
INSERT INTO enrollments (user_id, course_id, semester, credits, grade)
VALUES
(2, 1, 3, 3, 'A'),
(2, 3, 3, 4, 'A'),
(2, 4, 3, 3, NULL),
(2, 1, 1, 3, 'B+'),
(2, 2, 1, 4, 'B'),
(2, 3, 2, 4, 'A-'),
(2, 5, 2, 3, 'A-');

-- Events
INSERT INTO events (title, event_date, start_time, end_time, location, description)
VALUES
('Open Day 2023', '2023-10-25', '09:00:00', '17:00:00', 'Main Campus, Batu Pahat', 'Annual open day for prospective students to explore UTHM facilities.'),
('International Research Conference', '2023-11-15', '08:30:00', '17:30:00', 'UTHM Convention Center', 'Conference showcasing research innovations from around the world.'),
('Career Fair 2023', '2023-12-05', '10:00:00', '16:00:00', 'Student Activity Center', 'Opportunity for students to meet potential employers.');

-- News
INSERT INTO news (title, content, image)
VALUES
('UTHM Researchers Win National Innovation Award', 'A team from Faculty of Engineering has developed a sustainable energy solution that won the national innovation competition.', 'research_award.jpg'),
('New Engineering Complex to Open Next Semester', 'The RM50 million facility will house state-of-the-art laboratories and research centers for engineering students.', 'engineering_complex.jpg');

-- Research
INSERT INTO research (title, description, date)
VALUES
('AI-Powered Energy Management System', 'Developing intelligent systems for optimizing energy consumption in campus buildings.', '2023-09-15'),
('Advanced Materials for Sustainable Construction', 'Research on eco-friendly construction materials with enhanced durability.', '2023-08-20');

-- Fees
INSERT INTO fees (student_id, description, semester, amount, due_date, status)
VALUES
(2, 'Tuition Fee - Semester 3', 3, 2500.00, '2023-12-31', 'unpaid'),
(2, 'Activity Fee - Semester 3', 3, 150.00, '2023-11-30', 'unpaid'),
(2, 'Library Fee - Semester 3', 3, 50.00, '2023-11-30', 'paid');

-- Academic calendar
INSERT INTO academic_calendar (title, type, start_date, end_date, description)
VALUES
('Semester 3 Begins', 'lecture', '2023-09-01', NULL, 'Start of semester 3 classes'),
('Mid-Term Break', 'holiday', '2023-10-15', '2023-10-20', 'Mid-semester break'),
('Final Examinations', 'exam', '2023-12-10', '2023-12-20', 'End of semester examinations'),
('Semester Break', 'holiday', '2023-12-21', '2024-01-01', 'End of semester break');

-- Payment methods
INSERT INTO payment_methods (name, description) VALUES
('Credit/Debit Card', 'Visa, Mastercard, and other major cards'),
('Online Banking', 'FPX payment through local banks'),
('Bank Transfer', 'Manual bank transfer with receipt upload'),
('Cash', 'In-person payment at finance office');
