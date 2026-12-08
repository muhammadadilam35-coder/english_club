<!DOCTYPE html>
<html>
<head>
<title>Login Admin</title>

<link rel="stylesheet" href="css/style.css">

</head>
<script>
function lihatPassword() {
    var password = document.getElementById("password");

    if (password.type === "password") {
        password.type = "text";
    } else {
        password.type = "password";
    }
}
</script>
<body>

<h1>Login Admin English Club</h1>

<form action="ngecek.php" method="POST">

Username:
<input type="text" name="username">

<br><br>

Password:
<input type="password" name="password" id="password">

<button type="button" onclick="lihatPassword()">
    👁 Lihat
</button>

<br><br>

<button type="submit">
Login
</button>

</form>

</body>
</html>