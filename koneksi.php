<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "laundry_telyu";

$conn = mysqli_connect($host, $user, $pass, $db);
session_start();

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>