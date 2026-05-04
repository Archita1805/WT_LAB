<?php
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $roll = $_POST['roll'];
    $name = $_POST['name'];

    $conn->query("INSERT INTO students (roll_no, name) VALUES ('$roll', '$name')");
    echo "Student Registered!";
}
?>

<form method="POST">
    Roll No: <input type="text" name="roll"><br><br>
    Name: <input type="text" name="name"><br><br>
    <button type="submit">Register</button>
</form>