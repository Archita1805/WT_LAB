<?php
session_start();
include("db.php");

if(isset($_POST['submit'])){
    $complaint = mysqli_real_escape_string($conn, $_POST['complaint']);
    $student_id = $_SESSION['student_id'];

    $conn->query("INSERT INTO complaints (student_id, complaint)
                  VALUES ('$student_id', '$complaint')");

    echo "Complaint Submitted!";
}
?>

<form method="POST">
    <h2>Submit Complaint</h2>
    <textarea name="complaint" required></textarea><br>
    <button name="submit">Submit</button>
</form>