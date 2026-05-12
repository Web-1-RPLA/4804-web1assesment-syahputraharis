<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>4904 607062500017 MUHAMAD HARIS SYAHPUTRA</title>
</head>
<body>
    <form action="tambahKamar.php" method="post">
    <h1>Tambah kamar baru</h1>
    <p>Nomor Kamar:</p>
    <input type="text" name="nomor_kamar"><br>
    <label>Tipe kamar:</label><br>
        <select id="tipe_kamar" name="tipe_kamar" required>
            <option value="1">Single</option>
            <option value="2">Double</option>
        </select>
    <p>Harga per Malam:</p>
    <input type="text" name="harga_per_malam"><br>
    <input type="submit" value="Simpan kamar"> || <a href="kamar.php">batal</a>
    </form>
</body>
</html>



<?php
require_once "koneksi.php";

if (!isset($_POST['nomor_kamar'])) {
    echo "<p>Nomor kamar tidak boleh kosong.</p>";
    exit();
}

if (!isset($_POST['tipe_kamar'])) {
    echo "<p>Tipe kamar tidak boleh kosong</p>";
    exit();
}

if (!isset($_POST['harga_per_malam'])) {
    exit();
}

// if (!isset($_POST['status'])) {
//     echo "<p>status tidak boleh kosong</p>";
//     exit();
// }

$sql = "INSERT INTO kamar (nomor_kamar, tipe_kamar, harga_per_malam) VALUES ('$_POST[nomor_kamar]', '$_POST[tipe_kamar]', '$_POST[harga_per_malam]')";
if (mysqli_query($conn, $sql)) {
    header("refresh:2;url=kamar.php");
    echo "<p>Data berhasil disimpan</p>";
}
else {
    echo "<p>Ups, data gagal disimpan :</p>";
}
?>