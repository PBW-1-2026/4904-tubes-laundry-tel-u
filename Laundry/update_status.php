<?php
include 'koneksi.php';
if(isset($_POST['id']))
{
    $id = intval($_POST['id']);

    $query = "
    UPDATE orders
    SET status_pesanan='Selesai'
    WHERE id='$id'
    ";

    if(mysqli_query($conn, $query))
    {
        echo "success";
    }
    else
    {
        echo "error";
    }
}