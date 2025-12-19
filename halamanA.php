<?php
session_start();
if ($_SESSION['level'] != 0) {
    header("Location: login.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Halaman (Admin)</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Halaman (Admin)</h1>
        <p>Selamat datang, <?= $_SESSION['username']; ?></p>
        <a href="logout.php">Logout</a>
    </div>
</body>
</html>
