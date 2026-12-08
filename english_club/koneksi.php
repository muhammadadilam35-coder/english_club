<?php

$koneksi = mysqli_connect(
    "localhost",
    "root",
    "",
    "english_club"
);

if (!$koneksi) {
    die("Koneksi database gagal");
}

?>