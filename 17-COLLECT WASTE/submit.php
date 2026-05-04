<?php
include("db.php");

$waste_type = $_POST['waste_type'];
$location = $_POST['location'];

// Safe insert
$stmt = $conn->prepare("INSERT INTO waste_requests (waste_type, location) VALUES (?, ?)");
$stmt->bind_param("ss", $waste_type, $location);

if ($stmt->execute()) {
    echo "Waste reported successfully! Authority will collect it.";
} else {
    echo "Error!";
}
?>