<?php
session_start();
require_once 'Database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email    = $_POST["email"] ?? '';
    $password = $_POST["password"] ?? '';

    $db   = new Database();
    $user = new User($db);
    $data = $user->login($email, $password);

    if ($data) {
        // Simpan data user ke session
        $_SESSION['user']  = $data['Nama'];
        $_SESSION['role']  = $data['Role'];
        $_SESSION['email'] = $data['Email'];
        header("Location: beranda.php");
        exit();
    } else {
        header("Location: index.php?pesan=gagal");
        exit();
    }
}
