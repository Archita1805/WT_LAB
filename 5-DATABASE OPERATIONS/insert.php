<!DOCTYPE html>
<html>
<head>
<title>Add Student</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">
<h2>Add Student</h2>

<form method="POST">
    <input type="text" name="name" placeholder="Enter Name" required>
    <input type="email" name="email" placeholder="Enter Email" required>
    <button type="submit">Add</button>
</form>

<?php
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $stmt = $pdo->prepare("INSERT INTO students (name, email) VALUES (?, ?)");
    $stmt->execute([$_POST['name'], $_POST['email']]);

    echo "<p>Inserted successfully</p>";
}
?>

<a href="display.php">View Students</a>
</div>

</body>
</html>