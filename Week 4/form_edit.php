<?php
    include "koneksi.php";
    $kode_mk = $_GET['kode_mk'];
    $data = mysqli_query($koneksi, "SELECT * FROM matakuliah WHERE kode_mk='$kode_mk'");
    while($d = mysqli_fetch_array($data)){
        $nama_mk = $d['nama_mk'];
        $SKS = $d['SKS'];
        $semester = $d['semester'];
    }
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FORM EDIT PHP</title>
</head>
<body>
    <h2>Form Edit Data Matakuliah</h2>
    <a href="index.php">Kembali</a>
    <br><br>
    <form action="edit.php" method="post">
        <input type="hidden" name="kode_mk" value="<?php echo $kode_mk; ?>">

        <table>

            <tr>
                <td>NAMA_MK</td>
                <td><input type="text" name="nama_mk" value="<?php echo $nama_mk; ?>"></td>
            </tr>
            <tr>
                <td>SKS</td>
                <td><input type="text" name="SKS" value="<?php echo $SKS; ?>"></td>
            </tr>
            <tr>
                <td>SEMESTER</td>
                <td><input type="text" name="semester" value="<?php echo $semester; ?>"></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" value="Simpan"></td>
            </tr>
        </table>
    </form>
</body>
</html>