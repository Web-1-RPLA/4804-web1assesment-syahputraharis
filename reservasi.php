<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>4904 607062500017 MUHAMAD HARIS SYAHPUTRA</title>
</head>
<script>
        function confirmDelete(id) {
            if (confirm("Hapus data ini?") == true) {
                window.location.href = 'hapustamu.php?id=' + id;
            }
        }
    </script>
<body>
    <h1>Data Reservasi</h1>
    <form action="prosesreservasi.php" method="post">
        <a href="index.php">Home</a> ||
        <a href="tambahreservasi.php">Tambah Reservasi</a>
     <?php
    require_once "koneksi.php";

    $sql = "SELECT * FROM reservasi ORDER BY id DESC";
    $result = mysqli_query($conn, $sql);

    // if (!$result) {
    //     die("Error: " . mysql_error($conn));
    // }
    if (mysqli_num_rows($result) > 0) {
    
    ?>

    <table>
        <tr>
            <th>ID</th>
            <th>Tamu</th>
            <th>Kamar</th>
            <th>Check-in</th>
            <th>Check-out</th>
            <th>Status</th>
        </tr>
        <?php
        $nomor = 0;
        while ($row = mysqli_fetch_array($result)) {
            $nomor++;
        ?>

        <tr>
            <td><?php echo $nomor; ?></td>
            <td><b><?php echo $row[1]; ?></b>
            <td><?php echo $row[2]; ?></td>
            <td><?php echo $row[3]; ?></td>
            <td><?php echo $row[4]; ?></td>
            <td><a href="edittamu.php?id=<?php echo $row[0] ?>">Edit</a>
                <a href="hapustamu.php?id=<?php echo $row[0]; ?>" onclick="confirmDelete(<?php echo $row[0] ?>)">Hapus</a>
            </td>
        </tr>
        <?php } ?>
        <?php
        } else {
            echo '<div class="empty-message">Belum ada data reservasi</div>';
        }
        ?>
    </table>
        
    </form>
</body>
</html>