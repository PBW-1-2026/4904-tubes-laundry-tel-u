<?php

header("Content-Type: application/json");

include "koneksi.php";

$query = mysqli_query($conn,"
SELECT
id,
nama_layanan,
harga_per_kg
FROM services
");

$data = [];

while($row = mysqli_fetch_assoc($query))
{
    $data[] = $row;
}

echo json_encode([
    "status" => true,
    "data" => $data
]);