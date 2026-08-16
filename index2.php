<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>TABEL SISWA</h1>
    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>NO</th>
            <th>NIS</th>
            <th>NAMA</th>
            <th>UMUR</th>
            <th>EMAIL</th>
            <th>AKSI</th>
        </tr>
        <?php
            //memanggil file koneksi.php
            require_once 'koneksi.php';
            //mengeksekusi query untuk mengambil data dari tabel_siswa
            $query = "SELECT * FROM tabelsiswa"; //query untuk mengambil data dari tabel_siswa
            $data = mysqli_query($koneksi, $query);

            //menampilkan data dari tabel_siswa
            while ($siswa = mysqli_fetch_assoc($data)) { ?>
                <tr>
                    <td><?php echo isset($i) ? ++$i : ($i = 1);?></td>
                    <td><?php echo $siswa['nis'];?></td>
                    <td><?php echo $siswa['nama_siswa'];?></td>
                    <td><?php echo $siswa['umur'];?></td>
                    <td><?php echo $siswa['email'];?></td>
                    <td>
                        <a href="edit.php?id=<?php echo $siswa['id']; ?>">Edit</a>
                        <a href="hapus.php?id=<?php echo $siswa['id']; ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">Hapus</a>
                        
                    </td>
                </tr>
            
            <?php }
        ?>
    </table>
    <br>
    <button><a href="tambah.php" style="text-decoration: none; color: black">TAMBAH SISWA</a></button> 
</body>
</html>