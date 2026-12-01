<?php
include '../config/db.php';
$id = $_GET['id'] ?? 0;

if (@pg_query_params($conn, "DELETE FROM pelanggan WHERE pelanggan_id=$1", [$id])) {
    header("Location: index.php?msg=" . urlencode("Data pelanggan berhasil dihapus"));
} else {
    header("Location: index.php?err=" . urlencode("Gagal menghapus: pelanggan masih memiliki data pesanan"));
}
exit;
