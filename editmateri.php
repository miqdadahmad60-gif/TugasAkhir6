<?php
session_start();
require_once 'Database.php';
$id = $_GET["id"] ?? '';
$db     = new Database();
$materi = new Materi($db);
$row    = $materi->getById($id);
if (!$row) {
    echo "Materi tidak ditemukan.";
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <title>Edit Materi</title>
</head>
<body>
    <div class="container">
        <div class="auth-form-container" style="max-width: 600px; margin: 30px auto;">
            <h2 style="text-align:center">Perbarui Materi</h2>
            
            <form action="updatemateri.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?php echo htmlspecialchars($row['ID']); ?>">

                <label class="label-soal">Judul Materi:</label>
                <input type="text" name="judul" class="input-kuis" value="<?php echo htmlspecialchars($row['Materi']); ?>">

                <label class="label-soal">Jurusan Penerima:</label>
                <select name="jurusan" class="input-kuis">
                    <?php foreach (['RPL','AK','AP','PM'] as $j): ?>
                        <option value="<?php echo $j; ?>" <?php if($row['Jurusan'] == $j) echo 'selected'; ?>>
                            <?php echo $j; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <label class="label-soal">Pilih File PDF (Kosongkan jika tidak diubah):</label>
                <input type="file" name="file" class="input-kuis" accept="application/pdf">
                <button class="auth-button" type="submit">SIMPAN</button>
            </form>
        </div>
    </div>
</body>
</html>
