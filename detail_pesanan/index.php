<?php
$base = '..';
$menu = 'detail_pesanan';
include '../config/db.php';
include '../layout/header.php';

$sql = "SELECT dp.detail_id, dp.pesanan_id, pl.nama_pelanggan, b.nama_barang, b.satuan, dp.jumlah, pg.nama_pegawai AS nama_penjahit, dp.status_pengerjaan
        FROM detail_pesanan dp
        JOIN pesanan p ON dp.pesanan_id = p.pesanan_id
        JOIN pelanggan pl ON p.pelanggan_id = pl.pelanggan_id
        JOIN barang b ON dp.barang_id = b.barang_id
        LEFT JOIN penjahit pj ON dp.penjahit_id = pj.pegawai_id
        LEFT JOIN pegawai pg ON pj.pegawai_id = pg.pegawai_id
        ORDER BY dp.pesanan_id, dp.detail_id";
$result = pg_query($conn, $sql);
?>
<h2>Daftar Detail Item & Status Pengerjaan Jahit</h2>
<?php if (isset($_GET['msg'])): ?><div class="alert-ok"><?= htmlspecialchars($_GET['msg']) ?></div><?php endif; ?>
<?php if (isset($_GET['err'])): ?><div class="alert-err"><?= htmlspecialchars($_GET['err']) ?></div><?php endif; ?>

<a href="create.php" class="btn">+ Tambah Item Pesanan</a>
<table>
    <tr>
        <th>ID Detail</th>
        <th>No. Pesanan (Pemesan)</th>
        <th>Barang / Bahan</th>
        <th>Jumlah</th>
        <th>Penjahit</th>
        <th>Status Pengerjaan</th>
        <th>Aksi</th>
    </tr>
    <?php while ($row = pg_fetch_assoc($result)): ?>
    <?php $badgeClass = ($row['status_pengerjaan'] === 'Selesai') ? 'badge badge-done' : 'badge badge-prog'; ?>
    <tr>
        <td><?= $row['detail_id'] ?></td>
        <td>#<?= $row['pesanan_id'] ?> - <?= htmlspecialchars($row['nama_pelanggan']) ?></td>
        <td><?= htmlspecialchars($row['nama_barang']) ?></td>
        <td><?= $row['jumlah'] ?> <?= htmlspecialchars($row['satuan']) ?></td>
        <td><?= htmlspecialchars($row['nama_penjahit'] ?? 'Belum Ditugaskan') ?></td>
        <td><span class="<?= $badgeClass ?>"><?= htmlspecialchars($row['status_pengerjaan']) ?></span></td>
        <td>
            <a href="edit.php?id=<?= $row['detail_id'] ?>" class="btn btn-edit">Edit / Update Status</a>
            <a href="delete.php?id=<?= $row['detail_id'] ?>" class="btn btn-del" onclick="return confirm('Yakin ingin menghapus item pesanan ini?')">Hapus</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>
