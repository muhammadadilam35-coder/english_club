<?php

session_start();

include "koneksi.php";

// Cek apakah user sudah login
if (!isset($_SESSION['username_user'])) {
    header("Location: login_user.php");
    exit;
}

$username = $_SESSION['username_user'];

$query = mysqli_query($koneksi,
    "SELECT * FROM siswa WHERE nis='$username'"
);

$data = mysqli_fetch_assoc($query);

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Saya - English Club</title>

    <link rel="stylesheet" href="css/pengguna.css">

</head>

<body>

<div class="page">

    <!-- HEADER -->
    <div class="topbar">

        <div>
            <span class="small-title">ENGLISH CLUB</span>
            <h1>My Profile</h1>
        </div>

        <a href="logout.php" class="logout">
            Logout
        </a>

    </div>


    <?php if ($data) { ?>

    <!-- PROFILE CARD -->
    <div class="profile-card">

        <!-- PROFILE HEADER -->
        <div class="profile-header">

            <div class="avatar">
                <?= strtoupper(substr($data['nama'], 0, 1)); ?>
            </div>

            <div class="profile-name">

                <h2><?= $data['nama']; ?></h2>

                <p>
                    <?= $data['kelas']; ?>
                </p>

            </div>

        </div>


        <!-- DATA -->
        <div class="data-section">

            <h3>Informasi Saya</h3>


            <div class="data-grid">

                <div class="data-item">

                    <div class="data-icon">
                        👤
                    </div>

                    <div>
                        <span>Nama Lengkap</span>
                        <strong><?= $data['nama']; ?></strong>
                    </div>

                </div>


                <div class="data-item">

                    <div class="data-icon">
                        🎓
                    </div>

                    <div>
                        <span>Kelas</span>
                        <strong><?= $data['kelas']; ?></strong>
                    </div>

                </div>


                <div class="data-item">

                    <div class="data-icon">
                        🪪
                    </div>

                    <div>
                        <span>NIS</span>
                        <strong><?= $data['nis']; ?></strong>
                    </div>

                </div>


                <div class="data-item">

                    <div class="data-icon">
                        📱
                    </div>

                    <div>
                        <span>No. HP</span>
                        <strong><?= $data['no_hp']; ?></strong>
                    </div>

                </div>


                <div class="data-item">

                    <div class="data-icon">
                        ⚧
                    </div>

                    <div>
                        <span>Jenis Kelamin</span>
                        <strong><?= $data['jenis_kelamin']; ?></strong>
                    </div>

                </div>

            </div>

        </div>


        <!-- BUTTON -->
        <div class="action">

            <a href="edit_pengguna.php" class="edit-btn">
                ✏️ Edit Data Saya
            </a>

        </div>

    </div>


    <?php } else { ?>

        <div class="not-found">
            <h2>Data tidak ditemukan</h2>
            <p>Data pengguna tidak tersedia.</p>
        </div>

    <?php } ?>

</div>

</body>
</html>