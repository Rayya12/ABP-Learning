<?php

$kode = $_GET['kode'] ?? '';
$nama = $_GET['nama'] ?? '';
$harga = $_GET['harga'] ?? 0;
$jumlah = $_GET['jumlah'] ?? 0;
$metode = $_GET['metode'] ?? '';
$total = $_GET['total'] ?? 0;
$diskon = $_GET['diskon'] ?? 0;
$bayar = $_GET['bayar'] ?? 0;

?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <title>Cetak Struk</title>

    <style>

      body{
        font-family: Arial;
        padding:40px;
      }

      h1{
        margin-bottom:20px;
      }

      table{
        border-collapse: collapse;
        width:400px;
      }

      td{
        border:1px solid #ccc;
        padding:10px;
      }

      .button{
        margin-top:20px;
        padding:10px 15px;
        background-color:blue;
        color:white;
        border:none;
        cursor:pointer;
      }

    </style>

  </head>

  <body>

    <h1>Struk Pembelian</h1>

    <table>

      <tr>
        <td>Kode Barang</td>
        <td><?= $kode ?></td>
      </tr>

      <tr>
        <td>Nama Barang</td>
        <td><?= $nama ?></td>
      </tr>

      <tr>
        <td>Harga Barang</td>
        <td><?= $harga ?></td>
      </tr>

      <tr>
        <td>Jumlah Barang</td>
        <td><?= $jumlah ?></td>
      </tr>

      <tr>
        <td>Metode Pembayaran</td>
        <td><?= $metode ?></td>
      </tr>

      <tr>
        <td>Total Harga</td>
        <td><?= $total ?></td>
      </tr>

      <tr>
        <td>Diskon</td>
        <td><?= $diskon ?></td>
      </tr>

      <tr>
        <td>Total Bayar</td>
        <td><?= $bayar ?></td>
      </tr>

    </table>

    <br>

    <a href="index.php">
      <button class="button">Kembali</button>
    </a>

  </body>

</html>
