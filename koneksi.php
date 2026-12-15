<?php
$host = "localhost";
$user = "root";
$pass = ""; // di XAMPP default kosong, kalau pakai password isi di sini
$db   = "praktikum-crud";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>