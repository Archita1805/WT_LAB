<?php
$conn = mysqli_connect("localhost", "root", "root", "student_crud");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>