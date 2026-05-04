const API = "http://localhost:3001/api/tasks";

// Load tasks
async function loadTasks() {
  const res = await fetch(API);
  const data = await res.json();

  const list = document.getElementById("taskList");
  list.innerHTML = "";

  data.forEach(task => {
    list.innerHTML += `
      <div class="task ${task.status === 'completed' ? 'completed' : ''}">
        <p>${task.title}</p>
        <button onclick="toggleStatus(${task.id}, '${task.status}')">
          ${task.status === "completed" ? "Mark Pending" : "Mark Completed"}
        </button>
        <button onclick="deleteTask(${task.id})">Delete</button>
      </div>
    `;
  });
}

// Add task
async function addTask() {
  const title = document.getElementById("taskInput").value;

  await fetch(API, {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({ title })
  });

  loadTasks();
}

// Toggle status
async function toggleStatus(id, currentStatus) {
  const newStatus = currentStatus === "pending" ? "completed" : "pending";

  await fetch(`${API}/${id}`, {
    method: "PUT",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({ status: newStatus })
  });

  loadTasks();
}

// Delete task
async function deleteTask(id) {
  await fetch(`${API}/${id}`, {
    method: "DELETE"
  });

  loadTasks();
}

// Initial load
loadTasks();