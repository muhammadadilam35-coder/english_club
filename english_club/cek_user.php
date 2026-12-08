<?php

session_start();

include "koneksi.php";

$nis = $_POST['nis'];
$password = $_POST['password'];

$query = mysqli_query($koneksi,
    "SELECT * FROM siswa
     WHERE nis='$nis'
     AND `password`='$password'"
);

$data = mysqli_fetch_assoc($query);

if ($data) {

    $_SESSION['role'] = 'user';
    $_SESSION['id_siswa'] = $data['id_siswa'];
    $_SESSION['username_user'] = $data['nis'];

    header("Location: dashboard_user.php");
    exit;

} else {

    echo "NIS atau password salah";

}

?>