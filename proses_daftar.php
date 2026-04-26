<?php
require_once 'Database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama     = $_POST["nama"]     ?? '';
    $email    = $_POST["email"]    ?? '';
    $password = $_POST["password"] ?? '';
    $role     = $_POST["role"]     ?? 'murid';

    $db   = new Database();
    $user = new User($db);

    if ($user->register($nama, $email, $password, $role)) {
        header("Location: index.php?status=sukses");
        exit();
    } else {
        echo "<p style='color:red;'>Pendaftaran gagal. Coba lagi.</p>";
    }
}
