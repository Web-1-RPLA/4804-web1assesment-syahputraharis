<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>4904 607062500017 MUHAMAD HARIS SYAHPUTRA</title>
</head>
<body>
    <form action="tambahreservasi.php" method="post">
    <h1>Tambah Reservasi baru</h1>

     <label>Tamu:</label><br>
        <select id="tipe_kamar" name="tipe_kamar" required>

        </select><br>

    <label>Kamar:</label><br>
        <select id="tipe_kamar" name="tipe_kamar" required>
            <option value="1">1</option>
            <option value="2">2</option>
        </select><br>

        <p>Tanggal check-in</p>
        <input type="date" > <br>

        <p>Tanggal check-out</p>
        <input type="date">


    <input type="submit" value="Simpan kamar"> || <a href="reservasi.php">batal</a>
    </form>
</body>
</html>



<?php
require_once "koneksi.php";

if (!isset($_POST['id_tamu'])) {
    echo "<p>Nomor kamar tidak boleh kosong.</p>";
    exit();
}

if (!isset($_POST['id_kamar'])) {
    echo "<p>Tipe kamar tidak boleh kosong</p>";
    exit();
}

if (!isset($_POST['tanggal_checkin'])) {
    exit();
}

if (!isset($_POST['tanggal_checkout'])) {
    exit();
}
if (!isset($_POST['status'])) {
    exit();
}

$sql = "INSERT INTO kamar (id_tamu, id_kamar, tanggal_checkin, tanggal_checkout status) VALUES ('$_POST[id_tamu]', '$_POST[id_kamar]', '$_POST[tanggal_checkin]', '$_POST[tanggal_checkout]', '$_POST[status]')";
if (mysqli_query($conn, $sql)) {
    header("refresh:2;url=reservasi.php");
    echo "<p>Data berhasil disimpan</p>";
}
else {
    echo "<p>Ups, data gagal disimpan :</p>";
}
?>