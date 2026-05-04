<?php
include("db.php");

$name = $_POST['name'];
$org = $_POST['organization'];
$complaint = $_POST['complaint'];

// Prepared statement (safe)
$stmt = $conn->prepare("INSERT INTO complaints (name, organization, complaint) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $name, $org, $complaint);

if ($stmt->execute()) {
    echo "Complaint submitted successfully!";
} else {
    echo "Error!";
}
?>