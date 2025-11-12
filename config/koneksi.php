<?php

// deklarasi variabel koneksi database
$host = '127.0.0.1';
$user = 'root';
$pass = '';
$db   = 'db_tesdb';
$port = 3306;

$conn = mysqli_connect($host, $user, $pass, $db, $port);

// cek jika koneksi gagal
if (!$conn) {
  die('Koneksi gagal: ' . mysqli_connect_error());
}

mysqli_set_charset($conn, 'utf8mb4');
