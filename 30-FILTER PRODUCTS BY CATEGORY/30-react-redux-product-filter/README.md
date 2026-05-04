npm create vite@latest 30-react-redux-product-filter -- --template react
cd 30-react-redux-product-filter
npm install @reduxjs/toolkit react-redux


npm run dev

npm install @reduxjs/toolkit react-redux

src/
├── main.jsx                        ← wraps app in Redux <Provider>
├── index.css
├── App.jsx                         ← reads filter state, renders filtered products
├── components/
│   ├── FilterPanel.jsx             ← dispatches setCategory, setMaxPrice, resetFilters
│   └── ProductCard.jsx             ← displays single product
└── store/
    ├── store.js                    ← configureStore
    └── filterSlice.js              ← actions + reducer for category & maxPrice