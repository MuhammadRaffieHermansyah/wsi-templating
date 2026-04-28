<?php
class MataKuliah {
    private $conn;
    private $table = "mata_kuliah";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll() {
        $query = "SELECT mk.*, p.nama_prodi FROM " . $this->table . " mk 
                  JOIN prodi p ON mk.prodi_id = p.id 
                  ORDER BY mk.id DESC";
        $result = $this->conn->query($query);
        return $result;
    }

    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM " . $this->table . " WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function create($prodi_id, $kode, $nama, $sks) {
        $stmt = $this->conn->prepare("INSERT INTO " . $this->table . " (prodi_id, kode_matkul, nama_matkul, sks) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("issi", $prodi_id, $kode, $nama, $sks);
        return $stmt->execute();
    }

    public function update($id, $prodi_id, $kode, $nama, $sks) {
        $stmt = $this->conn->prepare("UPDATE " . $this->table . " SET prodi_id = ?, kode_matkul = ?, nama_matkul = ?, sks = ? WHERE id = ?");
        $stmt->bind_param("issii", $prodi_id, $kode, $nama, $sks, $id);
        return $stmt->execute();
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM " . $this->table . " WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
?>
