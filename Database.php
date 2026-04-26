<?php
class Database {
    private $conn;
    public function __construct() {
        $this->conn = new mysqli("localhost", "root", "", "modul_webpro");
        if ($this->conn->connect_error) {
            die("Koneksi gagal: " . $this->conn->connect_error);
        }
    }
    public function getConn() {
        return $this->conn;
    }
}
class User {
    private $conn;
    public function __construct(Database $db) {
        $this->conn = $db->getConn();
    }
    public function login(string $email, string $password) {
        $stmt = $this->conn->prepare("SELECT * FROM smartschool WHERE Email = ? AND Password = ?");
        $stmt->bind_param("ss", $email, $password);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();
        return $user ?: false;
    }
    public function register(string $nama, string $email, string $password, string $role): bool {
        $stmt = $this->conn->prepare("INSERT INTO smartschool (Nama, Email, Password, Role) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $nama, $email, $password, $role);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }
}
class Peminjaman {
    private $conn;
    public function __construct(Database $db) {
        $this->conn = $db->getConn();
    }
    public function tambah(string $nama, string $alat, string $tanggal): bool {
        $stmt = $this->conn->prepare("INSERT INTO peminjaman (Nama, Alat, Tanggal) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $nama, $alat, $tanggal);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }
    public function getAll(): array {
        $result = $this->conn->query("SELECT * FROM peminjaman ORDER BY Tanggal DESC");
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        return $data;
    }
    public function getByNama(string $nama): ?array {
        $stmt = $this->conn->prepare("SELECT * FROM peminjaman WHERE Nama = ?");
        $stmt->bind_param("s", $nama);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $row ?: null;
    }
    public function update(string $namaLama, string $namaBaru, string $alat, string $tanggal): bool {
        $stmt = $this->conn->prepare("UPDATE peminjaman SET Nama=?, Alat=?, Tanggal=? WHERE Nama=?");
        $stmt->bind_param("ssss", $namaBaru, $alat, $tanggal, $namaLama);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }
    public function hapus(string $nama): bool {
        $stmt = $this->conn->prepare("DELETE FROM peminjaman WHERE Nama = ?");
        $stmt->bind_param("s", $nama);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }
}
class Materi {
    private $conn;
    private string $uploadDir = "upload/";

    public function __construct(Database $db) {
        $this->conn = $db->getConn();
    }
    public function simpan(string $id, string $judul, string $jurusan, array $file): bool {
        $namaFile = $this->uploadFile($file);
        if (!$namaFile) return false;

        $stmt = $this->conn->prepare("INSERT INTO materi (ID, Materi, Jurusan, File) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $id, $judul, $jurusan, $namaFile);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }
    public function getAll(): array {
        $result = $this->conn->query("SELECT * FROM materi");
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        return $data;
    }
    public function getById(string $id): ?array {
        $stmt = $this->conn->prepare("SELECT * FROM materi WHERE ID = ?");
        $stmt->bind_param("s", $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $row ?: null;
    }
    public function update(string $id, string $judul, string $jurusan, array $file = []): bool {
        if (!empty($file['name'])) {
            $namaFile = $this->uploadFile($file);
            if (!$namaFile) return false;
            $stmt = $this->conn->prepare("UPDATE materi SET Materi=?, Jurusan=?, File=? WHERE ID=?");
            $stmt->bind_param("ssss", $judul, $jurusan, $namaFile, $id);
        } else {
            $stmt = $this->conn->prepare("UPDATE materi SET Materi=?, Jurusan=? WHERE ID=?");
            $stmt->bind_param("sss", $judul, $jurusan, $id);
        }
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }
    public function hapus(string $id): bool {
        $stmt = $this->conn->prepare("DELETE FROM materi WHERE ID = ?");
        $stmt->bind_param("s", $id);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }
    private function uploadFile(array $file): ?string {
        if (empty($file['name'])) return null;
        $namaFile = basename($file['name']);
        $tmpPath  = $file['tmp_name'];
        if (!move_uploaded_file($tmpPath, $this->uploadDir . $namaFile)) {
            return null;
        }
        return $namaFile;
    }
}
