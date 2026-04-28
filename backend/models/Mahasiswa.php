<?php
class Mahasiswa {
    private $conn;
    private $table = "mahasiswa";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll() {
        $query = "SELECT m.*, u.email, p.nama_prodi FROM " . $this->table . " m 
                  JOIN users u ON m.user_id = u.id 
                  JOIN prodi p ON m.prodi_id = p.id 
                  ORDER BY m.id DESC";
        $result = $this->conn->query($query);
        return $result;
    }

    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT m.*, u.email FROM " . $this->table . " m 
                                    JOIN users u ON m.user_id = u.id 
                                    WHERE m.id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function create($user_id, $prodi_id, $nim, $nama) {
        $stmt = $this->conn->prepare("INSERT INTO " . $this->table . " (user_id, prodi_id, nim, nama_mahasiswa) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iiss", $user_id, $prodi_id, $nim, $nama);
        return $stmt->execute();
    }

    public function update($id, $prodi_id, $nim, $nama) {
        $stmt = $this->conn->prepare("UPDATE " . $this->table . " SET prodi_id = ?, nim = ?, nama_mahasiswa = ? WHERE id = ?");
        $stmt->bind_param("issi", $prodi_id, $nim, $nama, $id);
        return $stmt->execute();
    }

    public function delete($id) {
        $mahasiswa = $this->getById($id);
        $user_id = $mahasiswa['user_id'];
        
        $stmt = $this->conn->prepare("DELETE FROM " . $this->table . " WHERE id = ?");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            $stmt_user = $this->conn->prepare("DELETE FROM users WHERE id = ?");
            $stmt_user->bind_param("i", $user_id);
            return $stmt_user->execute();
        }
        return false;
    }
}
?>
