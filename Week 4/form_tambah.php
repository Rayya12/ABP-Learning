<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Tambah PHP</title>
</head>
<body>
    <h2>Form Tambah Data Matakuliah</h2>
    <a href="index.php">Kembali</a>
    <br><br>
    <form action="tambah.php" method="post">
        <table>
            <tr>
                <td>KODE_MK</td>
                <td><input type="text" name="kode_mk"></td>
            </tr>
            <tr>
                <td>NAMA_MK</td>
                <td><input type="text" name="nama_mk"></td>
            </tr>
            <tr>
                <td>SKS</td>
                <td><input type="text" name="SKS"></td>
            </tr>
            <tr>
                <td>SEMESTER</td>
                <td><input type="text" name="semester"></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" value="Simpan"></td>
            </tr>
        </table>
    </form>
</body>
</html>