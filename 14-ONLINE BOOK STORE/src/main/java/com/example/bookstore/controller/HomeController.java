package com.example.bookstore.controller;

import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.stereotype.Controller;
import org.springframework.ui.Model;
import org.springframework.web.bind.annotation.*;

import com.example.bookstore.model.User;
import com.example.bookstore.repository.UserRepository;
import com.example.bookstore.repository.BookRepository;

@Controller
public class HomeController {

    @Autowired
    UserRepository userRepo;

    @Autowired
    BookRepository bookRepo;

    // 🏠 Home
    @GetMapping("/")
    public String home() {
        return "home";
    }

    // 🔐 Login Page
    @GetMapping("/login")
    public String loginPage() {
        return "login";
    }

    // 🔐 Login Logic
    @PostMapping("/login")
    public String login(@RequestParam String username,
                        @RequestParam String password,
                        Model model) {

        username = username.trim();
        password = password.trim();

        User user = userRepo.findByUsername(username);

        if (user != null && user.getPassword().equals(password)) {
            return "redirect:/catalog";
        } else {
            model.addAttribute("error", "Invalid login");
            return "login";
        }
    }

    // 📝 Register Page
    @GetMapping("/register")
    public String registerPage() {
        return "register";
    }

    // 📝 Register Logic
    @PostMapping("/register")
    public String register(@RequestParam String username,
                           @RequestParam String password) {

        username = username.trim();
        password = password.trim();

        User user = new User();
        user.setUsername(username);
        user.setPassword(password);

        userRepo.save(user);  // ✅ Fixed

        return "redirect:/login";
    }

    // 📚 Catalog
    @GetMapping("/catalog")
    public String catalog(Model model) {
        model.addAttribute("books", bookRepo.findAll());
        return "catalog";
    }
}