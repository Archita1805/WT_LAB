go to https://start.spring.io/

Project: Maven | Language: Java | Spring Boot: 3.x

Group: com.example | Artifact: inventory

Dependencies to add:
Spring Web
Spring Data MongoDB
Spring Security
Lombok (optional but saves boilerplate)

In src/main/resources/application.properties:
(for compass):
spring.data.mongodb.uri=mongodb://localhost:27017/inventorydb
spring.data.mongodb.database=inventorydb
(for atlas):
go to-  mongodb.com/atlas 
sign up with google
create cluster
click add network ip 
in security add new database user 
add username and password 
go to cluster in database 
click connect 
choose : Driver: Java, Version: 4.3 or later
connection string (In application.properties):
spring.data.mongodb.uri=mongodb+srv://inventoryUser:YourPassword@cluster0.xxxxx.mongodb.net/inventorydb?retryWrites=true&w=majority

spring.data.mongodb.database=inventorydb



// src/main/java/com/example/inventory/model/Product.java
package com.example.inventory.model;

import org.springframework.data.annotation.Id;
import org.springframework.data.mongodb.core.mapping.Document;

@Document(collection = "products")
public class Product {

    @Id
    private String id;
    private String name;
    private String category;
    private double price;
    private int quantity;

    // Getters
    public String getId() { return id; }
    public String getName() { return name; }
    public String getCategory() { return category; }
    public double getPrice() { return price; }
    public int getQuantity() { return quantity; }

    // Setters
    public void setId(String id) { this.id = id; }
    public void setName(String name) { this.name = name; }
    public void setCategory(String category) { this.category = category; }
    public void setPrice(double price) { this.price = price; }
    public void setQuantity(int quantity) { this.quantity = quantity; }
}



// src/main/java/com/example/inventory/repository/ProductRepository.java
package com.example.inventory.repository;

import com.example.inventory.model.Product;
import org.springframework.data.mongodb.repository.MongoRepository;
import org.springframework.stereotype.Repository;

@Repository
public interface ProductRepository extends MongoRepository<Product, String> {
    // Spring generates all CRUD methods automatically
    // You can add custom finders here, e.g.:
    // List<Product> findByCategory(String category);
}


// src/main/java/com/example/inventory/config/SecurityConfig.java
package com.example.inventory.config;

import org.springframework.context.annotation.Bean;
import org.springframework.context.annotation.Configuration;
import org.springframework.security.config.annotation.web.builders.HttpSecurity;
import org.springframework.security.config.annotation.web.configuration.EnableWebSecurity;
import org.springframework.security.core.userdetails.User;
import org.springframework.security.core.userdetails.UserDetailsService;
import org.springframework.security.provisioning.InMemoryUserDetailsManager;
import org.springframework.security.web.SecurityFilterChain;

@Configuration
@EnableWebSecurity
public class SecurityConfig {

    @Bean
    public SecurityFilterChain filterChain(HttpSecurity http) throws Exception {
        http
            .csrf(csrf -> csrf.disable())   // Disable for Postman testing
            .authorizeHttpRequests(auth -> auth
                .anyRequest().authenticated()
            )
            .httpBasic(httpBasic -> {});    // Enable Basic Auth

        return http.build();
    }

    @Bean
    public UserDetailsService userDetailsService() {
        var user = User.withDefaultPasswordEncoder()
            .username("admin")
            .password("admin123")
            .roles("USER")
            .build();
        return new InMemoryUserDetailsManager(user);
    }
}


// src/main/java/com/example/inventory/controller/ProductController.java
package com.example.inventory.controller;

import com.example.inventory.model.Product;
import com.example.inventory.repository.ProductRepository;
import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping("/api/products")
public class ProductController {

    @Autowired
    private ProductRepository productRepository;

    // CREATE
    @PostMapping
    public Product createProduct(@RequestBody Product product) {
        return productRepository.save(product);
    }

    // READ ALL
    @GetMapping
    public List<Product> getAllProducts() {
        return productRepository.findAll();
    }

    // READ ONE
    @GetMapping("/{id}")
    public ResponseEntity<Product> getProductById(@PathVariable String id) {
        return productRepository.findById(id)
            .map(ResponseEntity::ok)
            .orElse(ResponseEntity.notFound().build());
    }

    // UPDATE
    @PutMapping("/{id}")
    public ResponseEntity<Product> updateProduct(@PathVariable String id,
                                                  @RequestBody Product updated) {
        return productRepository.findById(id).map(product -> {
            product.setName(updated.getName());
            product.setCategory(updated.getCategory());
            product.setPrice(updated.getPrice());
            product.setQuantity(updated.getQuantity());
            return ResponseEntity.ok(productRepository.save(product));
        }).orElse(ResponseEntity.notFound().build());
    }

    // DELETE
    @DeleteMapping("/{id}")
    public ResponseEntity<Void> deleteProduct(@PathVariable String id) {
        if (productRepository.existsById(id)) {
            productRepository.deleteById(id);
            return ResponseEntity.noContent().build();
        }
        return ResponseEntity.notFound().build();
    }
}


in eclipse:
Click File → Import
Select "Existing Maven Projects"
Click Browse → find your project folder 9-INVENTORY MANAGEMENT SYSTEM
In the Project Explorer on the left
Right-click your project
Click "Run As"
Click "Spring Boot App"


Method: POST
URL: http://localhost:8080/api/products
Authorization tab → Type: Basic Auth → Username: admin → Password: admin123
Body tab → select raw → select JSON
Body content:
{
  "name": "Wireless Mouse",
  "category": "Electronics",
  "price": 29.99,
  "quantity": 150
}


in intellij:
Import Your Project
Click "Open" (or File → Open if already inside a project)
Browse to your project folder 9-INVENTORY MANAGEMENT SYSTEM
Select the pom.xml file
Click "Open as Project"
run InventoryApplication.java