<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Electricity Bill Calculator</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Electricity Bill Calculator</h2>

    <form method="post">
        <input type="number" name="units" placeholder="Enter Units Consumed" required>
        <button type="submit" name="calculate">Calculate Bill</button>
    </form>

    <?php
    if(isset($_POST['calculate'])) {
        $units = $_POST['units'];
        $bill = 0;

        if($units <= 50) {
            $bill = $units * 3.5;
        }
        elseif($units <= 150) {
            $bill = (50 * 3.5) + (($units - 50) * 4.0);
        }
        elseif($units <= 250) {
            $bill = (50 * 3.5) + (100 * 4.0) + (($units - 150) * 5.2);
        }
        else {
            $bill = (50 * 3.5) + (100 * 4.0) + (100 * 5.2) + (($units - 250) * 6.5);
        }

        echo "<div class='result'>Total Bill: ₹" . number_format($bill, 2) . "</div>";
    }
    ?>
</div>

</body>
</html>