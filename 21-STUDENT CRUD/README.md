save in - C:\xampp\htdocs

go to - http://localhost/phpmyadmin/
CREATE DATABASE student_db;
USE student_db;

CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100),
    course VARCHAR(100)
);

INSERT INTO students (name, email, course) VALUES
('Archita', 'archita@gmail.com', 'Computer Engineering'),
('Rahul', 'rahul@gmail.com', 'IT'),
('Sneha', 'sneha@gmail.com', 'AI');


start apache and mysql

open browser--> http://localhost/folder_name/

