<?php
include '../config/db.php';
$id = $_GET['id'] ?? 0;

if (@pg_query_params($conn, "DELETE FROM pesanan WHERE pesanan_id=$1", [$id])) {
    header("Location: index.php?msg=" . urlencode("Data pesanan berhasil dihapus"));
} else {
    header("Location: index.php?err=" . urlencode("Gagal menghapus: pesanan sudah memiliki data pembayaran"));
}
exit;
