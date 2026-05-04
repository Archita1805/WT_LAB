<?php
include "db.php";

$res = $conn->query("
    SELECT s.roll_no, s.name, a.date, a.status 
    FROM attendance a
    JOIN students s ON a.student_id = s.id
");

echo "<table border='1'>";
echo "<tr><th>Roll</th><th>Name</th><th>Date</th><th>Status</th></tr>";

while ($row = $res->fetch_assoc()) {
    echo "<tr>
        <td>{$row['roll_no']}</td>
        <td>{$row['name']}</td>
        <td>{$row['date']}</td>
        <td>{$row['status']}</td>
    </tr>";
}

echo "</table>";
?>