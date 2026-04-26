<?php
session_start();
require_once 'Database.php';

$id = $_GET["id"] ?? '';

$db     = new Database();
$materi = new Materi($db);

if ($materi->hapus($id)) {
    header("Location: beranda.php#halaman-pemberian-materi");
    exit();
} else {
    echo "Gagal menghapus materi.";
}
