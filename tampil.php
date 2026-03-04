<?php
include "koneksi.php";
$data = mysqli_query($conn, "SELECT * FROM biodata");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Member</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="table-container">
        <div class="table-title">DAFTAR DATA MEMBER</div>

        <table>
            <tr>
                <th>NO</th>
                <th>HANDPHONE</th>
                <th>NAMA</th>
                <th>ALAMAT</th>
                <th>AGAMA</th>
                <th>HOBBY</th>
                <th>THN LAHIR</th>
                <th>UMUR</th>
            </tr>

            <?php
            $no = 1;
            while ($row = mysqli_fetch_assoc($data)) {
            ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $row['handphone']; ?></td>
                    <td><?= strtoupper($row['nama']); ?></td>
                    <td><?= $row['alamat']; ?></td>
                    <td><?= $row['agama']; ?></td>
                    <td><?= $row['hobby']; ?></td>
                    <td><?= $row['thn_lahir']; ?></td>
                    <td><?= $row['umur']; ?></td>
                </tr>
            <?php } ?>
        </table>

        <br>
        <div style="text-align:center;">
            <a href="index.php">
                <button>KEMBALI</button>
            </a>
        </div>
    </div>
</body>

</html>