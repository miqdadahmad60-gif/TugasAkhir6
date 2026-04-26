<?php
session_start();
require_once 'Database.php';
if (!isset($_SESSION['user'])) {
    header("Location: index.php?pesan=belum_login");
    exit();
}
$db         = new Database();
$peminjaman = new Peminjaman($db);
$materi     = new Materi($db);

$listPeminjaman = $peminjaman->getAll();
$listMateri     = $materi->getAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Smart School Kupang</title>
</head>
<body>
    <div class="user-bar">
        <span>👤 <?php echo htmlspecialchars($_SESSION['user']); ?> (<?php echo htmlspecialchars($_SESSION['role']); ?>)</span>
        <a href="logout.php" style="color:white;">Logout</a>
    </div>
    <div id="beranda" class="page-view active">
        <section class="hero">
            <div class="container">
                <h1>Smart School Kupang</h1>
                <p>Sekolah Menengah Kejuruan terdepan di Kupang yang menghasilkan lulusan berkompeten.</p>
            </div>
        </section>

        <section id="tentang">
            <div class="container">
                <h2 class="section-title">Akses Portal Sekolah</h2>
                <div class="features-grid">
                    <div onclick="showPage('halaman-pemberian-materi')" class="feature-item">
                        <span class="icon">👩‍🏫</span>
                        <h3>Ruang Guru</h3>
                        <p>Panel manajemen kuis, pemberian materi, dan kontrol kelas.</p>
                    </div>
                    <div onclick="showPage('halaman-peminjaman')" class="feature-item">
                        <span class="icon">🏢</span>
                        <h3>Peminjaman</h3>
                        <p>Layanan peminjaman laboratorium, ruang praktek, dan alat pendukung.</p>
                    </div>
                </div>
            </div>
        </section>
    </div>
    <div id="halaman-peminjaman" class="page-view">
        <div class="container">
            <button onclick="showPage('beranda')">← Kembali ke Beranda</button>
            <div class="auth-form-container" style="max-width: 600px; margin-top: 20px;">
                <h2 style="text-align:center">Form Peminjaman Fasilitas</h2>
                <form action="proses_peminjaman.php" method="POST">
                    <label class="label-soal">Nama Lengkap Siswa:</label>
                    <input type="text" name="p-nama-siswa" class="input-kuis" placeholder="Masukkan nama Anda" required>
                    
                    <label class="label-soal">Fasilitas yang Dipinjam:</label>
                    <select name="p-jenis-fasilitas" class="input-kuis">
                        <option value="Laboratorium RPL">Laboratorium RPL</option>
                        <option value="Laboratorium Akuntansi">Laboratorium Akuntansi</option>
                        <option value="Aula Utama">Aula Utama</option>
                        <option value="Proyektor LCD">Proyektor LCD</option>
                        <option value="Laptop Sekolah">Laptop Sekolah</option>
                    </select>
                    
                    <label class="label-soal">Tanggal Penggunaan:</label>
                    <input type="date" name="p-tanggal" class="input-kuis" required>

                    <!-- Satu tombol Simpan -->
                    <button type="submit" class="auth-button" style="margin-top:20px;">SIMPAN</button>
                </form>
            </div>

            <h2 style="margin-top:30px;">Daftar Peminjaman</h2>
            <table>
                <tr>
                    <th>Nama</th><th>Alat / Ruangan</th><th>Tanggal</th><th>Aksi</th>
                </tr>
                <?php foreach ($listPeminjaman as $row): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['Nama']); ?></td>
                    <td><?php echo htmlspecialchars($row['Alat']); ?></td>
                    <td><?php echo htmlspecialchars($row['Tanggal']); ?></td>
                    <td>
                        <a href="editpeminjaman.php?nama=<?php echo urlencode($row['Nama']); ?>">Edit</a> |
                        <a href="hapuspeminjaman.php?nama=<?php echo urlencode($row['Nama']); ?>"
                           onclick="return confirm('Hapus data ini?')">Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>
        </div>
    </div>
    <div id="halaman-pemberian-materi" class="page-view">
        <div class="container">
            <button onclick="showPage('beranda')">← Kembali ke Beranda</button>
            <div class="auth-form-container" style="max-width: 600px; margin-top: 20px;">
                <h2 style="text-align:center">Unggah Materi Baru</h2>
                <form action="uploadmateri.php" method="POST" enctype="multipart/form-data">
                    <label>ID Materi:</label>
                    <input type="text" name="id" class="input-kuis" required>
                    <label>Judul Materi:</label>
                    <input type="text" name="judul" class="input-kuis" placeholder="Judul Materi" required>
                    <label>Jurusan Penerima:</label>
                    <select name="jurusan" class="input-kuis">
                        <option value="RPL">RPL</option>
                        <option value="AK">AK</option>
                        <option value="AP">AP</option>
                        <option value="PM">PM</option>
                    </select>
                    <label>Pilih File PDF:</label>
                    <input type="file" name="file" class="input-kuis" accept="application/pdf" required>

                    <button type="submit" class="auth-button">SIMPAN</button>
                </form>
            </div>

            <h3 style="margin-top:30px;">Kelola Materi</h3>
            <table>
                <thead>
                    <tr><th>Judul</th><th>Jurusan</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($listMateri as $row): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['Materi']); ?></td>
                        <td><?php echo htmlspecialchars($row['Jurusan']); ?></td>
                        <td>
                            <a href="upload/<?php echo urlencode($row['File']); ?>" target="_blank">Lihat</a> |
                            <a href="editmateri.php?id=<?php echo urlencode($row['ID']); ?>">Edit</a> |
                            <a href="hapusmateri.php?id=<?php echo urlencode($row['ID']); ?>"
                               onclick="return confirm('Hapus materi ini?')">Hapus</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        function showPage(pageId) {
            document.querySelectorAll('.page-view').forEach(p => p.classList.remove('active'));
            const target = document.getElementById(pageId);
            if (target) target.classList.add('active');
        }

        window.onload = function() {
            const hash = window.location.hash.substring(1);
            if (hash) {
                showPage(hash);
                const el = document.getElementById(hash);
                if (el) el.scrollIntoView({ behavior: 'smooth' });
            }
        };
    </script>
</body>
</html>
