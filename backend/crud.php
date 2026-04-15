<?php 
include 'koneksi.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <br>
    <br>
    <br>
    <table border="1">
        <tr>
            <th>NIM</th>
            <th>Nama</th>
            <th>Jurusan</th>
            <th>Aksi</th>
        </tr>
        <?php 
        $query = mysqli_query($koneksi, "SELECT * FROM mahasiswa");
        while($row = mysqli_fetch_assoc($query)) {
            echo "<tr>";
            echo "<td>" . $row['nim'] . "</td>";
            echo "<td>" . $row['nama'] . "</td>";
            echo "<td>" . $row['jurusan'] . "</td>";
            echo "<td><a href='edit.php?id=" . $row['id'] . "'>Edit</a> | <a href='delete.php?id=" . $row['id'] . "'>Hapus</a></td>";
            echo "</tr>";
        }
        ?>
    </table>
    <br>
    <br>
    <br>
    <form action="insert.php" method="post" style="display: flex; flex-direction: column; gap: 10px; width: 30%;">
        <label for="nim">NIM</label>
        <input type="text" name="nim" id="nim">
        <label for="nama">Nama</label>
        <input type="text" name="nama" id="nama">
        <label for="jurusan">Jurusan</label>
        <input type="text" name="jurusan" id="jurusan">
        <button type="submit">Tambah</button>
    </form>
</body>
</html>