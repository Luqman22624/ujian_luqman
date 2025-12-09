<!DOCTYPE html>
<html>
<head>
    <title>Tambah Data Siswa</title>
</head>
<body>

<h2>Tambah Data Siswa</h2>
<a href="halaman.php">Kembali</a>
<br><br>

<form action="tambah_aksi.php" method="POST">
    <label>Nama Lengkap:</label><br>
    <input type="text" name="nama_lengkap" required><br><br>

    <label>NIS:</label><br>
    <input type="text" name="nis" required><br><br>

    <label>Kelas:</label><br>
    <input type="text" name="kelas" required><br><br>

    <label>Jurusan:</label><br>
    <select name="jurusan" required>
        <option value="">-- Pilih Jurusan --</option>
        <option value="RPL">RPL</option>
        <option value="TKJ">TKJ</option>
        <option value="MM">Multimedia</option>
        <option value="AKL">Akuntansi</option>
    </select><br><br>

    <button type="submit">Simpan</button>
</form>

</body>
</html>
