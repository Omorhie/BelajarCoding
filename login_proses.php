<?php
session_start();
$host = "localhost";
$user = "root";
$pass = "";
$db   = "edukasi";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) die("Koneksi gagal: " . $conn->connect_error);

$email    = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT * FROM pendaftar WHERE email='$email'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $userData = $result->fetch_assoc();
    if (password_verify($password, $userData['password'])) {
        $_SESSION['user'] = $userData['nama'];
        header("Location: home.php?status=success");
        exit;
    } else {
        header("Location: login.php?error=password");
        exit;
    }
} else {
    header("Location: login.php?error=email");
    exit;
}
$conn->close();
?>
