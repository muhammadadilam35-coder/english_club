
<?php

session_start();

if (
    !isset($_SESSION['role']) ||
    $_SESSION['role'] !== 'admin'
) {
    http_response_code(403);
    exit("Akses ditolak!");
}

include "koneksi.php";

$id = $_GET['id'] ?? '';

if (!ctype_digit((string)$id) || (int)$id < 1) {
    exit("ID siswa tidak valid!");
}

$id = (int)$id;

$stmt = mysqli_prepare(
    $koneksi,
    "SELECT * FROM siswa WHERE id_siswa = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$hasil = mysqli_stmt_get_result($stmt);
$siswa = mysqli_fetch_assoc($hasil);

mysqli_stmt_close($stmt);

if (!$siswa) {
    exit("Data siswa tidak ditemukan!");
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
    <title>Edit Data Anggota</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<h1>Edit Data Anggota</h1>

<form action="update.php" method="POST">

    <input type="hidden" name="id"
           value="<?= aman($siswa['id_siswa']); ?>">

    Nama:
    <input type="text" name="nama"
           value="<?= aman($siswa['nama']); ?>" required>

    <br><br>

    Kelas:
    <input type="text" name="kelas"
           value="<?= aman($siswa['kelas']); ?>" required>

    <br><br>

    NIS:
    <input type="text" name="nis"
           value="<?= aman($siswa['nis']); ?>" required>

    <br><br>

    No HP:
    <input type="text" name="no_hp"
           value="<?= aman($siswa['no_hp']); ?>" required>

    <br><br>

    Jenis Kelamin:
    <br>

    <select name="jenis_kelamin" required>
        <option value="">-- Pilih --</option>

        <option value="Laki-laki"
            <?= $siswa['jenis_kelamin'] === 'Laki-laki'
                ? 'selected' : ''; ?>>
            Laki-laki
        </option>

        <option value="Perempuan"
            <?= $siswa['jenis_kelamin'] === 'Perempuan'
                ? 'selected' : ''; ?>>
            Perempuan
        </option>
    </select>

    <br><br>

    <button type="submit">Simpan Perubahan</button>

</form>

</body>
</html>
