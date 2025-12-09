<?php
include "config.php";

$nama_lengkap = $_POST['nama_lengkap'];
$nis = $_POST['nis'];
$kelas = $_POST['kelas'];
$jurusan = $_POST['jurusan'];

mysqli_query($conn, "INSERT INTO siswa (nama_lengkap, nis, kelas, jurusan)
VALUES ('$nama_lengkap', '$nis', '$kelas', '$jurusan')");

header("Location: halaman.php");
?>
