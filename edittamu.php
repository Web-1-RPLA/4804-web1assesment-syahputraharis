<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>4904 607062500017 MUHAMAD HARIS SYAHPUTRA</title>
</head>
<body>
    <form action="prosesedittamu.php" method="post">

    <?php
    // koneksi database
    require_once "Koneksi.php";
    // ambil id dari URL
    $id = $_GET['id'];

    // query select berdasarkan id
    $sql = "SELECT * FROM tamu WHERE id = $id";

    // ambil data
    $results = mysqli_query($conn, $sql);

    if (!$results) {
      die("Error: " . mysqli_error($conn));
    }

    if (mysqli_num_rows($results) > 0) {
    ?>

    <h1>Edit data tamu</h1>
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
     <?php
    } else {
      echo '<div class="empty-message">Data tabel atau diary kosong</div>';
    }
    ?>
</body>
</html>