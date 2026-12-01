<?php
$base  = '..';
$aktif = 'detail_pesanan';
include '../config/db.php';
$err = '';
$status_list = ['Belum Dikerjakan', 'Dipotong', 'Dijahit', 'Finishing', 'Selesai'];

if (isset($_POST['simpan'])) {
    $pesanan_id  = trim((string)($_POST['pesanan_id'] ?? ''));
    $barang_id   = trim((string)($_POST['barang_id'] ?? ''));
    $penjahit_id = trim((string)($_POST['penjahit_id'] ?? ''));
    $jumlah      = trim((string)($_POST['jumlah'] ?? ''));
    $status      = trim((string)($_POST['status_pengerjaan'] ?? ''));

    if ($pesanan_id === '' || $barang_id === '' || (int)$jumlah <= 0) {
        $err = 'Pesanan, barang, dan jumlah (> 0) wajib diisi!';
    } else {
        $sql = "INSERT INTO detail_pesanan (pesanan_id, barang_id, penjahit_id, jumlah, status_pengerjaan) VALUES ($1, $2, $3, $4, $5)";
        if (@pg_query_params($conn, $sql, [$pesanan_id, $barang_id, $penjahit_id === '' ? null : $penjahit_id, $jumlah, $status])) {
            header("Location: index.php?msg=" . urlencode("Detail pesanan berhasil ditambahkan"));
            exit;
        }
        $err = "Gagal menyimpan: " . pg_last_error($conn);
    }
}

$pesanan  = pg_query($conn, "SELECT p.pesanan_id, pl.nama_pelanggan FROM pesanan p JOIN pelanggan pl ON p.pelanggan_id = pl.pelanggan_id ORDER BY p.pesanan_id");
$barang   = pg_query($conn, "SELECT barang_id, nama_barang FROM barang ORDER BY nama_barang");
$penjahit = pg_query($conn, "SELECT pj.pegawai_id, pg.nama_pegawai, pj.spesialisasi FROM penjahit pj JOIN pegawai pg ON pj.pegawai_id = pg.pegawai_id ORDER BY pg.nama_pegawai");

include '../layout/header.php';
?>

<?php if ($err) echo '<p class="error">' . h($err) . '</p>'; ?>

<form method="POST">
    <h2>Tambah Detail Pesanan</h2>
    <div class="baris">
        <div class="field">
            <label>Pesanan</label>
            <select name="pesanan_id" required>
                <option value="">-- Pilih Pesanan --</option>
                <?php while ($ps = pg_fetch_assoc($pesanan)): ?>
                    <option value="<?= h($ps['pesanan_id']) ?>" <?= ($ps['pesanan_id'] == ($_POST['pesanan_id'] ?? '')) ? 'selected' : '' ?>>
                        #<?= h($ps['pesanan_id']) ?> - <?= h($ps['nama_pelanggan']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="field">
            <label>Barang</label>
            <select name="barang_id" required>
                <option value="">-- Pilih Barang --</option>
                <?php while ($br = pg_fetch_assoc($barang)): ?>
                    <option value="<?= h($br['barang_id']) ?>" <?= ($br['barang_id'] == ($_POST['barang_id'] ?? '')) ? 'selected' : '' ?>>
                        <?= h($br['nama_barang']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="field">
            <label>Penjahit</label>
            <select name="penjahit_id">
                <option value="">-- Belum Ditugaskan --</option>
                <?php while ($pj = pg_fetch_assoc($penjahit)): ?>
                    <option value="<?= h($pj['pegawai_id']) ?>" <?= ($pj['pegawai_id'] == ($_POST['penjahit_id'] ?? '')) ? 'selected' : '' ?>>
                        <?= h($pj['nama_pegawai']) ?> (<?= h($pj['spesialisasi']) ?>)
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="field">
            <label>Jumlah</label>
            <input type="number" name="jumlah" min="1" value="<?= h($_POST['jumlah'] ?? '1') ?>" placeholder="Jumlah" required>
        </div>
        <div class="field">
            <label>Status Pengerjaan</label>
            <select name="status_pengerjaan">
                <?php foreach ($status_list as $st): ?>
                    <option value="<?= h($st) ?>" <?= ($st === ($_POST['status_pengerjaan'] ?? '')) ? 'selected' : '' ?>><?= h($st) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <button type="submit" name="simpan">Simpan</button>
        <a href="index.php" class="batal">Batal</a>
    </div>
</form>

<?php include '../layout/footer.php'; ?>
