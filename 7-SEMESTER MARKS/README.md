create folder in C:\xampp\htdocs\

create frontend:
npx create-react-app frontend
cd frontend
npm start

create mysql cb:
CREATE DATABASE vit_result;

CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    course VARCHAR(100),
    sub1 FLOAT,
    sub2 FLOAT,
    sub3 FLOAT,
    sub4 FLOAT,
    total FLOAT,
    percentage FLOAT,
    status VARCHAR(10)
);

start apache and mysql

