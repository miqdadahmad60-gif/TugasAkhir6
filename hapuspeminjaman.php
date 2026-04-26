<?php
session_start();
require_once 'Database.php';

$nama = $_GET['nama'] ?? '';

$db         = new Database();
$peminjaman = new Peminjaman($db);

if ($peminjaman->hapus($nama)) {
    header("Location: beranda.php?pesan=terhapus#halaman-peminjaman");
    exit();
} else {
    echo "Gagal menghapus data.";
}
