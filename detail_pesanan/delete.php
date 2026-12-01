<?php
include '../config/db.php';
$id = $_GET['id'] ?? 0;

if (@pg_query_params($conn, "DELETE FROM detail_pesanan WHERE detail_id=$1", [$id])) {
    header("Location: index.php?msg=" . urlencode("Detail pesanan berhasil dihapus"));
} else {
    header("Location: index.php?err=" . urlencode("Gagal menghapus data"));
}
exit;
