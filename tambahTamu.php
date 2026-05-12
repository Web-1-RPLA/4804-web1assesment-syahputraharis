<html lang="en">
    <style>
         body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
            margin: 0;
            padding: 0;
        }
        h1 {
            text-align: center;
            color: #333;
        }
        .write-diary-button {
            display: inline-block;
            padding: 10px 20px;
            margin: 20px auto;
            background-color: #007bff;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
            transition: background-color 0.3s ease;
            font-size: 18px;
            border: 2px solid #0056b3;
            text-align: center;
            max-width: 200px
        }
        .write-diary-button:hover {
            background-color: #0056b3;
            border-color: #0056b3;
        }
        .write-diary-button:active {
            transform: translateY(1px);
        }
        table {
            width: 80%;
            margin: 0 auto;
            border-collapse: collapse;
            background-color: #fff;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
        }
        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #007bff;
            color: #fff;
            font-weight: bold;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        tr:hover {
            background-color: #ddd;
        }
        .empty-message {
            text-align: center;
            margin-top: 20px;
            color: #555;
        }
    </style>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>4904 607062500017 MUHAMAD HARIS SYAHPUTRA</title>
</head>
<body>
    <form action="tambahTamu.php" method="post">
    <h1>Tambah tamu baru</h1>
    <p>Nama lengkap:</p>
    <input type="text" name="nama"><br>
    <p>Nomor KTP:</p>
    <input type="text" name="no_ktp"><br>
    <p>Nomor Handphone:</p>
    <input type="text" name="no_hp"><br>
    <p>Alamat:</p>
    <input type="text" name="alamat"><br>
    <input type="submit" value="Simpan Tamu"> || <a href="tamu.php">batal</a>
    </form>
</body>
</html>



<?php
require_once "koneksi.php";

if (!isset($_POST['nama'])) {
    echo "<p>Nama tidak boleh kosong.</p>";
    exit();
}

if (!isset($_POST['no_ktp'])) {
    echo "<p>No KTP tidak boleh kosong</p>";
    exit();
}

if (!isset($_POST['no_hp'])) {
    echo "<p>No Handphone tidak boleh kosong</p>";
    exit();
}

if (!isset($_POST['alamat'])) {
    echo "<p>Alamat tidak boleh kosong</p>";
    exit();
}

$sql = "INSERT INTO tamu (nama, no_ktp, no_hp, alamat) VALUES ('$_POST[nama]', '$_POST[no_ktp]', '$_POST[no_hp]', '$_POST[alamat]')";
if (mysqli_query($conn, $sql)) {
    header("refresh:2;url=tamu.php");
    echo "<p>Data berhasil disimpan</p>";
}
else {
    echo "<p>Ups, data gagal disimpan :</p>";
}
?>