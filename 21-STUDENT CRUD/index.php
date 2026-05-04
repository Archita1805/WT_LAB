<?php include("config/db.php"); ?>
<?php include("includes/header.php"); ?>

<table>
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Course</th>
    <th>Action</th>
</tr>

<?php
$result = mysqli_query($conn, "SELECT id, name, email, course FROM students");

while ($row = mysqli_fetch_assoc($result)) {
?>
<tr>
    <td><?= $row['id']; ?></td>
    <td><?= $row['name']; ?></td>
    <td><?= $row['email']; ?></td>
    <td><?= $row['course']; ?></td>
    <td>
        <a href="edit.php?id=<?= $row['id']; ?>" class="btn edit">Edit</a>
        <a href="delete.php?id=<?= $row['id']; ?>" class="btn delete">Delete</a>
    </td>
</tr>
<?php } ?>

</table>

<?php include("includes/footer.php"); ?>