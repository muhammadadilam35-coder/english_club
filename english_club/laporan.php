
<?php

include "cek_session.php";
include "koneksi.php";

$query = "
    SELECT
        siswa.nama,
        siswa.kelas,
        absensi.tanggal,
        absensi.status
    FROM absensi
    JOIN siswa
        ON absensi.id_siswa = siswa.id_siswa
    ORDER BY absensi.tanggal DESC, siswa.nama ASC
";

$data = mysqli_query($koneksi, $query);

if (!$data) {
    exit("Gagal mengambil data laporan.");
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
<html>
<head>
    <title>Laporan Absensi</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<?php include "menu.php"; ?>

<h1>Laporan Absensi English Club</h1>

<table class="tabel">

    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Kelas</th>
        <th>Tanggal</th>
        <th>Status</th>
    </tr>

    <?php
    $no = 1;

    while ($absen = mysqli_fetch_assoc($data)) {
    ?>

    <tr>
        <td><?= $no++; ?></td>
        <td><?= aman($absen['nama']); ?></td>
        <td><?= aman($absen['kelas']); ?></td>
        <td><?= aman($absen['tanggal']); ?></td>
        <td><?= aman($absen['status']); ?></td>
    </tr>

    <?php } ?>

</table>

<?php if (mysqli_num_rows($data) === 0) { ?>
    <p>Belum ada data absensi.</p>
<?php } ?>

</body>
</html>
