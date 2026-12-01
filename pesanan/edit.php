<?php
$base = '..';
$menu = 'pesanan';
include '../config/db.php';
$id  = $_GET['id'] ?? 0;
$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pelanggan_id = $_POST['pelanggan_id'] ?? '';
    $admin_id     = ($_POST['admin_id'] ?? '') !== '' ? $_POST['admin_id'] : null;
    $tanggal      = $_POST['tanggal_pesanan'] ?? '';
    $total        = $_POST['total_harga'] ?? '';

    if ($pelanggan_id === '' || $tanggal === '' || $total === '') {
        $err = 'Pelanggan, tanggal pesanan, dan total harga wajib diisi.';
    } elseif ((float)$total < 0) {
        $err = 'Total harga tidak boleh bernilai negatif.';
    } else {
        $sql = "UPDATE pesanan SET pelanggan_id=$1, admin_id=$2, tanggal_pesanan=$3, total_harga=$4 WHERE pesanan_id=$5";
        if (@pg_query_params($conn, $sql, [$pelanggan_id, $admin_id, $tanggal, $total, $id])) {
            header("Location: index.php?msg=Transaksi pesanan berhasil diperbarui");
            exit;
        }
        $err = "Gagal memperbarui pesanan: " . pg_last_error($conn);
    }
}

$data = pg_fetch_assoc(pg_query_params($conn, "SELECT * FROM pesanan WHERE pesanan_id=$1", [$id]));
if (!$data) {
    header("Location: index.php?err=Data pesanan tidak ditemukan");
    exit;
}

$pelanggan_list = pg_fetch_all(pg_query($conn, "SELECT pelanggan_id, nama_pelanggan FROM pelanggan ORDER BY nama_pelanggan")) ?: [];
$admin_list     = pg_fetch_all(pg_query($conn, "SELECT a.pegawai_id, pg.nama_pegawai FROM admin a JOIN pegawai pg ON a.pegawai_id = pg.pegawai_id ORDER BY pg.nama_pegawai")) ?: [];

include '../layout/header.php';
?>
<h2>Ubah Transaksi Pesanan #<?= htmlspecialchars($data['pesanan_id']) ?></h2>
<?php if ($err): ?><div class="alert-err"><?= htmlspecialchars($err) ?></div><?php endif; ?>

<form method="POST">
    <div class="field">
        <label>Pelanggan Pemesan</label>
        <select name="pelanggan_id" required>
            <?php foreach ($pelanggan_list as $pl): ?>
                <option value="<?= $pl['pelanggan_id'] ?>" <?= $pl['pelanggan_id'] == $data['pelanggan_id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($pl['nama_pelanggan']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="field">
        <label>Admin Penanggung Jawab</label>
        <select name="admin_id">
            <option value="">-- Tanpa Admin --</option>
            <?php foreach ($admin_list as $ad): ?>
                <option value="<?= $ad['pegawai_id'] ?>" <?= $ad['pegawai_id'] == $data['admin_id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($ad['nama_pegawai']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="field">
        <label>Tanggal Pesanan</label>
        <input type="date" name="tanggal_pesanan" value="<?= htmlspecialchars($data['tanggal_pesanan']) ?>" required>
    </div>
    <div class="field">
        <label>Total Harga (Rp)</label>
        <input type="number" name="total_harga" min="0" step="any" value="<?= (float)$data['total_harga'] ?>" required>
    </div>
    <button type="submit" class="btn">Simpan Perubahan</button>
    <a href="index.php" class="btn btn-sec">Batal</a>
</form>
