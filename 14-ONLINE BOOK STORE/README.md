Go to: https://start.spring.io
Select:
Project: Maven
Language: Java
Spring Boot: (latest stable)
Add Dependencies:
Spring Web
Spring Data JPA
MySQL Driver
Thymeleaf


Folder structure:
bookstore/
│
├── src/main/java/com/example/bookstore/
│   ├── BookstoreApplication.java
│   ├── controller/
│   │      HomeController.java
│   ├── model/
│   │      User.java
│   │      Book.java
│   ├── repository/
│   │      UserRepository.java
│   │      BookRepository.java
│
├── src/main/resources/
│   ├── templates/
│   │      home.html
│   │      login.html
│   │      register.html
│   │      catalog.html
│   ├── application.properties


TO CREATE DATABASE:
CREATE DATABASE bookstore_db;

USE bookstore_db;

CREATE TABLE user (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50),
    password VARCHAR(50)
);

CREATE TABLE book (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100),
    author VARCHAR(100),
    price DOUBLE
);

INSERT INTO book (title, author, price) VALUES
('Java Basics', 'James', 500),
('Spring Boot Guide', 'Rod Johnson', 700);


edit application properties:
add password

run :
BookstoreApplication.java

open browser:
http://localhost:8080/