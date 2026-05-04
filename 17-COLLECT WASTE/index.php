<!DOCTYPE html>
<html>
<head>
    <title>Waste Collection System</title>
</head>
<body>

<h2>Report Waste</h2>

<form action="submit.php" method="POST">
    
    <label>Waste Type:</label>
    <select name="waste_type">
        <option value="Plastic">Plastic</option>
        <option value="Paper">Paper</option>
    </select><br><br>
    
    <label>Location:</label>
    <input type="text" name="location" required><br><br>

    <button type="submit">Submit</button>

</form>

</body>
</html>