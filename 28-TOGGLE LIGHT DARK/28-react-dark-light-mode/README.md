npm create vite@latest 28-react-dark-light-mode -- --template react
cd 28-react-dark-light-mode
npm install

npm run dev

src/
├── main.jsx
├── index.css
├── App.jsx                    ← useState for theme, toggle button
└── components/
    └── ThemeCard.jsx          ← reusable card component

    