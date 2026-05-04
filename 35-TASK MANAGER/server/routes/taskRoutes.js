const express = require("express");
const router = express.Router();
const { tasks } = require("../models/taskModel");

// 1. Add Task
router.post("/", (req, res) => {
  const { title } = req.body;

  const newTask = {
    id: tasks.length + 1,
    title,
    status: "pending"
  };

  tasks.push(newTask);
  res.json({ message: "Task added", task: newTask });
});

// 2. Get All Tasks
router.get("/", (req, res) => {
  res.json(tasks);
});

// 3. Update Task Status
router.put("/:id", (req, res) => {
  const task = tasks.find(t => t.id == req.params.id);

  if (!task) {
    return res.status(404).json({ message: "Task not found" });
  }

  task.status = req.body.status;
  res.json({ message: "Task updated", task });
});

// 4. Delete Task
router.delete("/:id", (req, res) => {
  const index = tasks.findIndex(t => t.id == req.params.id);

  if (index === -1) {
    return res.status(404).json({ message: "Task not found" });
  }

  tasks.splice(index, 1);
  res.json({ message: "Task deleted" });
});

module.exports = router;