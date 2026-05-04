<?php
include "db.php";
session_start();

$session_id = session_id();

// 🔥 Remove session from DB
$conn->query("DELETE FROM user_sessions WHERE session_id='$session_id'");

session_destroy();

header("Location: login.php");
?>