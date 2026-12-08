
<?php

session_start();

include "koneksi.php";

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

$stmt = mysqli_prepare(
    $koneksi,
    "SELECT username, password FROM admin WHERE username = ?"
);

mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);

$data = mysqli_stmt_get_result($stmt);
$admin = mysqli_fetch_assoc($data);

if ($admin && $password === $admin['password']) {

    session_regenerate_id(true);

    $_SESSION['admin'] = $admin['username'];
    $_SESSION['role'] = 'admin';

    header("Location: dashboard.php");
    exit;

} else {

    echo "Username atau password salah.";
}

mysqli_stmt_close($stmt);

?>
