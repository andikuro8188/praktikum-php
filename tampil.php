<?php

// Memanggil file koneksi database
include "koneksi.php";

// Mengambil seluruh data mata kuliah
$query = "SELECT * FROM matakuliah
          ORDER BY semester ASC, kode_mk ASC";

// Menjalankan query
$result = mysqli_query($koneksi, $query);

// Memeriksa hasil query
if (!$result) {
    die("Query gagal: " . mysqli_error($koneksi));
}

// Menghitung total seluruh SKS
$query_sks = "SELECT SUM(sks) AS total_sks FROM matakuliah";

// Menjalankan query SUM
$result_sks = mysqli_query($koneksi, $query_sks);

// Mengambil hasil perhitungan
$data_sks = mysqli_fetch_assoc($result_sks);

// Menyimpan total SKS
$total_sks = $data_sks['total_sks'] ?? 0;

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Data Mata Kuliah</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        th, td {
            border: 1px solid #333;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #e2e2e2;
        }

        h2 {
            margin-bottom: 15px;
        }
    </style>
</head>

<body>

    <h2>Daftar Mata Kuliah</h2>

    <table>
        <tr>
            <th>No</th>
            <th>Kode MK</th>
            <th>Nama Mata Kuliah</th>
            <th>SKS</th>
            <th>Semester</th>
            <th>Jenis</th>
            <th>Dosen Pengampu</th>
        </tr>

        <?php

        // Membuat nomor urut
        $no = 1;

        // Mengambil data satu per satu
        while ($row = mysqli_fetch_assoc($result)) {

            echo "<tr>";

            echo "<td>" . $no++ . "</td>";

            echo "<td>" . htmlspecialchars($row['kode_mk']) . "</td>";

            echo "<td>" . htmlspecialchars($row['nama_mk']) . "</td>";

            echo "<td>" . (int) $row['sks'] . "</td>";

            echo "<td>" . (int) $row['semester'] . "</td>";

            echo "<td>" . htmlspecialchars($row['jenis']) . "</td>";

            echo "<td>" . htmlspecialchars($row['dosen_pengampu']) . "</td>";

            echo "</tr>";
        }

        ?>

    </table>

    <h3>
        Total SKS seluruh mata kuliah:
        <?php echo (int) $total_sks; ?> SKS
    </h3>

</body>
</html>
