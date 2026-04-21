<?php
include '../../koneksi.php';

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    $user = mysqli_fetch_assoc($query);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['login'] = true;
        $_SESSION['email'] = $user['email'];

        header("Location: ../../admin/index.php");
        exit;
    } else {
        echo "Username atau password salah!";
    }
}
?>