<?php

// GET Example
if ($_SERVER["REQUEST_METHOD"] == "GET") {
    echo "Data received using GET<br>";
}

// POST Example
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Email Validation
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Invalid email format";
        exit();
    }

    echo "Form Submitted Successfully<br>";
    echo "Name: $name <br>";
    echo "Email: $email <br>";

    // Create Cookie (valid for 1 hour)
    setcookie("username", $name, time() + 3600, "/");

    echo "Cookie Created for $name <br>";

    echo "<a href='login.php'>Login Now</a>";
}
?>