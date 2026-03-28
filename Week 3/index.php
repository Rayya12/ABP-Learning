<?php
    if (isset($_POST['cetak'])) {
        $kode = $_POST['kode'] ?? '';
        $nama = $_POST['nama'] ?? '';
        $harga = $_POST['harga'] ?? 0;
        $jumlah = $_POST['jumlah'] ?? 0;
        $metode = $_POST['metode'] ?? '';
        $totalHarga = $_POST['total'] ?? 0;
        $diskon = $_POST['diskon'] ?? 0;
        $totalBayar = $_POST['bayar'] ?? 0;

        header("Location: printer.php?kode=$kode&nama=$nama&harga=$harga&jumlah=$jumlah&metode=$metode&total=$totalHarga&diskon=$diskon&bayar=$totalBayar");
        exit();
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tugas Week 3</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php

    $barang1 = [
        'nama' => 'Mouse',
        'harga' => 5000000
    ];

    $barang2 = [
        'nama' => 'Headphone',
        'harga' => 750000
    ];

    $barang3 = [
        'nama' => 'CPU',
        'harga' => 2300000
    ];

    $listBarang = [
        'A001' => $barang1,
        'A002' => $barang2,
        'A003' => $barang3,
    ];
?>

    <div class="header">
        <h1>
            Form Penjualan Barang
        </h1>
        
    </div>

    <div class="formnya">
        <form action="index.php" method="post">
            <table>
                <tr>
                    <td><label for="kode">Kode Barang</label></td>
                    <td><input type="text" id="kode" name="kode" placeholder="Kode Barang" value="<?php echo isset($_POST['kode']) ? $_POST['kode'] : ''; ?>"></td>
                    <td><button name="cari" type="submit">Cari</button></td>
                </tr>

                <tr>
                    <?php if (isset($_POST['cari'])): ?>
                        <?php
                            $nama = isset($listBarang[$_POST['kode']]) ? $listBarang[$_POST['kode']]['nama'] : '';
                            if (empty($nama)) {
                                echo "<script>alert('Kode barang tidak ditemukan!');</script>";
                            }
                        ?>
                        <td><label for="nama">Nama Barang</label></td>
                        <td><input type="text" id="nama" name="nama" placeholder="Nama Barang" value="<?php echo $nama; ?>" readonly></td>
                    <?php else: ?>
                            <td><label for="nama">Nama Barang</label></td>
                            <td><input type="text" id="nama" name="nama" placeholder="Nama Barang" value="<?php echo isset($_POST['nama']) ? $_POST['nama'] : ''; ?>" readonly></td>
                    <?php endif; ?>
                </tr>

                <tr>
                    <?php if (isset($_POST["cari"])): ?>
                        <?php
                            $harga = isset($listBarang[$_POST['kode']]) ? $listBarang[$_POST['kode']]['harga'] : 0;
                        ?>
                        <td><label for="harga">Harga Barang</label></td>
                        <td><input type="number" id="harga" name="harga" placeholder="Harga Barang" value="<?php echo $harga; ?>" readonly></td>
                    <?php else: ?>
                        <td><label for="harga">Harga Barang</label></td>
                        <td><input type="number" id="harga" name="harga" placeholder="Harga Barang" value="<?php echo isset($_POST['harga']) ? $_POST['harga'] : ''; ?>" readonly></td>
                    <?php endif; ?>
                </tr>
                
                <tr>
                    <td><label for="jumlah">Jumlah Barang</label></td>
                    <td><input type="number" id="jumlah" name="jumlah" placeholder="Jumlah Barang" value="<?php echo isset($_POST['jumlah']) ? $_POST['jumlah'] : ''; ?>"></td>
                </tr>

                <tr>
                    <td><label for="metode">Metode Pembayaran</label></td>
                    <td>
                        <select name="metode" id="metode">
                            <option value="Cash">Cash</option>
                            <option value="Credit">Credit</option>
                        </select>
                        <button name="prosess" type="submit">prosess</button>
                    </td>
                </tr>

                <tr>
                    <?php if (isset($_POST['prosess'])): ?>
                        <?php
                            $harga = $_POST['harga'];
                            $jumlah = isset($_POST['jumlah']) ? $_POST['jumlah'] : 0;
                            $totalHarga = intval($harga) * intval($jumlah);

                            if (empty($harga) || empty($jumlah)) {
                                echo "<script>alert('Harga atau jumlah barang tidak boleh kosong!');</script>";
                            }   
                        ?>
                        <td><label for="total">Total Harga</label></td>
                        <td><input type="number" id="total" name="total" placeholder="Total Harga" value="<?php echo $totalHarga; ?>" readonly></td>
                    <?php else: ?>
                        <td><label for="total">Total Harga</label></td>
                        <td><input type="number" id="total" name="total" placeholder="Total Harga" value="<?php echo isset($_POST['total']) ? $_POST['total'] : ''; ?>" readonly></td>
                    <?php endif; ?>
                </tr>

                <tr>
                    <?php if (isset($_POST['prosess'])): ?>
                        <?php
                            if (isset($_POST['metode']) && $_POST['metode'] === 'Credit' && $_POST["jumlah"] > 20){
                                $diskon = $harga * 0.12;
                            }else if (isset($_POST['metode']) && $_POST['metode'] === 'Cash' || $_POST["jumlah"] > 5)  {
                                $diskon = $totalHarga * 0.05;
                            } else {
                                $diskon = 0;
                            }
                        ?>
                        <td><label for="diskon">Diskon</label></td>
                        <td><input type="number" id="diskon" name="diskon" placeholder="Diskon" value="<?php echo $diskon; ?>" readonly></td>
                    <?php else: ?>
                        <td><label for="diskon">Diskon</label></td>
                        <td><input type="number" id="diskon" name="diskon" placeholder="Diskon" value="<?php echo isset($_POST['diskon']) ? $_POST['diskon'] : ''; ?>" readonly></td>
                    <?php endif; ?>
                </tr>

                <tr>
                    <?php if (isset($_POST['prosess'])): ?>
                        <?php
                            $totalBayar = $totalHarga - $diskon;
                        ?>
                        <td><label for="bayar">Total Bayar</label></td>
                        <td><input type="number" id="bayar" name="bayar" placeholder="Jumlah Bayar" value="<?php echo $totalBayar; ?>" readonly></td>
                    <?php else: ?>
                        <td><label for="bayar">Total Bayar</label></td>
                        <td><input type="number" id="bayar" name="bayar" placeholder="Jumlah Bayar" value="<?php echo isset($_POST['bayar']) ? $_POST['bayar'] : ''; ?>" readonly></td>
                    <?php endif; ?>
                </tr>
            </table>

            <input type="submit" value="cetak" name="cetak" class="cetak">

        </form>
    </div>
</body>
</html>