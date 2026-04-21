<?php
class Auth
{
    private $conn;
    public function __construct($db)
    {
        $this->conn = $db;

        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
    }
    public function login($email, $password)
    {
        $email = trim($email);
        $password = trim($password);
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE email=?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result && $result->num_rows > 0) {
            $user = $result->fetch_assoc();

            if ($user && password_verify($password, $user['password'])) {
                session_regenerate_id(true);
                $_SESSION['user'] = $user;
                return true;
            }
        }
        return false;
    }

    public function register($name, $email, $password)
    {
        $name = trim($name);
        $email = trim($email);
        $password = trim($password);
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE email=?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result && $result->num_rows > 0) {
            return false; // Email sudah terdaftar
        }
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->conn->prepare("INSERT INTO users
		(name, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $hashedPassword);
        return $stmt->execute();
    }

    public function logout()
    {
        $_SESSION = array();
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params["path"],
                $params["domain"],
                $params["secure"],
                $params["httponly"]
            );
        }
        session_destroy();
    }

    public function isLoggedIn()
    {
        return isset($_SESSION['user']);
    }

    public function getUser()
    {
        return $_SESSION['user'] ?? null;
    }

    public function getUserId()
    {
        $user = $this->getUser();
        return $user['id'] ?? null;
    }

    public function getUserName()
    {
        $user = $this->getUser();
        return $user['name'] ?? null;
    }

    public function getUserEmail()
    {
        $user = $this->getUser();
        return $user['email'] ?? null;
    }

    public function getUserRole()
    {
        $user = $this->getUser();
        return $user['role'] ?? null;
    }

}
?>