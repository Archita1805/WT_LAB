<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: POST");
header("Content-Type: application/json");

include 'db.php';

$data = json_decode(file_get_contents("php://input"), true);

if (!$data) {
    echo json_encode(["error" => "No data received"]);
    exit;
}

$name = $data['name'];
$course = $data['course'];
$marks = $data['marks'];

$total = array_sum($marks);
$percentage = $total / 4;
$status = ($percentage >= 40) ? "PASS" : "FAIL";

$sql = "INSERT INTO students 
(name, course, sub1, sub2, sub3, sub4, total, percentage, status)
VALUES 
('$name','$course','$marks[0]','$marks[1]','$marks[2]','$marks[3]',
'$total','$percentage','$status')";

if ($conn->query($sql)) {
    echo json_encode(["message" => "Saved successfully"]);
} else {
    echo json_encode(["error" => $conn->error]);
}
?>