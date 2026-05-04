npm create vite@latest 29-react-digital-clock -- --template react
cd 29-react-digital-clock
npm install

npm run dev

src/
├── main.jsx
├── index.css
├── App.jsx                  ← useState (time), useEffect (interval), start/stop
└── components/
    └── ClockSegment.jsx     ← reusable HH / MM / SS segment