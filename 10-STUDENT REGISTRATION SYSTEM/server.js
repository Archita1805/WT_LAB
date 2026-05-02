const express = require('express');
const mysql = require('mysql2');
const cors = require('cors');

const app = express();

// Middleware
app.use(cors());
app.use(express.static('public'));
app.use(express.json());
app.use(express.urlencoded({ extended: true }));

// DB Connection
const db = mysql.createConnection({
    host: 'localhost',
    user: 'root',
    password: 'root', // your password
    database: 'student_db_10'
});

db.connect((err) => {
    if (err) {
        console.log("DB Error:", err);
    } else {
        console.log("Connected to DB");
    }
});



// 👉 ADD STUDENT ROUTE
app.post('/add-student', (req, res) => {
    console.log("API HIT");  // DEBUG

    const { name, email, course } = req.body;

    const sql = "INSERT INTO students_10 (name, email, course) VALUES (?, ?, ?)";

    db.query(sql, [name, email, course], (err, result) => {
        if (err) {
            console.log(err);
            return res.status(500).send(err);
        }
        res.send("Student added successfully");
    });
});

// 👉 GET STUDENTS
app.get('/students', (req, res) => {
    db.query("SELECT * FROM students_10", (err, result) => {
        if (err) {
            console.log("DB ERROR:", err);
            return res.status(500).json({ error: err.message });
        }
        res.json(result);  // MUST be array
    });
});

// START SERVER
app.listen(3000, () => {
    console.log("Server running on http://localhost:3000");
});