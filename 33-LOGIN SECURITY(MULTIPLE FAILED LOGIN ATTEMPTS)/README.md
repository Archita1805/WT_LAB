Go to 👉 Spring Initializr

Fill:
Project: Maven
Language: Java
Group: com.example
Artifact: loginsecurity
✅ Dependencies (IMPORTANT)

Add:

Spring Web
Spring Data JPA
MySQL Driver
Spring Security
Lombok (optional)



loginsecurity/
 ├── src/main/java/com/example/loginsecurity/
 │    ├── LoginsecurityApplication.java
 │
 │    ├── config/
 │    │     └── SecurityConfig.java
 │
 │    ├── model/
 │    │     └── User.java
 │
 │    ├── repository/
 │    │     └── UserRepository.java
 │
 │    ├── service/
 │    │     └── UserService.java
 │
 │    ├── controller/
 │          └── AuthController.java
 │
 ├── src/main/resources/
 │    ├── static/
 │    │     └── index.html
 │    └── application.properties



 http://localhost:8080


user and userService are different

