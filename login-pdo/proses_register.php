<?php
include 'koneksi.php';

$name = $_POST['name'];
$email = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);
$bio = $_POST['bio'];

$sql = "INSERT INTO users (name, email, password, bio)
        VALUES (:name, :email, :password, :bio)";

$stmt = $db->prepare($sql);
$stmt->execute([
    ':name' => $name,
    ':email' => $email,
    ':password' => $password,
    ':bio' => $bio
]);

echo "Registrasi berhasil. <a href='login.php'>Login sekarang</a>";
?>
