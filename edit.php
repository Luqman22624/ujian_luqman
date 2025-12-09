<?php
include "config.php";
$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM siswa WHERE id='$id'");
$row = mysqli_fetch_assoc($data);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Data Siswa</title>
</head>
<body>

<h2>Edit Data Siswa</h2>
<a href="index.php">Kembali</a>
<br><br>

<form action="edit_aksi.php" method="POST">
    <input type="hidden" name="id" value="<?= $row['id']; ?>">

    <label>Nama Lengkap:</label><br>
    <input type="text" name="nama_lengkap" value="<?= $row['nama_lengkap']; ?>" required><br><br>

    <label>NIS:</label><br>
    <input type="text" name="nis" value="<?= $row['nis']; ?>" required><br><br>

    <label>Kelas:</label><br>
    <input type="text" name="kelas" value="<?= $row['kelas']; ?>" required><br><br>

    <label>Jurusan:</label><br>
    <select name="jurusan" required>
        <option value="<?= $row['jurusan']; ?>">(<?= $row['jurusan']; ?>)</option>
        <option value="RPL">RPL</option>
        <option value="TKJ">TKJ</option>
        <option value="MM">Multimedia</option>
        <option value="AKL">Akuntansi</option>
    </select><br><br>

    <button type="submit">Update</button>
</form>

</body>
</html>
