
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

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit("Metode tidak diizinkan!");
}

$id = $_POST['id'] ?? '';

if (!ctype_digit((string)$id) || (int)$id < 1) {
    exit("ID siswa tidak valid!");
}

$id = (int)$id;

mysqli_begin_transaction($koneksi);

try {

    // Hapus data absensi siswa terlebih dahulu
    $stmt = mysqli_prepare(
        $koneksi,
        "DELETE FROM absensi WHERE id_siswa = ?"
    );

    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    // Hapus data siswa
    $stmt = mysqli_prepare(
        $koneksi,
        "DELETE FROM siswa WHERE id_siswa = ?"
    );

    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    $terhapus = mysqli_stmt_affected_rows($stmt);

    mysqli_stmt_close($stmt);

    if ($terhapus < 1) {
        throw new Exception("Data siswa tidak ditemukan!");
    }

    mysqli_commit($koneksi);

    header("Location: data.php");
    exit;

} catch (Throwable $e) {

    mysqli_rollback($koneksi);

    http_response_code(500);
    echo "Gagal menghapus data. Silakan coba lagi.";

}

?>
