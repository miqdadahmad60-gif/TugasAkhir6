<?php
session_start();
require_once 'Database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $namaLama = $_POST['nama_lama']         ?? '';
    $namaBaru = $_POST['p-nama-siswa']       ?? '';
    $alat     = $_POST['p-jenis-fasilitas']  ?? '';
    $tgl      = $_POST['p-tanggal']          ?? '';

    $db         = new Database();
    $peminjaman = new Peminjaman($db);

    if ($peminjaman->update($namaLama, $namaBaru, $alat, $tgl)) {
        header("Location: beranda.php?pesan=update_berhasil#halaman-peminjaman");
        exit();
    } else {
        echo "Gagal update data peminjaman.";
    }
}
