const express = require("express");
const router = express.Router();

const bookController = require("../controllers/bookController");

router.post("/add-book", bookController.addBook);
router.get("/books", bookController.getBooks);

module.exports = router;