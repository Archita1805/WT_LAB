// src/main/java/com/example/inventory/repository/ProductRepository.java
package com.example.inventory.repository;

import org.springframework.data.mongodb.repository.MongoRepository;
import org.springframework.stereotype.Repository;

import com.example.inventory.model.Product;

@Repository
public interface ProductRepository extends MongoRepository<Product, String> {
    // Spring generates all CRUD methods automatically
    // You can add custom finders here, e.g.:
    // List<Product> findByCategory(String category);
}