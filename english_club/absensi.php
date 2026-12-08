
<?php

include "cek_session.php";
include "koneksi.php";

$data = mysqli_query(
    $koneksi,
    "SELECT id_siswa, nama FROM siswa ORDER BY nama ASC"
);

if (!$data) {
    exit("Gagal mengambil data siswa.");
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Absensi English Club</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<?php include "menu.php"; ?>

<h1>Absensi English Club</h1>

<form action="nyimpen.php" method="POST">

    <table class="tabel">
        <tr>
            <th>Nama</th>
            <th>Status</th>
        </tr>

        <?php while ($siswa = mysqli_fetch_assoc($data)) { ?>

        <tr>
            <td>
                <?= htmlspecialchars(
                    $siswa['nama'],
                    ENT_QUOTES,
                    'UTF-8'
                ); ?>

                <input
                    type="hidden"
                    name="id_siswa[]"
                    value="<?= (int)$siswa['id_siswa']; ?>"
                >
            </td>

            <td>
                <select name="status[]" required>
                    <option value="Hadir">Hadir</option>
                    <option value="Izin">Izin</option>
                    <option value="Sakit">Sakit</option>
                    <option value="Alpa">Alpa</option>
                </select>
            </td>
        </tr>

        <?php } ?>

    </table>

    <br>

    <button type="submit">Simpan Absensi</button>

</form>

</body>
</html>
