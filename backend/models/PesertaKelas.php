<?php
class PesertaKelas {
    private $conn;
    private $table = "peserta_kelas";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll() {
        $query = "SELECT pk.*, k.nama_kelas, mk.nama_matkul, m.nama_mahasiswa 
                  FROM " . $this->table . " pk 
                  JOIN kelas k ON pk.kelas_id = k.id 
                  JOIN mata_kuliah mk ON k.matkul_id = mk.id 
                  JOIN mahasiswa m ON pk.mahasiswa_id = m.id 
                  ORDER BY pk.id DESC";
        $result = $this->conn->query($query);
        return $result;
    }

    public function enroll($kelas_id, $mahasiswa_id) {
        // Check if already enrolled
        $stmt = $this->conn->prepare("SELECT id FROM " . $this->table . " WHERE kelas_id = ? AND mahasiswa_id = ?");
        $stmt->bind_param("ii", $kelas_id, $mahasiswa_id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            return false; // Already enrolled
        }

        $stmt = $this->conn->prepare("INSERT INTO " . $this->table . " (kelas_id, mahasiswa_id) VALUES (?, ?)");
        $stmt->bind_param("ii", $kelas_id, $mahasiswa_id);
        return $stmt->execute();
    }

    public function unenroll($id) {
        $stmt = $this->conn->prepare("DELETE FROM " . $this->table . " WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function getByMahasiswa($mahasiswa_id) {
        $stmt = $this->conn->prepare("SELECT pk.*, k.nama_kelas, k.hari, k.jam_mulai, k.jam_selesai, k.ruangan, mk.nama_matkul, mk.sks, d.nama_dosen 
                                    FROM " . $this->table . " pk 
                                    JOIN kelas k ON pk.kelas_id = k.id 
                                    JOIN mata_kuliah mk ON k.matkul_id = mk.id 
                                    JOIN dosen d ON k.dosen_id = d.id 
                                    WHERE pk.mahasiswa_id = ?");
        $stmt->bind_param("i", $mahasiswa_id);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function getByKelas($kelas_id) {
        $stmt = $this->conn->prepare("SELECT pk.*, m.nama_mahasiswa, m.nim 
                                    FROM " . $this->table . " pk 
                                    JOIN mahasiswa m ON pk.mahasiswa_id = m.id 
                                    WHERE pk.kelas_id = ?");
        $stmt->bind_param("i", $kelas_id);
        $stmt->execute();
        return $stmt->get_result();
    }
}
?>
