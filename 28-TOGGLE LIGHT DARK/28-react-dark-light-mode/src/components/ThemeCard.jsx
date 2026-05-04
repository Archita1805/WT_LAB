import React from "react";

const ThemeCard = ({ isDark, onToggle }) => {
  return (
    <div className="theme-card">
      <div className="card-header">
        <div className="dots">
          <span className="dot red"></span>
          <span className="dot yellow"></span>
          <span className="dot green"></span>
        </div>
        <span className="card-title">Theme Settings</span>
      </div>

      <div className="card-body">
        <div className="theme-preview">
          <div className="preview-icon">{isDark ? "🌙" : "☀️"}</div>
          <h2 className="theme-label">{isDark ? "Dark Mode" : "Light Mode"}</h2>
          <p className="theme-desc">
            {isDark
              ? "Easy on the eyes in low light environments."
              : "Bright and clear for daytime use."}
          </p>
        </div>

        <div className="toggle-row">
          <span className="toggle-hint">☀️</span>
          <button
            className={`toggle-btn ${isDark ? "dark" : "light"}`}
            onClick={onToggle}
            aria-label="Toggle theme"
          >
            <span className="toggle-thumb"></span>
          </button>
          <span className="toggle-hint">🌙</span>
        </div>

        <div className="sample-ui">
          <div className="sample-bar"></div>
          <div className="sample-bar short"></div>
          <div className="sample-block"></div>
        </div>
      </div>
    </div>
  );
};

export default ThemeCard;