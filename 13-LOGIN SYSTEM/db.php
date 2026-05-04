<?php
$conn = new mysqli("localhost", "root", "root", "login_db");

if ($conn->connect_error) {
    die("Connection failed");
}
?>