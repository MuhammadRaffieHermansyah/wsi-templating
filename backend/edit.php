<?php
include 'koneksi.php';

$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM mahasiswa WHERE id = $id");
$row = mysqli_fetch_assoc($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="update.php" method="post" style="display: flex; flex-direction: column; gap: 10px; width: 30%;">
        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
        <label for="nim">NIM</label>
        <input type="text" name="nim" id="nim" value="<?php echo $row['nim']; ?>">
        <label for="nama">Nama</label>
        <input type="text" name="nama" id="nama" value="<?php echo $row['nama']; ?>">
        <label for="jurusan">Jurusan</label>
        <input type="text" name="jurusan" id="jurusan" value="<?php echo $row['jurusan']; ?>">
        <button type="submit">Update</button>
    </form>
</body>
</html>