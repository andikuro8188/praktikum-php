<?php
include 'koneksi.php';

$id = (int) ($_GET['id'] ?? 0);

$stmt = mysqli_prepare($conn, "SELECT * FROM mahasiswa WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    die("Data mahasiswa tidak ditemukan.");
}

if (isset($_POST['update'])) {
    $nim = $_POST['nim'];
    $nama = $_POST['nama'];
    $jurusan = $_POST['jurusan'];
    $alamat = $_POST['alamat'];

    $stmt = mysqli_prepare($conn,
        "UPDATE mahasiswa
         SET nim=?, nama=?, jurusan=?, alamat=?
         WHERE id=?");

    mysqli_stmt_bind_param(
        $stmt, "ssssi", $nim, $nama, $jurusan, $alamat, $id
    );

    if (mysqli_stmt_execute($stmt)) {
        header("Location: index.php");
        exit;
    } else {
        echo "Gagal memperbarui data.";
    }
}
?>

<h2>Edit Mahasiswa</h2>

<form method="POST">
    NIM:<br>
    <input type="text" name="nim"
        value="<?= htmlspecialchars($data['nim']); ?>" required><br><br>

    Nama:<br>
    <input type="text" name="nama"
        value="<?= htmlspecialchars($data['nama']); ?>" required><br><br>

    Jurusan:<br>
    <input type="text" name="jurusan"
        value="<?= htmlspecialchars($data['jurusan']); ?>" required><br><br>

    Alamat:<br>
    <textarea name="alamat"><?= htmlspecialchars($data['alamat']); ?></textarea><br><br>

    <button type="submit" name="update">Update</button>
</form>

<br>
<a href="index.php">Kembali</a>
