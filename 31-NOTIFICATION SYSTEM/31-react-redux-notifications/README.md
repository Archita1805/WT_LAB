npm create vite@latest 31-react-redux-notifications -- --template react
cd 31-react-redux-notifications
npm install @reduxjs/toolkit react-redux

npm run dev

npm install @reduxjs/toolkit react-redux

src/
├── main.jsx                          ← Provider wraps App
├── index.css
├── App.jsx                           ← dispatches addNotification
├── components/
│   └── NotificationItem.jsx          ← dispatches removeNotification
└── store/
    ├── store.js
    └── notificationSlice.js          ← addNotification, removeNotification reducers

    