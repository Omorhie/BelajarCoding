<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - EduCoding</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Hero Section -->
    <header class="hero">
        <div class="hero-content">
            <h1>Selamat Datang Kembali</h1>
            <p>Masuk untuk melanjutkan belajar bersama EduCoding</p>
            <a href="index.html#daftar" class="btn-primary">Belum Punya Akun? Daftar</a>
        </div>
        <div class="hero-image">
            <img src="https://cdn-icons-png.flaticon.com/512/201/201623.png" alt="Ilustrasi Edukasi">
        </div>
    </header>

    <?php if (isset($_GET['status']) && $_GET['status'] == 'logout'): ?>
<script>
Swal.fire({
    icon: 'success',
    title: 'Logout Berhasil!',
    text: 'Anda telah keluar dari akun',
    showConfirmButton: false,
    timer: 1500
});
</script>
<?php endif; ?>

<?php if (isset($_GET['status']) && $_GET['status'] == 'registered'): ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
Swal.fire({
    icon: 'success',
    title: 'Pendaftaran Berhasil!',
    text: 'Silakan login untuk melanjutkan',
    showConfirmButton: false,
    timer: 1500
});
</script>
<?php endif; ?>

    <section class="form-section">
        <h2>Login</h2>
        <form action="login_proses.php" method="POST" class="form-card">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
            <a href="index.html#daftar" class="btn-secondary">Daftar</a>
        </form>
    </section>
</body>
</html>
