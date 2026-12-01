<?php
$base = '..';
$menu = 'pelanggan';
include '../config/db.php';
$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama   = trim($_POST['nama_pelanggan'] ?? '');
    $hp     = trim($_POST['no_hp'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');

    if ($nama === '' || $hp === '' || $alamat === '') {
        $err = 'Semua field wajib diisi dan tidak boleh kosong.';
    } elseif (!preg_match('/^(08|628)[0-9]{8,12}$/', $hp)) {
        $err = 'Format No. HP tidak valid. Harus diawali 08 atau 628 dan terdiri dari 10-14 digit angka.';
    } else {
        $sql = "INSERT INTO pelanggan (nama_pelanggan, no_hp, alamat) VALUES ($1, $2, $3)";
        $res = @pg_query_params($conn, $sql, [$nama, $hp, $alamat]);
        if ($res) {
            header("Location: index.php?msg=Data pelanggan berhasil ditambahkan");
            exit;
        }
        $err = "Gagal menyimpan ke database: " . pg_last_error($conn);
    }
}

include '../layout/header.php';
?>
<h2>Tambah Data Pelanggan</h2>
<?php if ($err): ?><div class="alert-err"><?= htmlspecialchars($err) ?></div><?php endif; ?>

<form method="POST">
    <div class="field">
        <label>Nama Pelanggan</label>
        <input type="text" name="nama_pelanggan" value="<?= htmlspecialchars($_POST['nama_pelanggan'] ?? '') ?>" required>
    </div>
    <div class="field">
        <label>No. HP (diawali 08 atau 628)</label>
        <input type="text" name="no_hp" value="<?= htmlspecialchars($_POST['no_hp'] ?? '') ?>" placeholder="Contoh: 081311110006" required>
    </div>
    <div class="field">
        <label>Alamat Lengkap</label>
        <input type="text" name="alamat" value="<?= htmlspecialchars($_POST['alamat'] ?? '') ?>" required>
    </div>
    <button type="submit" class="btn">Simpan Data</button>
    <a href="index.php" class="btn btn-sec">Batal</a>
</form>