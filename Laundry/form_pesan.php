<!DOCTYPE html>
<html>
<head>
    <style>
        body {
            font-family: 'Segoe UI', Helvetica, Arial, sans-serif;
            background-color: #e9ecef;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
        }

        h3 {
            color: #333;
            font-size: 22px;
            margin-bottom: 20px;
            text-transform: uppercase;
        }

        form {
            background: #ffffff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 450px;
            box-sizing: border-box;

            font-size: 14px;
            color: #444;
            font-weight: bold;
        }

        input[type="text"],
        textarea {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            margin-bottom: 18px;
            border: 1px solid #ced4da;
            border-radius: 6px;
            box-sizing: border-box;
            font-size: 14px;
            background-color: #f8f9fa;
        }

        input:focus,
        textarea:focus {
            outline: none;
            border-color: #007bff;
            background-color: #fff;
        }

        textarea {
            min-height: 90px;
            resize: vertical;
        }

        button[type="submit"] {
            background-color: #bd2130;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 15px;
            font-weight: bold;
            width: 100%;
        }

        button[type="submit"]:hover {
            background-color: #bd2130;
        }

        a {
            display: block;
            text-align: center;
            margin-top: 15px;
            text-decoration: none;
            color: #dc3545;
            font-size: 14px;
            font-weight: bold;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <h3>Form Pemesanan</h3>

    <form action="proses_form_pemesanan.php" method="POST">

        Nama Pelanggan:
        <input type="text" name="nama" required>

        No KTP:
        <input type="text" name="no_ktp" required>

        No HP:
        <input type="text" name="no_hp" required>

        Alamat:
        <textarea name="alamat" required></textarea>

        <button type="submit">Simpan Tamu</button>

        <a href="index.php">Batal</a>
    </form>
</body>
</html>