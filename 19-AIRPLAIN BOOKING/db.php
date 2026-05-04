<?php
$conn = new mysqli("localhost", "root", "root", "airplane_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>