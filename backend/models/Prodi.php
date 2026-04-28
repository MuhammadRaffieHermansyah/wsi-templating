<?php
class Prodi {
    private $conn;
    private $table = "prodi";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll() {
        $query = "SELECT p.*, j.nama_jurusan FROM " . $this->table . " p 
                  JOIN jurusan j ON p.jurusan_id = j.id 
                  ORDER BY p.id DESC";
        $result = $this->conn->query($query);
        return $result;
    }

    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM " . $this->table . " WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function create($jurusan_id, $kode, $nama) {
        $stmt = $this->conn->prepare("INSERT INTO " . $this->table . " (jurusan_id, kode_prodi, nama_prodi) VALUES (?, ?, ?)");
        $stmt->bind_param("iss", $jurusan_id, $kode, $nama);
        return $stmt->execute();
    }

    public function update($id, $jurusan_id, $kode, $nama) {
        $stmt = $this->conn->prepare("UPDATE " . $this->table . " SET jurusan_id = ?, kode_prodi = ?, nama_prodi = ? WHERE id = ?");
        $stmt->bind_param("issi", $jurusan_id, $kode, $nama, $id);
        return $stmt->execute();
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM " . $this->table . " WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
?>
