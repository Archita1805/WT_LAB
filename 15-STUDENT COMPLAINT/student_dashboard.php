<?php
session_start();
if(!isset($_SESSION['student_id'])){
    header("Location: index.php");
}
?>

<h2>Student Dashboard</h2>
<a href="complaint.php">Register Complaint</a><br>
<a href="logout.php">Logout</a>