<?php
include("db.php");
$result = $conn->query("SELECT * FROM seats");
?>

<h2>Airplane Seating</h2>

<table border="1" cellpadding="10">
<tr>
<?php
$count = 0;
while($row = $result->fetch_assoc()){
    if($count % 5 == 0 && $count != 0){
        echo "</tr><tr>";
    }

    if($row['status'] == 'Available'){
        echo "<td style='background:lightgreen'>";
        echo $row['seat_no'] . "<br>Available";
        echo "<form action='book.php' method='POST'>
                <input type='hidden' name='seat_no' value='".$row['seat_no']."'>
                <input type='text' name='name' placeholder='Your Name' required>
                <button type='submit'>Book</button>
              </form>";
        echo "</td>";
    } else {
        echo "<td style='background:red; color:white'>";
        echo $row['seat_no'] . "<br>Booked<br>";
        echo $row['passenger_name'];
        echo "</td>";
    }

    $count++;
}
?>
</tr>
</table>