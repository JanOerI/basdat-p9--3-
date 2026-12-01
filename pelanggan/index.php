<?php
$base  = '..';
$aktif = 'pelanggan';
include '../config/db.php';
include '../layout/header.php';

$rows = pg_query($conn, "SELECT pelanggan_id, nama_pelanggan, no_hp, alamat FROM pelanggan ORDER BY pelanggan_id");
?>

<?php if (!empty($_GET['msg'])) echo '<p class="sukses">' . h($_GET['msg']) . '</p>'; ?>
<?php if (!empty($_GET['err'])) echo '<p class="error">' . h($_GET['err']) . '</p>'; ?>

<div class="atas">
    <h2>Data Pelanggan</h2>
    <a href="create.php" class="btn">+ Tambah Data Pelanggan</a>
</div>

<table>
    <tr>
        <th>ID</th>
        <th>Nama Pelanggan</th>
        <th>No. HP</th>
        <th>Alamat</th>
        <th>Aksi</th>
    </tr>
    <?php while ($r = pg_fetch_assoc($rows)): ?>
    <tr>
        <td><?= h($r['pelanggan_id']) ?></td>
        <td><?= h($r['nama_pelanggan']) ?></td>
        <td><?= h($r['no_hp']) ?></td>
        <td><?= h($r['alamat']) ?></td>
        <td class="aksi">
            <a href="edit.php?id=<?= h($r['pelanggan_id']) ?>">Edit</a> |
            <a href="delete.php?id=<?= h($r['pelanggan_id']) ?>" class="hapus" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

<?php include '../layout/footer.php'; ?>
