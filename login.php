<?php
include 'koneksi.php';
session_start();

$error = "";
// tessss
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $sql = "SELECT id, password FROM tb_user WHERE username = '$username'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {

        $row = mysqli_fetch_assoc($result);

        if (password_verify($password, $row['password'])) {

            $_SESSION['id'] = $row['id'];

            header('Location: index.php');
            exit();

        } else {
            $error = "Username atau Password salah!";
        }

    } else {
        $error = "Username atau Password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Laundry Tel-U</title>

    <script>
        window.onload = function() {
            const urlParams = new URLSearchParams(window.location.search);

            if (urlParams.get('register') === 'success') {
                alert('Registrasi berhasil! Silakan login.');
            }
        }
    </script>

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
            width:400px;
            background:#FFFFFF;
            padding:35px;
            border-radius:20px;
            box-shadow:0 10px 30px rgba(0,0,0,0.1);
            border-top:none;
        }

        .logo{
            text-align:center;
            margin-bottom:25px;
        }

        .logo h2{
            color:#E1251B;
            margin-bottom:5px;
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
            transition:0.3s;
        }

        .form-control:focus{
            outline:none;
            border-color:#E1251B;
            box-shadow:0 0 10px rgba(225,37,27,0.2);
        }

        .btn-primary{
            width:100%;
            padding:14px;
            background:#E1251B;
            color:white;
            border:none;
            border-radius:10px;
            font-size:16px;
            font-weight:bold;
            cursor:pointer;
            box-shadow: 0 4px 10px rgba(225,37,27,0.35);
            border-bottom: 3px solid #B71C1C;
        }

        .btn-primary:hover{
            background:#C21F16;
        }

        .btn-primary:active{
            background:#B71C1C;
        }
        .btn-primary a {
            color: #FFFFFF;
            text-decoration: none;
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

            .logo img{
                width:80px;
            }
        }

    </style>
</head>

<body>

<div class="container">

    <div class="logo">
        <h2>Laundry Tel-U</h2>
        <p>Silakan login untuk melanjutkan</p>
    </div>

    <?php if(!empty($error)): ?>
        <div class="error">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <div class="form-group">
            <input
                type="text"
                name="username"
                class="form-control"
                placeholder="Masukkan Username"
                required>
        </div>

        <div class="form-group">
            <input
                type="password"
                name="password"
                class="form-control"
                placeholder="Masukkan Password"
                required>
        </div>

        <button type="submit" class="btn-primary">
            Login
        </button>

        <p class="text-muted">
            Belum punya akun?
            <a href="register.php">Daftar di sini</a>
        </p>

    </form>

</div>

</body>
</html>