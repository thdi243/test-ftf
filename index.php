<?php include "koneksi.php"; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Data Member</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">
        <h2>INPUT DATA MEMBER</h2>

        <form method="POST" action="simpan.php">

            <div class="form-group">
                <label>HANDPHONE</label>
                <input type="number" name="handphone" required>
            </div>

            <div class="form-group">
                <label>NAMA</label>
                <input type="text" name="nama" required>
            </div>

            <div class="form-group">
                <label>ALAMAT</label>
                <textarea name="alamat" rows="3" required></textarea>
            </div>

            <div class="form-group">
                <label>AGAMA</label>
                <div class="radio-group">
                    <label><input type="radio" name="agama" value="Islam" required> Islam</label>
                    <label><input type="radio" name="agama" value="Kristen"> Kristen</label>
                    <label><input type="radio" name="agama" value="Hindu"> Hindu</label>
                    <label><input type="radio" name="agama" value="Budha"> Budha</label>
                </div>
            </div>

            <div class="form-group">
                <label>HOBBY</label>
                <div class="checkbox-group">
                    <label><input type="checkbox" name="hobby[]" value="Musik"> Musik</label>
                    <label><input type="checkbox" name="hobby[]" value="Olahraga"> Olahraga</label>
                    <label><input type="checkbox" name="hobby[]" value="Kesenian"> Kesenian</label>
                    <label><input type="checkbox" name="hobby[]" value="Games"> Games</label>
                    <label><input type="checkbox" name="hobby[]" value="Otomotif"> Otomotif</label>
                    <label><input type="checkbox" name="hobby[]" value="Makan"> Makan</label>
                    <label><input type="checkbox" name="hobby[]" value="Tidur"> Tidur</label>
                </div>
            </div>

            <div class="form-group">
                <label>THN LAHIR</label>
                <select name="thn_lahir" id="thn_lahir" onchange="hitungUmur()" required>
                    <option value="">Pilih</option>
                    <?php
                    for ($i = date("Y"); $i >= 1980; $i--) {
                        echo "<option value='$i'>$i</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="form-group">
                <label>UMUR</label>
                <input type="text" name="umur" id="umur" readonly>
            </div>

            <div class="button-group">
                <button type="submit">SIMPAN DATA</button>
                <button type="button" onclick="window.location='tampil.php'">
                    CETAK DATA
                </button>
            </div>

        </form>
    </div>


    <script>
        function hitungUmur() {
            var tahunLahir = document.getElementById("thn_lahir").value;
            var tahunSekarang = new Date().getFullYear();
            var umur = tahunSekarang - tahunLahir;
            document.getElementById("umur").value = umur;
        }
    </script>
</body>

</html>