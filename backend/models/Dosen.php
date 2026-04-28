<?php
class Dosen {
    private $conn;
    private $table = "dosen";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll() {
        $query = "SELECT d.*, u.email FROM " . $this->table . " d 
                  JOIN users u ON d.user_id = u.id 
                  ORDER BY d.id DESC";
        $result = $this->conn->query($query);
        return $result;
    }

    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT d.*, u.email FROM " . $this->table . " d 
                                    JOIN users u ON d.user_id = u.id 
                                    WHERE d.id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function create($user_id, $kode, $nama) {
        $stmt = $this->conn->prepare("INSERT INTO " . $this->table . " (user_id, kode_dosen, nama_dosen) VALUES (?, ?, ?)");
        $stmt->bind_param("iss", $user_id, $kode, $nama);
        return $stmt->execute();
    }

    public function update($id, $kode, $nama) {
        $stmt = $this->conn->prepare("UPDATE " . $this->table . " SET kode_dosen = ?, nama_dosen = ? WHERE id = ?");
        $stmt->bind_param("ssi", $kode, $nama, $id);
        return $stmt->execute();
    }

    public function delete($id) {
        // Need to delete user as well? Usually yes.
        $dosen = $this->getById($id);
        $user_id = $dosen['user_id'];
        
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
