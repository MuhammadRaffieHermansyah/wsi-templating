<?php
class Kelas {
    private $conn;
    private $table = "kelas";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll() {
        $query = "SELECT k.*, mk.nama_matkul, d.nama_dosen FROM " . $this->table . " k 
                  JOIN mata_kuliah mk ON k.matkul_id = mk.id 
                  JOIN dosen d ON k.dosen_id = d.id 
                  ORDER BY k.id DESC";
        $result = $this->conn->query($query);
        return $result;
    }

    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM " . $this->table . " WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function create($matkul_id, $dosen_id, $nama_kelas, $hari, $jam_mulai, $jam_selesai, $ruangan) {
        $stmt = $this->conn->prepare("INSERT INTO " . $this->table . " (matkul_id, dosen_id, nama_kelas, hari, jam_mulai, jam_selesai, ruangan) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("iisssss", $matkul_id, $dosen_id, $nama_kelas, $hari, $jam_mulai, $jam_selesai, $ruangan);
        return $stmt->execute();
    }

    public function update($id, $matkul_id, $dosen_id, $nama_kelas, $hari, $jam_mulai, $jam_selesai, $ruangan) {
        $stmt = $this->conn->prepare("UPDATE " . $this->table . " SET matkul_id = ?, dosen_id = ?, nama_kelas = ?, hari = ?, jam_mulai = ?, jam_selesai = ?, ruangan = ? WHERE id = ?");
        $stmt->bind_param("iisssssi", $matkul_id, $dosen_id, $nama_kelas, $hari, $jam_mulai, $jam_selesai, $ruangan, $id);
        return $stmt->execute();
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM " . $this->table . " WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function getByDosen($dosen_id) {
        $stmt = $this->conn->prepare("SELECT k.*, mk.nama_matkul FROM " . $this->table . " k 
                                    JOIN mata_kuliah mk ON k.matkul_id = mk.id 
                                    WHERE k.dosen_id = ?");
        $stmt->bind_param("i", $dosen_id);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function getByProdi($prodi_id) {
        $stmt = $this->conn->prepare("SELECT k.*, mk.nama_matkul, d.nama_dosen, mk.sks 
                                    FROM " . $this->table . " k 
                                    JOIN mata_kuliah mk ON k.matkul_id = mk.id 
                                    JOIN dosen d ON k.dosen_id = d.id 
                                    WHERE mk.prodi_id = ?");
        $stmt->bind_param("i", $prodi_id);
        $stmt->execute();
        return $stmt->get_result();
    }
}
?>
