<?php
$host = "localhost";
$user = "root"; 
$pass = ""; 
$db   = "edukasi";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) die("Koneksi gagal: " . $conn->connect_error);

$nama     = $_POST['nama'];
$email    = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

$sql = "INSERT INTO pendaftar (nama, email, password) VALUES ('$nama', '$email', '$password')";

if ($conn->query($sql) === TRUE) {
    header("Location: login.php?status=registered");
    exit;
} else {
    header("Location: index.html?error=register");
    exit;
}

$conn->close();
?>
