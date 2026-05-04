const express = require("express");
const mysql = require("mysql2");
const cors = require("cors");
const bodyParser = require("body-parser");

const app = express();

app.use(express.static("public"));
app.use(cors());
app.use(bodyParser.json());

// Database connection
const db = mysql.createConnection({
    host: "localhost",
    user: "root",
    password: "YOUR_PASSWORD",
    database: "library_db"
});

db.connect(err => {
    if (err) {
        console.log("Database connection failed:", err);
    } else {
        console.log("Connected to MySQL");
    }
});
const path = require("path");

app.get("/", (req, res) => {
    res.sendFile(path.join(__dirname, "public", "index.html"));
});

app.post("/add-book", (req, res) => {
    const { title, author, year } = req.body;  // ← remove genre

    const sql = "INSERT INTO books (title, author, year) VALUES (?, ?, ?)";
    
    db.query(sql, [title, author, year], (err, result) => {
        if (err) {
            console.error("Error adding book:", err);
            return res.status(500).json({ message: "Failed to add book" });
        }
        res.json({ message: "Book added successfully!", id: result.insertId });
    });
});

app.get("/get-books", (req, res) => {
    const sql = "SELECT * FROM books";
    
    db.query(sql, (err, results) => {
        if (err) {
            console.error("Error fetching books:", err);
            return res.status(500).json({ message: "Failed to fetch books" });
        }
        res.json(results);
    });
});

app.listen(3001, () => {
    console.log("Server running on http://localhost:3001");
});