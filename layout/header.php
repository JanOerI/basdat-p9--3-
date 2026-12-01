<?php $aktif = $aktif ?? basename(dirname($_SERVER['SCRIPT_NAME'])); ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>CRUD Konveksi</title>
<style>
* { box-sizing: border-box; }
body { margin: 0; padding: 24px 16px; font: 15px/1.5 Arial, Helvetica, sans-serif; color: #4a3b40; background: #fdf8f8; }
.wrap { max-width: 1080px; margin: 0 auto; }
a { color: #c46d82; }

nav { display: flex; gap: 4px; margin-bottom: 20px; border-bottom: 1px solid #eed6dc; }
nav a { padding: 8px 16px; margin-bottom: -1px; color: #8c6d75; text-decoration: none; border: 1px solid transparent; border-bottom: 0; }
nav a:hover { color: #6e3b47; background: #faecef; }
nav a.aktif { color: #6e3b47; font-weight: bold; background: #f8dfe5; border-color: #e6c3cc; }

.sukses, .error { margin: 0 0 16px; padding: 8px 12px; border: 1px solid; }
.sukses { color: #2d6a4f; background: #eef7f2; border-color: #b7e4c7; }
.error { color: #9e3b4d; background: #fdf0f2; border-color: #f2c2cc; }

.atas { display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px; }
h2 { margin: 0 0 10px; font-size: 18px; color: #7d4955; }
.atas h2 { margin: 0; }
.btn { display: inline-block; padding: 6px 14px; color: #fff; background: #d98296; border: 1px solid #d98296; text-decoration: none; }
.btn:hover { background: #c76b80; border-color: #c76b80; }

form { margin-bottom: 20px; padding: 14px; background: #fdf2f4; border: 1px solid #f2d5dc; }
.baris { display: flex; flex-wrap: wrap; gap: 10px; align-items: flex-end; }
.field { display: flex; flex-direction: column; gap: 4px; }
.field label { font-size: 13px; font-weight: bold; color: #7d4955; }
input, select { padding: 6px 8px; font: inherit; color: #4a3b40; border: 1px solid #e6bfc8; background: #fff; }
button { padding: 6px 16px; font: inherit; color: #fff; background: #d98296; border: 1px solid #d98296; cursor: pointer; }
button:hover { background: #c76b80; border-color: #c76b80; }
.batal { padding: 6px 8px; }
:focus-visible { outline: 2px solid #d98296; outline-offset: 1px; }

table { width: 100%; border-collapse: collapse; background: #fff; }
th, td { padding: 8px 10px; text-align: left; border: 1px solid #f2dce1; }
th { background: #f8e5e9; color: #6e3b47; }
tr:hover td { background: #fef7f8; }
.aksi { white-space: nowrap; }
.aksi a.hapus { color: #c45b72; }
</style>
</head>
<body>
<div class="wrap">

<nav>
<?php foreach (['pelanggan' => 'Data Pelanggan', 'pesanan' => 'Data Pesanan', 'detail_pesanan' => 'Detail Pesanan'] as $k => $l): ?>
    <a href="<?= $base ?>/<?= $k ?>/index.php" class="<?= $k === $aktif ? 'aktif' : '' ?>"><?= $l ?></a>
<?php endforeach; ?>
</nav>