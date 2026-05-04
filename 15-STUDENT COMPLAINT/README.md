complaint_system/
│
├── db.php
├── index.php              (Student Login)
├── register.php           (Optional student register)
├── student_dashboard.php
├── complaint.php
├── logout.php
│
├── admin/
│   ├── admin_login.php
│   ├── admin_dashboard.php
│   └── logout.php
│
└── css/
    └── style.css


CREATE DATABASE complaint_db;
USE complaint_db;

-- Student Table
CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50),
    password VARCHAR(50)
);

-- Complaints Table
CREATE TABLE complaints (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT,
    complaint TEXT,
    status VARCHAR(20) DEFAULT 'Pending',
    FOREIGN KEY (student_id) REFERENCES students(id)
);

-- Admin Table
CREATE TABLE admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50),
    password VARCHAR(50)
);

-- Insert admin
INSERT INTO admin (username, password)
VALUES ('admin', 'admin123');

INSERT INTO students (username, password)
VALUES ('archita', '1234'); 


start apache and mysql

student_login--> http://localhost/complaint_system/
admin_login--> http://localhost/complaint_system/admin/admin_login.php