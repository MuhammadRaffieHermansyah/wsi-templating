<?php
include '../../koneksi.php';

if (isset($_POST['register'])) {
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $checkEmail = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    $checkName = mysqli_query($conn, "SELECT * FROM users WHERE name='$name'");

    if (mysqli_num_rows($checkEmail) > 0 || mysqli_num_rows($checkName) > 0) {
        echo "Email atau Nama sudah digunakan!";
    } else {
        if ($password !== $_POST['confirm_password']) {
            echo "Password tidak sama!";
        } else {
            $query = "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$password')";
            if (mysqli_query($conn, $query)) {
                header("Location: ../../frontend/pages/auth/login.php");
                exit;
            } else {
                echo "Gagal register!";
            }
        }
    }
}
?>