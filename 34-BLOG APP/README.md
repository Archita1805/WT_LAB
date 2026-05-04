blog-app/
│
├── server/
│   ├── server.js
│   ├── routes/
│   │   └── blogRoutes.js
│   └── models/
│       └── blogModel.js
│
├── client/
│   ├── index.html
│   ├── style.css
│   └── script.js
│
├── package.json


npm init -y
npm install express cors body-parser

run:
cd server
node server.js

frontend- client/index.html

POST http://localhost:3001/api/blogs
Body:
{
  "title": "My Blog",
  "content": "Hello World"
}


GET http://localhost:3001/api/blogs

PUT http://localhost:3001/api/blogs/1

DELETE http://localhost:3001/api/blogs/1

