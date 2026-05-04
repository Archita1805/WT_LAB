<?php
include("../db.php");

$result = $conn->query("SELECT * FROM waste_requests");
?>

<h2>Waste Collection Requests</h2>

<table border="1">
<tr>
    <th>ID</th>
    <th>Waste Type</th>
    <th>Location</th>
    <th>Status</th>
</tr>

<?php while($row = $result->fetch_assoc()) { ?>
<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['waste_type']; ?></td>
    <td><?php echo $row['location']; ?></td>
    <td><?php echo $row['status']; ?></td>
</tr>
<?php } ?>

</table>