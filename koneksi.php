<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_laundry";

$conn = mysqli_connect($host, $user, $pass, $db);
session_start();

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>