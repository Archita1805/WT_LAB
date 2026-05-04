<?php
$conn = new mysqli("localhost", "root", "root", "attendance_db");

if ($conn->connect_error) {
    die("Connection failed");
}
?>