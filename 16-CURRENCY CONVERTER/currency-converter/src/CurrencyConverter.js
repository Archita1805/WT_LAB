import React, { useState } from "react";

function CurrencyConverter() {
  const [dollars, setDollars] = useState("");
  const [rupees, setRupees] = useState(0);

  const exchangeRate = 83; // 1 USD = 83 INR (approx)

  const handleConvert = () => {
    const result = dollars * exchangeRate;
    setRupees(result);
  };

  return (
    <div style={{ textAlign: "center", marginTop: "50px" }}>
      <h2>Currency Converter (USD → INR)</h2>

      <input
        type="number"
        placeholder="Enter amount in USD"
        value={dollars}
        onChange={(e) => setDollars(e.target.value)}
      />

      <br /><br />

      <button onClick={handleConvert}>Convert</button>

      <h3>Amount in INR: ₹ {rupees}</h3>
    </div>
  );
}

export default CurrencyConverter;