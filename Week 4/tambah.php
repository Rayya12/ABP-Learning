<?php
    include "koneksi.php";
    $kode_mk = $_POST['kode_mk'];
    $nama_mk = $_POST['nama_mk'];
    $SKS = $_POST['SKS'];
    $semester = $_POST['semester'];

    mysqli_query($koneksi, "INSERT INTO matakuliah VALUES('$kode_mk', '$nama_mk', '$SKS', '$semester')");
    header("location:index.php");
?>