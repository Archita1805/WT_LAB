<!DOCTYPE html>
<html>
<head>
    <title>Complaint System</title>
</head>
<body>

<h2>Register Complaint</h2>

<form action="submit.php" method="POST">

    <label>Name:</label>
    <input type="text" name="name" required><br><br>

    <label>Organization:</label>
    <select name="organization">
        <option value="PMC">PMC</option>
        <option value="PMT">PMT</option>
        <option value="College">College</option>
    </select><br><br>

    <label>Complaint:</label><br>
    <textarea name="complaint" required></textarea><br><br>

    <button type="submit">Submit</button>

</form>

</body>
</html>