<?php
$conn = new mysqli("localhost", "root", "root", "vit_result", 3306);

if ($conn->connect_error) {
    header("Content-Type: application/json");
    echo json_encode(["error" => "DB Connection failed: " . $conn->connect_error]);
    exit();
}
?>