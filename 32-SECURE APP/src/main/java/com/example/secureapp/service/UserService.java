package com.example.secureapp.service;

import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.security.crypto.bcrypt.BCryptPasswordEncoder;
import org.springframework.stereotype.Service;

import com.example.secureapp.model.User;
import com.example.secureapp.repository.UserRepository;

@Service
public class UserService {

    @Autowired
    private UserRepository repo;

    @Autowired
    private BCryptPasswordEncoder encoder;

    public String register(User user) {
        user.setPassword(encoder.encode(user.getPassword()));
        repo.save(user);
        return "User registered successfully!";
    }

    public String login(String username, String password) {
        User user = repo.findByUsername(username);

        if (user == null) {
            return "User not found!";
        }

        if (encoder.matches(password, user.getPassword())) {
            return "Login successful!";
        } else {
            return "Invalid password!";
        }
    }
}