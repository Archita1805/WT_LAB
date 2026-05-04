const API = "http://localhost:3001/api/blogs";

// Load blogs
async function loadBlogs() {
  const res = await fetch(API);
  const data = await res.json();

  const container = document.getElementById("blogs");
  container.innerHTML = "";

  data.forEach(blog => {
    container.innerHTML += `
      <div class="blog">
        <h3>${blog.title}</h3>
        <p>${blog.content}</p>
        <button onclick="deleteBlog(${blog.id})">Delete</button>
      </div>
    `;
  });
}

// Create blog
async function createBlog() {
  const title = document.getElementById("title").value;
  const content = document.getElementById("content").value;

  await fetch(API, {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({ title, content })
  });

  loadBlogs();
}

// Delete blog
async function deleteBlog(id) {
  await fetch(`${API}/${id}`, {
    method: "DELETE"
  });

  loadBlogs();
}

// Initial load
loadBlogs();