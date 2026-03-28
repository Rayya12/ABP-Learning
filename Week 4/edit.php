<?php
    include "koneksi.php";

    $nama_mk = $_POST['nama_mk'];
    $SKS = $_POST['SKS'];
    $semester = $_POST['semester'];
    $kode_mk = $_POST['kode_mk'];

    mysqli_query($koneksi, "UPDATE matakuliah SET nama_mk='$nama_mk', SKS='$SKS', semester='$semester' WHERE kode_mk='$kode_mk'");

    header("location:index.php");
?>
