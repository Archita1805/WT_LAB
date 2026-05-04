const express = require("express");
const router = express.Router();
const { blogs } = require("../models/blogModel");

// CREATE blog
router.post("/", (req, res) => {
  const { title, content } = req.body;

  const newBlog = {
    id: blogs.length + 1,
    title,
    content
  };

  blogs.push(newBlog);
  res.json({ message: "Blog created", blog: newBlog });
});

// READ all blogs
router.get("/", (req, res) => {
  res.json(blogs);
});

// READ single blog
router.get("/:id", (req, res) => {
  const blog = blogs.find(b => b.id == req.params.id);

  if (!blog) return res.status(404).json({ message: "Not found" });

  res.json(blog);
});

// UPDATE blog
router.put("/:id", (req, res) => {
  const blog = blogs.find(b => b.id == req.params.id);

  if (!blog) return res.status(404).json({ message: "Not found" });

  blog.title = req.body.title;
  blog.content = req.body.content;

  res.json({ message: "Updated", blog });
});

// DELETE blog
router.delete("/:id", (req, res) => {
  const index = blogs.findIndex(b => b.id == req.params.id);

  if (index === -1) return res.status(404).json({ message: "Not found" });

  blogs.splice(index, 1);
  res.json({ message: "Deleted" });
});

module.exports = router;