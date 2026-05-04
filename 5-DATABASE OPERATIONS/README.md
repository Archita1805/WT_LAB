save the folder in C:\xampp\htdocs
go to xampp--> start apache and mysql
go to mysqlworkbench make a new connection and execute the following queries:
    CREATE DATABASE student_db;

    USE student_db;

    CREATE TABLE students (
    id    INT AUTO_INCREMENT PRIMARY KEY,
    name  VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL
    );
    SHOW TABLES;
    INSERT INTO students (name, email)
    VALUES 
    ('Archita', 'archita@gmail.com'),
    ('Rahul', 'rahul@gmail.com'),
    ('Sneha', 'sneha@gmail.com');
run on --> http://localhost/project-folder-name/display.php
