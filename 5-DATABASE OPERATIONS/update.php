<?php
include 'db_connect.php';

$id = $_GET['id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $stmt = $pdo->prepare("UPDATE students SET name=?, email=? WHERE id=?");
    $stmt->execute([$_POST['name'], $_POST['email'], $id]);

    header("Location: display.php");
}

$stmt = $pdo->prepare("SELECT * FROM students WHERE id=?");
$stmt->execute([$id]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
<title>Update</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">
<h2>Update Student</h2>

<form method="POST">
    <input type="text" name="name" value="<?= $row['name'] ?>" required>
    <input type="email" name="email" value="<?= $row['email'] ?>" required>
    <button type="submit">Update</button>
</form>

<a href="display.php">Back</a>
</div>

</body>
</html>