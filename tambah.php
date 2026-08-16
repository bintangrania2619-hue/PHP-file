<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <h1>TAMBAH SISWA</h1>

    <form method="post" action=""> 
        <label for="nis">NIS:</label>
        <input type="text" name="nis" id="nis" required>
        <br><br>

        <label for="nama">NAMA:</label>
        <input type="text" name="nama" id="nama" required>
        <br><br>
        
        <label for="umur">UMUR:</label>
        <input type="number" name="umur" id="umur" required>
        <br><br>

        <label for="email">EMAIL:</label>
        <input type="email" name="email" id="email" required>
        <br><br>
        <input type="submit" name="simpan" value="SIMPAN">
        <button><a href="index2.php" style="text-decoration: none; color: black">KEMBALI</a></button>
    </form>

    <?php

    require_once('koneksi.php'); 

    if (isset($_POST['simpan'])) {
        $nis = $_POST['nis'];
        $nama = $_POST['nama'];
        $umur = $_POST['umur'];
        $email = $_POST['email'];

        $query = mysqli_query($koneksi, "INSERT INTO tabelsiswa (nis, nama_siswa, umur, email) VALUES('$nis', '$nama', '$umur', '$email')");

    if ($query) {
        echo 'Data berhasil ditambahkan';
    } else {
        echo 'Data gagal ditambahkan';
    }
    }

    ?>

</body>
</html> 