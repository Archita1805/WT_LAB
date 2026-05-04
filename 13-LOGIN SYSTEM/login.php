<?php
include "db.php";
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    $res = $conn->query("SELECT * FROM users WHERE username='$user' AND password='$pass'");

    if ($res->num_rows > 0) {

        // 🔥 SESSION
        $_SESSION['user'] = $user;

        // 🔥 COOKIE (valid for 1 hour)
        setcookie("user", $user, time() + 3600, "/");

        header("Location: dashboard.php");
    } else {
        echo "Invalid Login!";
    }
}
?>

<form method="POST">
    Username: <input name="username"><br><br>
    Password: <input type="password" name="password"><br><br>
    <button type="submit">Login</button>
</form>