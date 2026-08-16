<?php

    require_once('koneksi.php');
    $id = $_GET['id'];
    $data = mysqli_query($koneksi, "SELECT * FROM tabelsiswa WHERE id = $id");
    $siswa = mysqli_fetch_assoc($data);

    if (isset($_POST['edit'])) {
        
        $nis = $_POST['nis'];
        $nama = $_POST['nama'];
        $umur = $_POST['umur'];
        $email = $_POST['email'];

        $query = mysqli_query($koneksi, "UPDATE tabelsiswa SET nis = '$nis', nama_siswa = '$nama', umur = '$umur', email= '$email' WHERE id = $id");

    if ($query) {
        echo 'Data berhasil diubah';
    } else {
        echo 'Data gagal diubah';
    }
    }

    ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <h1>MENGUBAH DATA SISWA</h1>

    <form method="post" action=""> 


        <label for="nis">NIS:</label>
        <input type="text" name="nis" id="nis" value="<?php echo $siswa['nis']; ?>" required>
        <br><br>

        <label for="nama">NAMA:</label>
        <input type="text" name="nama" id="nama" value="<?php echo $siswa['nama_siswa']; ?>" required>
        <br><br>
        
        <label for="umur">UMUR:</label>
        <input type="number" name="umur" id="umur" value="<?php echo $siswa['umur']; ?>" required>
        <br><br>

        <label for="email">EMAIL:</label>
        <input type="email" name="email" id="email" value="<?php echo $siswa['email']; ?>" required>
        <br><br>
        <input type="submit" name="edit" value="SIMPAN">
        <button><a href="index2.php" style="text-decoration: none; color: black">KEMBALI</a></button>
    </form>
</body>
</html> 