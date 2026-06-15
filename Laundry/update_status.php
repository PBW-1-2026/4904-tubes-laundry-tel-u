<?php
include 'koneksi.php';

// Memastikan parameter ID dan Status baru dikirim melalui URL
if (isset($_GET['id']) && isset($_GET['status'])) {
    $id = intval($_GET['id']);
    $status_baru = mysqli_real_escape_string($conn, $_GET['status']);

    // Query untuk memperbarui kolom status_pesanan di database
    $query_update = "UPDATE orders SET status_pesanan = '$status_baru' WHERE id = $id";

    if (mysqli_query($conn, $query_update)) {
        echo "<script>
                alert('Status pesanan berhasil diperbarui menjadi $status_baru!');
                window.location.href = 'history.php';
              </script>";
        exit();
    } else {
        echo "Gagal memperbarui status: " . mysqli_error($conn);
    }
} else {
    header("Location: history.php");
    exit();
}
?>