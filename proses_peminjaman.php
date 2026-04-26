<?php
session_start();
require_once 'Database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama  = $_POST['p-nama-siswa']     ?? '';
    $alat  = $_POST['p-jenis-fasilitas'] ?? '';
    $tgl   = $_POST['p-tanggal']         ?? '';

    $db          = new Database();
    $peminjaman  = new Peminjaman($db);

    if ($peminjaman->tambah($nama, $alat, $tgl)) {
        header("Location: beranda.php#halaman-peminjaman");
        exit();
    } else {
        echo "Gagal menyimpan data peminjaman.";
    }
}
