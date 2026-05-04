create folder in - C:\xampp\htdocs
waste_system/
│
├── db.php
├── index.php            (User Form)
├── submit.php           (Save Data)
│
├── admin/
│   └── dashboard.php    (View Requests)

CREATE DATABASE waste_db;
USE waste_db;

CREATE TABLE waste_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    waste_type VARCHAR(50),
    location VARCHAR(255),
    status VARCHAR(50) DEFAULT 'Pending'
);

start :
apache, mysql

user_form--> http://localhost/waste_system/
admin_panel--> http://localhost/waste_system/admin/dashboard.php
