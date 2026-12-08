<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login User - English Club</title>

    <link rel="stylesheet" href="css/login_user.css">
</head>

<body>

<div class="login-container">

    <div class="login-left">

        <div class="logo">🎓</div>

        <h1>English Club</h1>

        <p>
            Welcome back!<br>
            Silakan login untuk mengakses<br>
            data dan aktivitas English Club.
        </p>

    </div>


    <div class="login-right">

        <h2>Login User</h2>

        <p class="subtitle">
            Masuk menggunakan NIS dan password kamu.
        </p>

        <form action="cek_user.php" method="POST">

            <div class="input-group">

                <label>NIS</label>

                <div class="input-box">

                    <input
                        type="text"
                        name="nis"
                        placeholder="Masukkan NIS"
                        required
                    >

                    <span>👤</span>

                </div>

            </div>


            <div class="input-group">

                <label>Password</label>

                <div class="input-box">

                    <input
                        type="password"
                        name="password"
                        id="password"
                        placeholder="Masukkan password"
                        required
                    >

                    <span>🔒</span>

                </div>

                <label class="show-password">

                    <input
                        type="checkbox"
                        onclick="lihatPassword()"
                    >

                    Tampilkan password

                </label>

            </div>


            <button type="submit" class="login-btn">
                Login
            </button>

        </form>


        <div class="back">
            <a href="index.php">← Kembali</a>
        </div>

    </div>

</div>


<script>

function lihatPassword() {

    const password = document.getElementById("password");

    if (password.type === "password") {
        password.type = "text";
    } else {
        password.type = "password";
    }

}

</script>

</body>
</html>