<?php
include "db.php";
session_start();

$timeout = 300; // 5 minutes

// 🔥 STEP 1: Check session timeout
if (isset($_SESSION['last_activity'])) {
    if (time() - $_SESSION['last_activity'] > $timeout) {

        $session_id = session_id();

        $conn->query("DELETE FROM user_sessions WHERE session_id='$session_id'");

        session_unset();
        session_destroy();

        header("Location: login.php?msg=Session Expired");
        exit();
    }
}

// 🔥 STEP 2: Update activity time
$_SESSION['last_activity'] = time();

$session_id = session_id();

$conn->query("UPDATE user_sessions 
              SET last_activity = NOW() 
              WHERE session_id = '$session_id'");
?>

<h2>Welcome to Dashboard</h2>
<a href="logout.php">Logout</a>