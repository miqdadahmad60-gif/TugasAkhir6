<?php
session_start();
require_once 'Database.php';

$nama = $_GET['nama'] ?? '';

$db         = new Database();
$peminjaman = new Peminjaman($db);
$data       = $peminjaman->getByNama($nama);

if (!$data) {
    echo "Data tidak ditemukan.";
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Peminjaman</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="auth-form-container" style="max-width: 600px; margin: 50px auto;">
        <h2>Edit Peminjaman Fasilitas</h2>
        
        <form action="Prosesedit.php" method="POST">
            <input type="hidden" name="nama_lama" value="<?php echo htmlspecialchars($data['Nama']); ?>">

            <label class="label-soal">Nama Lengkap Siswa:</label>
            <input type="text" name="p-nama-siswa" class="input-kuis" value="<?php echo htmlspecialchars($data['Nama']); ?>">

            <label class="label-soal">Fasilitas yang Dipinjam:</label>
            <select name="p-jenis-fasilitas" class="input-kuis">
                <?php
                $opsi = ['Laboratorium RPL','Laboratorium Akuntansi','Aula Utama','Proyektor LCD','Laptop Sekolah'];
                foreach ($opsi as $o): ?>
                    <option value="<?php echo $o; ?>" <?php if($data['Alat'] == $o) echo 'selected'; ?>>
                        <?php echo $o; ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label class="label-soal">Tanggal Penggunaan:</label>
            <input type="date" name="p-tanggal" class="input-kuis" value="<?php echo htmlspecialchars($data['Tanggal']); ?>">

            <!-- SATU tombol Simpan -->
            <button type="submit" class="auth-button" style="margin-top:20px;">SIMPAN</button>
            <br><br>
            <a href="beranda.php#halaman-peminjaman">Batal</a>
        </form>
    </div>
</body>
</html>
