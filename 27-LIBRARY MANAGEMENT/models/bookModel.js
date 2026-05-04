const db = require("../config/db");

// Insert book
exports.addBook = (book, callback) => {
    const sql = "INSERT INTO books (title, author, year) VALUES (?, ?, ?)";
    db.query(sql, [book.title, book.author, book.year], callback);
};

// Get all books
exports.getBooks = (callback) => {
    const sql = "SELECT * FROM books";
    db.query(sql, callback);
};