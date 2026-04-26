<?php
session_start();
require_once 'Database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id      = $_POST["id"]      ?? '';
    $judul   = $_POST["judul"]   ?? '';
    $jurusan = $_POST["jurusan"] ?? '';
    $file    = $_FILES["file"]   ?? [];

    $db     = new Database();
    $materi = new Materi($db);

    // Satu tombol "Simpan" → create + upload file sekaligus
    if ($materi->simpan($id, $judul, $jurusan, $file)) {
        header("Location: beranda.php#halaman-pemberian-materi");
        exit();
    } else {
        echo "Gagal menyimpan materi atau mengunggah file.";
    }
}
