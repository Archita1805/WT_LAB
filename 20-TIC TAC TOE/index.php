<?php
session_start();

// Initialize game
if (!isset($_SESSION['board'])) {
    $_SESSION['board'] = array_fill(0, 9, '');
    $_SESSION['turn'] = 'X';
    $_SESSION['winner'] = '';
}

// Reset game
if (isset($_POST['reset'])) {
    session_destroy();
    header("Location: index.php");
    exit();
}

// Handle move
if (isset($_POST['cell']) && $_SESSION['winner'] == '') {
    $cell = $_POST['cell'];

    if ($_SESSION['board'][$cell] == '') {
        $_SESSION['board'][$cell] = $_SESSION['turn'];

        // Switch turn
        $_SESSION['turn'] = ($_SESSION['turn'] == 'X') ? 'O' : 'X';
    }
}

// Check winner
$board = $_SESSION['board'];
$winPatterns = [
    [0,1,2],[3,4,5],[6,7,8], // rows
    [0,3,6],[1,4,7],[2,5,8], // cols
    [0,4,8],[2,4,6]          // diagonals
];

foreach ($winPatterns as $pattern) {
    if ($board[$pattern[0]] != '' &&
        $board[$pattern[0]] == $board[$pattern[1]] &&
        $board[$pattern[1]] == $board[$pattern[2]]) {
        $_SESSION['winner'] = $board[$pattern[0]];
    }
}

// Check draw
if (!in_array('', $board) && $_SESSION['winner'] == '') {
    $_SESSION['winner'] = 'Draw';
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tic-Tac-Toe</title>
    <style>
        table { margin: auto; border-collapse: collapse; }
        td {
            width: 80px; height: 80px;
            text-align: center;
            font-size: 30px;
            border: 2px solid black;
        }
        button {
            width: 100%; height: 100%;
            font-size: 25px;
        }
        h2 { text-align: center; }
    </style>
</head>
<body>

<h2>Tic-Tac-Toe Game</h2>

<h3 style="text-align:center;">
<?php
if ($_SESSION['winner'] == 'Draw') {
    echo "Game Draw!";
} elseif ($_SESSION['winner'] != '') {
    echo "Winner: " . $_SESSION['winner'];
} else {
    echo "Turn: " . $_SESSION['turn'];
}
?>
</h3>

<form method="POST">
<table>
<?php
for ($i = 0; $i < 9; $i++) {
    if ($i % 3 == 0) echo "<tr>";

    echo "<td>";
    if ($board[$i] == '' && $_SESSION['winner'] == '') {
        echo "<button name='cell' value='$i'></button>";
    } else {
        echo $board[$i];
    }
    echo "</td>";

    if ($i % 3 == 2) echo "</tr>";
}
?>
</table>

<br>
<div style="text-align:center;">
    <button name="reset">Restart Game</button>
</div>
</form>

</body>
</html>