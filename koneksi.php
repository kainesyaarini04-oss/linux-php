<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "kainesya_ujian";

$koneksi = mysqli_connect('localhost', 'root', '', 'kainesya_ujian');

if (!$koneksi) {
    die('Gagal koneksi database: ' . mysqli_connect_error());
}

mysqli_set_charset($koneksi, 'utf8mb4');