package com.example.loginsecurity.service;

import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.security.crypto.bcrypt.BCryptPasswordEncoder;
import org.springframework.stereotype.Service;

import com.example.loginsecurity.model.User;
import com.example.loginsecurity.repository.UserRepository;

@Service
public class UserService {

    @Autowired
    private UserRepository repo;

    @Autowired
    private BCryptPasswordEncoder encoder;

    private static final int MAX_ATTEMPTS = 3;
    private static final long LOCK_TIME_DURATION = 60 * 1000; // 1 min

    public String register(User user) {
        user.setPassword(encoder.encode(user.getPassword()));
        user.setFailedAttempts(0);
        user.setAccountLocked(false);
        repo.save(user);
        return "Registered Successfully";
    }

    public String login(String username, String password) {

        User user = repo.findByUsername(username);

        if (user == null) return "User not found";

        if (user.isAccountLocked()) {
            long unlockTime = user.getLockTime() + LOCK_TIME_DURATION;

            if (System.currentTimeMillis() > unlockTime) {
                user.setAccountLocked(false);
                user.setFailedAttempts(0);
                repo.save(user);
            } else {
                return "Account locked. Try again later.";
            }
        }

        if (encoder.matches(password, user.getPassword())) {
            user.setFailedAttempts(0);
            repo.save(user);
            return "Login successful";
        } else {
            int attempts = user.getFailedAttempts() + 1;
            user.setFailedAttempts(attempts);

            if (attempts >= MAX_ATTEMPTS) {
                user.setAccountLocked(true);
                user.setLockTime(System.currentTimeMillis());
                repo.save(user);
                return "Account locked due to multiple failed attempts";
            }

            repo.save(user);
            return "Invalid password! Attempts left: " + (MAX_ATTEMPTS - attempts);
        }
    }
}