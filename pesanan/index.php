<?php
$base = '..';
$menu = 'pesanan';
include '../config/db.php';
include '../layout/header.php';

$sql = "SELECT p.pesanan_id, pl.nama_pelanggan, pg.nama_pegawai AS nama_admin, p.tanggal_pesanan, p.total_harga
        FROM pesanan p
        JOIN pelanggan pl ON p.pelanggan_id = pl.pelanggan_id
        LEFT JOIN admin a ON p.admin_id = a.pegawai_id
        LEFT JOIN pegawai pg ON a.pegawai_id = pg.pegawai_id
        ORDER BY p.pesanan_id";
$result = pg_query($conn, $sql);
?>
<h2>Daftar Transaksi Pesanan</h2>
<?php if (isset($_GET['msg'])): ?><div class="alert-ok"><?= htmlspecialchars($_GET['msg']) ?></div><?php endif; ?>
<?php if (isset($_GET['err'])): ?><div class="alert-err"><?= htmlspecialchars($_GET['err']) ?></div><?php endif; ?>

<a href="create.php" class="btn">+ Buat Pesanan Baru</a>
<table>
    <tr>
        <th>ID Pesanan</th>
        <th>Nama Pelanggan</th>
        <th>Admin Penerima</th>
        <th>Tanggal Pesanan</th>
        <th>Total Harga (Rp)</th>
        <th>Aksi</th>
    </tr>
    <?php while ($row = pg_fetch_assoc($result)): ?>
    <tr>
        <td>#<?= $row['pesanan_id'] ?></td>
        <td><?= htmlspecialchars($row['nama_pelanggan']) ?></td>
        <td><?= htmlspecialchars($row['nama_admin'] ?? '-') ?></td>
        <td><?= htmlspecialchars($row['tanggal_pesanan']) ?></td>
        <td>Rp <?= number_format((float)$row['total_harga'], 0, ',', '.') ?></td>
        <td>
            <a href="edit.php?id=<?= $row['pesanan_id'] ?>" class="btn btn-edit">Edit</a>
            <a href="delete.php?id=<?= $row['pesanan_id'] ?>" class="btn btn-del" onclick="return confirm('Yakin ingin menghapus pesanan ini?')">Hapus</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>
