<?php
$base = '..';
$menu = 'detail_pesanan';
include '../config/db.php';
$id  = $_GET['id'] ?? 0;
$err = '';
$status_opsi = ['Belum Dikerjakan', 'Dipotong', 'Dijahit', 'Finishing', 'Selesai'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pesanan_id  = $_POST['pesanan_id'] ?? '';
    $barang_id   = $_POST['barang_id'] ?? '';
    $penjahit_id = ($_POST['penjahit_id'] ?? '') !== '' ? $_POST['penjahit_id'] : null;
    $jumlah      = $_POST['jumlah'] ?? 0;
    $status      = $_POST['status_pengerjaan'] ?? 'Belum Dikerjakan';

    if ($pesanan_id === '' || $barang_id === '' || (int)$jumlah <= 0) {
        $err = 'Nomor pesanan, barang, dan jumlah (> 0) wajib diisi.';
    } else {
        $sql = "UPDATE detail_pesanan SET pesanan_id=$1, barang_id=$2, penjahit_id=$3, jumlah=$4, status_pengerjaan=$5 WHERE detail_id=$6";
        if (@pg_query_params($conn, $sql, [$pesanan_id, $barang_id, $penjahit_id, $jumlah, $status, $id])) {
            header("Location: index.php?msg=Detail dan status pengerjaan berhasil diperbarui");
            exit;
        }
        $err = "Gagal memperbarui item pesanan: " . pg_last_error($conn);
    }
}

$data = pg_fetch_assoc(pg_query_params($conn, "SELECT * FROM detail_pesanan WHERE detail_id=$1", [$id]));
if (!$data) {
    header("Location: index.php?err=Data detail pesanan tidak ditemukan");
    exit;
}

$pesanan_list  = pg_fetch_all(pg_query($conn, "SELECT p.pesanan_id, pl.nama_pelanggan FROM pesanan p JOIN pelanggan pl ON p.pelanggan_id = pl.pelanggan_id ORDER BY p.pesanan_id")) ?: [];
$barang_list   = pg_fetch_all(pg_query($conn, "SELECT barang_id, nama_barang, harga, satuan FROM barang ORDER BY nama_barang")) ?: [];
$penjahit_list = pg_fetch_all(pg_query($conn, "SELECT pj.pegawai_id, pg.nama_pegawai, pj.spesialisasi FROM penjahit pj JOIN pegawai pg ON pj.pegawai_id = pg.pegawai_id ORDER BY pg.nama_pegawai")) ?: [];

include '../layout/header.php';
?>
<h2>Ubah Detail & Status Pengerjaan #<?= htmlspecialchars($data['detail_id']) ?></h2>
<?php if ($err): ?><div class="alert-err"><?= htmlspecialchars($err) ?></div><?php endif; ?>

<form method="POST">
    <div class="field">
        <label>Nomor Pesanan</label>
        <select name="pesanan_id" required>
            <?php foreach ($pesanan_list as $ps): ?>
                <option value="<?= $ps['pesanan_id'] ?>" <?= $ps['pesanan_id'] == $data['pesanan_id'] ? 'selected' : '' ?>>
                    #<?= $ps['pesanan_id'] ?> - <?= htmlspecialchars($ps['nama_pelanggan']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="field">
        <label>Barang / Bahan Baku</label>
        <select name="barang_id" required>
            <?php foreach ($barang_list as $br): ?>
                <option value="<?= $br['barang_id'] ?>" <?= $br['barang_id'] == $data['barang_id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($br['nama_barang']) ?> (Rp <?= number_format((float)$br['harga'], 0, ',', '.') ?> / <?= htmlspecialchars($br['satuan']) ?>)
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="field">
        <label>Penjahit yang Ditugaskan</label>
        <select name="penjahit_id">
            <option value="">-- Belum Ditugaskan --</option>
            <?php foreach ($penjahit_list as $pj): ?>
                <option value="<?= $pj['pegawai_id'] ?>" <?= $pj['pegawai_id'] == $data['penjahit_id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($pj['nama_pegawai']) ?> (Spesialisasi: <?= htmlspecialchars($pj['spesialisasi']) ?>)
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="field">
        <label>Jumlah</label>
        <input type="number" name="jumlah" min="1" value="<?= htmlspecialchars($data['jumlah']) ?>" required>
    </div>
    <div class="field">
        <label>Status Pengerjaan</label>
        <select name="status_pengerjaan">
            <?php foreach ($status_opsi as $st): ?>
                <option value="<?= $st ?>" <?= $st === $data['status_pengerjaan'] ? 'selected' : '' ?>><?= $st ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <button type="submit" class="btn">Simpan Perubahan</button>
    <a href="index.php" class="btn btn-sec">Batal</a>
</form>
