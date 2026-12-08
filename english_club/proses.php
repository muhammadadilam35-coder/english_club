<?php

include "koneksi.php";

$nama = $_POST['nama'];
$kelas = $_POST['kelas'];
$nis = $_POST['nis'];
$no_hp = $_POST['no_hp'];
$jenis_kelamin = $_POST['jenis_kelamin'];
$password = $_POST['password'];

$query = "INSERT INTO siswa
(nama, kelas, nis, no_hp, jenis_kelamin, `password`)
VALUES
('$nama', '$kelas', '$nis', '$no_hp', '$jenis_kelamin', '$password')";

$hasil = mysqli_query($koneksi, $query);

if ($hasil) {
    echo "Pendaftaran berhasil!";
} else {
    echo "Pendaftaran gagal!";
}

?>