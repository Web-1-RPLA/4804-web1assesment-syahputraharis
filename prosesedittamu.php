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

$nama = $_POST['nama'];
  $no_ktp = $_POST['no_ktp'];
  $no_hp = $_POST['no_hp'];
  $alamat = $_POST['alamat'];
  $id = $_GET['id'];

 $sql = "UPDATE tamu SET nama = '$nama', no_ktp = '$no_ktp', no_hp = '$no_hp', alamat = '$alamat' WHERE id = '$id'";
if (mysqli_query($conn, $sql)) {
    header("refresh:2;url=tamu.php");
    echo "<p>Data berhasil disimpan</p>";
}
else {
    echo "<p>Ups, data gagal disimpan :</p>";
}
?>