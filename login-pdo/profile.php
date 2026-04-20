<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Profil</title>
</head>
<body>
    <h2>Profil User</h2>

    <p>Nama: <?= $user['name']; ?></p>
    <p>Email: <?= $user['email']; ?></p>
    <p>Biografi: <?= $user['bio']; ?></p>

    <br>
    <a href="edit_profile.php">Edit Profil</a><br>
    <a href="coba.php">Daftar User</a><br>
    <a href="logout.php">Logout</a>
</body>
</html>