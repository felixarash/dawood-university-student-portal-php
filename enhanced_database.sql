-- Enhanced Database Setup for Dawood University Management System
-- Drop database if exists to start fresh
DROP DATABASE IF EXISTS dawooduni;

-- Create database
CREATE DATABASE dawooduni;
USE dawooduni;

-- Create courses table
CREATE TABLE courses (
    ccode INT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    department VARCHAR(100) NOT NULL,
    credits INT DEFAULT 3,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create teachers table
CREATE TABLE teachers (
    idno INT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    department VARCHAR(100) NOT NULL,
    courses VARCHAR(100),
    email VARCHAR(100),
    phone VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create students table with enhanced structure
CREATE TABLE students (
    rollno INT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    attendance INT DEFAULT 0 CHECK (attendance >= 0 AND attendance <= 100),
    email VARCHAR(100),
    phone VARCHAR(20),
    course_1 INT,
    course_2 INT,
    course_3 INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (course_1) REFERENCES courses(ccode) ON DELETE SET NULL,
    FOREIGN KEY (course_2) REFERENCES courses(ccode) ON DELETE SET NULL,
    FOREIGN KEY (course_3) REFERENCES courses(ccode) ON DELETE SET NULL
);

-- Insert sample courses
INSERT INTO courses (ccode, name, department, credits) VALUES
(10, 'Functional English', 'Computer Science', 3),
(11, 'Digital Logic Design', 'Computer Science', 4),
(12, 'Programming Fundamentals', 'Computer Science', 4),
(13, 'Data Structures', 'Computer Science', 3),
(14, 'Database Systems', 'Computer Science', 3),
(15, 'Computer Networks', 'Computer Science', 3),
(16, 'Software Engineering', 'Computer Science', 3),
(17, 'Web Development', 'Computer Science', 3),
(18, 'Mobile App Development', 'Computer Science', 3),
(19, 'Artificial Intelligence', 'Computer Science', 4);

-- Insert sample teachers
INSERT INTO teachers (idno, name, department, courses, email, phone) VALUES
(8, 'Sir Hassan Ali Abbasi', 'Computer Science', 'Functional English', 'hassan.abbasi@dawooduni.edu.pk', '+92-300-1234567'),
(9, 'Sir Saleem', 'Computer Science', 'Digital Logic Design', 'saleem@dawooduni.edu.pk', '+92-300-1234568'),
(10, 'Dr. Ahmed Khan', 'Computer Science', 'Programming Fundamentals', 'ahmed.khan@dawooduni.edu.pk', '+92-300-1234569'),
(11, 'Ms. Fatima Sheikh', 'Computer Science', 'Data Structures', 'fatima.sheikh@dawooduni.edu.pk', '+92-300-1234570'),
(12, 'Prof. Muhammad Ali', 'Computer Science', 'Database Systems', 'muhammad.ali@dawooduni.edu.pk', '+92-300-1234571'),
(13, 'Dr. Sarah Ahmad', 'Computer Science', 'Computer Networks', 'sarah.ahmad@dawooduni.edu.pk', '+92-300-1234572'),
(14, 'Mr. Usman Malik', 'Computer Science', 'Software Engineering', 'usman.malik@dawooduni.edu.pk', '+92-300-1234573'),
(15, 'Ms. Ayesha Qureshi', 'Computer Science', 'Web Development', 'ayesha.qureshi@dawooduni.edu.pk', '+92-300-1234574');

-- Insert sample students
INSERT INTO students (rollno, name, attendance, email, phone, course_1, course_2, course_3) VALUES
(1, 'Ali Hassan', 85, 'ali.hassan@student.dawooduni.edu.pk', '+92-300-2234567', 10, 11, 12),
(2, 'Najeeb Ullah Siddiqui', 70, 'najeeb.siddiqui@student.dawooduni.edu.pk', '+92-300-2234568', 10, 11, NULL),
(3, 'Fatima Khan', 92, 'fatima.khan@student.dawooduni.edu.pk', '+92-300-2234569', 12, 13, 14),
(4, 'Ahmed Raza', 78, 'ahmed.raza@student.dawooduni.edu.pk', '+92-300-2234570', 11, 12, 13),
(5, 'Ayesha Malik', 88, 'ayesha.malik@student.dawooduni.edu.pk', '+92-300-2234571', 10, 14, 15),
(6, 'Muhammad Usman', 65, 'muhammad.usman@student.dawooduni.edu.pk', '+92-300-2234572', 13, 14, 15),
(7, 'Sarah Ahmed', 95, 'sarah.ahmed@student.dawooduni.edu.pk', '+92-300-2234573', 15, 16, 17),
(8, 'Hassan Ali', 82, 'hassan.ali@student.dawooduni.edu.pk', '+92-300-2234574', 16, 17, 18),
(9, 'Zainab Sheikh', 73, 'zainab.sheikh@student.dawooduni.edu.pk', '+92-300-2234575', 17, 18, 19),
(10, 'Omar Farooq', 90, 'omar.farooq@student.dawooduni.edu.pk', '+92-300-2234576', 18, 19, 10);

-- Create some useful views for reporting
CREATE VIEW student_course_details AS
SELECT 
    s.rollno,
    s.name as student_name,
    s.attendance,
    c1.name as course_1_name,
    c2.name as course_2_name,
    c3.name as course_3_name,
    c1.department
FROM students s
LEFT JOIN courses c1 ON s.course_1 = c1.ccode
LEFT JOIN courses c2 ON s.course_2 = c2.ccode
LEFT JOIN courses c3 ON s.course_3 = c3.ccode;

CREATE VIEW course_enrollment_stats AS
SELECT 
    c.ccode,
    c.name as course_name,
    c.department,
    COUNT(CASE WHEN s.course_1 = c.ccode THEN 1 END) +
    COUNT(CASE WHEN s.course_2 = c.ccode THEN 1 END) +
    COUNT(CASE WHEN s.course_3 = c.ccode THEN 1 END) as total_enrollments
FROM courses c
LEFT JOIN students s ON c.ccode IN (s.course_1, s.course_2, s.course_3)
GROUP BY c.ccode, c.name, c.department;

-- Create indexes for better performance
CREATE INDEX idx_student_courses ON students(course_1, course_2, course_3);
CREATE INDEX idx_course_department ON courses(department);
CREATE INDEX idx_teacher_department ON teachers(department);
CREATE INDEX idx_student_attendance ON students(attendance);

-- Display all data to verify
SELECT 'STUDENTS' as table_name;
SELECT * FROM students ORDER BY rollno;

SELECT 'COURSES' as table_name;
SELECT * FROM courses ORDER BY ccode;

SELECT 'TEACHERS' as table_name;
SELECT * FROM teachers ORDER BY idno;

SELECT 'STUDENT COURSE DETAILS VIEW' as view_name;
SELECT * FROM student_course_details ORDER BY rollno;

SELECT 'COURSE ENROLLMENT STATS VIEW' as view_name;
SELECT * FROM course_enrollment_stats ORDER BY total_enrollments DESC;

-- Some useful queries for the application
SELECT 'ATTENDANCE STATISTICS' as query_name;
SELECT 
    AVG(attendance) as avg_attendance,
    MIN(attendance) as min_attendance,
    MAX(attendance) as max_attendance,
    COUNT(CASE WHEN attendance >= 75 THEN 1 END) as students_with_good_attendance,
    COUNT(*) as total_students
FROM students;

SELECT 'DEPARTMENT WISE COURSE COUNT' as query_name;
SELECT department, COUNT(*) as course_count
FROM courses
GROUP BY department;

SELECT 'POPULAR COURSES' as query_name;
SELECT * FROM course_enrollment_stats WHERE total_enrollments > 0 ORDER BY total_enrollments DESC;
