Spring Initializr

Fill these:
Project: Maven
Language: Java
Spring Boot: latest stable
Group: com.example
Artifact: secureapp
Add dependencies:
Spring Web
Spring Data JPA
MySQL Driver
Spring Security
Lombok (optional)



secureapp/
 ├── src/main/java/com/example/secureapp/
 │    ├── controller/
 │    │     └── AuthController.java
 │    ├── service/
 │    │     └── UserService.java
 │    ├── repository/
 │    │     └── UserRepository.java
 │    ├── model/
 │    │     └── User.java
 │    ├── config/
 │    │     └── SecurityConfig.java
 │    └── SecureAppApplication.java
 │
 ├── src/main/resources/
 │    ├── application.properties
 │
 └── pom.xml



 http://localhost:8080/index.html