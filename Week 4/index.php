<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD PHP and MySQL</title>
</head>
<body>
    <h2>CRUD DATA MATAKULIAH</h2>
    <a href="form_tambah.php">Tambah Data</a>
    <table border="1">
        <tr>
            <th>KODE_MK</th>
            <th>NAMA_MK</th>
            <th>SKS</th>
            <th>SEMESTER</th>
            <th>AKSI</th>
        </tr>

        <?php
        include "koneksi.php";
        $data = mysqli_query($koneksi, "SELECT * FROM matakuliah");

        while ($d = mysqli_fetch_array($data)) {
        ?>
            <tr>
                <td><?php echo $d['kode_mk']; ?></td>
                <td><?php echo $d['nama_mk']; ?></td>
                <td><?php echo $d['SKS']; ?></td>
                <td><?php echo $d['semester']; ?></td>
                <td>
                    <a href="form_edit.php?kode_mk=<?php echo $d['kode_mk']; ?>">EDIT</a>
                    <a href="hapus.php?kode_mk=<?php echo $d['kode_mk']; ?>">HAPUS</a>
                </td>
            </tr>
        <?php
        }
        ?>
    </table>
</body>
</html>