
<?php

session_start();
include "koneksi.php";

$data = mysqli_query($koneksi, "SELECT * FROM siswa");

if (!$data) {
    exit("Gagal mengambil data anggota.");
}

function aman($nilai) {
    return htmlspecialchars(
        (string)($nilai ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Anggota - English Club</title>

    <link rel="stylesheet" href="css/dashboard_user.css">
</head>

<body>

<div class="dashboard">

    <?php include "menu.php"; ?>

    <main class="content">

        <span class="eyebrow">ENGLISH CLUB</span>

        <h1>Data Anggota 👥</h1>

        <p class="intro">
            Kelola dan lihat data anggota English Club.
        </p>

        <div class="table-container">

            <table class="tabel">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Kelas</th>
                        <th>NIS</th>
                        <th>No HP</th>
                        <th>Jenis Kelamin</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                <?php
                $no = 1;

                while ($siswa = mysqli_fetch_assoc($data)) {
                ?>

                    <tr>
                        <td><?= $no++; ?></td>

                        <td><?= aman($siswa['nama']); ?></td>

                        <td><?= aman($siswa['kelas']); ?></td>

                        <td><?= aman($siswa['nis']); ?></td>

                        <td><?= aman($siswa['no_hp']); ?></td>

                        <td><?= aman($siswa['jenis_kelamin']); ?></td>

                        <td class="aksi">

                            <?php if (
                                isset($_SESSION['role']) &&
                                $_SESSION['role'] === 'admin'
                            ) { ?>

                                <a class="btn-edit"
                                   href="edit.php?id=<?= (int)$siswa['id_siswa']; ?>">
                                    Edit
                                </a>

                                <form
                                    class="form-hapus"
                                    action="hapus.php"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus anggota ini beserta data absensinya?');">

                                    <input
                                        type="hidden"
                                        name="id"
                                        value="<?= (int)$siswa['id_siswa']; ?>">

                                    <button class="btn-hapus" type="submit">
                                        Hapus
                                    </button>

                                </form>

                            <?php } else { ?>

                                <span>—</span>

                            <?php } ?>

                        </td>
                    </tr>

                <?php } ?>

                <?php if (mysqli_num_rows($data) === 0) { ?>

                    <tr>
                        <td colspan="7">
                            Belum ada data anggota.
                        </td>
                    </tr>

                <?php } ?>

                </tbody>

            </table>

        </div>

        <div class="info-box">
            <span>💡</span>
            <p>
                Fitur Edit dan Hapus hanya tersedia untuk admin
                yang sudah login.
            </p>
        </div>

    </main>

</div>

</body>
</html>
