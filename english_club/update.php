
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

$id = $_POST['id'] ?? '';
$nama = trim($_POST['nama'] ?? '');
$kelas = trim($_POST['kelas'] ?? '');
$nis = trim($_POST['nis'] ?? '');
$no_hp = trim($_POST['no_hp'] ?? '');
$jenis_kelamin = $_POST['jenis_kelamin'] ?? '';

if (
    !ctype_digit((string)$id) ||
    (int)$id < 1 ||
    $nama === '' ||
    $kelas === '' ||
    $nis === '' ||
    $no_hp === '' ||
    !in_array($jenis_kelamin, ['Laki-laki', 'Perempuan'], true)
) {
    exit("Data tidak valid! Periksa kembali input lu.");
}

$id = (int)$id;

$stmt = mysqli_prepare(
    $koneksi,
    "UPDATE siswa
     SET nama = ?, kelas = ?, nis = ?,
         no_hp = ?, jenis_kelamin = ?
     WHERE id_siswa = ?"
);

mysqli_stmt_bind_param(
    $stmt,
    "sssssi",
    $nama,
    $kelas,
    $nis,
    $no_hp,
    $jenis_kelamin,
    $id
);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    header("Location: data.php");
    exit;
} else {
    mysqli_stmt_close($stmt);
    echo "Gagal mengubah data.";
}

?>
