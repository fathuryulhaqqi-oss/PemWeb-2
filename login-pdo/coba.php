<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$sql = "SELECT name, email, bio FROM users";
$query = $db->query($sql);
$users = $query->fetchAll(PDO::FETCH_ASSOC);
?>

    <!DOCTYPE html>
    <html>
    <head>
        <title>Daftar User</title>
    </head>
    <body>
        <h2>Daftar Seluruh User</h2>

        <?php foreach ($users as $row): ?>
            <p>
                Nama: <?= $row['name']; ?><br>
                Email: <?= $row['email']; ?><br>
                Biografi: <?= $row['bio']; ?>
            </p>
            <hr>
        <?php endforeach; ?>

        <a href="profile.php">Kembali ke Profil</a>
    </body>
    </html>