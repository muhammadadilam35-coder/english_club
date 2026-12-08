
<?php

include "cek_session.php";
include "koneksi.php";

$anggota = mysqli_query($koneksi, "SELECT * FROM siswa");
$total_anggota = mysqli_num_rows($anggota);

$absen = mysqli_query($koneksi, "SELECT * FROM absensi");
$total_absen = mysqli_num_rows($absen);

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Admin - English Club</title>

    <link rel="stylesheet" href="css/dashboard_user.css">
</head>

<body>

<div class="dashboard">

    <?php include "menu.php"; ?>

    <main class="content">

        <span class="eyebrow">ENGLISH CLUB</span>

        <h1>Dashboard Admin 👋</h1>

        <p class="intro">
            Selamat datang di panel pengelolaan English Club.
        </p>

        <div class="cards">

            <div class="card">
                <div class="card-icon">👥</div>
                <h3>Total Anggota</h3>
                <p><?= $total_anggota; ?> siswa terdaftar di English Club.</p>
            </div>

            <div class="card">
                <div class="card-icon">📅</div>
                <h3>Total Absensi</h3>
                <p><?= $total_absen; ?> data absensi telah tercatat.</p>
            </div>

            <a href="data.php" class="card">
                <div class="card-icon">📝</div>
                <h3>Data Anggota</h3>
                <p>Lihat, edit, dan hapus data anggota.</p>
            </a>

            <a href="absensi.php" class="card">
                <div class="card-icon">✅</div>
                <h3>Absensi</h3>
                <p>Kelola kehadiran anggota English Club.</p>
            </a>

            <a href="laporan.php" class="card">
                <div class="card-icon">📊</div>
                <h3>Laporan</h3>
                <p>Lihat rekap kehadiran anggota.</p>
            </a>

        </div>

        <div class="info-box">
            <span>💡</span>
            <p>
                Gunakan menu di sebelah kiri untuk mengelola
                data anggota dan absensi.
            </p>
        </div>

    </main>

</div>

</body>
</html>
