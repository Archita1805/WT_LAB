package com.example.loginsecurity.repository;

import org.springframework.data.jpa.repository.JpaRepository;

import com.example.loginsecurity.model.User;

public interface UserRepository extends JpaRepository<User, Long> {
    User findByUsername(String username);
}