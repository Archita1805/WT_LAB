<?php
session_start();
?>

<!DOCTYPE html>
<html>
<body>

<h2>Login</h2>

<form method="POST">
    Name: <input type="text" name="name"><br><br>
    <input type="submit" value="Login">
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $_SESSION['user'] = $_POST['name'];

    echo "Login successful!<br>";
    echo "<a href='dashboard.php'>Go to Dashboard</a>";
}
?>

</body>
</html>