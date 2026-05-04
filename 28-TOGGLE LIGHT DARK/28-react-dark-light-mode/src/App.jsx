import React, { useState } from "react";
import ThemeCard from "./components/ThemeCard";
import "./App.css";

function App() {
  const [isDark, setIsDark] = useState(false);

  const toggleTheme = () => setIsDark((prev) => !prev);

  return (
    <div className={`app ${isDark ? "dark" : "light"}`}>
      <div className="bg-glow"></div>
      <header className="app-header">
        <h1 className="app-title">
          <span className="title-icon">{isDark ? "🌙" : "☀️"}</span>
          Theme Switcher
        </h1>
      </header>
      <main className="app-main">
        <ThemeCard isDark={isDark} onToggle={toggleTheme} />
      </main>
    </div>
  );
}

export default App;