save in folder: C:\xampp\htdocs\

folder structure-
attendance_system/
│
├── db.php
├── register.php        (student registration)
├── login_teacher.php   (teacher login)
├── dashboard.php       (teacher attendance page)
├── submit_attendance.php
├── view_attendance.php


in sql create database:
CREATE DATABASE attendance_db;
USE attendance_db;
CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    roll_no VARCHAR(20),
    name VARCHAR(50)
);

CREATE TABLE teachers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50),
    password VARCHAR(50)
);

INSERT INTO teachers (username, password) VALUES ('teacher', '1234');

CREATE TABLE attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT,
    date DATE,
    status VARCHAR(10)
);


start apache and mysql in XAMPP

student registeration --> http://localhost/attendance_system/register.php
teacher login -->http://localhost/attendance_system/login_teacher.php

login as teacher:
Username: teacher
Password: 1234
