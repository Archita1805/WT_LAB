<?php
session_start();

// Check session
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$user = $_SESSION['user'];
?>

<h2>Welcome <?php echo $user; ?></h2>

<?php
// Show cookie value
if (isset($_COOKIE['user'])) {
    echo "Cookie User: " . $_COOKIE['user'];
}
?>

<br><br>
<a href="logout.php">Logout</a>