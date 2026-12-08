<!DOCTYPE html>
<html>

<head>

<title>Pendaftaran English Club</title>

<link rel="stylesheet" href="css/style.css">

</head>

<body>

<?php include "menu.php"; ?>


<h1>Pendaftaran English Club</h1>


<div class="card">

<form action="proses.php" method="POST">

<label>Nama Lengkap</label>
<input type="text" name="nama" required>


<label>Kelas</label>
<input type="text" name="kelas" required>


<label>NIS</label>
<input type="text" name="nis" required>


<label>No HP</label>
<input type="text" name="no_hp" required>

<label>Jenis Kelamin:</label><br>

<select name="jenis_kelamin" required>
    <option value="">-- Pilih Jenis Kelamin --</option>
    <option value="Laki-laki">Laki-laki</option>
    <option value="Perempuan">Perempuan</option>
</select>

<label>Password:</label><br>
<input type="password" name="password" required>

<br><br>


<button type="submit">
Daftar
</button>


</form>

</div>


</body>

</html>