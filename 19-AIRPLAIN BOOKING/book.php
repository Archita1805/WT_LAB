<?php
include("db.php");

$seat_no = $_POST['seat_no'];
$name = $_POST['name'];

$stmt = $conn->prepare("UPDATE seats SET status='Booked', passenger_name=? WHERE seat_no=? AND status='Available'");
$stmt->bind_param("ss", $name, $seat_no);

if($stmt->execute()){
    echo "Seat booked successfully!";
} else {
    echo "Error booking seat!";
}

echo "<br><a href='index.php'>Back</a>";
?>