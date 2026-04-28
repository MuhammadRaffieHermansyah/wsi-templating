<?php
class Jurusan {
    private $conn;
    private $table = "jurusan";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll() {
        $query = "SELECT * FROM " . $this->table . " ORDER BY id DESC";
        $result = $this->conn->query($query);
        return $result;
    }

    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM " . $this->table . " WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function create($kode, $nama) {
        $stmt = $this->conn->prepare("INSERT INTO " . $this->table . " (kode_jurusan, nama_jurusan) VALUES (?, ?)");
        $stmt->bind_param("ss", $kode, $nama);
        return $stmt->execute();
    }

    public function update($id, $kode, $nama) {
        $stmt = $this->conn->prepare("UPDATE " . $this->table . " SET kode_jurusan = ?, nama_jurusan = ? WHERE id = ?");
        $stmt->bind_param("ssi", $kode, $nama, $id);
        return $stmt->execute();
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM " . $this->table . " WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
?>
