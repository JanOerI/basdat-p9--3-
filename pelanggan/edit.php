<?php
$base  = '..';
$aktif = 'pelanggan';
include '../config/db.php';
$id  = $_GET['id'] ?? 0;
$err = '';

if (isset($_POST['update'])) {
    $id_post = $_POST['pelanggan_id'];
    $nama    = trim((string)($_POST['nama_pelanggan'] ?? ''));
    $hp      = trim((string)($_POST['no_hp'] ?? ''));
    $alamat  = trim((string)($_POST['alamat'] ?? ''));

    if ($nama === '' || $hp === '' || $alamat === '') {
        $err = 'Semua field wajib diisi!';
    } else {
        $sql = "UPDATE pelanggan SET nama_pelanggan=$1, no_hp=$2, alamat=$3 WHERE pelanggan_id=$4";
        if (@pg_query_params($conn, $sql, [$nama, $hp, $alamat, $id_post])) {
            header("Location: index.php?msg=" . urlencode("Data pelanggan berhasil diubah"));
            exit;
        }
        $err = "Gagal update: " . pg_last_error($conn);
    }
}

$q = pg_query_params($conn, "SELECT * FROM pelanggan WHERE pelanggan_id=$1", [$id]);
$e = pg_fetch_assoc($q);

include '../layout/header.php';
?>

<?php if ($err) echo '<p class="error">' . h($err) . '</p>'; ?>

<?php if ($e): ?>
<form method="POST">
    <h2>Edit Data Pelanggan</h2>
    <div class="baris">
        <input type="hidden" name="pelanggan_id" value="<?= h($e['pelanggan_id']) ?>">
        <div class="field">
            <label>Nama Pelanggan</label>
            <input type="text" name="nama_pelanggan" value="<?= h($e['nama_pelanggan']) ?>" placeholder="Nama Pelanggan" required>
        </div>
        <div class="field">
            <label>No. HP</label>
            <input type="text" name="no_hp" value="<?= h($e['no_hp']) ?>" placeholder="08..." required>
        </div>
        <div class="field">
            <label>Alamat</label>
            <input type="text" name="alamat" value="<?= h($e['alamat']) ?>" placeholder="Alamat" required>
        </div>
        <button type="submit" name="update">Update</button>
        <a href="index.php" class="batal">Batal</a>
    </div>
</form>
<?php else: ?>
    <p class="error">Data tidak ditemukan.</p>
<?php endif; ?>

<?php include '../layout/footer.php'; ?>
