<?php
include 'koneksi.php';

if (isset($_POST['simpan'])) {
    $nim = $_POST['nim'];
    $nama = $_POST['nama'];
    $jurusan = $_POST['jurusan'];
    $alamat = $_POST['alamat'];

    $stmt = mysqli_prepare($conn,
        "INSERT INTO mahasiswa (nim, nama, jurusan, alamat)
         VALUES (?, ?, ?, ?)");

    mysqli_stmt_bind_param(
        $stmt, "ssss", $nim, $nama, $jurusan, $alamat
    );

    if (mysqli_stmt_execute($stmt)) {
        header("Location: index.php");
        exit;
    } else {
        echo "Gagal menambahkan data.";
    }
}
?>

<h2>Tambah Mahasiswa</h2>

<form method="POST">
    NIM:<br>
    <input type="text" name="nim" required><br><br>

    Nama:<br>
    <input type="text" name="nama" required><br><br>

    Jurusan:<br>
    <input type="text" name="jurusan" required><br><br>

    Alamat:<br>
    <textarea name="alamat"></textarea><br><br>

    <button type="submit" name="simpan">Simpan</button>
</form>

<br>
<a href="index.php">Kembali</a>
