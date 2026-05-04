save in - C:\xampp\htdocs

complaint_system/
│
├── db.php
├── index.php          (Complaint Form)
├── submit.php         (Save Complaint)
│
├── admin/
│   └── dashboard.php  (View Complaints)

CREATE DATABASE complaint_db;
USE complaint_db;

CREATE TABLE complaints (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    organization VARCHAR(100),
    complaint TEXT,
    status VARCHAR(50) DEFAULT 'Pending'
);

start apache mysql

user_page-->http://localhost/complaint_system/
admin--> http://localhost/complaint_system/
