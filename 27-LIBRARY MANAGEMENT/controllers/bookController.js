const bookModel = require("../models/bookModel");

// Add book
exports.addBook = (req, res) => {
    const book = req.body;

    bookModel.addBook(book, (err, result) => {
        if (err) {
            res.status(500).send(err);
        } else {
            res.send("Book added successfully");
        }
    });
};

// Get books
exports.getBooks = (req, res) => {
    bookModel.getBooks((err, result) => {
        if (err) {
            res.status(500).send(err);
        } else {
            res.json(result);
        }
    });
};