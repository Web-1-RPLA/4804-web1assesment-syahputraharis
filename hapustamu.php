<?php

// koneksi database
    require_once "koneksi.php";
// ambil id dari URL
    $id = $_GET["id"];
// query DELETE data
    $sql = "DELETE FROM tamu WHERE id=$id";
    
    if (mysqli_query($conn, $sql)) {
        header ("refresh:1;url=tamu.php");
        echo "<p>Data berhasil dihapus.</p>";
    } 
    else {
        echo "<p>Ups, data gagal dihapus :(</p>";
    }
?>