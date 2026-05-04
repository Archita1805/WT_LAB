<?php
session_start();
include("../db.php");

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
}

$result = $conn->query("
    SELECT complaints.id, students.username, complaints.complaint, complaints.status
    FROM complaints
    JOIN students ON complaints.student_id = students.id
");
?>

<h2>All Complaints</h2>

<table border="1">
<tr>
    <th>ID</th>
    <th>Student</th>
    <th>Complaint</th>
    <th>Status</th>
</tr>

<?php while($row = $result->fetch_assoc()){ ?>
<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['username']; ?></td>
    <td><?php echo $row['complaint']; ?></td>
    <td><?php echo $row['status']; ?></td>
</tr>
<?php } ?>

</table>

<a href="logout.php">Logout</a>