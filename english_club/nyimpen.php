
<?php

include "cek_session.php";
include "koneksi.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit("Metode tidak diizinkan!");
}

$id_siswa = $_POST['id_siswa'] ?? null;
$status = $_POST['status'] ?? null;

if (
    !is_array($id_siswa) ||
    !is_array($status) ||
    count($id_siswa) === 0 ||
    count($id_siswa) !== count($status)
) {
    exit("Data absensi tidak valid!");
}

$status_valid = ['Hadir', 'Izin', 'Sakit', 'Alpa'];
$id_valid = [];

foreach ($id_siswa as $i => $id) {

    if (
        !is_string($id) ||
        !ctype_digit($id) ||
        (int)$id < 1 ||
        !isset($status[$i]) ||
        !is_string($status[$i]) ||
        !in_array($status[$i], $status_valid, true)
    ) {
        exit("Data absensi tidak valid!");
    }

    $id = (int)$id;

    if (in_array($id, $id_valid, true)) {
        exit("Ada siswa yang tercatat lebih dari sekali!");
    }

    $id_valid[] = $id;
}

$tanggal = date("Y-m-d");

mysqli_begin_transaction($koneksi);

try {

    $stmt = mysqli_prepare(
        $koneksi,
        "INSERT INTO absensi (id_siswa, tanggal, status)
         VALUES (?, ?, ?)"
    );

    foreach ($id_valid as $i => $id) {

        $status_siswa = $status[$i];

        mysqli_stmt_bind_param(
            $stmt,
            "iss",
            $id,
            $tanggal,
            $status_siswa
        );

        if (!mysqli_stmt_execute($stmt)) {
            throw new Exception("Gagal menyimpan absensi.");
        }
    }

    mysqli_stmt_close($stmt);
    mysqli_commit($koneksi);

    echo "Absensi berhasil disimpan!";

    echo '<br><a href="absensi.php">Kembali ke Absensi</a>';

} catch (Throwable $e) {

    mysqli_rollback($koneksi);

    if (isset($stmt) && $stmt instanceof mysqli_stmt) {
        mysqli_stmt_close($stmt);
    }

    http_response_code(500);
    echo "Gagal menyimpan absensi. Periksa data atau coba lagi.";

}

?>
