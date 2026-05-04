<?php
include "db.php";
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $result = $conn->query("SELECT * FROM users WHERE username='$username' AND password='$password'");

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $user_id = $row['id'];

        // 🔥 STEP 1: Remove expired sessions (older than 5 min)
        $conn->query("DELETE FROM user_sessions 
                      WHERE last_activity < (NOW() - INTERVAL 5 MINUTE)");

        // 🔥 STEP 2: Count active sessions
        $res = $conn->query("SELECT * FROM user_sessions WHERE user_id='$user_id'");

        if ($res->num_rows >= 3) {
            echo "Maximum 3 sessions allowed!";
        } else {
            // 🔥 STEP 3: Create session
            $_SESSION['user_id'] = $user_id;
            $_SESSION['last_activity'] = time();

            $session_id = session_id();

            // 🔥 STEP 4: Store session
            $conn->query("INSERT INTO user_sessions (user_id, session_id) 
                          VALUES ('$user_id', '$session_id')");

            header("Location: dashboard.php");
        }
    } else {
        echo "Invalid login!";
    }
}
?>

<form method="POST">
    Username: <input type="text" name="username"><br><br>
    Password: <input type="password" name="password"><br><br>
    <button type="submit">Login</button>
</form>