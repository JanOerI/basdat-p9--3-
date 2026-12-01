<?php
$host     = 'localhost';
$port     = '5432';
$dbname   = 'konveksi';
$user     = 'postgres';
$password = 'root';

$conn = pg_connect("host=$host port=$port dbname=$dbname user=$user password=$password");
if (!$conn) {
    die("Koneksi database gagal: " . pg_last_error());
}

function h($s) {
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}
