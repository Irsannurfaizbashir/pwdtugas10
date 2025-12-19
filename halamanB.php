<?php
session_start();
if ($_SESSION['level'] != 1) {
    header("Location: login.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Halaman B (User)</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Halaman (User)</h1>
        <p>Selamat datang, <?= $_SESSION['username']; ?></p>
        <a href="logout.php">Logout</a>
    </div>
</body>
</html>
