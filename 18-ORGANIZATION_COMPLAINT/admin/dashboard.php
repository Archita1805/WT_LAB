<?php
include("../db.php");

$result = $conn->query("SELECT * FROM complaints");
?>

<h2>All Complaints</h2>

<table border="1">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Organization</th>
    <th>Complaint</th>
    <th>Status</th>
</tr>

<?php while($row = $result->fetch_assoc()) { ?>
<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['organization']; ?></td>
    <td><?php echo $row['complaint']; ?></td>
    <td><?php echo $row['status']; ?></td>
</tr>
<?php } ?>

</table>