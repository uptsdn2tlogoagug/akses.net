<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "pramuka_sd2";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Gagal terkoneksi ke database: " . mysqli_connect_error());
}
?>