<?php

define('HOST_NAME', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'xi_pplg_rpl_1');

$koneksi = mysqli_connect(HOST_NAME, DB_USER, DB_PASS, DB_NAME);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
} else {
    echo "Koneksi berhasil ";
}

?>