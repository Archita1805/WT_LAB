const API = "http://localhost:3001";

// Add book
function addBook() {
    const title = document.getElementById("title").value;
    const author = document.getElementById("author").value;
    const year = document.getElementById("year").value;

    fetch(API + "/add-book", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ title, author, year })
    })
    .then(res => res.json())          // ← was res.text()
    .then(data => {
        alert(data.message);          // ← was just data
        getBooks();
    });
}

function getBooks() {
    fetch(API + "/get-books")         // ← was /books
    .then(res => res.json())
    .then(data => {
        const list = document.getElementById("bookList");
        list.innerHTML = "";

        data.forEach(book => {
            const li = document.createElement("li");
            li.innerText = `${book.title} - ${book.author} (${book.year})`;
            list.appendChild(li);
        });
    });
}