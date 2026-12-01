<?php
$base  = '..';
$aktif = 'pesanan';
include '../config/db.php';
$err = '';

if (isset($_POST['simpan'])) {
    $pelanggan_id = trim((string)($_POST['pelanggan_id'] ?? ''));
    $admin_id     = trim((string)($_POST['admin_id'] ?? ''));
    $tanggal      = trim((string)($_POST['tanggal_pesanan'] ?? ''));
    $total        = trim((string)($_POST['total_harga'] ?? ''));

    if ($pelanggan_id === '' || $tanggal === '' || $total === '') {
        $err = 'Pelanggan, tanggal, dan total harga wajib diisi!';
    } else {
        $sql = "INSERT INTO pesanan (pelanggan_id, admin_id, tanggal_pesanan, total_harga) VALUES ($1, $2, $3, $4)";
        if (@pg_query_params($conn, $sql, [$pelanggan_id, $admin_id === '' ? null : $admin_id, $tanggal, $total])) {
            header("Location: index.php?msg=" . urlencode("Data pesanan berhasil ditambahkan"));
            exit;
        }
        $err = "Gagal menyimpan: " . pg_last_error($conn);
    }
}

$pelanggan = pg_query($conn, "SELECT pelanggan_id, nama_pelanggan FROM pelanggan ORDER BY nama_pelanggan");
$admin     = pg_query($conn, "SELECT a.pegawai_id, pg.nama_pegawai FROM admin a JOIN pegawai pg ON a.pegawai_id = pg.pegawai_id ORDER BY pg.nama_pegawai");

include '../layout/header.php';
?>

<?php if ($err) echo '<p class="error">' . h($err) . '</p>'; ?>

<form method="POST">
    <h2>Tambah Data Pesanan</h2>
    <div class="baris">
        <div class="field">
            <label>Pelanggan</label>
            <select name="pelanggan_id" required>
                <option value="">-- Pilih Pelanggan --</option>
                <?php while ($pl = pg_fetch_assoc($pelanggan)): ?>
                    <option value="<?= h($pl['pelanggan_id']) ?>" <?= ($pl['pelanggan_id'] == ($_POST['pelanggan_id'] ?? '')) ? 'selected' : '' ?>>
                        <?= h($pl['nama_pelanggan']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="field">
            <label>Admin</label>
            <select name="admin_id">
                <option value="">-- Tanpa Admin --</option>
                <?php while ($ad = pg_fetch_assoc($admin)): ?>
                    <option value="<?= h($ad['pegawai_id']) ?>" <?= ($ad['pegawai_id'] == ($_POST['admin_id'] ?? '')) ? 'selected' : '' ?>>
                        <?= h($ad['nama_pegawai']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="field">
            <label>Tanggal Pesanan</label>
            <input type="date" name="tanggal_pesanan" value="<?= h($_POST['tanggal_pesanan'] ?? date('Y-m-d')) ?>" required>
        </div>
        <div class="field">
            <label>Total Harga</label>
            <input type="number" name="total_harga" min="0" value="<?= h($_POST['total_harga'] ?? '') ?>" placeholder="Total Harga" required>
        </div>
        <button type="submit" name="simpan">Simpan</button>
        <a href="index.php" class="batal">Batal</a>
    </div>
</form>

<?php include '../layout/footer.php'; ?>
