<?php
    include 'koneksi.php';
    $nim = $_POST['nim'];   
    $nama = $_POST['nama'];
    $jurusan = $_POST['jurusan'];
    $query = mysqli_query($koneksi, "INSERT INTO mahasiswa (nim, nama, jurusan) VALUES ('$nim', '$nama', '$jurusan')");
    header("Location: crud.php");
?>