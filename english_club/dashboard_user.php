
<?php

session_start();

if (
    !isset($_SESSION['role']) ||
    $_SESSION['role'] != 'user'
) {
    header("Location: login_user.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard User - English Club</title>

    <link rel="stylesheet" href="css/dashboard_user.css">
</head>
<body>

<div class="dashboard">

    <aside class="sidebar">

        <div class="brand">
            <div class="brand-icon">🎓</div>
            <div>
                <h2>English Club</h2>
                <span>User Panel</span>
            </div>
        </div>

        <nav>
            <a href="dashboard_user.php" class="active">🏠 Home</a>
            <a href="daftar.php">📝 Pendaftaran</a>
            <a href="laporan.php">📋 Laporan</a>
            <a href="absensi.php">📅 Absensi</a>
            <a href="login.php">⚙️ Opsi Admin</a>
        </nav>

        <div class="sidebar-bottom">
            <a href="logout.php">🚪 Logout</a>
        </div>

    </aside>

    <main class="content">

        <span class="eyebrow">ENGLISH CLUB</span>
        <h1>Welcome 👋</h1>
        <p class="intro">
            Selamat datang di Dashboard English Club.
        </p>

        <div class="cards">

            <a href="daftar.php" class="card">
                <div class="card-icon">📝</div>
                <h3>Pendaftaran</h3>
                <p>Daftar sebagai anggota English Club.</p>
            </a>

            <a href="absensi.php" class="card">
                <div class="card-icon">📅</div>
                <h3>Absensi</h3>
                <p>Akses menu absensi kegiatan.</p>
            </a>

            <a href="laporan.php" class="card">
                <div class="card-icon">📊</div>
                <h3>Laporan</h3>
                <p>Lihat laporan kegiatan.</p>
            </a>

            <a href="login.php" class="card">
                <div class="card-icon">⚙️</div>
                <h3>Opsi Admin</h3>
                <p>Login admin untuk pengelolaan data.</p>
            </a>

        </div>

        <div class="info-box">
            <span>💡</span>
            <p>Pengelolaan data anggota tersedia melalui akses admin.</p>
        </div>

    </main>

</div>

</body>
</html>
