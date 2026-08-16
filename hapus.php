<?php 

require_once('koneksi.php');

if(isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = mysqli_query($koneksi, "DELETE FROM tabelsiswa WHERE id = $id");

    if($query) {
        echo "<script> alert('Data berhasil di hapus.');
        window.location.href= 'index2.php';
        </script>";
    }
} else {
    echo "<script> alert('Data id tidak ada.');
    window.location.href= 'index2.php';
    </script>";
}

?>