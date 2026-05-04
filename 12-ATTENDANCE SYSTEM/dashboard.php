<?php
include "db.php";
session_start();

$result = $conn->query("SELECT * FROM students");
?>

<form method="POST" action="submit_attendance.php">
<table border="1">
<tr>
    <th>Roll No</th>
    <th>Name</th>
    <th>Present</th>
</tr>

<?php while($row = $result->fetch_assoc()) { ?>
<tr>
    <td><?php echo $row['roll_no']; ?></td>
    <td><?php echo $row['name']; ?></td>
    <td>
        <input type="checkbox" name="attendance[]" value="<?php echo $row['id']; ?>">
    </td>
</tr>
<?php } ?>

</table>
<br>
<button type="submit">Submit Attendance</button>
</form>