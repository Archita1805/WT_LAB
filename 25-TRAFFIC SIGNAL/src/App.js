import React, { useEffect, useRef, useState } from "react";
import "./Traffic.css";

export default function App() {
  const [active, setActive] = useState(0);
  const [phase, setPhase] = useState("GREEN");
  const activeRef = useRef(0); // ✅ always up-to-date

  useEffect(() => {
    let timeout;

    const cycle = (currentPhase) => {
      if (currentPhase === "GREEN") {
        timeout = setTimeout(() => {
          setPhase("YELLOW");
          cycle("YELLOW");
        }, 4000);

      } else if (currentPhase === "YELLOW") {
        timeout = setTimeout(() => {
          setPhase("RED");
          cycle("RED");
        }, 1500);

      } else if (currentPhase === "RED") {
        timeout = setTimeout(() => {
          const next = (activeRef.current + 1) % 4; // ✅ read fresh value
          activeRef.current = next;                  // ✅ update ref immediately
          setActive(next);
          setPhase("GREEN");
          cycle("GREEN");
        }, 1000);
      }
    };

    cycle("GREEN");
    return () => clearTimeout(timeout);
  }, []);

  const getColor = (index) => {
    if (index === active) return phase.toLowerCase();
    return "red";
  };

  return (
    <div className="container">
      <h1>Smart Traffic Signal</h1>
      <div className="intersection">
        <div className="signal top"><Signal color={getColor(0)} /></div>
        <div className="signal right"><Signal color={getColor(1)} /></div>
        <div className="signal bottom"><Signal color={getColor(2)} /></div>
        <div className="signal left"><Signal color={getColor(3)} /></div>
        <div className="center-box"></div>
      </div>
    </div>
  );
}

function Signal({ color }) {
  return (
    <div className="signal-box">
      <div className={`light red ${color === "red" ? "active" : ""}`} />
      <div className={`light yellow ${color === "yellow" ? "active" : ""}`} />
      <div className={`light green ${color === "green" ? "active" : ""}`} />
    </div>
  );
}