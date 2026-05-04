save project in - C:\xampp\htdocs\

create database:
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50),
    password VARCHAR(50)
);

INSERT INTO users (username, password) VALUES ('admin', '1234');

CREATE TABLE user_sessions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    session_id VARCHAR(255),
    last_activity TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


run at: http://localhost/session_project/login.php

