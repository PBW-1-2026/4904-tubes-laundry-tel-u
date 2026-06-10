<?php
include 'koneksi.php';

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nama_lengkap = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];
    $konfirmasi = $_POST['konfirmasi_password'];

    if ($password != $konfirmasi) {
        $error = "Konfirmasi password tidak cocok!";
    } else {

        $cek = mysqli_query(
            $conn,
            "SELECT * FROM tb_user WHERE username='$username'"
        );

        if (mysqli_num_rows($cek) > 0) {

            $error = "Username sudah digunakan!";

        } else {

            $hash = password_hash($password, PASSWORD_DEFAULT);

            $query = "INSERT INTO tb_user
                     (nama_lengkap, username, password)
                     VALUES
                     ('$nama_lengkap','$username','$hash')";

            if (mysqli_query($conn, $query)) {

                header("Location: login.php?register=success");
                exit();

            } else {

                $error = "Registrasi gagal!";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register Laundry Tel-U</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:'Segoe UI', sans-serif;
    background:#F5F5F5;
    display:flex;
    justify-content:center;
    align-items:center;
    min-height:100vh;
}

.container{
    width:420px;
    background:#FFFFFF;
    padding:35px;
    border-radius:20px;
    box-shadow:0 10px 30px rgba(0,0,0,0.1);
}

.logo{
    text-align:center;
    margin-bottom:25px;
}

.logo h2{
    color:#E1251B;
    margin-bottom:5px;
    font-size:34px;
}

.logo p{
    color:#777;
    font-size:14px;
}

.form-group{
    margin-bottom:15px;
}

.form-control{
    width:100%;
    padding:14px;
    border:1px solid #ddd;
    border-radius:10px;
    font-size:15px;
    transition:.3s;
}

.form-control:focus{
    outline:none;
    border-color:#E1251B;
    box-shadow:0 0 10px rgba(225,37,27,.15);
}

.btn-primary{
    width:100%;
    padding:14px;
    border:none;
    border-radius:10px;
    background:#E1251B;
    color:white;
    font-size:16px;
    font-weight:bold;
    cursor:pointer;
    transition:.3s;
}

.btn-primary:hover{
    background:#C21F16;
}

.error{
    background:#FFE5E5;
    color:#C00000;
    padding:12px;
    border-radius:8px;
    margin-bottom:15px;
    text-align:center;
}

.text-muted{
    margin-top:18px;
    text-align:center;
    color:#666;
    font-size:14px;
}

.text-muted a{
    color:#E1251B;
    text-decoration:none;
    font-weight:bold;
}

.text-muted a:hover{
    text-decoration:underline;
}

@media(max-width:500px){

    .container{
        width:90%;
        padding:25px;
    }
}

</style>

</head>
<body>

<div class="container">

    <div class="logo">
        <h2>Laundry Tel-U</h2>
        <p>Buat akun baru untuk melanjutkan</p>
    </div>

    <?php if(!empty($error)): ?>
        <div class="error">
            <?= $error ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <div class="form-group">
            <input
                type="text"
                name="nama_lengkap"
                class="form-control"
                placeholder="Nama Lengkap"
                required>
        </div>

        <div class="form-group">
            <input
                type="text"
                name="username"
                class="form-control"
                placeholder="Username"
                required>
        </div>

        <div class="form-group">
            <input
                type="password"
                name="password"
                class="form-control"
                placeholder="Password"
                required>
        </div>

        <div class="form-group">
            <input
                type="password"
                name="konfirmasi_password"
                class="form-control"
                placeholder="Konfirmasi Password"
                required>
        </div>

        <button type="submit" class="btn-primary">
            Daftar
        </button>

        <p class="text-muted">
            Sudah punya akun?
            <a href="login.php">Login di sini</a>
        </p>

    </form>

</div>

</body>
</html>