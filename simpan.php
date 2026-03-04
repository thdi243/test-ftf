<?php
include "koneksi.php";

$handphone = $_POST['handphone'];
$nama = $_POST['nama'];
$alamat = $_POST['alamat'];
$agama = $_POST['agama'];
$hobby = implode(", ", $_POST['hobby']);
$thn_lahir = $_POST['thn_lahir'];
$umur = $_POST['umur'];

$query = "INSERT INTO biodata 
          (handphone, nama, alamat, agama, hobby, thn_lahir, umur)
          VALUES 
          ('$handphone','$nama','$alamat','$agama','$hobby','$thn_lahir','$umur')";

mysqli_query($conn, $query);

echo "<script>
        alert('Data berhasil disimpan');
        window.location='index.php';
      </script>";
